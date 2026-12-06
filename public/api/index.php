<?php
require_once __DIR__ . '/../../Configuracion/ConfiguracionGeneral.php';
date_default_timezone_set('America/Mexico_City');

require_once __DIR__ . '/../../Controladores/ApiController.php';

require_once __DIR__ . '/../../Configuracion/Sesion.php';

require_once __DIR__ . '/../../Configuracion/Seguridad.php';

header("Content-Type: application/json; charset=UTF-8");

header("Cache-Control: no-store");

header("X-Content-Type-Options: nosniff");

try {

    // VERIFICAR METODO HTTP

    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {

        http_response_code(405);

        header("Allow: GET");

        echo json_encode([

            'exito' => false,

            'mensaje' => 'Metodo no permitido'

        ], JSON_UNESCAPED_UNICODE);

        exit;
    }

    // OBTENER RECURSO

    $recurso = $_GET['recurso'] ?? '';

    switch ($recurso) {

        // API REST DE SERVICIOS

        case 'servicios':

            $controlador = new ApiController();

            $controlador->consultarServicios();

            break;

        // API REST DE DISPONIBILIDAD

        case 'disponibilidad':

            // Verificar sesion activa

            if (!Seguridad::verificarSesion()) {

                http_response_code(401);

                echo json_encode([

                    'exito' => false,

                    'mensaje' => 'Debes iniciar sesion'

                ], JSON_UNESCAPED_UNICODE);

                exit;
            }

            // Verificar permisos

            if (!in_array(
                (int) $_SESSION['id_rol'],
                [1, 2],
                true
            )) {

                http_response_code(403);

                echo json_encode([

                    'exito' => false,

                    'mensaje' => 'Acceso no autorizado'

                ], JSON_UNESCAPED_UNICODE);

                exit;
            }

            $controlador = new ApiController();

            $controlador->consultarDisponibilidad();

            break;

        // RECURSO NO ENCONTRADO

        default:

            http_response_code(404);

            echo json_encode([

                'exito' => false,

                'mensaje' => 'Recurso no encontrado'

            ], JSON_UNESCAPED_UNICODE);

            break;
    }

} catch (Throwable $error) {

    error_log($error->getMessage());

    http_response_code(500);

    echo json_encode([

        'exito' => false,

        'mensaje' => 'Error interno del servidor'

    ], JSON_UNESCAPED_UNICODE);
}