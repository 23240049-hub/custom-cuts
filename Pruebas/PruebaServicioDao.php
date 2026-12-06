<?php

require_once __DIR__ . '/../Persistencia/ServicioDao.php';

try {

    $dao = new ServicioDao();

    $servicios = $dao->consultarTodos();

    echo "CUSTOM CUTS - PRUEBA SERVICIO DAO";
    echo PHP_EOL . PHP_EOL;

    foreach ($servicios as $servicio) {

        echo "ID: "
            . $servicio['id_servicio'] . PHP_EOL;

        echo "Nombre: "
            . $servicio['nombre'] . PHP_EOL;

        echo "Descripcion: "
            . $servicio['descripcion'] . PHP_EOL;

        echo "Precio: $"
            . $servicio['precio'] . PHP_EOL;

        echo "Duracion: "
            . $servicio['duracion']
            . " minutos" . PHP_EOL;

        echo "Estado: "
            . $servicio['estado'] . PHP_EOL;

        echo "------------------------" . PHP_EOL;
    }

    echo "Total de servicios: "
        . count($servicios) . PHP_EOL;

    echo "Servicios activos: "
        . count($dao->consultarActivos()) . PHP_EOL;

    echo PHP_EOL;
    echo "Consultas realizadas correctamente";

} catch (Exception $error) {

    echo "Error: " . $error->getMessage();
}