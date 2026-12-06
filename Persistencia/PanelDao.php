<?php

require_once __DIR__ . '/../Configuracion/Database.php';

class PanelDao
{
    private $conexion;

    public function __construct()
    {
        $this->conexion = Database::getConexion();
    }

    // Contar clientes activos
    public function contarClientes()
    {
        $sql = "SELECT COUNT(*) FROM clientes
                WHERE estado = 1";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute();

        return $consulta->fetchColumn();
    }

    // Contar barberos activos
    public function contarBarberos()
    {
        $sql = "SELECT COUNT(*) FROM barberos
                WHERE estado = 1";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute();

        return $consulta->fetchColumn();
    }

    // Contar servicios activos
    public function contarServicios()
    {
        $sql = "SELECT COUNT(*) FROM servicios
                WHERE estado = 1";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute();

        return $consulta->fetchColumn();
    }

    // Contar citas del dia
    public function contarCitasHoy()
    {
        $sql = "SELECT COUNT(*) FROM citas
                WHERE fecha = ?
                AND estado != 'Cancelada'";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([date('Y-m-d')]);

        return $consulta->fetchColumn();
    }

    // Consultar proximas citas
    public function consultarProximasCitas()
    {
        $sql = "SELECT citas.fecha,
                       citas.hora,
                       clientes.nombre AS cliente,
                       barberos.nombre AS barbero,
                       servicios.nombre AS servicio,
                       citas.estado

                FROM citas

                INNER JOIN clientes
                ON citas.id_cliente = clientes.id_cliente

                INNER JOIN barberos
                ON citas.id_barbero = barberos.id_barbero

                INNER JOIN servicios
                ON citas.id_servicio = servicios.id_servicio

                WHERE citas.estado = 'Pendiente'
                AND (
                    citas.fecha > ?
                    OR (
                        citas.fecha = ?
                        AND citas.hora >= ?
                    )
                )

                ORDER BY citas.fecha, citas.hora

                LIMIT 5";

        $consulta = $this->conexion->prepare($sql);

        $consulta->execute([
            date('Y-m-d'),
            date('Y-m-d'),
            date('H:i:s')
        ]);

        return $consulta->fetchAll();
    }
}