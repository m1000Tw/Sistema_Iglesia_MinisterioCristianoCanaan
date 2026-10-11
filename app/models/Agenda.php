<?php
declare(strict_types=1);
require_once __DIR__ . '/../support/Seguridad.php';
class Agenda {
 public PDO $db;
 private bool $avisosListos = false;
 public function __construct(){$this->db=Seguridad::db();}
 /** Inicialización no destructiva: conserva las notificaciones existentes. */
 private function asegurarNotificaciones():void {
  if($this->avisosListos)return;
  $consulta=$this->db->query("SHOW TABLES LIKE 'notificaciones'");
  if(!$consulta->fetchColumn()){
   $this->db->exec("CREATE TABLE IF NOT EXISTS notificaciones (
    id_notificacion INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    id_evento INT NOT NULL,
    tipo VARCHAR(30) NOT NULL,
    titulo VARCHAR(180) NOT NULL,
    detalle VARCHAR(255) DEFAULT NULL,
    leida TINYINT(1) NOT NULL DEFAULT 0,
    creada_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_destinatario_evento_tipo (id_usuario,id_evento,tipo),
    INDEX idx_usuario_pendiente (id_usuario,leida),
    CONSTRAINT fk_notificacion_usuario FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE,
    CONSTRAINT fk_notificacion_evento FOREIGN KEY (id_evento) REFERENCES eventos(id_evento) ON DELETE CASCADE
   ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
  }
  $this->avisosListos=true;
 }
 public function todos():array{return $this->db->query("SELECT * FROM eventos ORDER BY (fecha<CURRENT_DATE()),fecha,hora_inicio,id_evento")->fetchAll(PDO::FETCH_ASSOC);}
 public function uno(int $id):?array{$st=$this->db->prepare('SELECT * FROM eventos WHERE id_evento=?');$st->execute([$id]);return $st->fetch(PDO::FETCH_ASSOC)?:null;}
 public function guardar(int $id,array $d):void {
  $this->asegurarNotificaciones();
  $campos=['nombre','descripcion','fecha','hora_inicio','hora_fin','lugar','estado'];
  $vals=array_map(fn($k)=>$d[$k]??null,$campos);
  $this->db->beginTransaction();
  try{
   if($id){$st=$this->db->prepare('UPDATE eventos SET nombre=?,descripcion=?,fecha=?,hora_inicio=?,hora_fin=?,lugar=?,estado=? WHERE id_evento=?');$st->execute([...$vals,$id]);}
   else{$st=$this->db->prepare('INSERT INTO eventos (nombre,descripcion,fecha,hora_inicio,hora_fin,lugar,estado) VALUES (?,?,?,?,?,?,?)');$st->execute($vals);$id=(int)$this->db->lastInsertId();}
   $tipo=$d['estado']==='Cancelado'?'cancelado':($id && $d['_edicion']?'actualizado':'nuevo');
   $titulo=$tipo==='cancelado'?'Evento cancelado: ':($tipo==='actualizado'?'Evento actualizado: ':'Nuevo evento: ');
   $st=$this->db->prepare("INSERT INTO notificaciones (id_usuario,id_evento,tipo,titulo,detalle,leida) SELECT id_usuario,?,?,?,CONCAT('Fecha: ',?,' · ',COALESCE(?,'')),0 FROM usuarios WHERE estado=1 ON DUPLICATE KEY UPDATE titulo=VALUES(titulo),detalle=VALUES(detalle),leida=0,creada_en=NOW()");
   $st->execute([$id,$tipo,$titulo.$d['nombre'],$d['fecha'],$d['lugar']]);
   $this->db->commit();
  }catch(Throwable $e){$this->db->rollBack();throw $e;}
 }
 public function recordatorios():void {
  $this->asegurarNotificaciones();
  // Se ejecuta cuando un usuario consulta los avisos; no depende de tareas programadas.
  $st=$this->db->prepare("INSERT INTO notificaciones (id_usuario,id_evento,tipo,titulo,detalle,leida)
   SELECT u.id_usuario,e.id_evento,'recordatorio',CONCAT('Recordatorio: ',e.nombre),CONCAT('Próximo evento: ',e.fecha,' ',COALESCE(e.hora_inicio,'00:00:00')),0
   FROM usuarios u CROSS JOIN eventos e WHERE u.estado=1 AND e.estado='Programado'
   AND TIMESTAMP(e.fecha,COALESCE(e.hora_inicio,'00:00:00')) BETWEEN NOW() AND DATE_ADD(NOW(), INTERVAL 24 HOUR)
   ON DUPLICATE KEY UPDATE id_notificacion=id_notificacion");
  $st->execute();
 }
 public function notificaciones(int $id):array{
  $this->asegurarNotificaciones();
  $st=$this->db->prepare('SELECT n.*,e.fecha FROM notificaciones n JOIN eventos e ON e.id_evento=n.id_evento WHERE n.id_usuario=? ORDER BY n.leida ASC,n.creada_en DESC,n.id_notificacion DESC LIMIT 80');$st->execute([$id]);return $st->fetchAll(PDO::FETCH_ASSOC);
 }
 public function marcar(int $idUsuario,int $idNotificacion):void{$this->asegurarNotificaciones();$this->db->prepare('UPDATE notificaciones SET leida=1 WHERE id_notificacion=? AND id_usuario=?')->execute([$idNotificacion,$idUsuario]);}
}
