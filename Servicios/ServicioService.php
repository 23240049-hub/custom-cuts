<?php

require_once __DIR__ . '/../Persistencia/ServicioDao.php';

class ServicioService
{
    private $servicioDao;

    public function __construct()
    {
        $this->servicioDao = new ServicioDao();
    }

    // Consultar todos los servicios
    public function consultarTodos()
    {
        return $this->servicioDao->consultarTodos();
    }

    // Consultar servicios activos
    public function consultarActivos()
    {
        return $this->servicioDao->consultarActivos();
    }

    // Buscar servicio por ID
    public function buscarPorId($idServicio)
    {
        return $this->servicioDao->buscarPorId($idServicio);
    }

    // Validar datos del servicio
    private function validar(
        $nombre,
        $descripcion,
        $precio,
        $duracion
    ) {
        if (empty($nombre)) {

            throw new Exception(
                "El nombre es obligatorio"
            );
        }

        if (mb_strlen($nombre) > 100) {

            throw new Exception(
                "Nombre demasiado largo"
            );
        }

        if (mb_strlen($descripcion) > 255) {

            throw new Exception(
                "Descripcion demasiado larga"
            );
        }

        if (!preg_match('/^[0-9]{1,8}(\.[0-9]{1,2})?$/', $precio)
            || $precio <= 0) {

            throw new Exception(
                "El precio debe ser mayor a cero y tener maximo dos decimales"
            );
        }

        if (!filter_var(
            $duracion,
            FILTER_VALIDATE_INT
        ) || $duracion <= 0 || $duracion > 480) {

            throw new Exception(
                "La duracion debe estar entre 1 y 480 minutos"
            );
        }
    }

    // Registrar servicio
    public function registrar(
        $nombre,
        $descripcion,
        $precio,
        $duracion
    ) {
        $nombre = trim($nombre);
        $descripcion = trim($descripcion);
        $precio = trim($precio);
        $duracion = trim($duracion);

        $this->validar(
            $nombre,
            $descripcion,
            $precio,
            $duracion
        );

        $servicio = new Servicio();

        $servicio->setNombre($nombre);
        $servicio->setDescripcion($descripcion);
        $servicio->setPrecio($precio);
        $servicio->setDuracion((int) $duracion);
        $servicio->setEstado(1);

        return $this->servicioDao->registrar($servicio);
    }

    // Modificar servicio
    public function modificar(
        $idServicio,
        $nombre,
        $descripcion,
        $precio,
        $duracion
    ) {
        $nombre = trim($nombre);
        $descripcion = trim($descripcion);
        $precio = trim($precio);
        $duracion = trim($duracion);

        $this->validar(
            $nombre,
            $descripcion,
            $precio,
            $duracion
        );

        if (!$this->servicioDao->buscarPorId($idServicio)) {

            throw new Exception(
                "El servicio no existe"
            );
        }

        $servicio = new Servicio();

        $servicio->setIdServicio($idServicio);
        $servicio->setNombre($nombre);
        $servicio->setDescripcion($descripcion);
        $servicio->setPrecio($precio);
        $servicio->setDuracion((int) $duracion);

        return $this->servicioDao->modificar($servicio);
    }

    // Desactivar servicio
    public function desactivar($idServicio)
    {
        if (!$this->servicioDao->buscarPorId($idServicio)) {

            throw new Exception(
                "El servicio no existe"
            );
        }

        return $this->servicioDao->desactivar($idServicio);
    }

    // Reactivar servicio
    public function reactivar($idServicio)
    {
        if (!$this->servicioDao->buscarPorId($idServicio)) {

            throw new Exception(
                "El servicio no existe"
            );
        }

        return $this->servicioDao->reactivar($idServicio);
    }
}