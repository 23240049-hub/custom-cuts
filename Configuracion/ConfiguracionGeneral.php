<?php

require_once __DIR__ . '/Entorno.php';

// Configurar zona horaria

date_default_timezone_set(
    Entorno::ZONA_HORARIA
);

// Registrar errores

error_reporting(E_ALL);

ini_set("log_errors", "1");

// Configurar entorno

if (Entorno::PRODUCCION) {

    ini_set("display_errors", "0");

    ini_set("display_startup_errors", "0");

} else {

    ini_set("display_errors", "1");
}