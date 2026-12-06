<?php

require_once __DIR__ . '/../Configuracion/ConfiguracionGeneral.php';

require_once __DIR__ . '/../Configuracion/Sesion.php';
require_once __DIR__ . '/../Configuracion/Seguridad.php';

require_once __DIR__ . '/../Controladores/AuthController.php';
require_once __DIR__ . '/../Controladores/PanelController.php';
require_once __DIR__ . '/../Controladores/ClienteController.php';
require_once __DIR__ . '/../Controladores/BarberoController.php';
require_once __DIR__ . '/../Controladores/ServicioController.php';
require_once __DIR__ . '/../Controladores/CitaController.php';
require_once __DIR__ . '/../Controladores/UsuarioController.php';

$error = "";

// VERIFICAR SESION ACTIVA

if (isset($_SESSION['id_usuario'])) {

    if (!Seguridad::verificarSesion()) {

        $controlador = new AuthController();

        $controlador->cerrarSesion();

        header("Location: index.php");

        exit;
    }
}


// PROCESAR FORMULARIOS

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    Seguridad::verificarToken(
        $_POST['csrf'] ?? ''
    );

    $accion = $_POST['accion'] ?? '';

    // INICIAR SESION

    if ($accion === 'login') {

        $controlador = new AuthController();

        $correo = $_POST['correo'] ?? '';

        $contrasena = $_POST['contrasena'] ?? '';

        if (is_string($correo) &&
            is_string($contrasena) &&
            $controlador->iniciarSesion(
                $correo,
                $contrasena
            )) {

            header("Location: index.php");

            exit;
        }

        $error = "Correo o contraseña incorrectos";

    } else {

        // VERIFICAR AUTENTICACION

        if (!isset($_SESSION['id_usuario'])) {

            header("Location: index.php");

            exit;
        }

        // CERRAR SESION

        if ($accion === 'logout') {

            $controlador = new AuthController();

            $controlador->cerrarSesion();

            header("Location: index.php");

            exit;
        }

        // OPERACIONES DE CLIENTES

        $accionesCliente = [
            'registrar_cliente',
            'modificar_cliente',
            'desactivar_cliente',
            'reactivar_cliente'
        ];

        if (in_array($accion, $accionesCliente, true)) {

            Seguridad::verificarRol([1, 2]);

            $controlador = new ClienteController();

            $controlador->procesar($accion);
        }

        // OPERACIONES DE BARBEROS

        $accionesBarbero = [
            'registrar_barbero',
            'modificar_barbero',
            'desactivar_barbero',
            'reactivar_barbero'
        ];

        if (in_array($accion, $accionesBarbero, true)) {

            Seguridad::verificarRol([1]);

            $controlador = new BarberoController();

            $controlador->procesar($accion);
        }

        // OPERACIONES DE SERVICIOS

        $accionesServicio = [
            'registrar_servicio',
            'modificar_servicio',
            'desactivar_servicio',
            'reactivar_servicio'
        ];

        if (in_array($accion, $accionesServicio, true)) {

            Seguridad::verificarRol([1]);

            $controlador = new ServicioController();

            $controlador->procesar($accion);
        }

        // OPERACIONES DE CITAS

        $accionesCita = [
            'registrar_cita',
            'modificar_cita',
            'cancelar_cita',
            'completar_cita'
        ];

        if (in_array($accion, $accionesCita, true)) {

            Seguridad::verificarRol([1, 2]);

            $controlador = new CitaController();

            $controlador->procesar($accion);
        }

        // OPERACIONES DE USUARIOS

        $accionesUsuario = [
            'registrar_usuario',
            'modificar_usuario',
            'cambiar_contrasena',
            'desactivar_usuario',
            'reactivar_usuario'
        ];

        if (in_array($accion, $accionesUsuario, true)) {

            Seguridad::verificarRol([1]);

            $controlador = new UsuarioController();

            $controlador->procesar($accion);
        }

        http_response_code(400);

        exit("Operacion no valida");
    }
}


// MOSTRAR LOGIN

if (!isset($_SESSION['id_usuario'])) {

    require __DIR__ . '/../Vista/Login.php';

    exit;
}


// NAVEGACION ENTRE MODULOS

$modulo = $_GET['modulo'] ?? 'inicio';

switch ($modulo) {

    // CLIENTES

    case 'clientes':

        Seguridad::verificarRol([1, 2]);

        $controlador = new ClienteController();

        $controlador->mostrar();

        break;

    // BARBEROS

    case 'barberos':

        Seguridad::verificarRol([1]);

        $controlador = new BarberoController();

        $controlador->mostrar();

        break;

    // SERVICIOS

    case 'servicios':

        Seguridad::verificarRol([1]);

        $controlador = new ServicioController();

        $controlador->mostrar();

        break;

    // CITAS

    case 'citas':

        Seguridad::verificarRol([1, 2]);

        $controlador = new CitaController();

        $controlador->mostrar();

        break;

    // HISTORIAL

    case 'historial':

        Seguridad::verificarRol([1, 2]);

        $controlador = new CitaController();

        $controlador->mostrarHistorial();

        break;

    // USUARIOS

    case 'usuarios':

        Seguridad::verificarRol([1]);

        $controlador = new UsuarioController();

        $controlador->mostrar();

        break;

    // PANEL PRINCIPAL

    default:

        Seguridad::verificarRol([1, 2]);

        $controlador = new PanelController();

        $controlador->mostrar();

        break;
}