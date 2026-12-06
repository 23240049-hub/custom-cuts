<?php

require_once __DIR__ . '/../Modelo/Cita.php';

$cita = new Cita();

$cita->setIdCita(1);
$cita->setIdCliente(1);
$cita->setIdBarbero(1);
$cita->setIdServicio(1);
$cita->setIdUsuario(1);
$cita->setFecha("2026-12-15");
$cita->setHora("10:00:00");
$cita->setDuracion(30);
$cita->setPrecio(150.00);
$cita->setEstado("Pendiente");
$cita->setObservaciones("Cita de prueba");

echo "CUSTOM CUTS - PRUEBA MODELO CITA";
echo PHP_EOL . PHP_EOL;

echo "ID Cita: "
    . $cita->getIdCita() . PHP_EOL;

echo "ID Cliente: "
    . $cita->getIdCliente() . PHP_EOL;

echo "ID Barbero: "
    . $cita->getIdBarbero() . PHP_EOL;

echo "ID Servicio: "
    . $cita->getIdServicio() . PHP_EOL;

echo "ID Usuario: "
    . $cita->getIdUsuario() . PHP_EOL;

echo "Fecha: "
    . $cita->getFecha() . PHP_EOL;

echo "Hora: "
    . $cita->getHora() . PHP_EOL;

echo "Duracion: "
    . $cita->getDuracion() . " minutos" . PHP_EOL;

echo "Precio: $"
    . number_format($cita->getPrecio(), 2) . PHP_EOL;

echo "Estado: "
    . $cita->getEstado() . PHP_EOL;

echo "Observaciones: "
    . $cita->getObservaciones() . PHP_EOL;