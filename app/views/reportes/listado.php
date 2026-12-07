<?php
$consulta=['desde'=>$desde,'hasta'=>$hasta];
$exportar=static fn(string $tipo,string $formato): string=>ruta('reportes','exportar',array_merge($consulta,['tipo'=>$tipo,'formato'=>$formato]));
$maximoAsistencia=max(1,...array_map(static fn($r)=>(int)$r['presentes'],$asistencia['meses']));
$maximoAltas=max(1,...array_map(static fn($r)=>(int)$r['cantidad'],$demografia['altas']));
$mesAnterior=null;
?>
<section class="page-heading reportes-heading">
  <div><div class="eyebrow">SEMANA 8 · ANALÍTICA</div><h1>Reportes y estadísticas</h1><p>Consolida asistencia, crecimiento de la membresía, datos demográficos y estado de los recursos de la iglesia.</p></div>
  <a class="btn print-hide" href="<?= e(ruta('reportes')) ?>">Restablecer filtros</a>
</section>

<form class="panel reportes-filtros print-hide" method="get" action="index.php">
  <input type="hidden" name="modulo" value="reportes">
  <label class="form-field" for="reportes-desde"><span>Desde</span><input class="input" type="date" id="reportes-desde" name="desde" value="<?= e($desde) ?>" required></label>
  <label class="form-field" for="reportes-hasta"><span>Hasta</span><input class="input" type="date" id="reportes-hasta" name="hasta" value="<?= e($hasta) ?>" required></label>
  <button class="btn btn-primary" type="submit">Aplicar período</button>
  <small>Máximo: 3 años. Los filtros aplican a asistencia, altas y préstamos; el inventario y la composición demográfica muestran el estado actual.</small>
</form>

<nav class="reportes-anclas print-hide" aria-label="Secciones de reportes">
  <a href="#reporte-asistencia">Asistencia</a><a href="#reporte-inventario">Inventario</a><a href="#reporte-demografia">Demografía</a><a href="#reporte-salidas">Préstamos</a>
</nav>

<section class="panel reporte-panel" id="reporte-asistencia">
 <div class="reporte-cabecera">
  <div><div class="eyebrow">PARTICIPACIÓN</div><h2>Asistencia y crecimiento</h2><p>Presentes y ausentes registrados en los eventos no cancelados, agrupados según la fecha del evento.</p></div>
  <div class="reporte-exportar print-hide"><a class="btn btn-small" href="<?= e($exportar('asistencia','pdf')) ?>">Descargar PDF</a><a class="btn btn-small btn-primary" href="<?= e($exportar('asistencia','xlsx')) ?>">Descargar Excel</a></div>
 </div>
 <div class="reporte-kpis">
  <div class="reporte-kpi"><span>Asistencias presentes</span><strong><?= (int)$asistencia['presentes'] ?></strong></div>
  <div class="reporte-kpi"><span>Visitantes presentes</span><strong><?= (int)($asistencia['visitantes_presentes'] ?? 0) ?></strong></div>
  <div class="reporte-kpi"><span>Ausencias registradas</span><strong><?= (int)$asistencia['ausentes'] ?></strong></div>
  <div class="reporte-kpi"><span>Eventos en el período</span><strong><?= (int)$asistencia['total_eventos'] ?></strong></div>
  <div class="reporte-kpi"><span>Tasa de asistencia</span><strong><?= e(number_format($asistencia['porcentaje'],1)) ?>%</strong></div>
 </div>
 <h3 class="reporte-subtitulo">Evolución mensual de presentes</h3>
 <div class="reporte-barras">
  <?php foreach ($asistencia['meses'] as $m): ?>
   <?php $cambio=$mesAnterior===null?null:ReporteMetricas::crecimiento((int)$m['presentes'],$mesAnterior); $mesAnterior=(int)$m['presentes']; ?>
   <div class="reporte-barra-fila">
    <span class="reporte-barra-etiqueta"><?= e($m['mes']) ?></span>
    <progress class="reporte-barra-progreso" max="<?= (int)$maximoAsistencia ?>" value="<?= (int)$m['presentes'] ?>"><?= (int)$m['presentes'] ?></progress>
    <strong><?= (int)$m['presentes'] ?></strong>
    <span class="reporte-variacion"><?= $cambio===null?'—':e(($cambio>0?'+':'').number_format($cambio,1).'%') ?></span>
   </div>
  <?php endforeach; ?>
 </div>
 <p class="reporte-nota">La variación compara la cantidad de presentes contra el mes previo. Cuando el mes anterior tiene cero presentes, la variación porcentual no se calcula. Los eventos sin asistencia registrada no afectan la tasa.</p>
 <h3 class="reporte-subtitulo">Detalle por evento</h3>
 <div class="table-wrap"><table><thead><tr><th>Fecha</th><th>Evento</th><th>Tipo</th><th>Presentes</th><th>Visitantes presentes</th><th>Ausentes</th><th>% asistencia</th></tr></thead><tbody>
 <?php foreach ($asistencia['eventos'] as $r): ?><tr><td><?= e($r['fecha']) ?></td><td><?= e($r['nombre']) ?></td><td><?= e($r['tipo_evento']) ?></td><td><?= (int)$r['presentes'] ?></td><td><?= (int)($r['visitantes'] ?? 0) ?></td><td><?= (int)$r['ausentes'] ?></td><td><?= e(number_format($r['porcentaje'],1)) ?>%</td></tr><?php endforeach; ?>
 <?php if (!$asistencia['eventos']): ?><tr><td colspan="7" class="empty">No existen eventos en el período consultado.</td></tr><?php endif; ?>
 </tbody></table></div>
