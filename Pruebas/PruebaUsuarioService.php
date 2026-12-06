<?php

require_once __DIR__ . '/../Servicios/UsuarioService.php';

$service = new UsuarioService();

echo "CUSTOM CUTS - PRUEBA USUARIO SERVICE";

echo PHP_EOL . PHP_EOL;


// PRUEBA 1 - NOMBRE VACIO

echo "PRUEBA 1 - Nombre vacio" . PHP_EOL;

try {

    $service->registrar(
        "",
        "prueba@example.com",
        2,
        "Prueba123",
        "Prueba123"
    );

    echo "Resultado: Fallida";

} catch (Exception $error) {

    echo "Mensaje: " . $error->getMessage();

    echo PHP_EOL;

    if ($error->getMessage() ===
        "El nombre es obligatorio") {

        echo "Resultado: Exitosa";

    } else {

        echo "Resultado: Fallida";
    }
}

echo PHP_EOL . PHP_EOL;


// PRUEBA 2 - CORREO INVALIDO

echo "PRUEBA 2 - Correo invalido" . PHP_EOL;

try {

    $service->registrar(
        "Usuario prueba",
        "correo_invalido",
        2,
        "Prueba123",
        "Prueba123"
    );

    echo "Resultado: Fallida";

} catch (Exception $error) {

    echo "Mensaje: " . $error->getMessage();

    echo PHP_EOL;

    if ($error->getMessage() ===
        "El correo electronico no es valido") {

        echo "Resultado: Exitosa";

    } else {

        echo "Resultado: Fallida";
    }
}

echo PHP_EOL . PHP_EOL;


// PRUEBA 3 - PROTEGER CUENTA PROPIA

echo "PRUEBA 3 - Desactivar cuenta propia";

echo PHP_EOL;

try {

    $service->desactivar(1, 1);

    echo "Resultado: Fallida";

} catch (Exception $error) {

    echo "Mensaje: " . $error->getMessage();

    echo PHP_EOL;

    if ($error->getMessage() ===
        "No puedes desactivar tu propia cuenta") {

        echo "Resultado: Exitosa";

    } else {

        echo "Resultado: Fallida";
    }
}

echo PHP_EOL . PHP_EOL;


// PRUEBA 4 - ROL INVALIDO

echo "PRUEBA 4 - Rol invalido" . PHP_EOL;

try {

    $service->registrar(
        "Usuario prueba",
        "prueba@example.com",
        99,
        "Prueba123",
        "Prueba123"
    );

    echo "Resultado: Fallida";

} catch (Exception $error) {

    echo "Mensaje: " . $error->getMessage();

    echo PHP_EOL;

    if ($error->getMessage() ===
        "El rol seleccionado no es valido") {

        echo "Resultado: Exitosa";

    } else {

        echo "Resultado: Fallida";
    }
}

echo PHP_EOL;