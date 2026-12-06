<?php

class Cita
{
    // Atributos
    private $idCita;
    private $idCliente;
    private $idBarbero;
    private $idServicio;
    private $idUsuario;
    private $fecha;
    private $hora;
    private $duracion;
    private $precio;
    private $estado;
    private $observaciones;

    // Metodos SET

    public function setIdCita($idCita)
    {
        $this->idCita = $idCita;
    }

    public function setIdCliente($idCliente)
    {
        $this->idCliente = $idCliente;
    }

    public function setIdBarbero($idBarbero)
    {
        $this->idBarbero = $idBarbero;
    }

    public function setIdServicio($idServicio)
    {
        $this->idServicio = $idServicio;
    }

    public function setIdUsuario($idUsuario)
    {
        $this->idUsuario = $idUsuario;
    }

    public function setFecha($fecha)
    {
        $this->fecha = $fecha;
    }

    public function setHora($hora)
    {
        $this->hora = $hora;
    }

    public function setDuracion($duracion)
    {
        $this->duracion = $duracion;
    }

    public function setPrecio($precio)
    {
        $this->precio = $precio;
    }

    public function setEstado($estado)
    {
        $this->estado = $estado;
    }

    public function setObservaciones($observaciones)
    {
        $this->observaciones = $observaciones;
    }

    // Metodos GET

    public function getIdCita()
    {
        return $this->idCita;
    }

    public function getIdCliente()
    {
        return $this->idCliente;
    }

    public function getIdBarbero()
    {
        return $this->idBarbero;
    }

    public function getIdServicio()
    {
        return $this->idServicio;
    }

    public function getIdUsuario()
    {
        return $this->idUsuario;
    }

    public function getFecha()
    {
        return $this->fecha;
    }

    public function getHora()
    {
        return $this->hora;
    }

    public function getDuracion()
    {
        return $this->duracion;
    }

    public function getPrecio()
    {
        return $this->precio;
    }

    public function getEstado()
    {
        return $this->estado;
    }

    public function getObservaciones()
    {
        return $this->observaciones;
    }
}