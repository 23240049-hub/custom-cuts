<?php

require_once __DIR__ . '/../Modelo/Servicio.php';

$servicio = new Servicio();

$servicio->setIdServicio(1);
$servicio->setNombre("Corte de prueba");
$servicio->setDescripcion("Servicio de prueba");
$servicio->setPrecio(150.00);
$servicio->setDuracion(30);
$servicio->setEstado(1);

echo "CUSTOM CUTS - PRUEBA MODELO SERVICIO";
echo PHP_EOL . PHP_EOL;

echo "ID: "
    . $servicio->getIdServicio() . PHP_EOL;

echo "Nombre: "
    . $servicio->getNombre() . PHP_EOL;

echo "Descripcion: "
    . $servicio->getDescripcion() . PHP_EOL;

echo "Precio: $"
    . number_format($servicio->getPrecio(), 2) . PHP_EOL;

echo "Duracion: "
    . $servicio->getDuracion() . " minutos" . PHP_EOL;

echo "Estado: "
    . $servicio->getEstado() . PHP_EOL;