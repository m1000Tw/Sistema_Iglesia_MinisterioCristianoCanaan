<?php
declare(strict_types=1);
/** Semana 9: php tests/ejecutar.php [--mysql]. Sin --mysql no toca la BD. */
if (PHP_SAPI!=='cli') { http_response_code(403); exit('Solo se ejecuta por terminal.'); }
require_once __DIR__.'/../app/support/ReporteMetricas.php';
require_once __DIR__.'/../app/support/ReporteSecciones.php';
require_once __DIR__.'/../app/support/ReporteExportador.php';
require_once __DIR__.'/../app/models/Reporte.php';
require_once __DIR__.'/../app/support/helpers.php';

$ok=0; $fallos=0;
function verificar(bool $condicion,string $mensaje): void
{
    global $ok,$fallos;
    echo ($condicion?'[OK] ':'[ERROR] ').$mensaje."\n";
    if ($condicion) $ok++; else $fallos++;
}
function igual(mixed $esperado,mixed $real,string $mensaje): void
{
    verificar($esperado===$real,$mensaje.($esperado!==$real?' (esperado '.var_export($esperado,true).', obtenido '.var_export($real,true).')':''));
}
function debeFallar(callable $fn,string $mensaje): void
{
    try {$fn(); verificar(false,$mensaje);} catch (InvalidArgumentException $e) {verificar(true,$mensaje);}
}

echo "== PRUEBAS UNITARIAS ==\n";
verificar(ReporteMetricas::periodo('2026-01-01','2026-12-31'),'Acepta período anual válido');
verificar(ReporteMetricas::periodo('2024-02-29','2024-02-29'),'Acepta fecha bisiesta');
foreach ([['2026-02-30','2026-04-01'],['2026-12-31','2026-01-01'],['2026-01-01','2031-01-01'],['2026-1-1','2026-12-01'],['','2026-11-07']] as $r) {
    verificar(!ReporteMetricas::periodo($r[0],$r[1]),'Rechaza período inválido '.json_encode($r));
}
igual(75.0,ReporteMetricas::porcentaje(3,4),'Tasa de asistencia 3/4');
igual(0.0,ReporteMetricas::porcentaje(0,0),'División entre cero protegida');
igual(50.0,ReporteMetricas::crecimiento(15,10),'Crecimiento positivo');
igual(-50.0,ReporteMetricas::crecimiento(5,10),'Decrecimiento negativo');
igual(null,ReporteMetricas::crecimiento(5,0),'No inventa porcentaje sin base previa');
igual(7,ReporteMetricas::disponible(10,2,1,'Disponible'),'Cálculo de inventario disponible');
igual(0,ReporteMetricas::disponible(10,2,1,'Inactivo'),'Inactivos no están disponibles');
igual(0,ReporteMetricas::disponible(2,4,0,'Disponible'),'Stock no puede ser negativo');
debeFallar(static fn()=>ReporteSecciones::construir('cualquiercosa',[]),'Rechaza tipo de informe no autorizado');

$secciones=[['titulo'=>'Prueba de exportación','columnas'=>['Código','Artículo','Cantidad'],
    'filas'=>[['001','Canaán & <equipo>',3],['=2+2','Paréntesis (seguro)',5]]]];
$xlsx=ReporteExportador::xlsx('Prueba','2026-11-01 al 2026-11-07',$secciones);
$pdf=ReporteExportador::pdf('Prueba','2026-11-01 al 2026-11-07',$secciones);
verificar(substr($xlsx,0,4)==="PK\x03\x04",'Excel contiene cabecera ZIP válida');
verificar(str_contains($xlsx,'xl/worksheets/sheet1.xml'),'Excel contiene hoja de cálculo');
verificar(str_contains($xlsx,'Canaán &amp; &lt;equipo&gt;'),'Excel escapa caracteres XML especiales');
verificar(str_contains($xlsx,'<t xml:space="preserve">=2+2</t>'),'Excel trata fórmula externa como texto');
verificar(!str_contains($xlsx,'<f>2+2</f>'),'No ejecuta fórmula incluida en texto');
verificar(str_starts_with($pdf,'%PDF-1.4'),'PDF real con cabecera correcta');
verificar(str_contains($pdf,'startxref') && str_contains($pdf,'%%EOF'),'PDF contiene referencia final válida');
verificar(str_contains($pdf,'\\(seguro\\)'),'PDF escapa paréntesis');
$secLargas=[['titulo'=>'Volumen','columnas'=>['ID','Nombre'],'filas'=>[]]];
for ($i=0;$i<115;$i++) $secLargas[0]['filas'][]=[$i,'Registro '.$i];
$pdfLargo=ReporteExportador::pdf('Prueba','2026',$secLargas);
preg_match('/\/Count (\d+)/', $pdfLargo, $paginasPdf);
verificar(isset($paginasPdf[1]) && (int)$paginasPdf[1] >= 3, 'Exportación PDF pagina 115 filas');
verificar(str_contains($pdf, '/BaseFont /Helvetica-Bold') && str_contains($pdf, ' re f'), 'PDF utiliza tipografía y fondo de tablas institucionales');
verificar(substr_count($pdfLargo, '(ID) Tj') >= 2, 'PDF repite encabezados de tabla entre páginas');
$inventarioPdf = ReporteExportador::pdf('Inventario', 'Corte actual', [['titulo'=>'Inventario',
    'columnas'=>['Código','Artículo','Categoría','Ubicación','Estado','Total','Prestados','Mantenimiento','Disponibles'],
    'filas'=>[['ABC-001','Equipo de prueba','Audio','Bodega','Disponible',5,1,0,4]]]]);
