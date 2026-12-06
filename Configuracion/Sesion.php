<?php

require_once __DIR__ . '/Entorno.php';

if (session_status() === PHP_SESSION_NONE) {

    ini_set("session.use_strict_mode", "1");

    ini_set("session.use_only_cookies", "1");

    session_name("CUSTOMCUTSSESSID");

    $https = isset($_SERVER['HTTPS']) &&
             $_SERVER['HTTPS'] !== "off" &&
             $_SERVER['HTTPS'] !== "";

    session_set_cookie_params([

        'lifetime' => 0,

        'path' => Entorno::RUTA_SESION,

        'secure' => Entorno::PRODUCCION || $https,

        'httponly' => true,

        'samesite' => 'Lax'
    ]);

    session_start();
}

if (empty($_SESSION['csrf'])) {

    $_SESSION['csrf'] = bin2hex(
        random_bytes(32)
    );
}