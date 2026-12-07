<?php
declare(strict_types=1);

/** Estructura compartida por PDF y Excel: los mismos datos y columnas. */
final class ReporteSecciones
{
    public static function construir(string $tipo,array $datos): array
    {
        switch ($tipo) {
        case 'asistencia':
            return [
                ['titulo'=>'Evolución mensual de asistencia','columnas'=>['Mes','Eventos','Presentes','Visitantes presentes','Ausentes','Cumplimiento %'],
                    'filas'=>array_map(static fn($r)=>[$r['mes'],$r['eventos'],$r['presentes'],(int)($r['visitantes']??0),$r['ausentes'],$r['porcentaje']],$datos['meses'])],
                ['titulo'=>'Detalle por evento','columnas'=>['Fecha','Evento','Tipo','Estado','Presentes','Visitantes presentes','Ausentes','Cumplimiento %'],
                    'filas'=>array_map(static fn($r)=>[$r['fecha'],$r['nombre'],$r['tipo_evento'],$r['estado'],$r['presentes'],(int)($r['visitantes']??0),$r['ausentes'],$r['porcentaje']],$datos['eventos'])],
            ];
        case 'inventario':
            return [['titulo'=>'Estado actual del inventario','columnas'=>['Código','Artículo','Categoría','Ubicación','Estado','Total','Prestados','Mantenimiento','Disponibles'],
                'filas'=>array_map(static fn($r)=>[$r['codigo_interno'],$r['nombre'],$r['categoria'],$r['ubicacion'],$r['estado'],$r['total'],$r['prestados'],$r['mantenimiento'],$r['disponibles']],$datos['filas'])]];
        case 'demografia':
            $secciones=[];
            foreach (['sexos'=>'Distribución por sexo','edades'=>'Distribución por edad','estados'=>'Estado de membresía'] as $clave=>$titulo) {
                $secciones[]=['titulo'=>$titulo,'columnas'=>['Grupo','Miembros'],
                    'filas'=>array_map(static fn($r)=>[$r['grupo'],(int)$r['cantidad']],$datos[$clave])];
            }
            $secciones[]=['titulo'=>'Altas de miembros por mes','columnas'=>['Mes','Nuevos miembros'],
                'filas'=>array_map(static fn($r)=>[$r['mes'],(int)$r['cantidad']],$datos['altas'])];
            return $secciones;
        case 'salidas':
            return [['titulo'=>'Movimientos de préstamos','columnas'=>['ID','Fecha','Artículo','Cantidad','Responsable','Estado','Devolución prevista'],
                'filas'=>array_map(static fn($r)=>[(int)$r['id_asignacion'],$r['fecha_asignacion'],$r['equipo'],(int)$r['cantidad'],$r['miembro'],$r['estado'],$r['fecha_prevista']],$datos)]];
        default:
            throw new InvalidArgumentException('Tipo de reporte no válido.');
        }
    }

    public static function titulo(string $tipo): string
    {
        return [
            'asistencia'=>'Asistencia y crecimiento',
            'inventario'=>'Estado del inventario',
            'demografia'=>'Datos demográficos',
            'salidas'=>'Salidas y préstamos',
        ][$tipo]??throw new InvalidArgumentException('Tipo de reporte no válido.');
    }
}
