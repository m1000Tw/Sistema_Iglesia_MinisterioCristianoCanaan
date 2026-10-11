<?php
declare(strict_types=1);
require_once __DIR__ . '/../../config/database.php';

class Catalogo
{
    private PDO $db;
    private string $tipo;
    private string $tabla;
    private string $pk;
    private string $nombre;
    private array $campos;

    public function __construct(string $tipo)
    {
        if (!in_array($tipo, ['familias', 'ministerios'], true)) {
            throw new InvalidArgumentException('Tipo de catálogo inválido.');
        }
        $this->tipo = $tipo;
        $this->tabla = $tipo;
        $this->pk = $tipo === 'familias' ? 'id_familia' : 'id_ministerio';
        $this->nombre = $tipo === 'familias' ? 'nombre_familia' : 'nombre';
        $this->campos = $tipo === 'familias' ? ['nombre_familia', 'direccion', 'telefono', 'estado'] : ['nombre', 'descripcion', 'responsable', 'estado'];
        $this->db = (new Database())->conectar();
    }

    public function todos(string $buscar = ''): array
    {
        $sql = "SELECT * FROM {$this->tabla}";
        $params = [];
        if ($buscar !== '') {
            $sql .= " WHERE {$this->nombre} LIKE ?";
            $params[] = '%' . $buscar . '%';
        }
        $sql .= " ORDER BY {$this->nombre} ASC LIMIT 500";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscar(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->tabla} WHERE {$this->pk} = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function guardar(?int $id, array $datos): void
    {
        $valores = array_map(static fn(string $campo) => $datos[$campo], $this->campos);
        if ($id === null) {
            $columnas = implode(', ', $this->campos);
            $placeholders = implode(', ', array_fill(0, count($this->campos), '?'));
            $stmt = $this->db->prepare("INSERT INTO {$this->tabla} ({$columnas}) VALUES ({$placeholders})");
            $stmt->execute($valores);
        } else {
            $asignaciones = implode(', ', array_map(static fn(string $campo) => "$campo = ?", $this->campos));
            $stmt = $this->db->prepare("UPDATE {$this->tabla} SET {$asignaciones} WHERE {$this->pk} = ?");
            $stmt->execute([...$valores, $id]);
        }
    }

    public function eliminar(int $id): void
    {
        if ($this->tipo === 'familias') {
            $stmt = $this->db->prepare('SELECT COUNT(*) FROM miembros WHERE id_familia = ?');
            $stmt->execute([$id]);
            if ((int)$stmt->fetchColumn() > 0) {
                throw new DomainException('No se puede eliminar una familia con miembros asignados. Reasígnalos primero o cambia su estado a Inactiva.');
            }
        } else {
            foreach (['miembro_ministerio', 'asignaciones_equipos'] as $tabla) {
                $stmt = $this->db->prepare("SELECT COUNT(*) FROM {$tabla} WHERE id_ministerio = ?");
                $stmt->execute([$id]);
                if ((int)$stmt->fetchColumn() > 0) {
                    throw new DomainException('El ministerio tiene miembros o préstamos relacionados. Cambia su estado a Inactivo en lugar de eliminarlo.');
                }
            }
        }
        $stmt = $this->db->prepare("DELETE FROM {$this->tabla} WHERE {$this->pk} = ?");
        $stmt->execute([$id]);
    }
}
