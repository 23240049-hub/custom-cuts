<?php

require_once __DIR__ . '/../Persistencia/UsuarioDao.php';

class Seguridad
{
    // Verificar que la cuenta siga activa

    public static function verificarSesion()
    {
        if (!isset($_SESSION['id_usuario'])) {

            return false;
        }

        $dao = new UsuarioDao();

        $usuario = $dao->buscarPorId(
            $_SESSION['id_usuario']
        );

        if (!$usuario || $usuario['estado'] != 1) {

            return false;
        }

        // Actualizar los datos de la sesion

        $_SESSION['id_rol'] =
            (int) $usuario['id_rol'];

        $_SESSION['nombre'] =
            $usuario['nombre'];

        $_SESSION['correo'] =
            $usuario['correo'];

        return true;
    }

    // Verificar permisos de acceso

    public static function verificarRol($roles)
    {
        if (!isset($_SESSION['id_rol']) ||
            !in_array(
                (int) $_SESSION['id_rol'],
                $roles,
                true
            )) {

            http_response_code(403);

            exit("Acceso no autorizado");
        }
    }

    // Verificar token de seguridad CSRF

    public static function verificarToken($token)
    {
        if (!isset($_SESSION['csrf']) ||
            !is_string($token) ||
            !hash_equals($_SESSION['csrf'], $token)) {

            http_response_code(403);

            exit("Solicitud no valida");
        }
    }
}