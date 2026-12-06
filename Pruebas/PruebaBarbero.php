<?php

require_once __DIR__ . '/../Modelo/Barbero.php';

$barbero = new Barbero();

$barbero->setIdBarbero(1);
$barbero->setNombre("Barbero de prueba");
$barbero->setTelefono("4770000077");
$barbero->setEstado(1);

echo "CUSTOM CUTS - PRUEBA MODELO BARBERO";
echo PHP_EOL . PHP_EOL;

echo "ID: " . $barbero->getIdBarbero() . PHP_EOL;
echo "Nombre: " . $barbero->getNombre() . PHP_EOL;
echo "Telefono: " . $barbero->getTelefono() . PHP_EOL;
echo "Estado: " . $barbero->getEstado() . PHP_EOL;