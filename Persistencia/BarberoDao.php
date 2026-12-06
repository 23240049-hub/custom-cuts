<?php

require_once __DIR__ . '/../Configuracion/Database.php';
require_once __DIR__ . '/../Modelo/Barbero.php';

class BarberoDao
{
    private $conexion;

    public function __construct()
    {
        $this->conexion = Database::getConexion();
    }

    // Registrar barbero
    public function registrar(Barbero $barbero)
    {
        $sql = "INSERT INTO barberos
                (nombre, telefono, estado)
                VALUES (?, ?, ?)";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([
            $barbero->getNombre(),
            $barbero->getTelefono(),
            $barbero->getEstado()
        ]);
    }

    // Consultar todos los barberos
    public function consultarTodos()
    {
        $sql = "SELECT * FROM barberos
                ORDER BY id_barbero DESC";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute();

        return $consulta->fetchAll();
    }

    // Consultar barberos activos
    public function consultarActivos()
    {
        $sql = "SELECT * FROM barberos
                WHERE estado = 1
                ORDER BY nombre";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute();

        return $consulta->fetchAll();
    }

    // Buscar barbero por ID
    public function buscarPorId($idBarbero)
    {
        $sql = "SELECT * FROM barberos
                WHERE id_barbero = ?";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([$idBarbero]);

        return $consulta->fetch();
    }

    // Modificar barbero
    public function modificar(Barbero $barbero)
    {
        $sql = "UPDATE barberos
                SET nombre = ?,
                    telefono = ?
                WHERE id_barbero = ?";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([
            $barbero->getNombre(),
            $barbero->getTelefono(),
            $barbero->getIdBarbero()
        ]);
    }

    // Desactivar barbero
    public function desactivar($idBarbero)
    {
        $sql = "UPDATE barberos
                SET estado = 0
                WHERE id_barbero = ?";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([$idBarbero]);
    }

    // Reactivar barbero
    public function reactivar($idBarbero)
    {
        $sql = "UPDATE barberos
                SET estado = 1
                WHERE id_barbero = ?";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([$idBarbero]);
    }
}