<?php
declare(strict_types=1);
require_once __DIR__ . '/../support/Seguridad.php';
class Inventario {
 public PDO $db;
 public function __construct(){ $this->db=Seguridad::db(); }
 public function categorias(): array { return $this->db->query('SELECT * FROM categorias_equipos WHERE estado=1 ORDER BY nombre')->fetchAll(PDO::FETCH_ASSOC); }
 public function todos(string $buscar=''): array {
  $st=$this->db->prepare("SELECT e.*,c.nombre categoria,
  (e.cantidad-COALESCE((SELECT SUM(a.cantidad) FROM asignaciones_equipos a WHERE a.id_equipo=e.id_equipo AND a.estado='Asignado'),0)) disponible
  FROM equipos e LEFT JOIN categorias_equipos c ON c.id_categoria=e.id_categoria
  WHERE (e.nombre LIKE ? OR e.codigo_interno LIKE ?) ORDER BY e.id_equipo DESC");
  $s='%'.$buscar.'%';$st->execute([$s,$s]);return $st->fetchAll(PDO::FETCH_ASSOC);
 }
 public function uno(int $id): ?array { $st=$this->db->prepare('SELECT * FROM equipos WHERE id_equipo=?');$st->execute([$id]);return $st->fetch(PDO::FETCH_ASSOC)?:null; }
 public function guardar(int $id,array $d): void {
  $campos=['nombre','codigo_interno','id_categoria','descripcion','marca','modelo','numero_serie','cantidad','ubicacion','estado','observaciones'];
  $vals=array_map(fn($k)=>$d[$k]??null,$campos);
  if($id){
   $this->db->beginTransaction();
   try {
    $lock=$this->db->prepare('SELECT id_equipo FROM equipos WHERE id_equipo=? FOR UPDATE');$lock->execute([$id]);
    if(!$lock->fetchColumn()) throw new DomainException('Artículo no encontrado.');
    $prestados=$this->db->prepare("SELECT COALESCE(SUM(cantidad),0) FROM asignaciones_equipos WHERE id_equipo=? AND estado='Asignado'");$prestados->execute([$id]);
    if((int)$d['cantidad']<(int)$prestados->fetchColumn())throw new DomainException('La cantidad total no puede ser inferior a las unidades actualmente prestadas.');
    $sets=implode(',',array_map(fn($k)=>"$k=?",$campos));$st=$this->db->prepare("UPDATE equipos SET $sets WHERE id_equipo=?");$vals[]=$id;$st->execute($vals);
    $this->db->commit();
   }catch(Throwable $e){$this->db->rollBack();throw $e;}
  }
  else {$fields=implode(',',$campos);$q=implode(',',array_fill(0,count($campos),'?'));$this->db->prepare("INSERT INTO equipos ($fields) VALUES ($q)")->execute($vals);}
 }
 public function desactivar(int $id): void {$this->db->prepare("UPDATE equipos SET estado='Inactivo' WHERE id_equipo=?")->execute([$id]);}
 public function categoria(string $nombre): void{$this->db->prepare('INSERT INTO categorias_equipos (nombre) VALUES (?)')->execute([$nombre]);}
}
