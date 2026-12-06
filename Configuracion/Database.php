<?php

require_once __DIR__ . '/Entorno.php';

class Database
{
    private static $conexion = null;

    // Constructor privado

    private function __construct()
    {
    }

    // Obtener conexion mediante Singleton

    public static function getConexion()
    {
        if (self::$conexion === null) {

            $host = Entorno::HOST;

            $puerto = Entorno::PUERTO;

            $baseDatos = Entorno::BASE_DATOS;

            $usuario = Entorno::USUARIO;

            $contrasena = Entorno::CONTRASENA;

            $dsn = "mysql:host=$host;"
                 . "port=$puerto;"
                 . "dbname=$baseDatos;"
                 . "charset=utf8mb4";

            self::$conexion = new PDO(
                $dsn,
                $usuario,
                $contrasena
            );

            self::$conexion->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            self::$conexion->setAttribute(
                PDO::ATTR_DEFAULT_FETCH_MODE,
                PDO::FETCH_ASSOC
            );

            self::$conexion->setAttribute(
                PDO::ATTR_EMULATE_PREPARES,
                false
            );
        }

        return self::$conexion;
    }
}