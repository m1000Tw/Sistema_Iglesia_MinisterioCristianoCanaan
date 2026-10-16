<?php
declare(strict_types=1);
require_once __DIR__ . '/../support/Seguridad.php';
require_once __DIR__ . '/Inventario.php';

class Prestamo
{
    private PDO $db;
    public function __construct() { $this->db = Seguridad::db(); }
    public function miembros(): array
    {
        return $this->db->query("SELECT id_miembro,CONCAT(nombres,' ',apellidos) nombre FROM miembros
                                 WHERE estado='Activo' ORDER BY nombres,apellidos")->fetchAll(PDO::FETCH_ASSOC);
    }
    public function ministerios(): array
    {
        return $this->db->query('SELECT id_ministerio,nombre FROM ministerios WHERE estado=1 ORDER BY nombre')
            ->fetchAll(PDO::FETCH_ASSOC);
    }
    public function equipos(): array
    {
        return $this->db->query("SELECT e.id_equipo,e.nombre,e.codigo_interno,
                                GREATEST(0,e.cantidad-COALESCE(p.total,0)-COALESCE(m.total,0)) disponible
                                FROM equipos e
                                LEFT JOIN (SELECT id_equipo,SUM(cantidad) total FROM asignaciones_equipos
                                           WHERE estado='Asignado' GROUP BY id_equipo) p ON p.id_equipo=e.id_equipo
                                LEFT JOIN (SELECT id_equipo,SUM(cantidad) total FROM mantenimientos
                                           WHERE estado='En proceso' GROUP BY id_equipo) m ON m.id_equipo=e.id_equipo
                                WHERE e.estado='Disponible' ORDER BY e.nombre")
            ->fetchAll(PDO::FETCH_ASSOC);
    }
    public function todos(string $estado = ''): array
    {
        $sql = "SELECT a.*,e.nombre equipo,e.codigo_interno,CONCAT_WS(' ',m.nombres,m.apellidos) miembro,mi.nombre ministerio
                FROM asignaciones_equipos a JOIN equipos e ON e.id_equipo=a.id_equipo
                LEFT JOIN miembros m ON m.id_miembro=a.id_miembro
                LEFT JOIN ministerios mi ON mi.id_ministerio=a.id_ministerio ";
        $filtro = in_array($estado, ['Asignado','Devuelto'], true);
        if ($filtro) $sql .= 'WHERE a.estado=? ';
        $sql .= 'ORDER BY a.id_asignacion DESC LIMIT 250';
        $st = $this->db->prepare($sql);
        $st->execute($filtro ? [$estado] : []);
        return $st->fetchAll(PDO::FETCH_ASSOC);
    }
    public function uno(int $id): ?array
    {
        $st = $this->db->prepare("SELECT a.*,e.nombre equipo,e.codigo_interno,e.marca,e.modelo,e.numero_serie,
                                  CONCAT_WS(' ',m.nombres,m.apellidos) miembro,m.telefono telefono_miembro,mi.nombre ministerio
                                  FROM asignaciones_equipos a JOIN equipos e ON e.id_equipo=a.id_equipo
                                  LEFT JOIN miembros m ON m.id_miembro=a.id_miembro
                                  LEFT JOIN ministerios mi ON mi.id_ministerio=a.id_ministerio WHERE a.id_asignacion=?");
        $st->execute([$id]);
        return $st->fetch(PDO::FETCH_ASSOC) ?: null;
    }
    public function crear(array $d): int
    {
        $this->db->beginTransaction();
        try {
            $st = $this->db->prepare('SELECT cantidad,estado FROM equipos WHERE id_equipo=? FOR UPDATE');
            $st->execute([$d['id_equipo']]);
            $equipo = $st->fetch(PDO::FETCH_ASSOC);
            if (!$equipo || $equipo['estado']!=='Disponible')
                throw new DomainException('Artículo no disponible para préstamo.');
            $st = $this->db->prepare("SELECT COUNT(*) FROM miembros WHERE id_miembro=? AND estado='Activo'");
            $st->execute([$d['id_miembro']]);
            if (!(int)$st->fetchColumn()) throw new DomainException('El responsable no existe o está inactivo.');
            if ($d['id_ministerio'] !== null) {
                $st = $this->db->prepare('SELECT COUNT(*) FROM ministerios WHERE id_ministerio=? AND estado=1');
                $st->execute([$d['id_ministerio']]);
                if (!(int)$st->fetchColumn()) throw new DomainException('Ministerio inválido o inactivo.');
            }
            $ocupadas = Inventario::ocupadas($this->db, $d['id_equipo']);
            $disponibles = (int)$equipo['cantidad']-$ocupadas['prestadas']-$ocupadas['mantenimiento'];
            if ($d['cantidad']>$disponibles)
                throw new DomainException('Cantidad insuficiente: hay '.max(0,$disponibles).' unidades disponibles.');
            $st = $this->db->prepare("INSERT INTO asignaciones_equipos
                 (id_equipo,id_miembro,id_ministerio,cantidad,fecha_asignacion,fecha_prevista,estado,observaciones,responsable_entrega)
                 VALUES (?,?,?,?,?,?,'Asignado',?,?)");
            $st->execute([$d['id_equipo'],$d['id_miembro'],$d['id_ministerio'],$d['cantidad'],
                          $d['fecha_asignacion'],$d['fecha_prevista'],$d['observaciones'],$d['responsable_entrega']]);
            $id = (int)$this->db->lastInsertId();
            $this->db->commit();
            return $id;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }
    public function devolver(int $id): bool
    {
        $st = $this->db->prepare("UPDATE asignaciones_equipos SET estado='Devuelto',
                                  fecha_devolucion=CURRENT_DATE(),fecha_retorno=CURRENT_DATE()
                                  WHERE id_asignacion=? AND estado='Asignado'");
        $st->execute([$id]);
        return $st->rowCount() === 1;
    }
}
