<?php

require_once __DIR__ . '/../models/Inicio.php';

class InicioController
{
    public function index(): void
    {
        $modelo = new Inicio();

        $resumen = $modelo->obtenerResumen();

        require_once __DIR__ . '/../views/inicio/index.php';
    }
}