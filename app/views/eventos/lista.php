<div class="page-heading print-hide">
  <div>
    <div class="eyebrow">LISTA GENERADA</div>
    <h1>Lista de asistencia</h1>
    <p>Imprime o guarda esta hoja para el control físico del evento.</p>
  </div>
  <div class="page-actions">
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

  <div class="summary-grid summary-grid-3 print-summary">
    <article class="kpi-card"><div class="kpi-label">Registros</div><div class="kpi-value"><?= (int) ($resumenAsistencia['registrados'] ?? 0) ?></div></article>
    <article class="kpi-card"><div class="kpi-label">Presentes</div><div class="kpi-value"><?= (int) ($resumenAsistencia['presentes'] ?? 0) ?></div></article>
    <article class="kpi-card"><div class="kpi-label">Ausentes</div><div class="kpi-value"><?= (int) ($resumenAsistencia['ausentes'] ?? 0) ?></div></article>
  </div>

  <div class="table-wrap">
    <table>
      <thead>
      <tr>
        <th>No.</th>
        <th>Miembro</th>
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
          <td><?= e($p['nombre_familia'] ?? '—') ?></td>
          <td><?= $p['asistio'] === null ? 'Pendiente' : ((int) $p['asistio'] === 1 ? 'Sí' : 'No') ?></td>
          <td><?= e($p['observacion'] ?? '') ?></td>
          <td style="min-width:130px"></td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$participantes): ?>
        <tr><td colspan="6" class="empty">No hay participantes cargados para este evento.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</section>
