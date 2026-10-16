<?php
declare(strict_types=1);
require_once __DIR__ . '/../support/Seguridad.php';

class Inventario
{
    private PDO $db;
    public function __construct() { $this->db = Seguridad::db(); }

    public function categorias(): array
    {
        return $this->db->query('SELECT * FROM categorias_equipos WHERE estado=1 ORDER BY nombre')
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function todos(string $buscar = ''): array
    {
        $sql = "SELECT e.*, c.nombre AS categoria,
                       COALESCE(p.prestados,0) AS prestados,
                       COALESCE(mt.en_mantenimiento,0) AS en_mantenimiento,
                       CASE WHEN e.estado='Disponible'
                            THEN GREATEST(0,e.cantidad-COALESCE(p.prestados,0)-COALESCE(mt.en_mantenimiento,0))
                            ELSE 0 END AS disponible
                FROM equipos e
                LEFT JOIN categorias_equipos c ON c.id_categoria=e.id_categoria
                LEFT JOIN (SELECT id_equipo,SUM(cantidad) AS prestados FROM asignaciones_equipos
                           WHERE estado='Asignado' GROUP BY id_equipo) p ON p.id_equipo=e.id_equipo
                LEFT JOIN (SELECT id_equipo,SUM(cantidad) AS en_mantenimiento FROM mantenimientos
                           WHERE estado='En proceso' GROUP BY id_equipo) mt ON mt.id_equipo=e.id_equipo
                WHERE (e.nombre LIKE ? OR COALESCE(e.codigo_interno,'') LIKE ?)
                ORDER BY e.id_equipo DESC LIMIT 500";
        $st = $this->db->prepare($sql);
        $busqueda = '%' . $buscar . '%';
        $st->execute([$busqueda, $busqueda]);
        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    public function uno(int $id): ?array
    {
        $st = $this->db->prepare('SELECT * FROM equipos WHERE id_equipo=?');
        $st->execute([$id]);
        return $st->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    /** Se llama únicamente tras bloquear el equipo FOR UPDATE dentro de una transacción. */
    public static function ocupadas(PDO $db, int $id): array
    {
        // Lecturas actuales con bloqueo (no instantáneas REPEATABLE READ):
        // las operaciones de préstamo/mantenimiento comparten el bloqueo del equipo.
        $st = $db->prepare("SELECT cantidad FROM asignaciones_equipos
                            WHERE id_equipo=? AND estado='Asignado' FOR UPDATE");
        $st->execute([$id]);
        $prestadas = array_sum(array_map('intval', $st->fetchAll(PDO::FETCH_COLUMN)));
        $st = $db->prepare("SELECT cantidad FROM mantenimientos
                            WHERE id_equipo=? AND estado='En proceso' FOR UPDATE");
        $st->execute([$id]);
        $mantenimiento = array_sum(array_map('intval', $st->fetchAll(PDO::FETCH_COLUMN)));
        return ['prestadas'=>$prestadas, 'mantenimiento'=>$mantenimiento];
    }

    public function guardar(int $id, array $d): void
    {
        $campos = ['nombre','codigo_interno','id_categoria','descripcion','marca','modelo',
                   'numero_serie','cantidad','ubicacion','estado','fecha_adquisicion','observaciones'];
        $valores = array_map(static fn($clave) => $d[$clave] ?? null, $campos);
        $this->db->beginTransaction();
        try {
            if ($d['id_categoria'] !== null) {
                $st = $this->db->prepare('SELECT COUNT(*) FROM categorias_equipos WHERE id_categoria=? AND estado=1');
                $st->execute([$d['id_categoria']]);
                if (!(int)$st->fetchColumn()) throw new DomainException('La categoría seleccionada no está disponible.');
            }
            if ($id > 0) {
                $lock = $this->db->prepare('SELECT * FROM equipos WHERE id_equipo=? FOR UPDATE');
                $lock->execute([$id]);
                $anterior = $lock->fetch(PDO::FETCH_ASSOC);
                if (!$anterior) throw new DomainException('Artículo no encontrado.');
                $ocupadas = self::ocupadas($this->db, $id);
                if ($d['cantidad'] < $ocupadas['prestadas'] + $ocupadas['mantenimiento']) {
                    throw new DomainException('La cantidad no puede ser menor que las unidades prestadas y en mantenimiento.');
                }
                if ($d['estado']==='Inactivo' && $anterior['estado']!=='Inactivo' &&
                    $ocupadas['prestadas']+$ocupadas['mantenimiento']>0) {
                    throw new DomainException('No se puede desactivar un artículo con préstamos o mantenimientos pendientes.');
                }
                $sets = implode(', ', array_map(static fn($campo) => "$campo=?", $campos));
                $st = $this->db->prepare("UPDATE equipos SET $sets WHERE id_equipo=?");
                $st->execute([...$valores, $id]);
            } else {
                $fields = implode(',', $campos);
                $params = implode(',', array_fill(0, count($campos), '?'));
                $this->db->prepare("INSERT INTO equipos ($fields) VALUES ($params)")->execute($valores);
            }
            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }

    public function desactivar(int $id): void
    {
        $this->db->beginTransaction();
        try {
            $st = $this->db->prepare('SELECT id_equipo FROM equipos WHERE id_equipo=? FOR UPDATE');
            $st->execute([$id]);
            if (!$st->fetchColumn()) throw new DomainException('Artículo no encontrado.');
            $ocupadas = self::ocupadas($this->db, $id);
            if ($ocupadas['prestadas']+$ocupadas['mantenimiento']>0) {
                throw new DomainException('Primero registra las devoluciones y concluye los mantenimientos pendientes.');
            }
            $this->db->prepare("UPDATE equipos SET estado='Inactivo' WHERE id_equipo=?")->execute([$id]);
            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }

    public function categoria(string $nombre): void
    {
        $st = $this->db->prepare('SELECT COUNT(*) FROM categorias_equipos WHERE nombre=?');
        $st->execute([$nombre]);
        if ((int)$st->fetchColumn()) throw new DomainException('Esa categoría ya existe.');
        $this->db->prepare('INSERT INTO categorias_equipos (nombre) VALUES (?)')->execute([$nombre]);
    }
}
