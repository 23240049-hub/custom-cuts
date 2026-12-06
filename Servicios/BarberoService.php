<?php

require_once __DIR__ . '/../Persistencia/BarberoDao.php';

class BarberoService
{
    private $barberoDao;

    public function __construct()
    {
        $this->barberoDao = new BarberoDao();
    }

    // Consultar todos los barberos
    public function consultarTodos()
    {
        return $this->barberoDao->consultarTodos();
    }

    // Consultar barberos activos
    public function consultarActivos()
    {
        return $this->barberoDao->consultarActivos();
    }

    // Buscar barbero por ID
    public function buscarPorId($idBarbero)
    {
        return $this->barberoDao->buscarPorId($idBarbero);
    }

    // Validar datos
    private function validar($nombre, $telefono)
    {
        if (empty($nombre) || empty($telefono)) {

            throw new Exception(
                "El nombre y el telefono son obligatorios"
            );
        }

        if (mb_strlen($nombre) > 100) {

            throw new Exception(
                "Nombre demasiado largo"
            );
        }

        if (!preg_match('/^[0-9]{10}$/', $telefono)) {

            throw new Exception(
                "El telefono debe contener 10 digitos"
            );
        }
    }

    // Registrar barbero
    public function registrar($nombre, $telefono)
    {
        $nombre = trim($nombre);
        $telefono = trim($telefono);

        $this->validar($nombre, $telefono);

        $barbero = new Barbero();

        $barbero->setNombre($nombre);
        $barbero->setTelefono($telefono);
        $barbero->setEstado(1);

        return $this->barberoDao->registrar($barbero);
    }

    // Modificar barbero
    public function modificar(
        $idBarbero,
        $nombre,
        $telefono
    ) {
        $nombre = trim($nombre);
        $telefono = trim($telefono);

        $this->validar($nombre, $telefono);

        if (!$this->barberoDao->buscarPorId($idBarbero)) {

            throw new Exception("El barbero no existe");
        }

        $barbero = new Barbero();

        $barbero->setIdBarbero($idBarbero);
        $barbero->setNombre($nombre);
        $barbero->setTelefono($telefono);

        return $this->barberoDao->modificar($barbero);
    }

    // Desactivar barbero
    public function desactivar($idBarbero)
    {
        if (!$this->barberoDao->buscarPorId($idBarbero)) {

            throw new Exception("El barbero no existe");
        }

        return $this->barberoDao->desactivar($idBarbero);
    }

    // Reactivar barbero
    public function reactivar($idBarbero)
    {
        if (!$this->barberoDao->buscarPorId($idBarbero)) {

            throw new Exception("El barbero no existe");
        }

        return $this->barberoDao->reactivar($idBarbero);
    }
}