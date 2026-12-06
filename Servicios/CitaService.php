<?php

require_once __DIR__ . '/../Persistencia/CitaDao.php';
require_once __DIR__ . '/../Persistencia/ClienteDao.php';
require_once __DIR__ . '/../Persistencia/BarberoDao.php';
require_once __DIR__ . '/../Persistencia/ServicioDao.php';
require_once __DIR__ . '/../Configuracion/Database.php';

class CitaService
{
    private $citaDao;
    private $clienteDao;
    private $barberoDao;
    private $servicioDao;
    private $conexion;

    public function __construct()
    {
        $this->citaDao = new CitaDao();
        $this->clienteDao = new ClienteDao();
        $this->barberoDao = new BarberoDao();
        $this->servicioDao = new ServicioDao();

        $this->conexion = Database::getConexion();
    }

    // Consultar todas las citas
    public function consultarTodos()
    {
        return $this->citaDao->consultarTodos();
    }

    // Consultar historial
    public function consultarHistorial()
    {
        return $this->citaDao->consultarHistorial();
    }

    // Buscar cita por ID
    public function buscarPorId($idCita)
    {
        return $this->citaDao->buscarPorId($idCita);
    }

    // Obtener clientes activos
    public function obtenerClientes()
    {
        return $this->clienteDao->consultarActivos();
    }

    // Obtener barberos activos
    public function obtenerBarberos()
    {
        return $this->barberoDao->consultarActivos();
    }

    // Obtener servicios activos
    public function obtenerServicios()
    {
        return $this->servicioDao->consultarActivos();
    }

    // CONSULTAR DISPONIBILIDAD DE UN BARBERO

public function consultarDisponibilidad(
    $idBarbero,
    $idServicio,
    $fecha,
    $hora,
    $idCita = 0
) {
    // Verificar barbero

    $barbero =
        $this->barberoDao->buscarPorId($idBarbero);

    if (!$barbero || $barbero['estado'] != 1) {

        throw new Exception(
            "El barbero no existe o esta inactivo"
        );
    }

    // Verificar servicio

    $servicio =
        $this->servicioDao->buscarPorId($idServicio);

    if (!$servicio || $servicio['estado'] != 1) {

        throw new Exception(
            "El servicio no existe o esta inactivo"
        );
    }

    $duracion = (int) $servicio['duracion'];

    $precio = $servicio['precio'];

    // Verificar si se esta modificando una cita

    if ($idCita > 0) {

        $cita = $this->citaDao->buscarPorId($idCita);

        if (!$cita ||
            $cita['estado'] !== 'Pendiente') {

            throw new Exception(
                "La cita no existe o no esta pendiente"
            );
        }

        if ($cita['id_servicio'] == $idServicio) {

            $duracion = (int) $cita['duracion'];

            $precio = $cita['precio'];
        }
    }

    // Validar fecha y horario

    $this->validarHorario(
        $fecha,
        $hora,
        $duracion
    );

    // Consultar disponibilidad

    $disponible =
        $this->citaDao->verificarDisponibilidad(
            $idBarbero,
            $fecha,
            $hora,
            $duracion,
            $idCita
        );

    // Calcular hora de finalizacion

    $horaFin = new DateTime(
        $fecha . ' ' . $hora
    );

    $horaFin->modify(
        '+' . $duracion . ' minutes'
    );

    // Calcular cinco minutos de tolerancia

    $horaLimite = new DateTime(
        $fecha . ' ' . $hora
    );

    $horaLimite->modify('+5 minutes');

    return [

        'disponible' => $disponible,

        'id_barbero' => (int) $idBarbero,

        'barbero' => $barbero['nombre'],

        'id_servicio' => (int) $idServicio,

        'servicio' => $servicio['nombre'],

        'fecha' => $fecha,

        'hora_inicio' => $hora,

        'hora_fin' => $horaFin->format('H:i'),

        'hora_limite' => $horaLimite->format('H:i'),

        'duracion' => $duracion,

        'precio' => (float) $precio
    ];
}

    // Validar fecha y horario
    private function validarHorario(
        $fecha,
        $hora,
        $duracion
    ) {
        if (!is_string($fecha) || !is_string($hora)) {

            throw new Exception("Fecha u hora no valida");
        }

        $fechaValida = DateTime::createFromFormat(
            '!Y-m-d',
            $fecha
        );

        if (!$fechaValida ||
            $fechaValida->format('Y-m-d') !== $fecha) {

            throw new Exception("Fecha no valida");
        }

        if (!preg_match(
            '/^([01][0-9]|2[0-3]):[0-5][0-9]$/',
            $hora
        )) {

            throw new Exception("Hora no valida");
        }

        $inicio = new DateTime($fecha . ' ' . $hora);
        $actual = new DateTime();

        if ($inicio < $actual) {

            throw new Exception(
                "No se pueden registrar citas en horarios pasados"
            );
        }

        $apertura = new DateTime($fecha . ' 09:00');
        $cierre = new DateTime($fecha . ' 20:00');

        $fin = clone $inicio;

        $fin->modify('+' . (int) $duracion . ' minutes');

        if ($inicio < $apertura || $fin > $cierre) {

            throw new Exception(
                "La cita debe estar dentro del horario de 09:00 a 20:00"
            );
        }
    }

