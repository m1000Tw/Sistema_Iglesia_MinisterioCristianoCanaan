<?php
declare(strict_types=1);
require_once __DIR__ . '/../models/Prestamo.php';
class PrestamoController {
 private Prestamo $m;
 public function __construct(){$this->m=new Prestamo();}
 public function index():void{ $estado=(string)($_GET['estado']??'');mostrarVista('prestamos/listado',['titulo'=>'Préstamos de inventario','moduloActivo'=>'prestamos','filas'=>$this->m->todos($estado),'estado'=>$estado]); }
 public function nuevo():void { Seguridad::gestionar(); mostrarVista('prestamos/formulario',['titulo'=>'Registrar préstamo','moduloActivo'=>'prestamos','miembros'=>$this->m->miembros(),'ministerios'=>$this->m->ministerios(),'equipos'=>$this->m->equipos()]); }
 public function guardar():void{
  Seguridad::gestionar();validarCsrf();
  $d=[ 'id_equipo'=>(int)($_POST['id_equipo']??0), 'id_miembro'=>filter_var($_POST['id_miembro']??null,FILTER_VALIDATE_INT)?:null,'id_ministerio'=>filter_var($_POST['id_ministerio']??null,FILTER_VALIDATE_INT)?:null,
   'cantidad'=>filter_var($_POST['cantidad']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]),'fecha_asignacion'=>trim((string)($_POST['fecha_asignacion']??'')),'fecha_prevista'=>trim((string)($_POST['fecha_prevista']??''))?:null,'observaciones'=>trim((string)($_POST['observaciones']??''))?:null,'responsable_entrega'=>trim((string)($_POST['responsable_entrega']??''))?:null ];
  if(!$d['id_equipo']||!$d['id_miembro']||!$d['cantidad']||!fechaValida($d['fecha_asignacion'])||!$d['fecha_asignacion']||($d['fecha_prevista']!==null&&!fechaValida($d['fecha_prevista'])) || ($d['fecha_prevista']!==null&&$d['fecha_prevista']<$d['fecha_asignacion']) || strlen((string)$d['observaciones'])>255 || strlen((string)$d['responsable_entrega'])>150){mensaje('error','Seleccione artículo, miembro, cantidad y fechas válidas.');redirigir('prestamos','nuevo');}
  try{$id=$this->m->crear($d);mensaje('ok','Préstamo creado. Imprime el comprobante para firmas.');redirigir('prestamos','comprobante',['id'=>$id]);}catch(DomainException $e){mensaje('error',$e->getMessage());}catch(PDOException $e){error_log($e->getMessage());mensaje('error','No se pudo guardar el préstamo.');}redirigir('prestamos','nuevo');
 }
 public function devolver():void{Seguridad::gestionar();validarCsrf();$ok=$this->m->devolver(idFormulario());mensaje($ok?'ok':'error',$ok?'Devolución registrada.':'El préstamo ya fue devuelto o no existe.');redirigir('prestamos');}
 public function comprobante():void { $r=$this->m->uno((int)($_GET['id']??0));if(!$r){mensaje('error','Comprobante inexistente.');redirigir('prestamos');}require __DIR__.'/../views/reportes/comprobante.php'; }
}
