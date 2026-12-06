<?php

require_once __DIR__ . '/../Servicios/ServicioService.php';

class ServicioController
{
    private $servicioService;

    public function __construct()
    {
        $this->servicioService = new ServicioService();
    }

    // Mostrar servicios
    public function mostrar()
    {
        $servicios =
            $this->servicioService->consultarTodos();

        $servicioEditar = null;

        if (isset($_GET['editar'])) {

            $id = filter_var(
                $_GET['editar'],
                FILTER_VALIDATE_INT
            );

            if ($id && $id > 0) {

                $servicioEditar =
                    $this->servicioService->buscarPorId($id);
            }
        }

        $mensaje = $_SESSION['mensaje'] ?? '';
        $error = $_SESSION['error'] ?? '';

        unset($_SESSION['mensaje']);
        unset($_SESSION['error']);

        require __DIR__ . '/../Vista/Servicios.php';
    }

    // Procesar operaciones
    public function procesar($accion)
    {
        try {

            $id = filter_var(
                $_POST['id_servicio'] ?? 0,
                FILTER_VALIDATE_INT
            );

            $nombre = $_POST['nombre'] ?? '';
            $descripcion = $_POST['descripcion'] ?? '';
            $precio = $_POST['precio'] ?? '';
            $duracion = $_POST['duracion'] ?? '';

            if (!is_string($nombre) ||
                !is_string($descripcion) ||
                !is_string($precio) ||
                !is_string($duracion)) {

                throw new Exception(
                    "Datos no validos"
                );
            }

            if ($accion !== 'registrar_servicio' &&
                (!$id || $id <= 0)) {

                throw new Exception(
                    "ID no valido"
                );
            }

            switch ($accion) {

                case 'registrar_servicio':

                    $this->servicioService->registrar(
                        $nombre,
                        $descripcion,
                        $precio,
                        $duracion
                    );

                    $_SESSION['mensaje'] =
                        "Servicio registrado correctamente";

                    break;

                case 'modificar_servicio':

                    $this->servicioService->modificar(
                        $id,
                        $nombre,
                        $descripcion,
                        $precio,
                        $duracion
                    );

                    $_SESSION['mensaje'] =
                        "Servicio modificado correctamente";

                    break;

                case 'desactivar_servicio':

                    $this->servicioService->desactivar($id);

                    $_SESSION['mensaje'] =
                        "Servicio desactivado correctamente";

                    break;

                case 'reactivar_servicio':

                    $this->servicioService->reactivar($id);

                    $_SESSION['mensaje'] =
                        "Servicio reactivado correctamente";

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

            $_SESSION['error'] =
                $error->getMessage();
        }

        header("Location: index.php?modulo=servicios");
        exit;
    }
}