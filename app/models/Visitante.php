<?php
declare(strict_types=1);

/** Visitantes ocasionales: no se crean registros en miembros. */
final class Visitante
{
    public function __construct(private PDO $db) {}

    public function instalado(): bool
    {
        $st = $this->db->query("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME IN ('visitantes', 'asistencias_visitantes')");
        return (int) $st->fetchColumn() === 2;
    }

    public function tieneEdad(): bool
    {
        if (!$this->instalado()) return false;
        $st = $this->db->query("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'visitantes' AND COLUMN_NAME = 'edad'");
        return (int) $st->fetchColumn() > 0;
    }

    /** Visitantes inscritos en el evento, con sus datos y asistencia. */
    public function inscritos(int $idEvento, string $buscar = ''): array
    {
        if (!$this->instalado()) return [];
        $edad = $this->tieneEdad() ? 'v.edad' : 'NULL AS edad';
        $sql = "SELECT v.id_visitante, v.nombres, v.apellidos, {$edad}, v.telefono,
                       av.asistio, av.observacion, av.registrada_en,
                       'Visitante' AS tipo, NULL AS nombre_familia
                FROM asistencias_visitantes av
                JOIN visitantes v ON v.id_visitante = av.id_visitante
                WHERE av.id_evento = ?";
        $params = [$idEvento];
        if ($buscar !== '') {
            $sql .= ' AND (v.nombres LIKE ? OR v.apellidos LIKE ? OR v.telefono LIKE ?)';
            array_push($params, "%$buscar%", "%$buscar%", "%$buscar%");
        }
        $sql .= ' ORDER BY v.nombres, v.apellidos';
        $st = $this->db->prepare($sql);
        $st->execute($params);
        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Permite recuperar una persona sin volver a crearla ni cambiar su condición de visitante. */
    public function disponibles(int $idEvento): array
    {
        if (!$this->instalado()) return [];
        $edad = $this->tieneEdad() ? 'v.edad' : 'NULL AS edad';
        $st = $this->db->prepare("SELECT v.id_visitante, v.nombres, v.apellidos, {$edad}, v.telefono,
                (SELECT COUNT(*) FROM asistencias_visitantes hist WHERE hist.id_visitante = v.id_visitante) AS veces_registrado,
                (SELECT MAX(ev.fecha) FROM asistencias_visitantes hist2
                  JOIN eventos ev ON ev.id_evento = hist2.id_evento
                  WHERE hist2.id_visitante = v.id_visitante) AS ultima_visita
            FROM visitantes v
            WHERE NOT EXISTS (
              SELECT 1 FROM asistencias_visitantes av
              WHERE av.id_evento = ? AND av.id_visitante = v.id_visitante
            ) ORDER BY v.nombres, v.apellidos LIMIT 250");
        $st->execute([$idEvento]);
        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Valida exclusivamente datos suministrados para un nuevo registro. */
    public static function validarFila(array $fila): array
    {
        $nombres = trim((string) ($fila['nombres'] ?? ''));
        $apellidos = trim((string) ($fila['apellidos'] ?? ''));
        $edadEntrada = trim((string) ($fila['edad'] ?? ''));
        $telefono = trim((string) ($fila['telefono'] ?? ''));
        $observacion = trim((string) ($fila['observacion'] ?? ''));

        if ($nombres === '' || $apellidos === '' || strlen($nombres) > 100 || strlen($apellidos) > 100) {
            throw new DomainException('Nombres y apellidos son obligatorios (máximo 100 caracteres cada uno).');
        }
        // Edad al momento de registrarse, no fecha de nacimiento.
        if (!preg_match('/^(0|[1-9][0-9]{0,2})$/', $edadEntrada) || (int) $edadEntrada > 120) {
            throw new DomainException('La edad es obligatoria y debe estar entre 0 y 120 años.');
        }
        if (strlen($telefono) > 20 || ($telefono !== '' && !preg_match('/^[0-9+()\s-]{7,20}$/', $telefono))) {
            throw new DomainException('El teléfono es opcional; si se proporciona, debe ser válido (7 a 20 caracteres).');
        }
        if (strlen($observacion) > 255) {
            throw new DomainException('La observación no puede superar los 255 caracteres.');
        }
        return [
            'nombres' => $nombres,
            'apellidos' => $apellidos,
            'edad' => (int) $edadEntrada,
            'telefono' => $telefono,
            'observacion' => $observacion,
        ];
    }

    /** Alta de varias personas desde filas en blanco, en una sola transacción. */
    public function inscribirVarios(int $idEvento, array $filas): int
    {
        if (!$this->instalado()) {
            throw new DomainException('Primero importa la migración SEMANA9_VISITANTES.sql.');
        }
        if (!$this->tieneEdad()) {
            throw new DomainException('Importa primero database/SEMANA9_ACTUALIZACION_EDAD.sql.');
        }
        if (count($filas) > 30) {
            throw new DomainException('Puedes registrar hasta 30 visitantes por envío.');
        }
        $validas = [];
        $duplicadas = [];
        foreach ($filas as $index => $fila) {
            if (!is_array($fila)) throw new DomainException('Fila de visitante no válida.');
            $contenido = implode('', array_map(static fn($valor) => is_scalar($valor) ? trim((string) $valor) : '', $fila));
            if ($contenido === '') continue;
            try {
                $datos = self::validarFila($fila);
            } catch (DomainException $e) {
                throw new DomainException('Fila ' . ((int) $index + 1) . ': ' . $e->getMessage());
            }
            $clave = strtolower($datos['nombres'] . '|' . $datos['apellidos'] . '|' . $datos['edad'] . '|' . $datos['telefono']);
            if (isset($duplicadas[$clave])) {
                throw new DomainException('La persona de la fila ' . ((int) $index + 1) . ' está repetida en el formulario.');
            }
            $duplicadas[$clave] = true;
            $validas[] = $datos;
        }
        if (!$validas) throw new DomainException('Llena al menos una fila de visitante.');

        $this->db->beginTransaction();
        try {
            $st = $this->db->prepare('SELECT id_evento FROM eventos WHERE id_evento = ? LIMIT 1');
            $st->execute([$idEvento]);
            if (!$st->fetchColumn()) throw new DomainException('El evento no existe.');

            $buscar = $this->db->prepare("SELECT id_visitante FROM visitantes
                WHERE LOWER(TRIM(nombres)) = LOWER(?) AND LOWER(TRIM(apellidos)) = LOWER(?)
                  AND edad = ? AND COALESCE(telefono, '') = ? LIMIT 1");
            $nuevo = $this->db->prepare('INSERT INTO visitantes (nombres, apellidos, edad, telefono) VALUES (?, ?, ?, ?)');
            $presencia = $this->db->prepare('INSERT INTO asistencias_visitantes (id_evento, id_visitante, asistio, observacion, registrada_en) VALUES (?, ?, 1, ?, NOW())');
            $yaInscrito = $this->db->prepare('SELECT id_asistencia_visitante FROM asistencias_visitantes WHERE id_evento = ? AND id_visitante = ?');

            foreach ($validas as $datos) {
                // El teléfono vacío no identifica a una persona; nombre y edad sí sirven de advertencia.
                $buscar->execute([$datos['nombres'], $datos['apellidos'], $datos['edad'], $datos['telefono']]);
                $id = (int) ($buscar->fetchColumn() ?: 0);
                if ($id) {
                    $yaInscrito->execute([$idEvento, $id]);
                    if ($yaInscrito->fetchColumn()) {
                        throw new DomainException($datos['nombres'] . ' ' . $datos['apellidos'] . ' ya está en la lista del evento.');
                    }
                } else {
                    $nuevo->execute([$datos['nombres'], $datos['apellidos'], $datos['edad'], $datos['telefono'] ?: null]);
                    $id = (int) $this->db->lastInsertId();
                }
                $presencia->execute([$idEvento, $id, $datos['observacion'] ?: null]);
            }
            $this->db->commit();
            return count($validas);
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }

    /** Visitante que regresa: conserva identificador e historial. */
    public function inscribir(int $idEvento, array $datos): bool
    {
        $idVisitante = (int) ($datos['id_visitante'] ?? 0);
        if ($idVisitante === 0) {
            $this->inscribirVarios($idEvento, [$datos]);
            return true;
        }
        if (!$this->instalado()) throw new DomainException('Importa SEMANA9_VISITANTES.sql primero.');
        $observacion = trim((string) ($datos['observacion'] ?? ''));
        if (strlen($observacion) > 255) throw new DomainException('La observación supera 255 caracteres.');

        $this->db->beginTransaction();
        try {
            $evento = $this->db->prepare('SELECT id_evento FROM eventos WHERE id_evento = ?');
            $evento->execute([$idEvento]);
            if (!$evento->fetchColumn()) throw new DomainException('Evento no encontrado.');
            $persona = $this->db->prepare('SELECT id_visitante FROM visitantes WHERE id_visitante = ?');
            $persona->execute([$idVisitante]);
            if (!$persona->fetchColumn()) throw new DomainException('El visitante seleccionado no existe.');
            $previo = $this->db->prepare('SELECT id_asistencia_visitante FROM asistencias_visitantes WHERE id_evento = ? AND id_visitante = ?');
            $previo->execute([$idEvento, $idVisitante]);
            if ($previo->fetchColumn()) throw new DomainException('Esta persona ya está registrada en este evento.');
            $insertar = $this->db->prepare('INSERT INTO asistencias_visitantes (id_evento, id_visitante, asistio, observacion, registrada_en) VALUES (?, ?, 1, ?, NOW())');
            $insertar->execute([$idEvento, $idVisitante, $observacion ?: null]);
            $this->db->commit();
            return true;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }
}
