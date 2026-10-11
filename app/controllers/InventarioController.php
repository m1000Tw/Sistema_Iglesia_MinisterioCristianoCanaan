<?php
declare(strict_types=1);
require_once __DIR__ . '/../models/Inventario.php';
class InventarioController {
 private Inventario $m;
 public function __construct(){ $this->m=new Inventario(); }
 public function index(): void { mostrarVista('inventario/listado',['titulo'=>'Inventario','moduloActivo'=>'inventario','filas'=>$this->m->todos(trim((string)($_GET['buscar']??''))),'buscar'=>(string)($_GET['buscar']??'')]); }
 public function nuevo(): void {$this->formulario([]);}
 public function editar(): void {$r=$this->m->uno((int)($_GET['id']??0));if(!$r) { mensaje('error','Artículo no encontrado.');redirigir('inventario'); }$this->formulario($r);}
 private function formulario(array $r):void{mostrarVista('inventario/formulario',['titulo'=> $r?'Editar artículo':'Nuevo artículo','moduloActivo'=>'inventario','r'=>$r,'categorias'=>$this->m->categorias()]);}
 public function guardar():void{
  Seguridad::gestionar();validarCsrf();$id=idFormulario();
  $d=[];foreach(['nombre','codigo_interno','descripcion','marca','modelo','numero_serie','ubicacion','observaciones'] as $x) $d[$x]=trim((string)($_POST[$x]??''))?:null;
  $d['id_categoria']=filter_var($_POST['id_categoria']??null,FILTER_VALIDATE_INT)?:null;
  $d['cantidad']=filter_var($_POST['cantidad']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1,'max_range'=>1000000]]);
  $d['estado']=(string)($_POST['estado']??'Disponible');
  if(!$d['nombre'] || strlen($d['nombre'])>150 || !$d['cantidad'] || !in_array($d['estado'],['Disponible','Mantenimiento','Inactivo'],true)) {mensaje('error','Complete nombre, cantidad válida y estado.');redirigir('inventario');}
  foreach(['codigo_interno'=>50,'descripcion'=>255,'marca'=>100,'modelo'=>100,'numero_serie'=>100,'ubicacion'=>150,'observaciones'=>4000] as $f=>$n)if($d[$f]!==null&&strlen($d[$f])>$n){mensaje('error','Campo demasiado largo: '.$f);redirigir('inventario');}
  if($id&&!$this->m->uno($id)) {mensaje('error','No existe el artículo.');redirigir('inventario');}
  try{$this->m->guardar($id,$d);mensaje('ok','Artículo guardado.');}catch(DomainException $e){mensaje('error',$e->getMessage());}catch(PDOException $e){error_log($e->getMessage());mensaje('error','No se pudo guardar; verifica el código único y la cantidad disponible.');}redirigir('inventario');
 }
 public function eliminar():void{Seguridad::gestionar();validarCsrf();$this->m->desactivar(idFormulario());mensaje('ok','Artículo desactivado. Su historial de préstamos permanece.');redirigir('inventario');}
 public function categoria():void{Seguridad::gestionar();validarCsrf();$n=trim((string)($_POST['nombre']??''));if($n!==''&&strlen($n)<=100)$this->m->categoria($n);redirigir('inventario','nuevo');}
}
