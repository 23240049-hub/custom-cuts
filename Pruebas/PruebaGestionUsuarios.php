<?php

require_once __DIR__ . '/../Persistencia/UsuarioDao.php';

try {

    $dao = new UsuarioDao();

    echo "CUSTOM CUTS - GESTION DE USUARIOS";

    echo PHP_EOL . PHP_EOL;

    // Consultar usuarios

    $usuarios = $dao->consultarTodos();

    echo "Usuarios registrados: "
        . count($usuarios)
        . PHP_EOL . PHP_EOL;

    foreach ($usuarios as $usuario) {

        echo "ID: "
            . $usuario['id_usuario']
            . PHP_EOL;

        echo "Nombre: "
            . $usuario['nombre']
            . PHP_EOL;

        echo "Correo: "
            . $usuario['correo']
            . PHP_EOL;

        echo "Rol: "
            . $usuario['rol']
            . PHP_EOL;

        if ($usuario['estado'] == 1) {

            echo "Estado: Activo";

        } else {

            echo "Estado: Inactivo";
        }

        echo PHP_EOL;

        echo "-------------------------";

        echo PHP_EOL;
    }

    // Consultar roles

    echo PHP_EOL;

    echo "ROLES DISPONIBLES";

    echo PHP_EOL . PHP_EOL;

    $roles = $dao->consultarRoles();

    foreach ($roles as $rol) {

        echo $rol['id_rol']
            . " - "
            . $rol['nombre']
            . PHP_EOL;
    }

    // Consultar administradores activos

    echo PHP_EOL;

    echo "Administradores activos: "
        . $dao->contarAdministradoresActivos()
        . PHP_EOL;

    echo PHP_EOL;

    echo "Consultas realizadas correctamente";

} catch (Throwable $error) {

    echo "Error: "
        . $error->getMessage();

    exit(1);
}