</section>

<section class="panel reporte-panel" id="reporte-inventario">
 <div class="reporte-cabecera"><div><div class="eyebrow">RECURSOS</div><h2>Estado del inventario</h2><p>Corte actual, calculado con salidas sin devolver y mantenimientos en proceso.</p></div>
  <div class="reporte-exportar print-hide"><a class="btn btn-small" href="<?= e($exportar('inventario','pdf')) ?>">Descargar PDF</a><a class="btn btn-small btn-primary" href="<?= e($exportar('inventario','xlsx')) ?>">Descargar Excel</a></div></div>
 <div class="reporte-kpis">
  <div class="reporte-kpi"><span>Artículos registrados</span><strong><?= (int)$inventario['resumen']['articulos'] ?></strong></div>
  <div class="reporte-kpi"><span>Unidades totales</span><strong><?= (int)$inventario['resumen']['unidades'] ?></strong></div>
  <div class="reporte-kpi"><span>Prestadas / reparación</span><strong><?= (int)$inventario['resumen']['prestadas'] ?> / <?= (int)$inventario['resumen']['mantenimiento'] ?></strong></div>
  <div class="reporte-kpi"><span>Disponibles para prestar</span><strong><?= (int)$inventario['resumen']['disponibles'] ?></strong></div>
 </div>
 <div class="table-wrap"><table><thead><tr><th>Código</th><th>Artículo</th><th>Categoría</th><th>Estado</th><th>Total</th><th>Prestados</th><th>Mantenimiento</th><th>Disponibles</th></tr></thead><tbody>
 <?php foreach ($inventario['filas'] as $r): ?><tr><td><?= e($r['codigo_interno']) ?></td><td><?= e($r['nombre']) ?></td><td><?= e($r['categoria']) ?></td><td><?= e($r['estado']) ?></td><td><?= (int)$r['total'] ?></td><td><?= (int)$r['prestados'] ?></td><td><?= (int)$r['mantenimiento'] ?></td><td><strong><?= (int)$r['disponibles'] ?></strong></td></tr><?php endforeach; ?>
 <?php if (!$inventario['filas']): ?><tr><td colspan="8" class="empty">No hay artículos registrados.</td></tr><?php endif; ?>
 </tbody></table></div>
 <p class="reporte-nota">Los artículos en estado Mantenimiento o Inactivo no se consideran disponibles, aunque tengan unidades registradas.</p>
</section>

