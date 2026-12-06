<?php

require_once __DIR__ . '/../Servicios/ClienteService.php';

class ClienteController
{
    private $clienteService;

    public function __construct()
    {
        $this->clienteService = new ClienteService();
    }

    // Mostrar clientes
    public function mostrar()
    {
        $clientes = $this->clienteService->consultarTodos();

        $clienteEditar = null;

        if (isset($_GET['editar'])) {

            $id = (int) $_GET['editar'];

            $clienteEditar =
                $this->clienteService->buscarPorId($id);
        }

        $mensaje = $_SESSION['mensaje'] ?? '';
        $error = $_SESSION['error'] ?? '';

        unset($_SESSION['mensaje']);
        unset($_SESSION['error']);

        require __DIR__ . '/../Vista/Clientes.php';
    }

    // Procesar operaciones
    public function procesar($accion)
    {
        try {

            $id = (int) ($_POST['id_cliente'] ?? 0);

            $nombre = $_POST['nombre'] ?? '';
            $telefono = $_POST['telefono'] ?? '';
            $correo = $_POST['correo'] ?? '';

            if (!is_string($nombre) ||
                !is_string($telefono) ||
                !is_string($correo)) {

                throw new Exception("Datos no validos");
            }

            switch ($accion) {

                case 'registrar_cliente':

                    $this->clienteService->registrar(
                        $nombre,
                        $telefono,
                        $correo
                    );

                    $_SESSION['mensaje'] =
                        "Cliente registrado correctamente";

                    break;

                case 'modificar_cliente':

                    $this->clienteService->modificar(
                        $id,
                        $nombre,
                        $telefono,
                        $correo
                    );

                    $_SESSION['mensaje'] =
                        "Cliente modificado correctamente";

                    break;

                case 'desactivar_cliente':

                    $this->clienteService->desactivar($id);

                    $_SESSION['mensaje'] =
                        "Cliente desactivado correctamente";

                    break;

                case 'reactivar_cliente':

                    $this->clienteService->reactivar($id);

                    $_SESSION['mensaje'] =
                        "Cliente reactivado correctamente";

                    break;

                default:

                    throw new Exception("Operacion no valida");
            }

        } catch (PDOException $error) {

            error_log($error->getMessage());

            $_SESSION['error'] =
                "No fue posible realizar la operacion";

        } catch (Exception $error) {

            $_SESSION['error'] = $error->getMessage();
        }

        header("Location: index.php?modulo=clientes");
        exit;
    }
}