<?php

require_once __DIR__ . '/../Configuracion/Database.php';
require_once __DIR__ . '/../Modelo/Usuario.php';

class UsuarioDao
{
    private $conexion;

    public function __construct()
    {
        $this->conexion = Database::getConexion();
    }

    // Registrar usuario

    public function registrar(Usuario $usuario)
    {
        $sql = "INSERT INTO usuarios
                (id_rol, nombre, correo,
                 contrasena, estado)
                VALUES (?, ?, ?, ?, ?)";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([
            $usuario->getIdRol(),
            $usuario->getNombre(),
            $usuario->getCorreo(),
            $usuario->getContrasena(),
            $usuario->getEstado()
        ]);
    }

    // Consultar todos los usuarios

    public function consultarTodos()
    {
        $sql = "SELECT usuarios.id_usuario,
                       usuarios.id_rol,
                       usuarios.nombre,
                       usuarios.correo,
                       usuarios.estado,
                       roles.nombre AS rol

                FROM usuarios

                INNER JOIN roles
                ON usuarios.id_rol = roles.id_rol

                ORDER BY usuarios.id_usuario DESC";

        $consulta = $this->conexion->prepare($sql);

        $consulta->execute();

        return $consulta->fetchAll();
    }

    // Buscar usuario por correo
    // Utilizado en el inicio de sesion

    public function buscarPorCorreo($correo)
    {
        $sql = "SELECT * FROM usuarios
                WHERE correo = ?";

        $consulta = $this->conexion->prepare($sql);

        $consulta->execute([$correo]);

        return $consulta->fetch();
    }

    // Buscar usuario por ID

    public function buscarPorId($idUsuario)
    {
        $sql = "SELECT id_usuario,
                       id_rol,
                       nombre,
                       correo,
                       estado

                FROM usuarios

                WHERE id_usuario = ?";

        $consulta = $this->conexion->prepare($sql);

        $consulta->execute([$idUsuario]);

        return $consulta->fetch();
    }

    // Modificar usuario

    public function modificar(Usuario $usuario)
    {
        $sql = "UPDATE usuarios

                SET id_rol = ?,
                    nombre = ?,
                    correo = ?,
                    estado = ?

                WHERE id_usuario = ?";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([
            $usuario->getIdRol(),
            $usuario->getNombre(),
            $usuario->getCorreo(),
            $usuario->getEstado(),
            $usuario->getIdUsuario()
        ]);
    }

    // Cambiar contrasena

    public function cambiarContrasena(
        $idUsuario,
        $contrasena
    ) {
        $sql = "UPDATE usuarios
                SET contrasena = ?
                WHERE id_usuario = ?";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([
            $contrasena,
            $idUsuario
        ]);
    }

    // Desactivar usuario

    public function desactivar($idUsuario)
    {
        $sql = "UPDATE usuarios
                SET estado = 0
                WHERE id_usuario = ?";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([$idUsuario]);
    }

    // Reactivar usuario

    public function reactivar($idUsuario)
    {
        $sql = "UPDATE usuarios
                SET estado = 1
                WHERE id_usuario = ?";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([$idUsuario]);
    }

    // Consultar roles disponibles

    public function consultarRoles()
    {
        $sql = "SELECT * FROM roles
                ORDER BY id_rol ASC";

        $consulta = $this->conexion->prepare($sql);

        $consulta->execute();

        return $consulta->fetchAll();
    }

    // Buscar rol por ID

    public function buscarRol($idRol)
    {
        $sql = "SELECT * FROM roles
                WHERE id_rol = ?";

        $consulta = $this->conexion->prepare($sql);

        $consulta->execute([$idRol]);

        return $consulta->fetch();
    }

    // Contar administradores activos

    public function contarAdministradoresActivos()
    {
        $sql = "SELECT COUNT(*) FROM usuarios

                WHERE id_rol = 1

                AND estado = 1";

        $consulta = $this->conexion->prepare($sql);

        $consulta->execute();

        return (int) $consulta->fetchColumn();
    }
}   