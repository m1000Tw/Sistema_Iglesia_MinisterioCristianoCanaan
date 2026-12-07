<?php

declare(strict_types=1);
require_once __DIR__ . '/../support/Seguridad.php';
require_once __DIR__ . '/Visitante.php';

class Agenda {
    public PDO $db;
    private bool $avisosListos = false;
    private bool $semana7Lista = false;
    private ?bool $visitantesListos = null;

    public function __construct()
    {
        $this->db = Seguridad::db();
        $this->asegurarSemana7();
    }

    /** Inicialización no destructiva: conserva las notificaciones existentes. */
    private function asegurarNotificaciones(): void
    {
        if ($this->avisosListos) return;
        $consulta = $this->db->query("SHOW TABLES LIKE 'notificaciones'");
        if (!$consulta->fetchColumn()) {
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
        $this->avisosListos = true;
    }

    private function asegurarSemana7(): void
    {
        if ($this->semana7Lista) return;

        $this->db->exec("CREATE TABLE IF NOT EXISTS grupos_pequenos (
            id_grupo INT AUTO_INCREMENT PRIMARY KEY,
            nombre VARCHAR(120) NOT NULL,
            descripcion VARCHAR(255) DEFAULT NULL,
            lider VARCHAR(120) DEFAULT NULL,
            dia_reunion VARCHAR(30) DEFAULT NULL,
            hora_reunion TIME DEFAULT NULL,
            lugar VARCHAR(150) DEFAULT NULL,
            estado ENUM('Activo','Inactivo') NOT NULL DEFAULT 'Activo',
            creado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        $this->db->exec("CREATE TABLE IF NOT EXISTS grupo_miembro (
            id_grupo INT NOT NULL,
            id_miembro INT NOT NULL,
            fecha_asignacion DATE NOT NULL,
            PRIMARY KEY (id_grupo, id_miembro),
            CONSTRAINT fk_gm_grupo FOREIGN KEY (id_grupo) REFERENCES grupos_pequenos(id_grupo) ON DELETE CASCADE,
            CONSTRAINT fk_gm_miembro FOREIGN KEY (id_miembro) REFERENCES miembros(id_miembro) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        if (!$this->columnaExiste('eventos', 'tipo_evento')) {
            $this->db->exec("ALTER TABLE eventos ADD COLUMN tipo_evento VARCHAR(30) NOT NULL DEFAULT 'General' AFTER nombre");
        }
        if (!$this->columnaExiste('eventos', 'id_grupo')) {
            $this->db->exec("ALTER TABLE eventos ADD COLUMN id_grupo INT NULL AFTER lugar");
        }
        // Semana 7: datos propios del evento, sin duplicarlos en grupos pequenos.
        if (!$this->columnaExiste('eventos', 'coordinador')) {
            $this->db->exec("ALTER TABLE eventos ADD COLUMN coordinador VARCHAR(150) NULL AFTER tipo_evento");
        }
        if (!$this->columnaExiste('eventos', 'imagen_evento')) {
            $this->db->exec("ALTER TABLE eventos ADD COLUMN imagen_evento VARCHAR(255) NULL AFTER descripcion");
        }

        if (!$this->tablaExiste('asistencias')) {
            $this->db->exec("CREATE TABLE asistencias (
                id_asistencia INT AUTO_INCREMENT PRIMARY KEY,
                id_miembro INT NOT NULL,
                id_evento INT NOT NULL,
                asistio TINYINT(1) NULL DEFAULT NULL,
                observacion VARCHAR(255) DEFAULT NULL,
                registrada_en DATETIME NULL DEFAULT NULL,
                UNIQUE KEY uq_asistencia_evento_miembro (id_evento, id_miembro),
                INDEX idx_asistencia_evento (id_evento),
                INDEX idx_asistencia_miembro (id_miembro),
                CONSTRAINT fk_asistencia_miembro FOREIGN KEY (id_miembro) REFERENCES miembros(id_miembro) ON DELETE CASCADE,
                CONSTRAINT fk_asistencia_evento FOREIGN KEY (id_evento) REFERENCES eventos(id_evento) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        } else {
            if (!$this->columnaExiste('asistencias', 'id_evento')) {
                $this->db->exec("ALTER TABLE asistencias ADD COLUMN id_evento INT NULL AFTER id_miembro");
            }
            if (!$this->columnaExiste('asistencias', 'asistio')) {
                $this->db->exec("ALTER TABLE asistencias ADD COLUMN asistio TINYINT(1) NULL DEFAULT NULL AFTER id_evento");
            }
            if (!$this->columnaExiste('asistencias', 'observacion')) {
                $this->db->exec("ALTER TABLE asistencias ADD COLUMN observacion VARCHAR(255) NULL AFTER asistio");
            }
            if (!$this->columnaExiste('asistencias', 'registrada_en')) {
                $this->db->exec("ALTER TABLE asistencias ADD COLUMN registrada_en DATETIME NULL DEFAULT NULL AFTER observacion");
            }
        }

        $this->semana7Lista = true;
    }

    private function tablaExiste(string $tabla): bool
    {
        $stmt = $this->db->prepare('SHOW TABLES LIKE ?');
        $stmt->execute([$tabla]);
        return (bool) $stmt->fetchColumn();
    }

    private function columnaExiste(string $tabla, string $columna): bool
    {
        $stmt = $this->db->prepare("SHOW COLUMNS FROM {$tabla} LIKE ?");
        $stmt->execute([$columna]);
        return (bool) $stmt->fetchColumn();
    }

    /** Identifica si ya se ha importado la migración de visitantes. */
    public function visitantesHabilitados(): bool
    {
        return $this->visitantesListos ??= (new Visitante($this->db))->instalado();
    }

    public function todos(string $buscar = '', string $estado = '', string $mes = ''): array
    {
        $sumarVisitas = $this->visitantesHabilitados();
        $extras = $sumarVisitas
            ? '(SELECT COUNT(*) FROM asistencias_visitantes av WHERE av.id_evento = e.id_evento AND av.asistio = 1)'
            : '0';
        $extraRegistros = $sumarVisitas
            ? '(SELECT COUNT(*) FROM asistencias_visitantes av WHERE av.id_evento = e.id_evento)'
            : '0';
        $sql = "SELECT e.*, g.nombre AS grupo_nombre,
                   COALESCE(NULLIF(e.coordinador, ''), g.lider) AS coordinador_visible,
                   ((SELECT COUNT(*) FROM asistencias a WHERE a.id_evento = e.id_evento AND a.asistio = 1) + {$extras}) AS presentes,
                   ((SELECT COUNT(*) FROM asistencias a WHERE a.id_evento = e.id_evento) + {$extraRegistros}) AS registrados
                FROM eventos e
                LEFT JOIN grupos_pequenos g ON g.id_grupo = e.id_grupo";
        $filtros = [];
        $params = [];
        if ($buscar !== '') {
            $filtros[] = '(e.nombre LIKE ? OR e.descripcion LIKE ? OR e.lugar LIKE ? OR e.coordinador LIKE ? OR g.nombre LIKE ?)';
            $params = array_merge($params, array_fill(0, 5, '%' . $buscar . '%'));
        }
        if ($estado !== '' && in_array($estado, ['Programado', 'Realizado', 'Cancelado'], true)) {
            $filtros[] = 'e.estado = ?';
            $params[] = $estado;
        }
        if ($mes !== '' && preg_match('/^\d{4}-\d{2}$/', $mes)) {
            $filtros[] = "DATE_FORMAT(e.fecha, '%Y-%m') = ?";
            $params[] = $mes;
        }
        if ($filtros) $sql .= ' WHERE ' . implode(' AND ', $filtros);
        $sql .= ' ORDER BY e.fecha DESC, e.hora_inicio DESC, e.id_evento DESC LIMIT 250';
        $st = $this->db->prepare($sql);
        $st->execute($params);
        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    public function resumenPanel(): array
    {
        $programados = (int) $this->db->query("SELECT COUNT(*) FROM eventos WHERE estado='Programado'")->fetchColumn();
        $realizados = (int) $this->db->query("SELECT COUNT(*) FROM eventos WHERE estado='Realizado'")->fetchColumn();
        $asistenciasMes = (int) $this->db->query("SELECT COUNT(*) FROM asistencias WHERE asistio=1 AND MONTH(registrada_en)=MONTH(CURRENT_DATE()) AND YEAR(registrada_en)=YEAR(CURRENT_DATE())")->fetchColumn();
        if ($this->visitantesHabilitados()) {
            $asistenciasMes += (int) $this->db->query("SELECT COUNT(*) FROM asistencias_visitantes WHERE asistio=1 AND MONTH(registrada_en)=MONTH(CURRENT_DATE()) AND YEAR(registrada_en)=YEAR(CURRENT_DATE())")->fetchColumn();
        }
        $proximo = $this->db->query("SELECT nombre, fecha, hora_inicio FROM eventos WHERE estado='Programado' AND fecha >= CURRENT_DATE() ORDER BY fecha, hora_inicio LIMIT 1")->fetch(PDO::FETCH_ASSOC) ?: null;
        return [
            'programados' => $programados,
            'realizados' => $realizados,
            'asistencias_mes' => $asistenciasMes,
            'proximo' => $proximo,
        ];
    }

    public function uno(int $id): ?array
    {
        $st = $this->db->prepare("SELECT e.*, g.nombre AS grupo_nombre, COALESCE(NULLIF(e.coordinador, ''), g.lider) AS coordinador_visible FROM eventos e LEFT JOIN grupos_pequenos g ON g.id_grupo = e.id_grupo WHERE e.id_evento = ?");
        $st->execute([$id]);
        return $st->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function guardar(int $id, array $d): void
    {
        $this->asegurarNotificaciones();
        $campos = ['nombre', 'tipo_evento', 'coordinador', 'descripcion', 'imagen_evento',
                   'fecha', 'hora_inicio', 'hora_fin', 'lugar', 'estado'];
        $vals = array_map(fn($k) => $d[$k] ?? null, $campos);
        $this->db->beginTransaction();
        try {
            if ($id) {
                // No modificar id_grupo de eventos anteriores: preservar su historial.
                $st = $this->db->prepare('UPDATE eventos SET nombre=?, tipo_evento=?, coordinador=?, descripcion=?, imagen_evento=?, fecha=?, hora_inicio=?, hora_fin=?, lugar=?, estado=? WHERE id_evento=?');
                $st->execute([...$vals, $id]);
            } else {
                $st = $this->db->prepare('INSERT INTO eventos (nombre, tipo_evento, coordinador, descripcion, imagen_evento, fecha, hora_inicio, hora_fin, lugar, estado) VALUES (?,?,?,?,?,?,?,?,?,?)');
                $st->execute($vals);
                $id = (int) $this->db->lastInsertId();
            }
            $tipo = $d['estado'] === 'Cancelado' ? 'cancelado' : ($d['_edicion'] ? 'actualizado' : 'nuevo');
            $titulo = $tipo === 'cancelado' ? 'Evento cancelado: ' : ($tipo === 'actualizado' ? 'Evento actualizado: ' : 'Nuevo evento: ');
            $detalle = 'Fecha: ' . ($d['fecha'] ?? '') . ' · ' . ($d['lugar'] ?: 'Por confirmar');
            $st = $this->db->prepare("INSERT INTO notificaciones (id_usuario,id_evento,tipo,titulo,detalle,leida)
                SELECT id_usuario,?,?,?,?,0 FROM usuarios WHERE estado=1
                ON DUPLICATE KEY UPDATE titulo=VALUES(titulo),detalle=VALUES(detalle),leida=0,creada_en=NOW()");
            $st->execute([$id, $tipo, $titulo . $d['nombre'], $detalle]);
            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }

    public function grupos(string $buscar = ''): array
    {
        $sql = "SELECT g.*,
                   (SELECT COUNT(*) FROM grupo_miembro gm WHERE gm.id_grupo = g.id_grupo) AS miembros
                FROM grupos_pequenos g";
        $params = [];
        if ($buscar !== '') {
            $sql .= ' WHERE g.nombre LIKE ? OR g.lider LIKE ? OR g.lugar LIKE ?';
            $params = array_fill(0, 3, '%' . $buscar . '%');
        }
        $sql .= ' ORDER BY g.estado ASC, g.nombre ASC LIMIT 250';
        $st = $this->db->prepare($sql);
        $st->execute($params);
        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    public function grupo(int $id): ?array
    {
        $st = $this->db->prepare('SELECT * FROM grupos_pequenos WHERE id_grupo = ?');
        $st->execute([$id]);
        return $st->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function miembrosActivos(): array
    {
        $sql = "SELECT m.id_miembro, m.nombres, m.apellidos, m.estado, f.nombre_familia
                FROM miembros m
                LEFT JOIN familias f ON f.id_familia = m.id_familia
                WHERE m.estado = 'Activo'
                ORDER BY m.nombres, m.apellidos";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function miembrosGrupoIds(int $idGrupo): array
    {
        $st = $this->db->prepare('SELECT id_miembro FROM grupo_miembro WHERE id_grupo = ?');
        $st->execute([$idGrupo]);
        return array_map('intval', $st->fetchAll(PDO::FETCH_COLUMN));
    }

    public function guardarGrupo(int $id, array $d, array $miembros): void
    {
        $this->db->beginTransaction();
        try {
            $campos = ['nombre', 'descripcion', 'lider', 'dia_reunion', 'hora_reunion', 'lugar', 'estado'];
            $vals = array_map(fn($k) => $d[$k] ?? null, $campos);
            if ($id) {
                $st = $this->db->prepare('UPDATE grupos_pequenos SET nombre=?, descripcion=?, lider=?, dia_reunion=?, hora_reunion=?, lugar=?, estado=? WHERE id_grupo=?');
                $st->execute([...$vals, $id]);
            } else {
                $st = $this->db->prepare('INSERT INTO grupos_pequenos (nombre, descripcion, lider, dia_reunion, hora_reunion, lugar, estado) VALUES (?,?,?,?,?,?,?)');
                $st->execute($vals);
                $id = (int) $this->db->lastInsertId();
            }

            $st = $this->db->prepare('DELETE FROM grupo_miembro WHERE id_grupo = ?');
            $st->execute([$id]);
            if ($miembros) {
                $ins = $this->db->prepare('INSERT INTO grupo_miembro (id_grupo, id_miembro, fecha_asignacion) VALUES (?, ?, CURDATE())');
                foreach ($miembros as $idMiembro) {
                    $ins->execute([$id, $idMiembro]);
                }
            }
            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }

    public function participantesEvento(int $idEvento, string $buscar = ''): array
    {
        $evento = $this->uno($idEvento);
        if (!$evento) return [];

        $sql = "SELECT m.id_miembro, m.nombres, m.apellidos, f.nombre_familia,
                       TIMESTAMPDIFF(YEAR, m.fecha_nacimiento, CURDATE()) AS edad,
                       a.asistio, a.observacion, a.registrada_en
                FROM miembros m
                LEFT JOIN familias f ON f.id_familia = m.id_familia
                LEFT JOIN asistencias a ON a.id_miembro = m.id_miembro AND a.id_evento = ?";
        $params = [$idEvento];
        $filtros = ["m.estado = 'Activo'"];

        if ($buscar !== '') {
            $filtros[] = '(m.nombres LIKE ? OR m.apellidos LIKE ? OR f.nombre_familia LIKE ?)';
            $params[] = '%' . $buscar . '%';
            $params[] = '%' . $buscar . '%';
            $params[] = '%' . $buscar . '%';
        }

        if ($filtros) $sql .= ' WHERE ' . implode(' AND ', $filtros);
        $sql .= ' ORDER BY m.nombres, m.apellidos';
        $st = $this->db->prepare($sql);
        $st->execute($params);
        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    public function resumenAsistencia(int $idEvento): array
    {
        $st = $this->db->prepare("SELECT
            COUNT(*) AS registrados,
            SUM(CASE WHEN asistio = 1 THEN 1 ELSE 0 END) AS presentes,
            SUM(CASE WHEN asistio = 0 THEN 1 ELSE 0 END) AS ausentes
            FROM asistencias WHERE id_evento = ?");
        $st->execute([$idEvento]);
        $fila = $st->fetch(PDO::FETCH_ASSOC) ?: [];
        $miembros = (int) ($fila['registrados'] ?? 0);
        $miembrosPresentes = (int) ($fila['presentes'] ?? 0);
        $miembrosAusentes = (int) ($fila['ausentes'] ?? 0);
        $visitantes = 0;
        $visitantesPresentes = 0;
        $visitantesAusentes = 0;
        if ($this->visitantesHabilitados()) {
            $st = $this->db->prepare("SELECT COUNT(*) AS registrados,
               SUM(CASE WHEN asistio=1 THEN 1 ELSE 0 END) AS presentes,
               SUM(CASE WHEN asistio=0 THEN 1 ELSE 0 END) AS ausentes
               FROM asistencias_visitantes WHERE id_evento = ?");
            $st->execute([$idEvento]);
            $v = $st->fetch(PDO::FETCH_ASSOC) ?: [];
            $visitantes = (int) ($v['registrados'] ?? 0);
            $visitantesPresentes = (int) ($v['presentes'] ?? 0);
            $visitantesAusentes = (int) ($v['ausentes'] ?? 0);
        }
        return [
            'registrados' => $miembros + $visitantes,
            'presentes' => $miembrosPresentes + $visitantesPresentes,
            'ausentes' => $miembrosAusentes + $visitantesAusentes,
            'miembros' => $miembros,
            'visitantes' => $visitantes,
            'miembros_presentes' => $miembrosPresentes,
            'visitantes_presentes' => $visitantesPresentes,
        ];
    }

    public function guardarAsistencia(int $idEvento, array $miembros, array $presentes, array $observaciones,
                                      array $visitantes = [], array $presentesVisitantes = [], array $observacionesVisitantes = []): void
    {
        $this->db->beginTransaction();
        try {
            $buscar = $this->db->prepare('SELECT id_asistencia FROM asistencias WHERE id_evento = ? AND id_miembro = ? LIMIT 1');
            $insertar = $this->db->prepare('INSERT INTO asistencias (id_miembro, id_evento, asistio, observacion, registrada_en) VALUES (?, ?, ?, ?, NOW())');
            $actualizar = $this->db->prepare('UPDATE asistencias SET asistio = ?, observacion = ?, registrada_en = NOW() WHERE id_asistencia = ?');

            foreach ($miembros as $idMiembro) {
                $asistio = isset($presentes[$idMiembro]) ? 1 : 0;
                $observacion = trim((string) ($observaciones[$idMiembro] ?? '')) ?: null;
                if ($observacion !== null && strlen($observacion) > 255) throw new DomainException('Observación demasiado extensa.');
                $buscar->execute([$idEvento, $idMiembro]);
                $idAsistencia = (int) ($buscar->fetchColumn() ?: 0);
                if ($idAsistencia > 0) {
                    $actualizar->execute([$asistio, $observacion, $idAsistencia]);
                } else {
                    $insertar->execute([$idMiembro, $idEvento, $asistio, $observacion]);
                }
            }
            if ($visitantes) {
                if (!$this->visitantesHabilitados()) throw new DomainException('La migración de visitantes está pendiente.');
                $actualizarVisitante = $this->db->prepare('UPDATE asistencias_visitantes
                    SET asistio = ?, observacion = ?, registrada_en = NOW()
                    WHERE id_evento = ? AND id_visitante = ?');
                foreach ($visitantes as $idVisitante) {
                    if ($idVisitante <= 0) continue;
                    $observacion = trim((string) ($observacionesVisitantes[$idVisitante] ?? '')) ?: null;
                    if ($observacion !== null && strlen($observacion) > 255) throw new DomainException('Observación de visitante demasiado extensa.');
                    $actualizarVisitante->execute([isset($presentesVisitantes[$idVisitante]) ? 1 : 0,
                        $observacion, $idEvento, $idVisitante]);
                }
            }
            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }

    public function listaEvento(int $idEvento): array
    {
        $participantes = $this->participantesEvento($idEvento);
        foreach ($participantes as &$p) {
            $p['tipo'] = 'Miembro';
        }
        unset($p);
        $visitantes = (new Visitante($this->db))->inscritos($idEvento);
        $participantes = array_merge($participantes, $visitantes);
        usort($participantes, static fn($a, $b) => strcasecmp(
            trim($a['nombres'] . ' ' . $a['apellidos']), trim($b['nombres'] . ' ' . $b['apellidos'])));
        return [
            'evento' => $this->uno($idEvento),
            'participantes' => $participantes,
            'resumen' => $this->resumenAsistencia($idEvento),
        ];
    }

    public function recordatorios(): void
    {
        $this->asegurarNotificaciones();
        $st = $this->db->prepare("INSERT INTO notificaciones (id_usuario,id_evento,tipo,titulo,detalle,leida)
            SELECT u.id_usuario,e.id_evento,'recordatorio',CONCAT('Recordatorio: ',e.nombre),CONCAT('Próximo evento: ',e.fecha,' ',COALESCE(e.hora_inicio,'00:00:00')),0
            FROM usuarios u CROSS JOIN eventos e WHERE u.estado=1 AND e.estado='Programado'
            AND TIMESTAMP(e.fecha,COALESCE(e.hora_inicio,'00:00:00')) BETWEEN NOW() AND DATE_ADD(NOW(), INTERVAL 24 HOUR)
            ON DUPLICATE KEY UPDATE id_notificacion=id_notificacion");
        $st->execute();
    }

    public function notificaciones(int $id): array
    {
        $this->asegurarNotificaciones();
        $st = $this->db->prepare('SELECT n.*,e.fecha FROM notificaciones n JOIN eventos e ON e.id_evento=n.id_evento WHERE n.id_usuario=? ORDER BY n.leida ASC,n.creada_en DESC,n.id_notificacion DESC LIMIT 80');
        $st->execute([$id]);
        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    public function marcar(int $idUsuario, int $idNotificacion): void
    {
        $this->asegurarNotificaciones();
        $this->db->prepare('UPDATE notificaciones SET leida=1 WHERE id_notificacion=? AND id_usuario=?')->execute([$idNotificacion, $idUsuario]);
    }
}
