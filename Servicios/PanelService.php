<?php

require_once __DIR__ . '/../Persistencia/PanelDao.php';

class PanelService
{
    private $panelDao;

    public function __construct()
    {
        $this->panelDao = new PanelDao();
    }

    // Obtener resumen del sistema
    public function obtenerEstadisticas()
    {
        return [
            'clientes' => $this->panelDao->contarClientes(),

            'barberos' => $this->panelDao->contarBarberos(),

            'servicios' => $this->panelDao->contarServicios(),

            'citasHoy' => $this->panelDao->contarCitasHoy()
        ];
    }

    // Obtener proximas citas
    public function obtenerProximasCitas()
    {
        return $this->panelDao->consultarProximasCitas();
    }
}