<?php

require_once __DIR__ . '/../Servicios/CitaService.php';

class CitaController
{
    private $citaService;

    public function __construct()
    {
        $this->citaService = new CitaService();
    }

    // Mostrar modulo de citas
    public function mostrar()
    {
        $citas = $this->citaService->consultarTodos();

        $clientes = $this->citaService->obtenerClientes();

        $barberos = $this->citaService->obtenerBarberos();

        $servicios = $this->citaService->obtenerServicios();

        $citaEditar = null;

        if (isset($_GET['editar'])) {

            $id = filter_var(
                $_GET['editar'],
                FILTER_VALIDATE_INT
            );

            if ($id && $id > 0) {

                $cita = $this->citaService->buscarPorId($id);

                if ($cita && $cita['estado'] === 'Pendiente') {

                    $citaEditar = $cita;
                }
            }
        }

        $mensaje = $_SESSION['mensaje'] ?? '';
        $error = $_SESSION['error'] ?? '';

        $confirmacion =
            $_SESSION['confirmacion_cita'] ?? null;

        unset($_SESSION['mensaje']);
        unset($_SESSION['error']);
        unset($_SESSION['confirmacion_cita']);

        require __DIR__ . '/../Vista/Citas.php';
    }

    // Procesar operaciones
    public function procesar($accion)
    {
        try {

            $idCita = filter_var(
                $_POST['id_cita'] ?? 0,
                FILTER_VALIDATE_INT
            );

            $idCliente = filter_var(
                $_POST['id_cliente'] ?? 0,
                FILTER_VALIDATE_INT
            );

            $idBarbero = filter_var(
                $_POST['id_barbero'] ?? 0,
                FILTER_VALIDATE_INT
            );

            $idServicio = filter_var(
                $_POST['id_servicio'] ?? 0,
                FILTER_VALIDATE_INT
            );

            $idUsuario = (int) $_SESSION['id_usuario'];

            $fecha = $_POST['fecha'] ?? '';
            $hora = $_POST['hora'] ?? '';

            $observaciones =
                $_POST['observaciones'] ?? '';

            // Validar identificador de la cita

            if ($accion !== 'registrar_cita' &&
                (!$idCita || $idCita <= 0)) {

                throw new Exception("ID de cita no valido");
            }

            // Validar datos para registro y modificacion

            if ($accion === 'registrar_cita' ||
                $accion === 'modificar_cita') {

                if (!$idCliente || $idCliente <= 0 ||
                    !$idBarbero || $idBarbero <= 0 ||
                    !$idServicio || $idServicio <= 0) {

                    throw new Exception(
                        "Selecciona un cliente, barbero y servicio"
                    );
                }

                if (!is_string($fecha) ||
                    !is_string($hora) ||
                    !is_string($observaciones)) {

                    throw new Exception(
                        "Datos no validos"
                    );
                }
            }

            switch ($accion) {

                case 'registrar_cita':

                    $this->citaService->registrar(
                        $idCliente,
                        $idBarbero,
                        $idServicio,
                        $idUsuario,
                        $fecha,
                        $hora,
                        $observaciones
                    );

                    $_SESSION['mensaje'] =
                        "Cita registrada correctamente";

                    $_SESSION['confirmacion_cita'] =
                        $this->generarConfirmacion(
                            $idCliente,
                            $idBarbero,
                            $idServicio,
                            $fecha,
                            $hora
                        );

                    break;

                case 'modificar_cita':

                    $this->citaService->modificar(
                        $idCita,
                        $idCliente,
                        $idBarbero,
                        $idServicio,
                        $fecha,
                        $hora,
                        $observaciones
                    );

                    $_SESSION['mensaje'] =
                        "Cita modificada correctamente";

                    $_SESSION['confirmacion_cita'] =
                        $this->generarConfirmacion(
                            $idCliente,
                            $idBarbero,
                            $idServicio,
                            $fecha,
                            $hora
                        );

                    break;

                case 'cancelar_cita':

                    $this->citaService->cancelar($idCita);

                    $_SESSION['mensaje'] =
                        "Cita cancelada correctamente";

                    break;

                case 'completar_cita':

                    $this->citaService->completar($idCita);

                    $_SESSION['mensaje'] =
                        "Cita completada correctamente";

                    break;

                default:

                    throw new Exception(
                        "Operacion no valida"
                    );
            }

        } catch (PDOException $error) {

            error_log($error->getMessage());

            $_SESSION['error'] =
                "No fue posible realizar la operacion";

        } catch (Exception $error) {

            $_SESSION['error'] = $error->getMessage();
        }

        header("Location: index.php?modulo=citas");
        exit;
    }

