<?php

class Servicio
{
    // Atributos
    private $idServicio;
    private $nombre;
    private $descripcion;
    private $precio;
    private $duracion;
    private $estado;

    // Metodos SET

    public function setIdServicio($idServicio)
    {
        $this->idServicio = $idServicio;
    }

    public function setNombre($nombre)
    {
        $this->nombre = $nombre;
    }

    public function setDescripcion($descripcion)
    {
        $this->descripcion = $descripcion;
    }

    public function setPrecio($precio)
    {
        $this->precio = $precio;
    }

    public function setDuracion($duracion)
    {
        $this->duracion = $duracion;
    }

    public function setEstado($estado)
    {
        $this->estado = $estado;
    }

    // Metodos GET

    public function getIdServicio()
    {
        return $this->idServicio;
    }

    public function getNombre()
    {
        return $this->nombre;
    }

    public function getDescripcion()
    {
        return $this->descripcion;
    }

    public function getPrecio()
    {
        return $this->precio;
    }

    public function getDuracion()
    {
        return $this->duracion;
    }

    public function getEstado()
    {
        return $this->estado;
    }
}