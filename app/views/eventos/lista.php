<div class="page-heading print-hide">
  <div>
    <div class="eyebrow">LISTA GENERADA</div>
    <h1>Lista de asistencia</h1>
    <p>Imprime o exporta esta hoja para el control físico y digital del evento.</p>
  </div>
  <div class="page-actions">
    <a class="btn" href="<?= e(ruta('eventos', 'exportar', ['id' => $evento['id_evento'], 'formato' => 'pdf'])) ?>">Descargar PDF</a>
    <a class="btn" href="<?= e(ruta('eventos', 'exportar', ['id' => $evento['id_evento'], 'formato' => 'xlsx'])) ?>">Descargar Excel</a>
    <button type="button" class="btn btn-primary" onclick="window.print()">Imprimir</button>
    <a class="btn" href="<?= e(ruta('eventos', 'asistencia', ['id' => $evento['id_evento']])) ?>">Volver a asistencia</a>
  </div>
</div>

<section class="panel printable-sheet">
  <div class="print-header">
    <div class="print-brand">
      <img src="img/logo-iglesia.png" alt="Logo de la iglesia">
      <div>
        <strong>Ministerio Cristiano Canaán</strong>
        <div>Sistema Iglesia · Control de asistencia</div>
      </div>
    </div>
    <div class="print-event-meta">
      <strong><?= e($evento['nombre']) ?></strong><br>
      <?= e($evento['fecha']) ?><?= !empty($evento['hora_inicio']) ? ' · ' . e(substr((string)$evento['hora_inicio'], 0, 5)) : '' ?><br>
      <?= e($evento['lugar'] ?? 'Lugar por definir') ?><br>
      Coordinador: <?= e($evento['coordinador_visible'] ?: 'Por asignar') ?>
    </div>
  </div>

  <?php if (!empty($evento['imagen_evento'])): ?>
    <div class="print-cover-wrap">
      <img class="print-cover-image" src="<?= e($evento['imagen_evento']) ?>" alt="Imagen del evento">
      <div class="print-cover-caption">Imagen de referencia del evento</div>
    </div>
  <?php endif; ?>

  <div class="summary-grid summary-grid-3 print-summary">
    <article class="kpi-card"><div class="kpi-label">Registros</div><div class="kpi-value"><?= (int) ($resumenAsistencia['registrados'] ?? 0) ?></div></article>
    <article class="kpi-card"><div class="kpi-label">Presentes</div><div class="kpi-value"><?= (int) ($resumenAsistencia['presentes'] ?? 0) ?></div></article>
    <article class="kpi-card"><div class="kpi-label">Ausentes</div><div class="kpi-value"><?= (int) ($resumenAsistencia['ausentes'] ?? 0) ?></div></article>
  </div>

  <div class="visitor-breakdown print-visitor-breakdown">Miembros en lista: <strong><?= (int) ($resumenAsistencia['miembros'] ?? 0) ?></strong> · Visitantes: <strong><?= (int) ($resumenAsistencia['visitantes'] ?? 0) ?></strong> · Visitantes presentes: <strong><?= (int) ($resumenAsistencia['visitantes_presentes'] ?? 0) ?></strong></div>
  <div class="table-wrap">
    <table>
      <thead>
      <tr>
        <th>No.</th>
        <th>Participante</th>
        <th>Tipo</th>
        <th>Edad</th>
        <th>Familia</th>
        <th>Asistió</th>
        <th>Observación</th>
        <th>Firma</th>
      </tr>
      </thead>
      <tbody>
      <?php foreach ($participantes as $indice => $p): ?>
        <tr>
          <td><?= $indice + 1 ?></td>
          <td><?= e(trim($p['nombres'] . ' ' . $p['apellidos'])) ?></td>
          <td><?= e($p['tipo'] ?? 'Miembro') ?></td>
          <td><?= isset($p['edad']) ? (int)$p['edad'] : '—' ?></td>
          <td><?= e($p['nombre_familia'] ?? '—') ?></td>
          <td><?= $p['asistio'] === null ? 'Pendiente' : ((int) $p['asistio'] === 1 ? 'Sí' : 'No') ?></td>
          <td><?= e($p['observacion'] ?? '') ?></td>
          <td style="min-width:130px"></td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$participantes): ?>
        <tr><td colspan="8" class="empty">No hay participantes cargados para este evento.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</section>
