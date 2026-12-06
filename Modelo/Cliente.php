<?php

class Cliente
{
    // Atributos
    private $idCliente;
    private $nombre;
    private $telefono;
    private $correo;
    private $estado;

    // Metodos SET

    public function setIdCliente($idCliente)
    {
        $this->idCliente = $idCliente;
    }

    public function setNombre($nombre)
    {
        $this->nombre = $nombre;
    }

    public function setTelefono($telefono)
    {
        $this->telefono = $telefono;
    }

    public function setCorreo($correo)
    {
        $this->correo = $correo;
    }

    public function setEstado($estado)
    {
        $this->estado = $estado;
    }

    // Metodos GET

    public function getIdCliente()
    {
        return $this->idCliente;
    }

    public function getNombre()
    {
        return $this->nombre;
    }

    public function getTelefono()
    {
        return $this->telefono;
    }

    public function getCorreo()
    {
        return $this->correo;
    }

    public function getEstado()
    {
        return $this->estado;
    }
}