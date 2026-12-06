<?php

require_once __DIR__ . '/../Persistencia/ClienteDao.php';

class ClienteService
{
    private $clienteDao;

    public function __construct()
    {
        $this->clienteDao = new ClienteDao();
    }

    // Consultar clientes
    public function consultarTodos()
    {
        return $this->clienteDao->consultarTodos();
    }

    // Buscar cliente
    public function buscarPorId($idCliente)
    {
        return $this->clienteDao->buscarPorId($idCliente);
    }

    // Validar datos del cliente
    private function validar($nombre, $telefono, $correo)
    {
        if (empty($nombre) || empty($telefono)) {
            throw new Exception(
                "El nombre y el telefono son obligatorios"
            );
        }

        if (mb_strlen($nombre) > 100) {
            throw new Exception("Nombre demasiado largo");
        }

        if (!preg_match('/^[0-9]{10}$/', $telefono)) {
            throw new Exception(
                "El telefono debe contener 10 digitos"
            );
        }

        if (!empty($correo)) {

            if (strlen($correo) > 100 ||
                !filter_var($correo, FILTER_VALIDATE_EMAIL)) {

                throw new Exception("Correo no valido");
            }
        }
    }

    // Registrar cliente
    public function registrar($nombre, $telefono, $correo)
    {
        $nombre = trim($nombre);
        $telefono = trim($telefono);
        $correo = trim($correo);

        $this->validar($nombre, $telefono, $correo);

        $cliente = new Cliente();

        $cliente->setNombre($nombre);
        $cliente->setTelefono($telefono);
        $cliente->setCorreo($correo);
        $cliente->setEstado(1);

        return $this->clienteDao->registrar($cliente);
    }

    // Modificar cliente
    public function modificar(
        $idCliente,
        $nombre,
        $telefono,
        $correo
    ) {
        $nombre = trim($nombre);
        $telefono = trim($telefono);
        $correo = trim($correo);

        $this->validar($nombre, $telefono, $correo);

        if (!$this->clienteDao->buscarPorId($idCliente)) {
            throw new Exception("El cliente no existe");
        }

        $cliente = new Cliente();

        $cliente->setIdCliente($idCliente);
        $cliente->setNombre($nombre);
        $cliente->setTelefono($telefono);
        $cliente->setCorreo($correo);

        return $this->clienteDao->modificar($cliente);
    }

    // Desactivar cliente
    public function desactivar($idCliente)
    {
        if (!$this->clienteDao->buscarPorId($idCliente)) {
            throw new Exception("El cliente no existe");
        }

        return $this->clienteDao->desactivar($idCliente);
    }

    // Reactivar cliente
    public function reactivar($idCliente)
    {
        if (!$this->clienteDao->buscarPorId($idCliente)) {
            throw new Exception("El cliente no existe");
        }

        return $this->clienteDao->reactivar($idCliente);
    }
}