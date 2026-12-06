<?php

require_once __DIR__ . '/../Servicios/UsuarioService.php';

class UsuarioController
{
    private $usuarioService;

    public function __construct()
    {
        $this->usuarioService = new UsuarioService();
    }

    // MOSTRAR MODULO DE USUARIOS

    public function mostrar()
    {
        $usuarios =
            $this->usuarioService->consultarTodos();

        $roles =
            $this->usuarioService->consultarRoles();

        $usuarioEditar = null;

        if (isset($_GET['editar'])) {

            $id = filter_var(
                $_GET['editar'],
                FILTER_VALIDATE_INT
            );

            if ($id && $id > 0) {

                $usuarioEditar =
                    $this->usuarioService->buscarPorId($id);
            }
        }

        $mensaje = $_SESSION['mensaje'] ?? '';

        $error = $_SESSION['error'] ?? '';

        unset($_SESSION['mensaje']);
        unset($_SESSION['error']);

        require __DIR__ . '/../Vista/Usuarios.php';
    }

    // PROCESAR OPERACIONES

    public function procesar($accion)
    {
        try {

            $idUsuario = filter_var(
                $_POST['id_usuario'] ?? 0,
                FILTER_VALIDATE_INT
            );

            $idRol = filter_var(
                $_POST['id_rol'] ?? 0,
                FILTER_VALIDATE_INT
            );

            $idUsuarioActual =
                (int) $_SESSION['id_usuario'];

            $nombre = $_POST['nombre'] ?? '';

            $correo = $_POST['correo'] ?? '';

            $contrasena =
                $_POST['contrasena'] ?? '';

            $confirmacion =
                $_POST['confirmacion'] ?? '';

            // VALIDAR DATOS RECIBIDOS

            if (!is_string($nombre) ||
                !is_string($correo) ||
                !is_string($contrasena) ||
                !is_string($confirmacion)) {

                throw new Exception(
                    "Datos no validos"
                );
            }

            if ($accion !== 'registrar_usuario' &&
                (!$idUsuario || $idUsuario <= 0)) {

                throw new Exception(
                    "ID de usuario no valido"
                );
            }

            switch ($accion) {

                // REGISTRAR USUARIO

                case 'registrar_usuario':

                    $this->usuarioService->registrar(
                        $nombre,
                        $correo,
                        $idRol,
                        $contrasena,
                        $confirmacion
                    );

                    $_SESSION['mensaje'] =
                        "Usuario registrado correctamente";

                    break;

                // MODIFICAR USUARIO

                case 'modificar_usuario':

                    $this->usuarioService->modificar(
                        $idUsuario,
                        $nombre,
                        $correo,
                        $idRol,
                        $idUsuarioActual
                    );

                    // Actualizar datos de la sesion propia

                    if ($idUsuario == $idUsuarioActual) {

                        $_SESSION['nombre'] = trim($nombre);

                        $_SESSION['correo'] = trim($correo);
                    }

                    $_SESSION['mensaje'] =
                        "Usuario modificado correctamente";

                    break;

                // CAMBIAR CONTRASENA

                case 'cambiar_contrasena':

                    $this->usuarioService->cambiarContrasena(
                        $idUsuario,
                        $contrasena,
                        $confirmacion
                    );

                    if ($idUsuario == $idUsuarioActual) {

                        session_regenerate_id(true);
                    }

                    $_SESSION['mensaje'] =
                        "Contrasena actualizada correctamente";

                    break;

                // DESACTIVAR USUARIO

                case 'desactivar_usuario':

                    $this->usuarioService->desactivar(
                        $idUsuario,
                        $idUsuarioActual
                    );

                    $_SESSION['mensaje'] =
                        "Usuario desactivado correctamente";

                    break;

                // REACTIVAR USUARIO

                case 'reactivar_usuario':

                    $this->usuarioService->reactivar(
                        $idUsuario
                    );

                    $_SESSION['mensaje'] =
                        "Usuario reactivado correctamente";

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

        header("Location: index.php?modulo=usuarios");

        exit;
    }
}