<?php
declare(strict_types=1);
require_once __DIR__ . '/../models/Agenda.php';
class NotificacionController {
 private Agenda $m;
 public function __construct(){$this->m=new Agenda();}
 public function index():void{
  $this->m->recordatorios();$filas=$this->m->notificaciones((int)Seguridad::usuario()['id_usuario']);
  mostrarVista('notificaciones/listado',['titulo'=>'Notificaciones','moduloActivo'=>'notificaciones','filas'=>$filas]);
 }
 public function feed():void{
  header('Content-Type: application/json; charset=utf-8');header('Cache-Control: no-store');
  $this->m->recordatorios();$filas=$this->m->notificaciones((int)Seguridad::usuario()['id_usuario']);
  $pendientes=count(array_filter($filas,fn($f)=>!(bool)$f['leida']));
  echo json_encode(['pendientes'=>$pendientes,'avisos'=>array_slice($filas,0,5)],JSON_UNESCAPED_UNICODE);
 }
 public function leer():void {validarCsrf();$this->m->marcar((int)Seguridad::usuario()['id_usuario'],idFormulario());redirigir('notificaciones');}
}
