<?php
declare(strict_types=1);
require_once __DIR__ . '/../support/Seguridad.php';
class ReporteController {
 public function index():void {
  $db=Seguridad::db();$desde=(string)($_GET['desde']??date('Y-m-01'));$hasta=(string)($_GET['hasta']??date('Y-m-d'));
  if(!fechaValida($desde)||!fechaValida($hasta)||$desde===''||$hasta===''||$desde>$hasta){$desde=date('Y-m-01');$hasta=date('Y-m-d');}
  $st=$db->prepare("SELECT a.id_asignacion,a.fecha_asignacion,a.fecha_devolucion,a.cantidad,a.estado,e.nombre equipo,CONCAT_WS(' ',m.nombres,m.apellidos) miembro FROM asignaciones_equipos a JOIN equipos e ON e.id_equipo=a.id_equipo LEFT JOIN miembros m ON m.id_miembro=a.id_miembro WHERE a.fecha_asignacion BETWEEN ? AND ? ORDER BY a.fecha_asignacion DESC,a.id_asignacion DESC");$st->execute([$desde,$hasta]);$filas=$st->fetchAll(PDO::FETCH_ASSOC);
  mostrarVista('reportes/listado',['titulo'=>'Reportes de salidas','moduloActivo'=>'reportes','filas'=>$filas,'desde'=>$desde,'hasta'=>$hasta]);
 }
}
