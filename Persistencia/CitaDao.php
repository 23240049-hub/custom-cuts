<?php

require_once __DIR__ . '/../Configuracion/Database.php';
require_once __DIR__ . '/../Modelo/Cita.php';

class CitaDao
{
    private $conexion;

    public function __construct()
    {
        $this->conexion = Database::getConexion();
    }

    // Bloquear barbero durante una transaccion
public function bloquearBarbero($idBarbero)
{
    $sql = "SELECT id_barbero FROM barberos
            WHERE id_barbero = ?
            FOR UPDATE";

    $consulta = $this->conexion->prepare($sql);

    $consulta->execute([$idBarbero]);

    if (!$consulta->fetch()) {

        throw new Exception("El barbero no existe");
    }
}

// Bloquear cita durante una modificacion
public function bloquearCita($idCita)
{
    $sql = "SELECT * FROM citas
            WHERE id_cita = ?
            FOR UPDATE";

    $consulta = $this->conexion->prepare($sql);

    $consulta->execute([$idCita]);

    return $consulta->fetch();
}

    // Registrar cita
    public function registrar(Cita $cita)
    {
        $sql = "INSERT INTO citas
                (id_cliente, id_barbero, id_servicio,
                 id_usuario, fecha, hora, duracion,
                 precio, estado, observaciones)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([
            $cita->getIdCliente(),
            $cita->getIdBarbero(),
            $cita->getIdServicio(),
            $cita->getIdUsuario(),
            $cita->getFecha(),
            $cita->getHora(),
            $cita->getDuracion(),
            $cita->getPrecio(),
            $cita->getEstado(),
            $cita->getObservaciones()
        ]);
    }

    // Consultar todas las citas
    public function consultarTodos()
    {
        $sql = "SELECT citas.*,
                       clientes.nombre AS cliente,
                       barberos.nombre AS barbero,
                       servicios.nombre AS servicio,
                       usuarios.nombre AS usuario

                FROM citas

                INNER JOIN clientes
                ON citas.id_cliente = clientes.id_cliente

                INNER JOIN barberos
                ON citas.id_barbero = barberos.id_barbero

                INNER JOIN servicios
                ON citas.id_servicio = servicios.id_servicio

                INNER JOIN usuarios
                ON citas.id_usuario = usuarios.id_usuario

                ORDER BY citas.fecha DESC, citas.hora DESC";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute();

        return $consulta->fetchAll();
    }

    // Buscar cita por ID
    public function buscarPorId($idCita)
    {
        $sql = "SELECT * FROM citas
                WHERE id_cita = ?";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([$idCita]);

        return $consulta->fetch();
    }

    // Consultar disponibilidad del barbero
    public function verificarDisponibilidad(
        $idBarbero,
        $fecha,
        $hora,
        $duracion,
        $idCita = 0
    ) {
        $sql = "SELECT COUNT(*) FROM citas

                WHERE id_barbero = ?

                AND estado != 'Cancelada'

                AND id_cita != ?

                AND TIMESTAMP(fecha, hora) <
                    DATE_ADD(
                        TIMESTAMP(?, ?),
                        INTERVAL ? MINUTE
                    )

                AND DATE_ADD(
                    TIMESTAMP(fecha, hora),
                    INTERVAL duracion MINUTE
                ) > TIMESTAMP(?, ?)";

        $consulta = $this->conexion->prepare($sql);

        $consulta->execute([
            $idBarbero,
            $idCita,
            $fecha,
            $hora,
            $duracion,
            $fecha,
            $hora
        ]);

        return (int) $consulta->fetchColumn() === 0;
    }

    // Modificar cita pendiente
    public function modificar(Cita $cita)
    {
        $sql = "UPDATE citas

                SET id_cliente = ?,
                    id_barbero = ?,
                    id_servicio = ?,
                    fecha = ?,
                    hora = ?,
                    duracion = ?,
                    precio = ?,
                    observaciones = ?

                WHERE id_cita = ?
                AND estado = 'Pendiente'";

        $consulta = $this->conexion->prepare($sql);

        $consulta->execute([
            $cita->getIdCliente(),
            $cita->getIdBarbero(),
            $cita->getIdServicio(),
            $cita->getFecha(),
            $cita->getHora(),
            $cita->getDuracion(),
            $cita->getPrecio(),
            $cita->getObservaciones(),
            $cita->getIdCita()
        ]);

        return $consulta->rowCount() > 0;
    }

    // Cancelar cita pendiente
    public function cancelar($idCita)
    {
        $sql = "UPDATE citas
                SET estado = 'Cancelada'
                WHERE id_cita = ?
                AND estado = 'Pendiente'";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([$idCita]);

        return $consulta->rowCount() > 0;
    }

    // Completar cita pendiente
    public function completar($idCita)
    {
        $sql = "UPDATE citas
                SET estado = 'Completada'
                WHERE id_cita = ?
                AND estado = 'Pendiente'";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([$idCita]);

        return $consulta->rowCount() > 0;
    }

    // Consultar historial
    public function consultarHistorial()
    {
        $sql = "SELECT citas.*,
                       clientes.nombre AS cliente,
                       barberos.nombre AS barbero,
                       servicios.nombre AS servicio,
                       usuarios.nombre AS usuario

                FROM citas

                INNER JOIN clientes
                ON citas.id_cliente = clientes.id_cliente

                INNER JOIN barberos
                ON citas.id_barbero = barberos.id_barbero

                INNER JOIN servicios
                ON citas.id_servicio = servicios.id_servicio

                INNER JOIN usuarios
                ON citas.id_usuario = usuarios.id_usuario

                WHERE citas.estado IN
                ('Completada', 'Cancelada')

                ORDER BY citas.fecha DESC, citas.hora DESC";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute();

        return $consulta->fetchAll();
    }
}