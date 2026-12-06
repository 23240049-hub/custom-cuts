<?php

require_once __DIR__ . '/../Configuracion/Database.php';
require_once __DIR__ . '/../Modelo/Servicio.php';

class ServicioDao
{
    private $conexion;

    public function __construct()
    {
        $this->conexion = Database::getConexion();
    }

    // Registrar servicio
    public function registrar(Servicio $servicio)
    {
        $sql = "INSERT INTO servicios
                (nombre, descripcion, precio, duracion, estado)
                VALUES (?, ?, ?, ?, ?)";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([
            $servicio->getNombre(),
            $servicio->getDescripcion(),
            $servicio->getPrecio(),
            $servicio->getDuracion(),
            $servicio->getEstado()
        ]);
    }

    // Consultar todos los servicios
    public function consultarTodos()
    {
        $sql = "SELECT * FROM servicios
                ORDER BY id_servicio DESC";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute();

        return $consulta->fetchAll();
    }

    // Consultar servicios activos
    public function consultarActivos()
    {
        $sql = "SELECT * FROM servicios
                WHERE estado = 1
                ORDER BY nombre";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute();

        return $consulta->fetchAll();
    }

    // Buscar servicio por ID
    public function buscarPorId($idServicio)
    {
        $sql = "SELECT * FROM servicios
                WHERE id_servicio = ?";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([$idServicio]);

        return $consulta->fetch();
    }

    // Modificar servicio
    public function modificar(Servicio $servicio)
    {
        $sql = "UPDATE servicios
                SET nombre = ?,
                    descripcion = ?,
                    precio = ?,
                    duracion = ?
                WHERE id_servicio = ?";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([
            $servicio->getNombre(),
            $servicio->getDescripcion(),
            $servicio->getPrecio(),
            $servicio->getDuracion(),
            $servicio->getIdServicio()
        ]);
    }

    // Desactivar servicio
    public function desactivar($idServicio)
    {
        $sql = "UPDATE servicios
                SET estado = 0
                WHERE id_servicio = ?";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([$idServicio]);
    }

    // Reactivar servicio
    public function reactivar($idServicio)
    {
        $sql = "UPDATE servicios
                SET estado = 1
                WHERE id_servicio = ?";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([$idServicio]);
    }
}