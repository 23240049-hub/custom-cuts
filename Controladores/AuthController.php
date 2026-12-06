<?php

require_once __DIR__ . '/../Servicios/UsuarioService.php';

class AuthController
{
    private $usuarioService;

    public function __construct()
    {
        $this->usuarioService = new UsuarioService();
    }

    // Iniciar sesion
    public function iniciarSesion($correo, $contrasena)
    {
        $usuario = $this->usuarioService->autenticar(
            $correo,
            $contrasena
        );

        if ($usuario) {

            session_regenerate_id(true);

            $_SESSION['id_usuario'] = $usuario['id_usuario'];
            $_SESSION['id_rol'] = $usuario['id_rol'];
            $_SESSION['nombre'] = $usuario['nombre'];
            $_SESSION['correo'] = $usuario['correo'];

            return true;
        }

        return false;
    }

    // Cerrar sesion
    public function cerrarSesion()
    {
        session_unset();

        if (ini_get("session.use_cookies")) {

            $parametros = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $parametros['path'],
                $parametros['domain'],
                $parametros['secure'],
                $parametros['httponly']
            );
        }

        session_destroy();
    }
}