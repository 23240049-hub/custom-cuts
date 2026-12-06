<?php

require_once __DIR__ . '/../Persistencia/ClienteDao.php';

try {

    $dao = new ClienteDao();

    $clientes = $dao->consultarTodos();

    echo "CUSTOM CUTS - PRUEBA CLIENTE DAO";
    echo PHP_EOL . PHP_EOL;

    foreach ($clientes as $cliente) {

        echo "ID: " . $cliente['id_cliente'] . PHP_EOL;

        echo "Nombre: " . $cliente['nombre'] . PHP_EOL;

        echo "Telefono: " . $cliente['telefono'] . PHP_EOL;

        echo "Correo: " . $cliente['correo'] . PHP_EOL;

        echo "Estado: " . $cliente['estado'] . PHP_EOL;

        echo "------------------------" . PHP_EOL;
    }

    echo "Total de clientes: " . count($clientes);

    echo PHP_EOL;

} catch (Exception $error) {

    echo "Error: " . $error->getMessage();
}