    // Validar cliente, barbero y servicio
    private function validarDatos(
        $idCliente,
        $idBarbero,
        $idServicio,
        $observaciones
    ) {
        $cliente =
            $this->clienteDao->buscarPorId($idCliente);

        if (!$cliente || $cliente['estado'] != 1) {

            throw new Exception(
                "El cliente no existe o esta inactivo"
            );
        }

        $barbero =
            $this->barberoDao->buscarPorId($idBarbero);

        if (!$barbero || $barbero['estado'] != 1) {

            throw new Exception(
                "El barbero no existe o esta inactivo"
            );
        }

        $servicio =
            $this->servicioDao->buscarPorId($idServicio);

        if (!$servicio || $servicio['estado'] != 1) {

            throw new Exception(
                "El servicio no existe o esta inactivo"
            );
        }

        if (!is_string($observaciones) ||
            mb_strlen($observaciones) > 255) {

            throw new Exception(
                "Observaciones no validas"
            );
        }

        return $servicio;
    }

    // Registrar una cita
    public function registrar(
        $idCliente,
        $idBarbero,
        $idServicio,
        $idUsuario,
        $fecha,
        $hora,
        $observaciones
    ) {
        try {

            $this->conexion->beginTransaction();

            $this->citaDao->bloquearBarbero($idBarbero);

            $servicio = $this->validarDatos(
                $idCliente,
                $idBarbero,
                $idServicio,
                $observaciones
            );

            $duracion = (int) $servicio['duracion'];

            $precio = $servicio['precio'];

            $this->validarHorario(
                $fecha,
                $hora,
                $duracion
            );

            if (!$this->citaDao->verificarDisponibilidad(
                $idBarbero,
                $fecha,
                $hora,
                $duracion
            )) {

                throw new Exception(
                    "El barbero no esta disponible en ese horario"
                );
            }

            $cita = new Cita();

            $cita->setIdCliente($idCliente);
            $cita->setIdBarbero($idBarbero);
            $cita->setIdServicio($idServicio);
            $cita->setIdUsuario($idUsuario);
            $cita->setFecha($fecha);
            $cita->setHora($hora);
            $cita->setDuracion($duracion);
            $cita->setPrecio($precio);
            $cita->setEstado("Pendiente");
            $cita->setObservaciones(trim($observaciones));

            $resultado = $this->citaDao->registrar($cita);

            if (!$resultado) {

                throw new Exception(
                    "No fue posible registrar la cita"
                );
            }

            $this->conexion->commit();

            return true;

        } catch (Throwable $error) {

            if ($this->conexion->inTransaction()) {

                $this->conexion->rollBack();
            }

            throw $error;
        }
    }

    // Modificar cita
    public function modificar(
        $idCita,
        $idCliente,
        $idBarbero,
        $idServicio,
        $fecha,
        $hora,
        $observaciones
    ) {
        try {

            $this->conexion->beginTransaction();

            $this->citaDao->bloquearBarbero($idBarbero);

            $citaActual =
                $this->citaDao->bloquearCita($idCita);

            if (!$citaActual ||
                $citaActual['estado'] !== 'Pendiente') {

                throw new Exception(
                    "Solo se pueden modificar citas pendientes"
                );
            }

            $servicio = $this->validarDatos(
                $idCliente,
                $idBarbero,
                $idServicio,
                $observaciones
            );

            if ($idServicio == $citaActual['id_servicio']) {

                $duracion = (int) $citaActual['duracion'];
                $precio = $citaActual['precio'];

            } else {

                $duracion = (int) $servicio['duracion'];
                $precio = $servicio['precio'];
            }

            $this->validarHorario(
                $fecha,
                $hora,
                $duracion
            );

            if (!$this->citaDao->verificarDisponibilidad(
                $idBarbero,
                $fecha,
                $hora,
                $duracion,
                $idCita
            )) {

                throw new Exception(
                    "El barbero no esta disponible en ese horario"
                );
            }

            $cita = new Cita();

            $cita->setIdCita($idCita);
            $cita->setIdCliente($idCliente);
            $cita->setIdBarbero($idBarbero);
            $cita->setIdServicio($idServicio);
            $cita->setFecha($fecha);
            $cita->setHora($hora);
            $cita->setDuracion($duracion);
            $cita->setPrecio($precio);
            $cita->setObservaciones(trim($observaciones));

            $this->citaDao->modificar($cita);

            $this->conexion->commit();

            return true;

        } catch (Throwable $error) {

            if ($this->conexion->inTransaction()) {

                $this->conexion->rollBack();
            }

            throw $error;
        }
    }

    // Cancelar cita
    public function cancelar($idCita)
    {
        if (!$this->citaDao->cancelar($idCita)) {

            throw new Exception(
                "Solo se pueden cancelar citas pendientes"
            );
        }

        return true;
    }

    // Completar cita
    public function completar($idCita)
    {
        if (!$this->citaDao->completar($idCita)) {

            throw new Exception(
                "Solo se pueden completar citas pendientes"
            );
        }

        return true;
    }
}