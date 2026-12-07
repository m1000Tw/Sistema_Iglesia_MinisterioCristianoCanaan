<?php
declare(strict_types=1);
class Crecimiento {
    public function __construct(private PDO $db) {}
    public function grupos(): array { return $this->db->query('SELECT id_grupo,nombre,lider,estado FROM grupos_pequenos ORDER BY estado,nombre')->fetchAll(PDO::FETCH_ASSOC); }
    public function grupo(int $id): ?array { $q=$this->db->prepare('SELECT id_grupo,nombre,lider FROM grupos_pequenos WHERE id_grupo=?'); $q->execute([$id]); return $q->fetch(PDO::FETCH_ASSOC)?:null; }
    public function miembros(int $id): array {
        $q=$this->db->prepare("SELECT m.id_miembro,m.nombres,m.apellidos FROM grupo_miembro gm JOIN miembros m ON m.id_miembro=gm.id_miembro WHERE gm.id_grupo=? AND m.estado='Activo' ORDER BY m.apellidos,m.nombres");
        $q->execute([$id]); return $q->fetchAll(PDO::FETCH_ASSOC);
    }
    public function historial(int $id,string $periodo): array {
        $sql='SELECT r.*,g.nombre FROM reportes_crecimiento r LEFT JOIN grupos_pequenos g ON g.id_grupo=r.id_grupo WHERE 1=1'; $p=[];
        if($id>0){$sql.=' AND r.id_grupo=?';$p[]=$id;} if($periodo!==''){$sql.=' AND r.periodo=?';$p[]=$periodo;}
        $q=$this->db->prepare($sql.' ORDER BY r.periodo DESC,r.id_reporte DESC'); $q->execute($p); return $q->fetchAll(PDO::FETCH_ASSOC);
    }
    public function buscar(int $id,string $periodo): ?array { $q=$this->db->prepare('SELECT * FROM reportes_crecimiento WHERE id_grupo=? AND periodo=?'); $q->execute([$id,$periodo]); return $q->fetch(PDO::FETCH_ASSOC)?:null; }
    public function guardar(int $id,string $periodo,array $d,int $usuario): void {
        $q=$this->db->prepare('INSERT INTO reportes_crecimiento (id_grupo,periodo,datos,actualizado_por) VALUES (?,?,?,?) ON DUPLICATE KEY UPDATE datos=VALUES(datos), actualizado_por=VALUES(actualizado_por), actualizado_en=CURRENT_TIMESTAMP');
        $q->execute([$id,$periodo,json_encode($d,JSON_THROW_ON_ERROR|JSON_UNESCAPED_UNICODE),$usuario]);
    }
}