verificar(str_contains($inventarioPdf, '/MediaBox [0 0 842 595]'), 'PDF de 9 columnas cambia a A4 horizontal');
$inicio=microtime(true);
$xlsxLargo=ReporteExportador::xlsx('Prueba','2026',$secLargas);
$segundos=round(microtime(true)-$inicio,4);
verificar(strlen($xlsxLargo)>strlen($xlsx),'Exportación XLSX admite muchos registros');
echo 'Rendimiento: Excel de 115 filas generado en '.$segundos." segundos.\n";

// Integración de componentes con PDO simulado, sin inventar que existe conexión MySQL.
class PDODePrueba extends PDO
{
    public array $consultas=[];
    public function __construct() {}
    public function prepare(string $query, array $options=[]): PDOStatement|false
    {
        $this->consultas[]=$query;
        if (str_contains($query,'SELECT DATE_FORMAT(e.fecha')) $r=[['mes'=>'2026-08','eventos'=>1,'presentes'=>3,'ausentes'=>1]];
        elseif (str_contains($query,'SELECT e.id_evento, e.fecha, e.nombre') || str_contains($query,'SELECT e.fecha, e.nombre')) $r=[['id_evento'=>1,'fecha'=>'2026-08-12','nombre'=>'Culto','tipo_evento'=>'General','estado'=>'Realizado','presentes'=>3,'ausentes'=>1]];
        elseif (str_contains($query,'FROM asistencias_visitantes av JOIN eventos e')) $r=[];
        elseif (str_contains($query,'SELECT e.codigo_interno')) $r=[['codigo_interno'=>'A1','nombre'=>'Bocina','categoria'=>'Audio','ubicacion'=>'Bodega','estado'=>'Disponible','total'=>10,'prestados'=>2,'mantenimiento'=>1,'disponibles'=>7]];
        elseif (str_contains($query,'SELECT COALESCE(NULLIF(TRIM(sexo)')) $r=[['grupo'=>'Femenino','cantidad'=>2]];
        elseif (str_contains($query,'SELECT CASE')) $r=[['grupo'=>'18-35','cantidad'=>2]];
        elseif (str_contains($query,'SELECT estado AS grupo')) $r=[['grupo'=>'Activo','cantidad'=>2]];
        elseif (str_contains($query,'SELECT DATE_FORMAT(fecha_ingreso')) $r=[['mes'=>'2026-08','cantidad'=>1]];
        elseif (str_contains($query,'SELECT a.id_asignacion')) $r=[['id_asignacion'=>1,'fecha_asignacion'=>'2026-08-12','fecha_prevista'=>'2026-08-15','cantidad'=>2,'estado'=>'Asignado','equipo'=>'Bocina','miembro'=>'Persona']];
        else throw new RuntimeException('Consulta nueva no simulada: '.$query);
        return new PDOStatementDePrueba($r);
    }
}
class PDOStatementDePrueba extends PDOStatement
{
    private array $resultados;
    public function __construct(array $resultados) {$this->resultados=$resultados;}
    public function execute(?array $params=null): bool {return true;}
    public function fetchAll(int $mode=PDO::FETCH_DEFAULT,mixed ...$args): array {return $this->resultados;}
}
echo "\n== INTEGRACIÓN DE MODELO CON PDO SIMULADO ==\n";
$simulado=new PDODePrueba();
$mod=new Reporte($simulado);
$asis=$mod->asistencia('2026-07-01','2026-09-30');
igual(3,$asis['presentes'],'Agrega totales de asistencia');
igual(75.0,$asis['porcentaje'],'Calcula tasa y evita error de negocio');
igual(3,count($asis['meses']),'Incluye meses sin movimientos');
igual('2026-07',$asis['meses'][0]['mes'],'Ordena meses y completa huecos');
igual(0,$asis['meses'][0]['presentes'],'No inventa asistencias de meses sin eventos');
igual(7,$mod->inventario()['resumen']['disponibles'],'Integra préstamo y mantenimiento en inventario');
$demo=$mod->demografia('2026-07-01','2026-09-30');
igual(2,$demo['total'],'Obtiene miembros por segmentación');
igual(1,$demo['nuevos'],'Cuenta las altas mensuales');
igual(1,count($mod->salidas('2026-07-01','2026-09-30')),'Mantiene historial de préstamos');
igual(9,count($simulado->consultas),'Incluye consulta separada de visitantes sin multiplicar asistencias');



