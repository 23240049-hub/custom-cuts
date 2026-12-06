<?php

class Barbero
{
    // Atributos
    private $idBarbero;
    private $nombre;
    private $telefono;
    private $estado;

    // Metodos SET

    public function setIdBarbero($idBarbero)
    {
        $this->idBarbero = $idBarbero;
    }

    public function setNombre($nombre)
    {
        $this->nombre = $nombre;
    }

    public function setTelefono($telefono)
    {
        $this->telefono = $telefono;
    }

    public function setEstado($estado)
    {
        $this->estado = $estado;
    }

    // Metodos GET

    public function getIdBarbero()
    {
        return $this->idBarbero;
    }

    public function getNombre()
    {
        return $this->nombre;
    }

    public function getTelefono()
    {
        return $this->telefono;
    }

    public function getEstado()
    {
        return $this->estado;
    }
}