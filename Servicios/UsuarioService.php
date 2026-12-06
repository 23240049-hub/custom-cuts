<?php

require_once __DIR__ . '/../Persistencia/UsuarioDao.php';

class UsuarioService
{
    private $usuarioDao;

    public function __construct()
    {
        $this->usuarioDao = new UsuarioDao();
    }

    // AUTENTICACION

    public function autenticar($correo, $contrasena)
    {
        $correo = trim($correo);

        if (empty($correo) || empty($contrasena)) {

            return false;
        }

        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {

            return false;
        }

        $usuario =
            $this->usuarioDao->buscarPorCorreo($correo);

        if (!$usuario || $usuario['estado'] != 1) {

            return false;
        }

        if (!password_verify(
            $contrasena,
            $usuario['contrasena']
        )) {

            return false;
        }

        unset($usuario['contrasena']);

        return $usuario;
    }

    // CONSULTAR USUARIOS

    public function consultarTodos()
    {
        return $this->usuarioDao->consultarTodos();
    }

    // BUSCAR USUARIO

    public function buscarPorId($idUsuario)
    {
        return $this->usuarioDao->buscarPorId($idUsuario);
    }

    // CONSULTAR ROLES

    public function consultarRoles()
    {
        return $this->usuarioDao->consultarRoles();
    }

    // VALIDAR DATOS DEL USUARIO

    private function validarDatos(
        $nombre,
        $correo,
        $idRol,
        $idUsuario = 0
    ) {
        if (empty($nombre)) {

            throw new Exception(
                "El nombre es obligatorio"
            );
        }

        if (mb_strlen($nombre) > 100) {

            throw new Exception(
                "El nombre es demasiado largo"
            );
        }

        if (mb_strlen($correo) > 100 ||
            !filter_var($correo, FILTER_VALIDATE_EMAIL)) {

            throw new Exception(
                "El correo electronico no es valido"
            );
        }

        if (!in_array((int) $idRol, [1, 2], true) ||
            !$this->usuarioDao->buscarRol($idRol)) {

            throw new Exception(
                "El rol seleccionado no es valido"
            );
        }

        $usuario =
            $this->usuarioDao->buscarPorCorreo($correo);

        if ($usuario &&
            $usuario['id_usuario'] != $idUsuario) {

            throw new Exception(
                "El correo ya se encuentra registrado"
            );
        }
    }

    // VALIDAR CONTRASENA

    private function validarContrasena(
        $contrasena,
        $confirmacion
    ) {
        if (mb_strlen($contrasena) < 8) {

            throw new Exception(
                "La contrasena debe tener minimo 8 caracteres"
            );
        }

        if (strlen($contrasena) > 72) {

            throw new Exception(
                "La contrasena es demasiado larga"
            );
        }

        if (strpos($contrasena, "\0") !== false) {

            throw new Exception(
                "La contrasena contiene caracteres no validos"
            );
        }

        if ($contrasena !== $confirmacion) {

            throw new Exception(
                "Las contrasenas no coinciden"
            );
        }
    }

    // REGISTRAR USUARIO

    public function registrar(
        $nombre,
        $correo,
        $idRol,
        $contrasena,
        $confirmacion
    ) {
        $nombre = trim($nombre);
        $correo = trim($correo);

        $this->validarDatos(
            $nombre,
            $correo,
            $idRol
        );

        $this->validarContrasena(
            $contrasena,
            $confirmacion
        );

        $usuario = new Usuario();

        $usuario->setNombre($nombre);

        $usuario->setCorreo($correo);

        $usuario->setIdRol($idRol);

        $usuario->setContrasena(
            password_hash(
                $contrasena,
                PASSWORD_DEFAULT
            )
        );

        $usuario->setEstado(1);

        return $this->usuarioDao->registrar($usuario);
    }

    // MODIFICAR USUARIO

    public function modificar(
        $idUsuario,
        $nombre,
        $correo,
        $idRol,
        $idUsuarioActual
    ) {
        $nombre = trim($nombre);
        $correo = trim($correo);

        $usuarioActual =
            $this->usuarioDao->buscarPorId($idUsuario);

        if (!$usuarioActual) {

            throw new Exception(
                "El usuario no existe"
            );
        }

        $this->validarDatos(
            $nombre,
            $correo,
            $idRol,
            $idUsuario
        );

        // Proteger la cuenta propia

        if ($idUsuario == $idUsuarioActual &&
            $idRol != $usuarioActual['id_rol']) {

            throw new Exception(
                "No puedes cambiar tu propio rol"
            );
        }

        // Proteger al ultimo administrador activo

        if ($usuarioActual['id_rol'] == 1 &&
            $usuarioActual['estado'] == 1 &&
            $idRol != 1 &&
            $this->usuarioDao
                ->contarAdministradoresActivos() <= 1) {

            throw new Exception(
                "Debe existir al menos un administrador activo"
            );
        }

        $usuario = new Usuario();

        $usuario->setIdUsuario($idUsuario);
        $usuario->setNombre($nombre);
        $usuario->setCorreo($correo);
        $usuario->setIdRol($idRol);

        $usuario->setEstado(
            $usuarioActual['estado']
        );

        return $this->usuarioDao->modificar($usuario);
    }

    // CAMBIAR CONTRASENA

    public function cambiarContrasena(
        $idUsuario,
        $contrasena,
        $confirmacion
    ) {
        if (!$this->usuarioDao->buscarPorId($idUsuario)) {

            throw new Exception(
                "El usuario no existe"
            );
        }

        $this->validarContrasena(
            $contrasena,
            $confirmacion
        );

        $hash = password_hash(
            $contrasena,
            PASSWORD_DEFAULT
        );

        return $this->usuarioDao->cambiarContrasena(
            $idUsuario,
            $hash
        );
    }

    // DESACTIVAR USUARIO

    public function desactivar(
        $idUsuario,
        $idUsuarioActual
    ) {
        if ($idUsuario == $idUsuarioActual) {

            throw new Exception(
                "No puedes desactivar tu propia cuenta"
            );
        }

        $usuario =
            $this->usuarioDao->buscarPorId($idUsuario);

        if (!$usuario) {

            throw new Exception(
                "El usuario no existe"
            );
        }

        if ($usuario['id_rol'] == 1 &&
            $usuario['estado'] == 1 &&
            $this->usuarioDao
                ->contarAdministradoresActivos() <= 1) {

            throw new Exception(
                "No puedes desactivar al ultimo administrador"
            );
        }

        return $this->usuarioDao->desactivar($idUsuario);
    }

    // REACTIVAR USUARIO

    public function reactivar($idUsuario)
    {
        if (!$this->usuarioDao->buscarPorId($idUsuario)) {

            throw new Exception(
                "El usuario no existe"
            );
        }

        return $this->usuarioDao->reactivar($idUsuario);
    }
}