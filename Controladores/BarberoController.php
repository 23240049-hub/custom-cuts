<?php

require_once __DIR__ . '/../Servicios/BarberoService.php';

class BarberoController
{
    private $barberoService;

    public function __construct()
    {
        $this->barberoService = new BarberoService();
    }

    // Mostrar barberos
    public function mostrar()
    {
        $barberos =
            $this->barberoService->consultarTodos();

        $barberoEditar = null;

        if (isset($_GET['editar'])) {

            $id = filter_var(
                $_GET['editar'],
                FILTER_VALIDATE_INT
            );

            if ($id && $id > 0) {

                $barberoEditar =
                    $this->barberoService->buscarPorId($id);
            }
        }

        $mensaje = $_SESSION['mensaje'] ?? '';
        $error = $_SESSION['error'] ?? '';

        unset($_SESSION['mensaje']);
        unset($_SESSION['error']);

        require __DIR__ . '/../Vista/Barberos.php';
    }

    // Procesar operaciones
    public function procesar($accion)
    {
        try {

            $id = filter_var(
                $_POST['id_barbero'] ?? 0,
                FILTER_VALIDATE_INT
            );

            $nombre = $_POST['nombre'] ?? '';
            $telefono = $_POST['telefono'] ?? '';

            if (!is_string($nombre) ||
                !is_string($telefono)) {

                throw new Exception("Datos no validos");
            }

            if ($accion !== 'registrar_barbero' &&
                (!$id || $id <= 0)) {

                throw new Exception("ID no valido");
            }

            switch ($accion) {

                case 'registrar_barbero':

                    $this->barberoService->registrar(
                        $nombre,
                        $telefono
                    );

                    $_SESSION['mensaje'] =
                        "Barbero registrado correctamente";

                    break;

                case 'modificar_barbero':

                    $this->barberoService->modificar(
                        $id,
                        $nombre,
                        $telefono
                    );

                    $_SESSION['mensaje'] =
                        "Barbero modificado correctamente";

                    break;

                case 'desactivar_barbero':

                    $this->barberoService->desactivar($id);

                    $_SESSION['mensaje'] =
                        "Barbero desactivado correctamente";

                    break;

                case 'reactivar_barbero':

                    $this->barberoService->reactivar($id);

                    $_SESSION['mensaje'] =
                        "Barbero reactivado correctamente";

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

        header("Location: index.php?modulo=barberos");
        exit;
    }
}