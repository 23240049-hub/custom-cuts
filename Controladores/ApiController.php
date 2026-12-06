<?php

require_once __DIR__ . '/../Servicios/ServicioService.php';
require_once __DIR__ . '/../Servicios/CitaService.php';

class ApiController
{
    private $servicioService;
    private $citaService;

    public function __construct()
    {
        $this->servicioService = new ServicioService();

        $this->citaService = new CitaService();
    }

    // GENERAR RESPUESTA JSON

    public function responder($codigo, $datos)
    {
        http_response_code($codigo);

        header(
            "Content-Type: application/json; charset=UTF-8"
        );

        echo json_encode(
            $datos,
            JSON_UNESCAPED_UNICODE |
            JSON_PRETTY_PRINT
        );
    }

    // API REST DE SERVICIOS

    public function consultarServicios()
    {
        $servicios =
            $this->servicioService->consultarActivos();

        $datos = [];

        foreach ($servicios as $servicio) {

            $datos[] = [

                'id_servicio' =>
                    (int) $servicio['id_servicio'],

                'nombre' =>
                    $servicio['nombre'],

                'descripcion' =>
                    $servicio['descripcion'],

                'precio' =>
                    (float) $servicio['precio'],

                'duracion' =>
                    (int) $servicio['duracion']
            ];
        }

        $this->responder(200, [

            'exito' => true,

            'mensaje' =>
                'Servicios consultados correctamente',

            'total' => count($datos),

            'moneda' => 'MXN',

            'unidad_duracion' => 'minutos',

            'datos' => $datos
        ]);
    }

    // API REST DE DISPONIBILIDAD

    public function consultarDisponibilidad()
    {
        try {

            // RECIBIR PARAMETROS

            $idBarbero = filter_var(
                $_GET['id_barbero'] ?? 0,
                FILTER_VALIDATE_INT
            );

            $idServicio = filter_var(
                $_GET['id_servicio'] ?? 0,
                FILTER_VALIDATE_INT
            );

            $idCita = filter_var(
                $_GET['id_cita'] ?? 0,
                FILTER_VALIDATE_INT
            );

            $fecha = $_GET['fecha'] ?? '';

            $hora = $_GET['hora'] ?? '';

            // VALIDAR PARAMETROS

            if (!$idBarbero || $idBarbero <= 0 ||
                !$idServicio || $idServicio <= 0 ||
                $idCita === false || $idCita < 0) {

                throw new Exception(
                    "Los identificadores no son validos"
                );
            }

            if (!is_string($fecha) ||
                !is_string($hora) ||
                empty($fecha) ||
                empty($hora)) {

                throw new Exception(
                    "La fecha y hora son obligatorias"
                );
            }

            // CONSULTAR DISPONIBILIDAD

            $datos =
                $this->citaService->consultarDisponibilidad(
                    $idBarbero,
                    $idServicio,
                    $fecha,
                    $hora,
                    $idCita
                );

            if ($datos['disponible']) {

                $mensaje =
                    "El barbero esta disponible";

            } else {

                $mensaje =
                    "El barbero no esta disponible en ese horario";
            }

            // RESPUESTA

            $this->responder(200, [

                'exito' => true,

                'mensaje' => $mensaje,

                'datos' => $datos
            ]);

        } catch (PDOException $error) {

            throw $error;

        } catch (Exception $error) {

            $this->responder(400, [

                'exito' => false,

                'mensaje' => $error->getMessage()
            ]);
        }
    }
}