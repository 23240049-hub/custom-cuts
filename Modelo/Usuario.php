<?php

class Usuario
{
    // Atributos

    private $idUsuario;
    private $idRol;
    private $nombre;
    private $correo;
    private $contrasena;
    private $estado;

    // Metodos SET

    public function setIdUsuario($idUsuario)
    {
        $this->idUsuario = $idUsuario;
    }

    public function setIdRol($idRol)
    {
        $this->idRol = $idRol;
    }

    public function setNombre($nombre)
    {
        $this->nombre = $nombre;
    }

    public function setCorreo($correo)
    {
        $this->correo = $correo;
    }

    public function setContrasena($contrasena)
    {
        $this->contrasena = $contrasena;
    }

    public function setEstado($estado)
    {
        $this->estado = $estado;
    }

    // Metodos GET

    public function getIdUsuario()
    {
        return $this->idUsuario;
    }

    public function getIdRol()
    {
        return $this->idRol;
    }

    public function getNombre()
    {
        return $this->nombre;
    }

    public function getCorreo()
    {
        return $this->correo;
    }

    public function getContrasena()
    {
        return $this->contrasena;
    }

    public function getEstado()
    {
        return $this->estado;
    }
}