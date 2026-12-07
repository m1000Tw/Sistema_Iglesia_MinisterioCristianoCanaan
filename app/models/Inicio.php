<?php

declare(strict_types=1);
require_once __DIR__ . '/../../config/database.php';

class Inicio
{
    private PDO $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->conectar();
    }

    private function tablaExiste(string $tabla): bool
    {
        $stmt = $this->db->prepare('SHOW TABLES LIKE ?');
        $stmt->execute([$tabla]);
        return (bool) $stmt->fetchColumn();
    }

    private function contar(string $tabla): int
    {
        $tablasPermitidas = [
            'miembros',
            'equipos',
            'eventos',
            'asistencias',
            'familias',
            'ministerios',
            'visitantes',
            'asistencias_visitantes'
        ];

        if (!in_array($tabla, $tablasPermitidas, true) || !$this->tablaExiste($tabla)) {
            return 0;
        }

        $consulta = $this->db->query("SELECT COUNT(*) AS total FROM {$tabla}");
        return (int) $consulta->fetchColumn();
    }

    public function obtenerResumen(): array
    {
        $consultaBD = $this->db->query("SELECT DATABASE()");
        $baseDatos = $consultaBD->fetchColumn();

        return [
            'base_datos' => $baseDatos,
            'miembros' => $this->contar('miembros'),
            'equipos' => $this->contar('equipos'),
            'eventos' => $this->contar('eventos'),
            'asistencias' => $this->contar('asistencias') + $this->contar('asistencias_visitantes'),
            'visitantes' => $this->contar('visitantes'),
            'familias' => $this->contar('familias'),
            'ministerios' => $this->contar('ministerios')
        ];
    }
}
