<?php
declare(strict_types=1);
require_once __DIR__.'/../support/Seguridad.php';
require_once __DIR__.'/../support/ReporteMetricas.php';
require_once __DIR__.'/../support/ReporteSecciones.php';
require_once __DIR__.'/../support/ReporteExportador.php';
require_once __DIR__.'/../models/Reporte.php';

class ReporteController
{
    private function fechas(): array
    {
        $hoy=new DateTimeImmutable('now',new DateTimeZone('America/El_Salvador'));
        $desde=(string)($_GET['desde']??$hoy->modify('first day of this month')->modify('-5 months')->format('Y-m-d'));
        $hasta=(string)($_GET['hasta']??$hoy->format('Y-m-d'));
        if (!ReporteMetricas::periodo($desde,$hasta)) {
            http_response_code(422);
            exit('Fechas inválidas. Deben tener formato AAAA-MM-DD, ser consecutivas y abarcar hasta 3 años.');
        }
        return [$desde,$hasta];
    }

    public function index(): void
    {
        [$desde,$hasta]=$this->fechas();
        $reporte=new Reporte(Seguridad::db());
        mostrarVista('reportes/listado',[
            'titulo'=>'Reportes y estadísticas', 'moduloActivo'=>'reportes',
            'desde'=>$desde,'hasta'=>$hasta,
            'asistencia'=>$reporte->asistencia($desde,$hasta),
            'inventario'=>$reporte->inventario(),
            'demografia'=>$reporte->demografia($desde,$hasta),
            'salidas'=>$reporte->salidas($desde,$hasta),
        ]);
    }

    public function exportar(): void
    {
        [$desde,$hasta]=$this->fechas();
        $tipo=(string)($_GET['tipo']??'');
        $formato=(string)($_GET['formato']??'');
        if (!in_array($tipo,['asistencia','inventario','demografia','salidas'],true)
            || !in_array($formato,['pdf','xlsx'],true)) {
            http_response_code(400);
            exit('Tipo o formato de exportación no válido.');
        }
        $modelo=new Reporte(Seguridad::db());
        $datos=match ($tipo) {
            'asistencia'=>$modelo->asistencia($desde,$hasta),
            'inventario'=>$modelo->inventario(),
            'demografia'=>$modelo->demografia($desde,$hasta),
            'salidas'=>$modelo->salidas($desde,$hasta),
        };
        $periodo=$tipo==='inventario'?'Corte actual: '.date('Y-m-d'):
            ($tipo==='demografia'?'Demografía: corte actual | Altas: '.$desde.' al '.$hasta:$desde.' al '.$hasta);
        $secciones=ReporteSecciones::construir($tipo,$datos);
        $titulo=ReporteSecciones::titulo($tipo);
        $contenido=$formato==='pdf' ? ReporteExportador::pdf($titulo,$periodo,$secciones)
            : ReporteExportador::xlsx($titulo,$periodo,$secciones);
        $archivo='iglesia_'.$tipo.'_'.date('Ymd_His').'.'.$formato;
        header('Content-Type: '.($formato==='pdf'?'application/pdf':'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'));
        header('Content-Disposition: attachment; filename="'.$archivo.'"');
        header('Content-Length: '.strlen($contenido));
        header('Cache-Control: private, no-store, max-age=0');
        header('X-Content-Type-Options: nosniff');
        echo $contenido;
    }
}
