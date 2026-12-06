<?php

require_once __DIR__ . '/../Persistencia/BarberoDao.php';

try {

    $dao = new BarberoDao();

    $barberos = $dao->consultarTodos();

    echo "CUSTOM CUTS - PRUEBA BARBERO DAO";
    echo PHP_EOL . PHP_EOL;

    foreach ($barberos as $barbero) {

        echo "ID: "
            . $barbero['id_barbero'] . PHP_EOL;

        echo "Nombre: "
            . $barbero['nombre'] . PHP_EOL;

        echo "Telefono: "
            . $barbero['telefono'] . PHP_EOL;

        echo "Estado: "
            . $barbero['estado'] . PHP_EOL;

        echo "------------------------" . PHP_EOL;
    }

    echo "Total de barberos: "
        . count($barberos) . PHP_EOL;

    echo "Barberos activos: "
        . count($dao->consultarActivos()) . PHP_EOL;

    echo PHP_EOL;
    echo "Consultas realizadas correctamente";

} catch (Exception $error) {

    echo "Error: " . $error->getMessage();
}