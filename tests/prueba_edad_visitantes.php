<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/models/Visitante.php';
require_once __DIR__ . '/../app/support/EventoListaExportador.php';
$ok = 0;
$fallos = 0;
function probar(bool $cond, string $detalle): void {
    global $ok, $fallos;
    echo ($cond ? '[OK] ' : '[ERROR] ') . $detalle . "\n";
    $cond ? $ok++ : $fallos++;
}
function errorValidacion(array $datos): bool {
    try { Visitante::validarFila($datos); return false; }
    catch (DomainException) { return true; }
}
$datos = ['nombres'=>'Ángela María', 'apellidos'=>'Sánchez', 'edad'=>'28', 'telefono'=>'', 'observacion'=>'Primera visita'];
$validos = Visitante::validarFila($datos);
probar($validos['edad'] === 28, 'La edad se guarda como entero');
probar($validos['telefono'] === '', 'El teléfono es opcional');
probar(errorValidacion(array_replace($datos, ['edad'=>''])), 'Rechaza edad vacía');
probar(errorValidacion(array_replace($datos, ['edad'=>'-2'])), 'Rechaza edad negativa');
probar(errorValidacion(array_replace($datos, ['edad'=>'121'])), 'Rechaza edad superior a 120');
probar(errorValidacion(array_replace($datos, ['apellidos'=>''])), 'Rechaza apellido vacío');
probar(errorValidacion(array_replace($datos, ['telefono'=>'no-es-telefono'])), 'Valida teléfono cuando está presente');
probar(Visitante::validarFila(array_replace($datos, ['edad'=>'0']))['edad'] === 0, 'Acepta bebés menores de un año');

$evento = [
 'id_evento'=>2, 'nombre'=>'Curso de Excel y Admin Contable', 'fecha'=>'2026-11-06',
 'hora_inicio'=>'08:30:00', 'lugar'=>'Red de Hombres Canaán',
 'coordinador_visible'=>'Kelvin Rivas',
 'tipo_evento'=>'Curso', 'imagen_evento'=>'uploads/eventos/evento_2bb6afc984737e2f11c0822d027f4f947d1d.jpg'
];
$registros = [
 ['nombres'=>'Ana', 'apellidos'=>'Hernández', 'edad'=>37, 'tipo'=>'Miembro', 'nombre_familia'=>'Familia Hernández', 'asistio'=>1, 'observacion'=>''],
 ['nombres'=>'Juan', 'apellidos'=>'Pérez', 'edad'=>19, 'tipo'=>'Visitante', 'nombre_familia'=>null, 'asistio'=>1, 'observacion'=>'Primera vez'],
];
$resumen = ['registrados'=>2,'presentes'=>2,'ausentes'=>0,'miembros'=>1,'visitantes'=>1,'visitantes_presentes'=>1];
$pdf = EventoListaExportador::generar($evento, $registros, $resumen, 'pdf');
$xlsx = EventoListaExportador::generar($evento, $registros, $resumen, 'xlsx');
probar(str_starts_with($pdf, '%PDF-'), 'Exportador produce PDF');
probar(str_starts_with($xlsx, "PK\x03\x04"), 'Exportador produce XLSX');
probar(str_contains($pdf, '(Edad) Tj'), 'PDF incorpora edad como columna');
probar(str_contains($xlsx, '<t xml:space="preserve">Edad</t>'), 'Excel incorpora edad como columna');
file_put_contents('/mnt/data/prueba_asistencia_edad.pdf', $pdf);
file_put_contents('/mnt/data/prueba_asistencia_edad.xlsx', $xlsx);
probar(str_contains($pdf, '/Im1 Do'), 'PDF integra foto del evento');
probar(str_contains($xlsx, 'xl/media/image1.jpg'), 'Excel integra foto del evento');
echo "\n$ok correctas, $fallos fallidas.\n";
exit($fallos===0?0:1);
