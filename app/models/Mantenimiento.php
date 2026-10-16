<?php
declare(strict_types=1);
require_once __DIR__ . '/Inventario.php';

class Mantenimiento
{
    private PDO $db;
    public function __construct() { $this->db = Seguridad::db(); }

    public function equipos(): array
    {
        return $this->db->query("SELECT e.id_equipo,e.nombre,e.codigo_interno,e.estado,
                                 GREATEST(0,e.cantidad-COALESCE(p.total,0)-COALESCE(m.total,0)) libre
                                 FROM equipos e
                                 LEFT JOIN (SELECT id_equipo,SUM(cantidad) total FROM asignaciones_equipos
                                            WHERE estado='Asignado' GROUP BY id_equipo) p ON p.id_equipo=e.id_equipo
                                 LEFT JOIN (SELECT id_equipo,SUM(cantidad) total FROM mantenimientos
                                            WHERE estado='En proceso' GROUP BY id_equipo) m ON m.id_equipo=e.id_equipo
                                 WHERE e.estado <> 'Inactivo' ORDER BY e.nombre")
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function todos(string $estado = ''): array
    {
        $filtrar = in_array($estado, ['En proceso','Realizado'], true);
        $sql = "SELECT m.*,e.nombre equipo,e.codigo_interno FROM mantenimientos m
                JOIN equipos e ON e.id_equipo=m.id_equipo ";
        if ($filtrar) $sql .= 'WHERE m.estado=? ';
        $sql .= 'ORDER BY (m.estado=\'En proceso\') DESC,m.fecha_mantenimiento DESC,m.id_mantenimiento DESC LIMIT 300';
        $st = $this->db->prepare($sql);
        $st->execute($filtrar ? [$estado] : []);
        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    public function iniciar(array $datos): int
    {
        $this->db->beginTransaction();
        try {
            $st = $this->db->prepare('SELECT cantidad,estado FROM equipos WHERE id_equipo=? FOR UPDATE');
            $st->execute([$datos['id_equipo']]);
            $equipo = $st->fetch(PDO::FETCH_ASSOC);
            if (!$equipo || $equipo['estado']==='Inactivo')
                throw new DomainException('El equipo no existe o se encuentra inactivo.');
            $ocupadas = Inventario::ocupadas($this->db, $datos['id_equipo']);
            $libres = (int)$equipo['cantidad']-$ocupadas['prestadas']-$ocupadas['mantenimiento'];
            if ($datos['cantidad'] > $libres)
                throw new DomainException('Solo hay '.max(0,$libres).' unidades sin préstamo ni mantenimiento.');
            $st = $this->db->prepare("INSERT INTO mantenimientos
                (id_equipo,cantidad,tipo,descripcion,fecha_mantenimiento,responsable,costo,estado,proximo_mantenimiento)
                VALUES (?,?,?,?,?,?,?,'En proceso',?)");
            $st->execute([$datos['id_equipo'],$datos['cantidad'],$datos['tipo'],$datos['descripcion'],
                          $datos['fecha_mantenimiento'],$datos['responsable'],$datos['costo'],$datos['proximo_mantenimiento']]);
            $id = (int)$this->db->lastInsertId();
            $this->db->commit();
            return $id;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }

    public function finalizar(int $id): bool
    {
        // El mismo bloqueo de equipo usado por préstamos protege las existencias.
        $this->db->beginTransaction();
        try {
            $st = $this->db->prepare('SELECT id_equipo FROM mantenimientos WHERE id_mantenimiento=?');
            $st->execute([$id]);
            $idEquipo = (int)$st->fetchColumn();
            if (!$idEquipo) { $this->db->commit(); return false; }
            $st = $this->db->prepare('SELECT id_equipo FROM equipos WHERE id_equipo=? FOR UPDATE');
            $st->execute([$idEquipo]);
            if (!$st->fetchColumn()) throw new DomainException('El equipo asociado ya no existe.');
            $st = $this->db->prepare("UPDATE mantenimientos SET estado='Realizado', fecha_finalizacion=CURRENT_DATE()
                                      WHERE id_mantenimiento=? AND id_equipo=? AND estado='En proceso'");
            $st->execute([$id,$idEquipo]);
            $actualizado = $st->rowCount()===1;
            $this->db->commit();
            return $actualizado;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }
}
