<?php

require_once __DIR__ . '/../Persistencia/PanelDao.php';

date_default_timezone_set('America/Mexico_City');

try {

    $dao = new PanelDao();

    echo "CUSTOM CUTS - PRUEBA DEL PANEL";
    echo PHP_EOL;
    echo PHP_EOL;

    echo "Clientes activos: "
        . $dao->contarClientes() . PHP_EOL;

    echo "Barberos activos: "
        . $dao->contarBarberos() . PHP_EOL;

    echo "Servicios activos: "
        . $dao->contarServicios() . PHP_EOL;

    echo "Citas de hoy: "
        . $dao->contarCitasHoy() . PHP_EOL;

    echo "Proximas citas: "
        . count($dao->consultarProximasCitas()) . PHP_EOL;

    echo PHP_EOL;
    echo "Consultas realizadas correctamente";

} catch (Exception $error) {

    echo "Error: " . $error->getMessage();
}