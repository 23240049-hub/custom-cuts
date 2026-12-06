<?php

require_once __DIR__ . '/../Modelo/Cliente.php';

$cliente = new Cliente();

$cliente->setIdCliente(1);
$cliente->setNombre("Cliente de prueba");
$cliente->setTelefono("4770000099");
$cliente->setCorreo("prueba@example.com");
$cliente->setEstado(1);

echo "CUSTOM CUTS - PRUEBA DEL MODELO CLIENTE";
echo PHP_EOL . PHP_EOL;

echo "ID: " . $cliente->getIdCliente() . PHP_EOL;
echo "Nombre: " . $cliente->getNombre() . PHP_EOL;
echo "Telefono: " . $cliente->getTelefono() . PHP_EOL;
echo "Correo: " . $cliente->getCorreo() . PHP_EOL;
echo "Estado: " . $cliente->getEstado() . PHP_EOL;