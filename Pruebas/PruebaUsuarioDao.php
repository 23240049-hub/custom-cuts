<?php

require_once __DIR__ . '/../Modelo/Usuario.php';
require_once __DIR__ . '/../Persistencia/UsuarioDao.php';

try {

    $dao = new UsuarioDao();

    // Verificar si el administrador existe
    $existente = $dao->buscarPorCorreo(
        "admin@customcuts.com"
    );

    if (!$existente) {

        $usuario = new Usuario();

        $usuario->setIdRol(1);
        $usuario->setNombre("Administrador");
        $usuario->setCorreo("admin@customcuts.com");

        $usuario->setContrasena(
            password_hash("Admin123", PASSWORD_DEFAULT)
        );

        $usuario->setEstado(1);

        if ($dao->registrar($usuario)) {
            echo "Usuario registrado correctamente";
            echo PHP_EOL;
        }

    } else {

        echo "El usuario ya existe";
        echo PHP_EOL;
    }

    // Consultar usuarios registrados
    $usuarios = $dao->consultarTodos();

    foreach ($usuarios as $registro) {

        echo "ID: " . $registro["id_usuario"] . PHP_EOL;
        echo "Nombre: " . $registro["nombre"] . PHP_EOL;
        echo "Correo: " . $registro["correo"] . PHP_EOL;
        echo "Rol: " . $registro["rol"] . PHP_EOL;
        echo "Estado: " . $registro["estado"] . PHP_EOL;
    }

} catch (Exception $error) {

    echo "Error: " . $error->getMessage();
}