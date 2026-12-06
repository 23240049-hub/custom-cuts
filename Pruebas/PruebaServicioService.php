<?php

require_once __DIR__ . '/../Servicios/ServicioService.php';

$servicio = new ServicioService();

echo "CUSTOM CUTS - PRUEBA SERVICIO SERVICE";
echo PHP_EOL . PHP_EOL;

// Prueba 1: Precio incorrecto

try {

    $servicio->registrar(
        "Corte de prueba",
        "Prueba de validacion",
        "-150",
        "30"
    );

    echo "Prueba 1: Fallida";

} catch (Exception $error) {

    if ($error->getMessage() ===
        "El precio debe ser mayor a cero y tener maximo dos decimales") {

        echo "Prueba 1: Exitosa";

    } else {

        echo "Prueba 1: Fallida";
    }

    echo PHP_EOL;
    echo $error->getMessage();
}

echo PHP_EOL . PHP_EOL;

// Prueba 2: Duracion incorrecta

try {

    $servicio->registrar(
        "Corte de prueba",
        "Prueba de validacion",
        "150",
        "0"
    );

    echo "Prueba 2: Fallida";

} catch (Exception $error) {

    if ($error->getMessage() ===
        "La duracion debe estar entre 1 y 480 minutos") {

        echo "Prueba 2: Exitosa";

    } else {

        echo "Prueba 2: Fallida";
    }

    echo PHP_EOL;
    echo $error->getMessage();
}

echo PHP_EOL . PHP_EOL;

// Prueba 3: Nombre vacio

try {

    $servicio->registrar(
        "",
        "Prueba de validacion",
        "150",
        "30"
    );

    echo "Prueba 3: Fallida";

} catch (Exception $error) {

    if ($error->getMessage() ===
        "El nombre es obligatorio") {

        echo "Prueba 3: Exitosa";

    } else {

        echo "Prueba 3: Fallida";
    }

    echo PHP_EOL;
    echo $error->getMessage();
}

echo PHP_EOL . PHP_EOL;

echo "Pruebas finalizadas";