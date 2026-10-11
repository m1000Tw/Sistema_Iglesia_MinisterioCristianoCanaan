<?php
declare(strict_types=1);
require_once __DIR__ . '/../../config/database.php';

class Miembro
{
    private PDO $db;

    public function __construct()
    {
        $this->db = (new Database())->conectar();
    }

    public function listar(string $buscar, string $estado): array
    {
        $sql = "SELECT m.*, f.nombre_familia,
                (SELECT GROUP_CONCAT(mini.nombre ORDER BY mini.nombre SEPARATOR ', ')
                 FROM miembro_ministerio mm
                 JOIN ministerios mini ON mini.id_ministerio = mm.id_ministerio
                 WHERE mm.id_miembro = m.id_miembro AND mm.estado = 1) AS ministerios
                FROM miembros m LEFT JOIN familias f ON f.id_familia = m.id_familia";
        $filtros = [];
        $params = [];
        if ($buscar !== '') {
            $filtros[] = '(m.nombres LIKE ? OR m.apellidos LIKE ? OR m.telefono LIKE ? OR m.correo LIKE ? OR f.nombre_familia LIKE ?)';
            $params = array_fill(0, 5, '%' . $buscar . '%');
        }
        if ($estado !== '' && in_array($estado, ['Activo', 'Inactivo'], true)) {
            $filtros[] = 'm.estado = ?';
            $params[] = $estado;
        }
        if ($filtros) $sql .= ' WHERE ' . implode(' AND ', $filtros);
        $sql .= ' ORDER BY m.id_miembro DESC LIMIT 500';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscar(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM miembros WHERE id_miembro = ?');
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function ministeriosAsignados(int $id): array
    {
        $stmt = $this->db->prepare('SELECT id_ministerio FROM miembro_ministerio WHERE id_miembro = ? AND estado = 1');
        $stmt->execute([$id]);
        return array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
    }

    public function guardar(?int $id, array $datos, array $ministerios): int
    {
        $this->db->beginTransaction();
        try {
            $columnas = ['id_familia', 'nombres', 'apellidos', 'fecha_nacimiento', 'sexo',
                         'telefono', 'correo', 'direccion', 'fecha_ingreso', 'estado'];
            $valores = array_map(static fn($campo) => $datos[$campo], $columnas);
            if ($id === null) {
                $stmt = $this->db->prepare('INSERT INTO miembros (' . implode(', ', $columnas) . ') VALUES (' . implode(', ', array_fill(0, count($columnas), '?')) . ')');
                $stmt->execute($valores);
                $id = (int) $this->db->lastInsertId();
            } else {
                $campos = implode(', ', array_map(static fn($campo) => "$campo = ?", $columnas));
                $stmt = $this->db->prepare("UPDATE miembros SET {$campos} WHERE id_miembro = ?");
                $stmt->execute([...$valores, $id]);
            }

            // Conservar el cargo y la fecha de asignación de las asociaciones existentes.
            $actualesStmt = $this->db->prepare('SELECT id_ministerio FROM miembro_ministerio WHERE id_miembro = ?');
            $actualesStmt->execute([$id]);
            $actuales = array_map('intval', $actualesStmt->fetchAll(PDO::FETCH_COLUMN));
            $borrar = $this->db->prepare('DELETE FROM miembro_ministerio WHERE id_miembro = ? AND id_ministerio = ?');
            $crear = $this->db->prepare('INSERT INTO miembro_ministerio (id_miembro, id_ministerio, fecha_asignacion) VALUES (?, ?, CURDATE())');
            $activar = $this->db->prepare('UPDATE miembro_ministerio SET estado = 1 WHERE id_miembro = ? AND id_ministerio = ?');
            foreach (array_diff($actuales, $ministerios) as $quitar) $borrar->execute([$id, $quitar]);
            foreach ($ministerios as $minId) {
                if (in_array($minId, $actuales, true)) $activar->execute([$id, $minId]);
                else $crear->execute([$id, $minId]);
            }
            $this->db->commit();
            return $id;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }

    public function eliminar(int $id): void
    {
        // Una baja con historial se realiza cambiando el estado a Inactivo.
        foreach (['asistencias', 'asignaciones_equipos', 'usuarios'] as $tabla) {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM {$tabla} WHERE id_miembro = ?");
            $stmt->execute([$id]);
            if ((int)$stmt->fetchColumn() > 0) {
                throw new DomainException('No se puede eliminar: el miembro tiene asistencias, préstamos o un usuario asociado. Edita su estado a Inactivo para conservar el historial.');
            }
        }
        $stmt = $this->db->prepare('DELETE FROM miembros WHERE id_miembro = ?');
        $stmt->execute([$id]);
    }
}
