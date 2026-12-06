<?php

require_once __DIR__ . '/../Persistencia/CitaDao.php';

date_default_timezone_set('America/Mexico_City');

try {

    $dao = new CitaDao();

    echo "CUSTOM CUTS - PRUEBA CITA DAO";
    echo PHP_EOL . PHP_EOL;

    $citas = $dao->consultarTodos();

    echo "Total de citas: "
        . count($citas) . PHP_EOL;

    echo "Citas en historial: "
        . count($dao->consultarHistorial()) . PHP_EOL;

    $fecha = date(
        'Y-m-d',
        strtotime('+1 day')
    );

    $disponible = $dao->verificarDisponibilidad(
        1,
        $fecha,
        "10:00:00",
        30
    );

    echo "Fecha consultada: "
        . $fecha . PHP_EOL;

    echo "Barbero consultado: 1" . PHP_EOL;

    echo "Horario: 10:00 - 10:30" . PHP_EOL;

    if ($disponible) {

        echo "Disponibilidad: Disponible";

    } else {

        echo "Disponibilidad: No disponible";
    }

    echo PHP_EOL . PHP_EOL;

    echo "Consultas realizadas correctamente";

} catch (Exception $error) {

    echo "Error: " . $error->getMessage();
}