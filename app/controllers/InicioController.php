<?php
declare(strict_types=1);
require_once __DIR__ . '/../models/Inicio.php';

class InicioController
{
    public function index(): void
    {
        $resumen = (new Inicio())->obtenerResumen();
        mostrarVista('inicio/index', [
            'titulo' => 'Panel principal',
            'moduloActivo' => 'inicio',
            'resumen' => $resumen,
        ]);
    }
}
