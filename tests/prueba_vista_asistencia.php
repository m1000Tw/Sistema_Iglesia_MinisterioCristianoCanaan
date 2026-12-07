<?php
declare(strict_types=1);
require_once __DIR__.'/../app/support/helpers.php';
$_SESSION['usuario']=['rol'=>'ADMIN'];
$evento=['id_evento'=>4,'nombre'=>'Culto especial','fecha'=>'2026-11-18','hora_inicio'=>'08:00:00','lugar'=>'Templo principal','imagen_evento'=>'uploads/eventos/evento_2bb6afc984737e2f11c0822d027f4f947d1d.jpg','coordinador_visible'=>'Administrador'];
$resumenAsistencia=['registrados'=>12,'presentes'=>10,'ausentes'=>2,'miembros'=>10,'visitantes'=>2];
$participantes=[['id_miembro'=>1,'nombres'=>'Ana','apellidos'=>'Gómez','nombre_familia'=>'Gómez','asistio'=>1,'observacion'=>'']];
$visitantesActivos=[['id_visitante'=>2,'nombres'=>'Luis','apellidos'=>'Pérez','edad'=>22,'telefono'=>'','asistio'=>1,'observacion'=>'']];
$visitantesDisponibles=[];
$visitantesHabilitados=true;
$visitantesEdadHabilitada=true;
$buscar='';
$vistaAsistencia='visitantes';
ob_start(); require __DIR__.'/../app/views/eventos/asistencia.php'; $html=ob_get_clean();
if (substr_count($html, 'data-visitor-row') < 4 || !str_contains($html, 'Teléfono') || !str_contains($html, 'Edad') || str_contains($html,'name="miembros[]"')) {
    fwrite(STDERR, 'Error en vista de visitantes'); exit(1);
}
$vistaAsistencia='miembros';
ob_start(); require __DIR__.'/../app/views/eventos/asistencia.php'; $htmlMiembros=ob_get_clean();
if (!str_contains($htmlMiembros,'name="miembros[]"') || str_contains($htmlMiembros,'id="visitor-batch-form"')) {
    fwrite(STDERR, 'Error en vista de miembros'); exit(1);
}
echo "Vistas HTML (miembros/visitantes): OK.\n";
