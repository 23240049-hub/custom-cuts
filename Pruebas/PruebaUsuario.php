<?php

require_once __DIR__ . '/../Modelo/Usuario.php';

// Crear un objeto
$usuario = new Usuario();

// Asignar valores
$usuario->setIdUsuario(1);
$usuario->setIdRol(1);
$usuario->setNombre("Administrador");
$usuario->setCorreo("admin@customcuts.com");
$usuario->setEstado(1);

// Mostrar valores
echo "ID: " . $usuario->getIdUsuario() . PHP_EOL;
echo "Rol: " . $usuario->getIdRol() . PHP_EOL;
echo "Nombre: " . $usuario->getNombre() . PHP_EOL;
echo "Correo: " . $usuario->getCorreo() . PHP_EOL;
echo "Estado: " . $usuario->getEstado() . PHP_EOL;