// Semana 9: prueba del cálculo conjunto sin producto cartesiano.
$simuladoConVisitantes = new class extends PDODePrueba {
    public function prepare(string $query, array $options=[]): PDOStatement|false
    {
        if (str_contains($query, 'FROM asistencias_visitantes av JOIN eventos e')) {
            $this->consultas[] = $query;
            return new PDOStatementDePrueba([['id_evento'=>1, 'mes'=>'2026-08', 'presentes'=>2, 'ausentes'=>1]]);
        }
        return parent::prepare($query, $options);
    }
};
$reporteConVisitas = (new Reporte($simuladoConVisitantes))->asistencia('2026-07-01','2026-09-30');
igual(5, $reporteConVisitas['presentes'], 'Suma 3 miembros y 2 visitantes sin duplicar filas');
igual(2, $reporteConVisitas['visitantes_presentes'], 'Visitantes presentes se muestran separados');
igual(2, (int)$reporteConVisitas['eventos'][0]['visitantes'], 'Detalle por evento indica visitantes');
igual(2, (int)$reporteConVisitas['meses'][1]['visitantes'], 'Crecimiento mensual incluye visitantes');
igual(71.4, round($reporteConVisitas['porcentaje'],1), 'Porcentaje considera ambas asistencias y ausencias');

$desde='2026-07-01'; $hasta='2026-09-30';
$asistencia=$asis; $inventario=$mod->inventario(); $demografia=$demo; $salidas=$mod->salidas($desde,$hasta);
ob_start();
include __DIR__.'/../app/views/reportes/listado.php';
$html=ob_get_clean();
verificar(str_contains($html,'Asistencia y crecimiento') && str_contains($html,'Estado del inventario'),'Vista web presenta ambos reportes');
verificar(str_contains($html,'Demográficos') || str_contains($html,'Datos demográficos'),'Vista web presenta demografía');
verificar(str_contains($html,'formato=xlsx') && str_contains($html,'formato=pdf'),'Enlaces de descarga están integrados');
verificar(!str_contains($html,'style='),'Vista de reportes no contiene CSS embebido');
verificar(str_contains($html,'Visitantes presentes'),'El reporte indica visitantes por separado');

// Integración de solo lectura con MySQL REAL, si se pide expresamente por CLI.
if (in_array('--mysql',$argv,true)) {
    echo "\n== INTEGRACIÓN MYSQL REAL (XAMPP) ==\n";
    if (!in_array('mysql',PDO::getAvailableDrivers(),true)) {
        verificar(false,'PHP requiere la extensión pdo_mysql');
    } else {
        $host=getenv('IGLESIA_DB_HOST')?:'localhost';
        $db=getenv('IGLESIA_DB_NAME')?:'iglesia_db';
        $user=getenv('IGLESIA_DB_USER')?:'root';
        $pass=getenv('IGLESIA_DB_PASSWORD')?:'';
        try {
            $real=new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4",$user,$pass,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
            $m=new Reporte($real);
            $a=$m->asistencia('2026-01-01','2026-12-31');
            verificar($a['presentes']===array_sum(array_column($a['eventos'],'presentes')),'Asistencia mensual cuadra con eventos');
            $inventario=$m->inventario();
            $bien=true;
            foreach ($inventario['filas'] as $f) {
                if ($f['disponibles']!==ReporteMetricas::disponible($f['total'],$f['prestados'],$f['mantenimiento'],$f['estado'])) {$bien=false;break;}
            }
            verificar($bien,'Disponibilidad SQL coincide con reglas del inventario');
            $d=$m->demografia('2026-01-01','2026-12-31');
            verificar($d['total']===(int)array_sum(array_column($d['estados'],'cantidad')),'Sexo y estado suman el mismo total de miembros');
            verificar($d['total']===(int)array_sum(array_column($d['edades'],'cantidad')),'Edades contabilizan todos los miembros');
            verificar(is_array($m->salidas('2026-01-01','2026-12-31')),'Consulta histórica de préstamos en MySQL');
        } catch (Throwable $e) { verificar(false,'Error de base real: '.$e->getMessage()); }
    }
} else {
    echo "\n[NO EJECUTADA] Integración MySQL real: ejecutar con --mysql en XAMPP.\n";
}
echo "\nRESULTADO: $ok correctas, $fallos fallidas.\n";
exit($fallos===0?0:1);