<section class="panel reporte-panel" id="reporte-demografia">
 <div class="reporte-cabecera"><div><div class="eyebrow">MEMBRESÍA</div><h2>Datos demográficos</h2><p>Distribución actual por sexo, edad y estado; evolución de las fechas de ingreso en el período seleccionado.</p></div>
  <div class="reporte-exportar print-hide"><a class="btn btn-small" href="<?= e($exportar('demografia','pdf')) ?>">Descargar PDF</a><a class="btn btn-small btn-primary" href="<?= e($exportar('demografia','xlsx')) ?>">Descargar Excel</a></div></div>
 <div class="reporte-kpis"><div class="reporte-kpi"><span>Miembros registrados</span><strong><?= (int)$demografia['total'] ?></strong></div><div class="reporte-kpi"><span>Nuevas incorporaciones</span><strong><?= (int)$demografia['nuevos'] ?></strong></div></div>
 <div class="reporte-demografia-grid">
  <?php foreach (['sexos'=>'Sexo','edades'=>'Rango de edad','estados'=>'Estado'] as $clave=>$nombre): ?>
   <div class="reporte-demografia-grupo"><h3><?= e($nombre) ?></h3><div class="table-wrap"><table><thead><tr><th>Grupo</th><th>Miembros</th></tr></thead><tbody>
    <?php foreach ($demografia[$clave] as $r): ?><tr><td><?= e($r['grupo']) ?></td><td><?= (int)$r['cantidad'] ?></td></tr><?php endforeach; ?>
    <?php if (!$demografia[$clave]): ?><tr><td colspan="2" class="empty">Sin registros</td></tr><?php endif; ?>
   </tbody></table></div></div>
  <?php endforeach; ?>
 </div>
 <h3 class="reporte-subtitulo">Altas mensuales de miembros</h3>
 <div class="reporte-barras">
 <?php foreach ($demografia['altas'] as $r): ?>
 <div class="reporte-barra-fila"><span class="reporte-barra-etiqueta"><?= e($r['mes']) ?></span><progress class="reporte-barra-progreso reporte-barra-altas" max="<?= (int)$maximoAltas ?>" value="<?= (int)$r['cantidad'] ?>"><?= (int)$r['cantidad'] ?></progress><strong><?= (int)$r['cantidad'] ?></strong></div>
 <?php endforeach; ?>
 </div>
 <p class="reporte-nota">Las edades se calculan a la fecha actual, con la fecha de nacimiento disponible. La composición por sexo/edad/estado refleja los datos actuales; no es una reconstrucción histórica.</p>
</section>

<section class="panel reporte-panel" id="reporte-salidas">
 <div class="reporte-cabecera"><div><div class="eyebrow">AUDITORÍA</div><h2>Préstamos y salidas</h2><p>Historial de movimientos en el período. Se conserva la consulta de comprobantes imprimibles.</p></div>
  <div class="reporte-exportar print-hide"><a class="btn btn-small" href="<?= e($exportar('salidas','pdf')) ?>">Descargar PDF</a><a class="btn btn-small btn-primary" href="<?= e($exportar('salidas','xlsx')) ?>">Descargar Excel</a></div></div>
 <p>Movimientos encontrados: <strong><?= count($salidas) ?></strong></p>
 <div class="table-wrap"><table><thead><tr><th>No.</th><th>Fecha</th><th>Artículo</th><th>Cantidad</th><th>Entregado a</th><th>Estado</th><th class="print-hide">Comprobante</th></tr></thead><tbody>
 <?php foreach ($salidas as $r): ?><tr><td>#<?= (int)$r['id_asignacion'] ?></td><td><?= e($r['fecha_asignacion']) ?></td><td><?= e($r['equipo']) ?></td><td><?= (int)$r['cantidad'] ?></td><td><?= e($r['miembro']) ?></td><td><?= e($r['estado']) ?></td><td class="print-hide"><a class="btn btn-small" target="_blank" rel="noopener" href="<?= e(ruta('prestamos','comprobante',['id'=>$r['id_asignacion']])) ?>">Ver / firmar</a></td></tr><?php endforeach; ?>
 <?php if (!$salidas): ?><tr><td colspan="7" class="empty">No hay salidas en este período.</td></tr><?php endif; ?>
 </tbody></table></div>
</section>