    // Generar confirmacion para el cliente
    private function generarConfirmacion(
        $idCliente,
        $idBarbero,
        $idServicio,
        $fecha,
        $hora
    ) {
        $citaSeleccionada = null;

        $citas = $this->citaService->consultarTodos();

        foreach ($citas as $cita) {

            if ($cita['id_cliente'] == $idCliente &&
                $cita['id_barbero'] == $idBarbero &&
                $cita['id_servicio'] == $idServicio &&
                $cita['fecha'] === $fecha &&
                substr($cita['hora'], 0, 5) === $hora &&
                $cita['estado'] === 'Pendiente') {

                $citaSeleccionada = $cita;
                break;
            }
        }

        if (!$citaSeleccionada) {

            return null;
        }

        // Obtener telefono del cliente

        $clienteDao = new ClienteDao();

        $cliente = $clienteDao->buscarPorId($idCliente);

        if (!$cliente) {

            return null;
        }

        // Calcular cinco minutos de tolerancia

        $horaLimite = new DateTime(
            $fecha . ' ' . $hora
        );

        $horaLimite->modify('+5 minutes');

        $limite = $horaLimite->format('H:i');

        $fechaFormato = date(
            'd/m/Y',
            strtotime($fecha)
        );

        $precio = number_format(
            (float) $citaSeleccionada['precio'],
            2
        );

        // Mensaje personalizado

        $mensaje = "*CUSTOM CUTS - BARBER SHOP*\n\n";

        $mensaje .= "Hola, "
            . $cliente['nombre'] . ".\n\n";

        $mensaje .= "Tu cita ha sido confirmada.\n\n";

        $mensaje .= "Servicio: "
            . $citaSeleccionada['servicio'] . "\n";

        $mensaje .= "Barbero: "
            . $citaSeleccionada['barbero'] . "\n";

        $mensaje .= "Fecha: "
            . $fechaFormato . "\n";

        $mensaje .= "Hora: "
            . $hora . "\n";

        $mensaje .= "Duracion: "
            . $citaSeleccionada['duracion']
            . " minutos\n";

        $mensaje .= "Precio: $"
            . $precio . " MXN\n\n";

        $mensaje .= "*POLITICA DE PUNTUALIDAD*\n";

        $mensaje .= "Recuerda que tienes 5 minutos "
            . "de tolerancia despues de la hora agendada. "
            . "Si llegas despues de este tiempo, "
            . "perderas tu cita.\n\n";

        $mensaje .= "Hora limite de llegada: "
            . $limite . "\n\n";

        $mensaje .= "Gracias por tu preferencia. "
            . "Te esperamos en Custom Cuts!";

        // Preparar enlace de WhatsApp

        $telefono = preg_replace(
            '/[^0-9]/',
            '',
            $cliente['telefono']
        );

        $whatsapp = '';

        if (strlen($telefono) === 10) {

            $whatsapp = "https://wa.me/52"
                . $telefono
                . "?text="
                . rawurlencode($mensaje);
        }

        return [
            'cliente' => $cliente['nombre'],
            'barbero' => $citaSeleccionada['barbero'],
            'servicio' => $citaSeleccionada['servicio'],
            'fecha' => $fechaFormato,
            'hora' => $hora,
            'horaLimite' => $limite,
            'precio' => $precio,
            'duracion' => $citaSeleccionada['duracion'],
            'mensaje' => $mensaje,
            'whatsapp' => $whatsapp
        ];
    }

    // Mostrar historial de citas
    public function mostrarHistorial()
    {
        $citas = $this->citaService->consultarHistorial();

        require __DIR__ . '/../Vista/Historial.php';
    }
}