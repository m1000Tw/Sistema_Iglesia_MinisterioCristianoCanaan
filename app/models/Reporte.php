<?php
declare(strict_types=1);

/** Consultas de solo lectura. Reutiliza las tablas y reglas de Semanas 5 a 7. */
class Reporte
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    private function consultar(string $sql, array $params = []): array
    {
        $st = $this->db->prepare($sql);
        $st->execute($params);
        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    public function asistencia(string $desde, string $hasta): array
    {
        // Se agrupa por fecha DEL EVENTO, no por la fecha de captura de asistencia.
        // Solo registros con asistio = 0 o 1 cuentan en el porcentaje.
        $mensual = $this->consultar("SELECT DATE_FORMAT(e.fecha,'%Y-%m') AS mes,
            COUNT(DISTINCT e.id_evento) AS eventos,
            COALESCE(SUM(CASE WHEN a.asistio=1 THEN 1 ELSE 0 END),0) AS presentes,
            COALESCE(SUM(CASE WHEN a.asistio=0 THEN 1 ELSE 0 END),0) AS ausentes
            FROM eventos e
            LEFT JOIN asistencias a ON a.id_evento=e.id_evento
            WHERE e.fecha BETWEEN ? AND ? AND e.estado <> 'Cancelado'
            GROUP BY DATE_FORMAT(e.fecha,'%Y-%m') ORDER BY mes", [$desde,$hasta]);

        $eventos = $this->consultar("SELECT e.id_evento, e.fecha, e.nombre, e.tipo_evento, e.estado,
            COALESCE(SUM(CASE WHEN a.asistio=1 THEN 1 ELSE 0 END),0) AS presentes,
            COALESCE(SUM(CASE WHEN a.asistio=0 THEN 1 ELSE 0 END),0) AS ausentes
            FROM eventos e
            LEFT JOIN asistencias a ON a.id_evento=e.id_evento
            WHERE e.fecha BETWEEN ? AND ? AND e.estado <> 'Cancelado'
            GROUP BY e.id_evento,e.fecha,e.nombre,e.tipo_evento,e.estado
            ORDER BY e.fecha DESC,e.id_evento DESC", [$desde,$hasta]);

        // Combinar sin duplicar filas. NO realizar JOIN simultáneo a miembros y visitantes,
        // porque multiplica las asistencias cuando ambos grupos tienen registros.
        $visitantesPorMes = [];
        $visitantesPorEvento = [];
        try {
            $visitas = $this->consultar("SELECT av.id_evento, DATE_FORMAT(e.fecha,'%Y-%m') AS mes,
                SUM(CASE WHEN av.asistio=1 THEN 1 ELSE 0 END) AS presentes,
                SUM(CASE WHEN av.asistio=0 THEN 1 ELSE 0 END) AS ausentes
                FROM asistencias_visitantes av JOIN eventos e ON e.id_evento=av.id_evento
                WHERE e.fecha BETWEEN ? AND ? AND e.estado <> 'Cancelado'
                GROUP BY av.id_evento, DATE_FORMAT(e.fecha,'%Y-%m')", [$desde,$hasta]);
            foreach ($visitas as $v) {
                $id = (int) $v['id_evento'];
                $mes = (string) $v['mes'];
                $visitantesPorEvento[$id] = $v;
                if (!isset($visitantesPorMes[$mes])) $visitantesPorMes[$mes] = ['presentes'=>0,'ausentes'=>0];
                $visitantesPorMes[$mes]['presentes'] += (int) $v['presentes'];
                $visitantesPorMes[$mes]['ausentes'] += (int) $v['ausentes'];
            }
        } catch (PDOException $e) {
            // Una instalación sin la migración de Semana 9 conserva los reportes antiguos.
            if (!in_array($e->getCode(), ['42S02', '1146'], true)) throw $e;
        }
        foreach ($mensual as &$fila) {
            $v = $visitantesPorMes[(string) $fila['mes']] ?? ['presentes'=>0,'ausentes'=>0];
            $fila['visitantes'] = (int) $v['presentes'];
            $fila['presentes'] += (int) $v['presentes'];
            $fila['ausentes'] += (int) $v['ausentes'];
        }
        unset($fila);
        foreach ($eventos as &$fila) {
            $v = $visitantesPorEvento[(int) $fila['id_evento']] ?? ['presentes'=>0,'ausentes'=>0];
            $fila['visitantes'] = (int) $v['presentes'];
            $fila['presentes'] += (int) $v['presentes'];
            $fila['ausentes'] += (int) $v['ausentes'];
        }
        unset($fila);
        $porMes = [];
        foreach ($mensual as $fila) $porMes[$fila['mes']] = $fila;
        $meses = [];
        $actual = new DateTimeImmutable(substr($desde,0,7).'-01');
        $fin = new DateTimeImmutable(substr($hasta,0,7).'-01');
        while ($actual <= $fin) {
            $clave = $actual->format('Y-m');
            $meses[] = $porMes[$clave] ?? ['mes'=>$clave,'eventos'=>0,'presentes'=>0,'ausentes'=>0,'visitantes'=>0];
            $actual = $actual->modify('+1 month');
        }
        $presentes = 0; $ausentes = 0; $visitantesPresentes = 0;
        foreach ($meses as &$m) {
            $m['eventos']=(int)$m['eventos']; $m['presentes']=(int)$m['presentes']; $m['ausentes']=(int)$m['ausentes'];
            $m['porcentaje']=ReporteMetricas::porcentaje($m['presentes'], $m['presentes']+$m['ausentes']);
            $presentes += $m['presentes']; $ausentes += $m['ausentes'];
            $visitantesPresentes += (int) ($m['visitantes'] ?? 0);
        }
        unset($m);
        foreach ($eventos as &$r) {
            $r['presentes']=(int)$r['presentes']; $r['ausentes']=(int)$r['ausentes'];
            $r['porcentaje']=ReporteMetricas::porcentaje($r['presentes'],$r['presentes']+$r['ausentes']);
        }
        unset($r);
        return ['meses'=>$meses,'eventos'=>$eventos,'presentes'=>$presentes,
            'visitantes_presentes'=>$visitantesPresentes,
            'ausentes'=>$ausentes,'total_eventos'=>count($eventos),
            'porcentaje'=>ReporteMetricas::porcentaje($presentes,$presentes+$ausentes)];
    }

    public function inventario(): array
    {
        // Disponible replica la regla del módulo Inventario; no se cuenta equipo inactivo.
        $filas=$this->consultar("SELECT e.codigo_interno,e.nombre,
            COALESCE(c.nombre,'Sin categoría') AS categoria,e.ubicacion,e.estado,
            e.cantidad AS total,COALESCE(p.prestados,0) AS prestados,
            COALESCE(m.en_mantenimiento,0) AS mantenimiento,
            CASE WHEN e.estado='Disponible' THEN
                GREATEST(0,e.cantidad-COALESCE(p.prestados,0)-COALESCE(m.en_mantenimiento,0))
                ELSE 0 END AS disponibles
            FROM equipos e
            LEFT JOIN categorias_equipos c ON c.id_categoria=e.id_categoria
            LEFT JOIN (SELECT id_equipo,SUM(cantidad) AS prestados FROM asignaciones_equipos
                       WHERE estado='Asignado' GROUP BY id_equipo) p ON p.id_equipo=e.id_equipo
            LEFT JOIN (SELECT id_equipo,SUM(cantidad) AS en_mantenimiento FROM mantenimientos
                       WHERE estado='En proceso' GROUP BY id_equipo) m ON m.id_equipo=e.id_equipo
            ORDER BY e.estado ASC,c.nombre ASC,e.nombre ASC,e.id_equipo ASC");
        $resumen=['articulos'=>count($filas),'unidades'=>0,'prestadas'=>0,'mantenimiento'=>0,'disponibles'=>0];
        foreach ($filas as &$r) {
            foreach (['total','prestados','mantenimiento','disponibles'] as $campo) $r[$campo]=(int)$r[$campo];
            $resumen['unidades'] += $r['total']; $resumen['prestadas'] += $r['prestados'];
            $resumen['mantenimiento'] += $r['mantenimiento']; $resumen['disponibles'] += $r['disponibles'];
        }
        unset($r);
        return ['filas'=>$filas,'resumen'=>$resumen];
    }

    public function demografia(string $desde, string $hasta): array
    {
        // Composición actual de la membresía. Fecha_ingreso se usa para las altas.
        $sexos=$this->consultar("SELECT COALESCE(NULLIF(TRIM(sexo),''),'Sin indicar') AS grupo,
            COUNT(*) AS cantidad FROM miembros GROUP BY COALESCE(NULLIF(TRIM(sexo),''),'Sin indicar')
            ORDER BY cantidad DESC,grupo");
        $edades=$this->consultar("SELECT CASE
            WHEN fecha_nacimiento IS NULL OR fecha_nacimiento>CURDATE() THEN 'Sin indicar'
            WHEN TIMESTAMPDIFF(YEAR,fecha_nacimiento,CURDATE()) < 18 THEN '0-17'
            WHEN TIMESTAMPDIFF(YEAR,fecha_nacimiento,CURDATE()) < 36 THEN '18-35'
            WHEN TIMESTAMPDIFF(YEAR,fecha_nacimiento,CURDATE()) < 60 THEN '36-59'
            ELSE '60+' END AS grupo,COUNT(*) AS cantidad
            FROM miembros GROUP BY grupo ORDER BY FIELD(grupo,'0-17','18-35','36-59','60+','Sin indicar')");
        $estados=$this->consultar("SELECT estado AS grupo,COUNT(*) AS cantidad FROM miembros GROUP BY estado ORDER BY estado");
        $altas=$this->consultar("SELECT DATE_FORMAT(fecha_ingreso,'%Y-%m') AS mes,
            COUNT(*) AS cantidad FROM miembros WHERE fecha_ingreso BETWEEN ? AND ?
            GROUP BY DATE_FORMAT(fecha_ingreso,'%Y-%m') ORDER BY mes",[$desde,$hasta]);
        $porMes=[];
        foreach ($altas as $r) $porMes[$r['mes']] = (int)$r['cantidad'];
        $meses=[];
        $actual=new DateTimeImmutable(substr($desde,0,7).'-01');
        $fin=new DateTimeImmutable(substr($hasta,0,7).'-01');
        while ($actual <= $fin) {
            $clave=$actual->format('Y-m');
            $meses[]=['mes'=>$clave,'cantidad'=>$porMes[$clave]??0];
            $actual=$actual->modify('+1 month');
        }
        foreach ($sexos as &$r) $r['cantidad']=(int)$r['cantidad'];
        unset($r);
        foreach ($edades as &$r) $r['cantidad']=(int)$r['cantidad'];
        unset($r);
        foreach ($estados as &$r) $r['cantidad']=(int)$r['cantidad'];
        unset($r);
        return ['sexos'=>$sexos,'edades'=>$edades,'estados'=>$estados,'altas'=>$meses,
            'total'=>array_sum(array_column($sexos,'cantidad')),
            'nuevos'=>array_sum(array_column($meses,'cantidad'))];
    }

    public function salidas(string $desde, string $hasta): array
    {
        return $this->consultar("SELECT a.id_asignacion,a.fecha_asignacion,a.fecha_prevista,
            a.cantidad,a.estado,e.nombre AS equipo,CONCAT_WS(' ',m.nombres,m.apellidos) AS miembro
            FROM asignaciones_equipos a JOIN equipos e ON e.id_equipo=a.id_equipo
            LEFT JOIN miembros m ON m.id_miembro=a.id_miembro
            WHERE a.fecha_asignacion BETWEEN ? AND ?
            ORDER BY a.fecha_asignacion DESC,a.id_asignacion DESC",[$desde,$hasta]);
    }
}
