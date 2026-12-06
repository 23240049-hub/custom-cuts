<?php

require_once __DIR__ . '/../Servicios/PanelService.php';

class PanelController
{
    private $panelService;

    public function __construct()
    {
        $this->panelService = new PanelService();
    }

    // Mostrar panel principal
    public function mostrar()
    {
        $estadisticas =
            $this->panelService->obtenerEstadisticas();

        $proximasCitas =
            $this->panelService->obtenerProximasCitas();

        require __DIR__ . '/../Vista/Panel.php';
    }
}