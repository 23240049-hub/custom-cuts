<?php

require_once __DIR__ . '/../Servicios/CitaService.php';

date_default_timezone_set('America/Mexico_City');

try {

    $service = new CitaService();

    echo "CUSTOM CUTS - PRUEBA CITA SERVICE";
    echo PHP_EOL . PHP_EOL;

    echo "Clientes activos: "
        . count($service->obtenerClientes())
        . PHP_EOL;

    echo "Barberos activos: "
        . count($service->obtenerBarberos())
        . PHP_EOL;

    echo "Servicios activos: "
        . count($service->obtenerServicios())
        . PHP_EOL;

    echo "Citas registradas: "
        . count($service->consultarTodos())
        . PHP_EOL;

    echo "Citas en historial: "
        . count($service->consultarHistorial())
        . PHP_EOL;

    echo PHP_EOL;

    echo "Consultas realizadas correctamente";

} catch (Throwable $error) {

    echo "Error: " . $error->getMessage();
}