<?php
declare(strict_types=1);
require_once __DIR__ . '/../models/Agenda.php';
class EventoController {
 private Agenda $m;
 public function __construct(){$this->m=new Agenda();}
 public function index():void{mostrarVista('eventos/listado',['titulo'=>'Programación de eventos','moduloActivo'=>'eventos','filas'=>$this->m->todos()]);}
 public function nuevo():void{Seguridad::gestionar();$this->formulario([]);}
 public function editar():void{Seguridad::gestionar();$r=$this->m->uno((int)($_GET['id']??0));if(!$r){mensaje('error','Evento no encontrado.');redirigir('eventos');}$this->formulario($r);}
 private function formulario(array $r):void{mostrarVista('eventos/formulario',['titulo'=>$r?'Editar evento':'Programar evento','moduloActivo'=>'eventos','r'=>$r]);}
 public function guardar():void{
  Seguridad::gestionar();validarCsrf();$id=idFormulario();
  $d=[];foreach(['nombre','descripcion','fecha','hora_inicio','hora_fin','lugar','estado'] as $k)$d[$k]=trim((string)($_POST[$k]??''))?:null;
  if(!$d['nombre']||strlen($d['nombre'])>150||!$d['fecha']||!fechaValida($d['fecha'])||!in_array($d['estado'],['Programado','Realizado','Cancelado'],true)||strlen((string)$d['descripcion'])>255||strlen((string)$d['lugar'])>150){mensaje('error','Nombre, fecha, descripción o estado inválidos.');redirigir('eventos');}
  foreach(['hora_inicio','hora_fin'] as $campo){ if($d[$campo]!==null && !preg_match('/^([01]\d|2[0-3]):[0-5]\d$/',$d[$campo])){mensaje('error','Formato de hora no válido.');redirigir('eventos');}}
  if($id&&!$this->m->uno($id)){mensaje('error','No existe ese evento.');redirigir('eventos');}
  $d['_edicion']=$id>0;
  try{$this->m->guardar($id,$d);mensaje('ok','Evento guardado. Los usuarios activos recibirán una notificación al consultar el sistema.');}catch(PDOException $e){error_log($e->getMessage());mensaje('error','No se pudo guardar el evento. ¿Importaste actualizacion_modulos.sql?');}redirigir('eventos');
 }
}
