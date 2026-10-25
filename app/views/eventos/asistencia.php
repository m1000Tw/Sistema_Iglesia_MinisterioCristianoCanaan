<div class="page-heading">
  <div>
    <div class="eyebrow">REGISTRO RÁPIDO</div>
    <h1>Asistencia: <?= e($evento['nombre']) ?></h1>
    <p><?= e($evento['fecha']) ?><?= !empty($evento['hora_inicio']) ? ' · ' . e(substr((string)$evento['hora_inicio'], 0, 5)) : '' ?> · <?= e($evento['lugar'] ?? 'Lugar por definir') ?></p>
  </div>
  <div class="page-actions">
    <a class="btn" href="<?= e(ruta('eventos', 'lista', ['id' => $evento['id_evento']])) ?>">Ver lista</a>
    <a class="btn" href="<?= e(ruta('eventos','index',['panel'=>'asistencia'])) ?>">Volver</a>
  </div>
</div>

<div class="event-attendance-overview">
  <?php if (!empty($evento['imagen_evento'])): ?>
    <img src="<?= e($evento['imagen_evento']) ?>" alt="Imagen del evento" class="event-attendance-image">
  <?php endif; ?>
  <div>
    <strong><?= e($evento['nombre']) ?></strong>
    <p>Coordinador: <?= e($evento['coordinador_visible'] ?: 'Por asignar') ?></p>
    <p>En esta sección se registra exclusivamente la asistencia de este evento.</p>
  </div>
</div>

<div class="summary-grid summary-grid-3">
  <article class="kpi-card"><div class="kpi-label">Registros cargados</div><div class="kpi-value"><?= (int) ($resumenAsistencia['registrados'] ?? 0) ?></div></article>
  <article class="kpi-card"><div class="kpi-label">Presentes</div><div class="kpi-value"><?= (int) ($resumenAsistencia['presentes'] ?? 0) ?></div></article>
  <article class="kpi-card"><div class="kpi-label">Ausentes</div><div class="kpi-value"><?= (int) ($resumenAsistencia['ausentes'] ?? 0) ?></div></article>
</div>

<form method="get" action="index.php" class="toolbar panel compact-panel">
  <input type="hidden" name="modulo" value="eventos">
  <input type="hidden" name="accion" value="asistencia">
  <input type="hidden" name="id" value="<?= (int) $evento['id_evento'] ?>">
  <label class="form-field toolbar-field" style="min-width: 260px;">
    <span>Buscar miembro</span>
    <input class="input" name="buscar" value="<?= e($buscar) ?>" placeholder="Nombre, apellido o familia">
  </label>
  <button class="btn btn-primary" type="submit">Buscar</button>
  <a class="btn" href="<?= e(ruta('eventos', 'asistencia', ['id' => $evento['id_evento']])) ?>">Restablecer</a>
</form>

<section class="panel">
  <div class="tagline section-head">
    <div>
      <h2>Control de asistencia</h2>
      <p>Marca rápidamente quién asistió y agrega observaciones cuando sea necesario.</p>
    </div>
    <span class="pill">Evento #<?= (int)$evento['id_evento'] ?></span>
  </div>

  <form method="post" action="<?= e(ruta('eventos', 'guardarAsistencia')) ?>" id="form-asistencia">
    <input type="hidden" name="csrf" value="<?= e(tokenCsrf()) ?>">
    <input type="hidden" name="id_evento" value="<?= (int) $evento['id_evento'] ?>">

    <div class="attendance-toolbar">
      <button class="btn" type="button" id="marcar-todos">Marcar todos</button>
      <button class="btn" type="button" id="limpiar-todos">Limpiar</button>
      <button class="btn btn-primary" type="submit">Guardar asistencia</button>
    </div>

    <div class="attendance-list">
      <?php foreach ($participantes as $p): ?>
        <article class="attendance-item">
          <input type="hidden" name="miembros[]" value="<?= (int) $p['id_miembro'] ?>">
          <label class="attendance-check">
            <input class="attendance-toggle" type="checkbox" name="asistio[<?= (int) $p['id_miembro'] ?>]" <?= (int) ($p['asistio'] ?? 0) === 1 ? 'checked' : '' ?>>
            <span class="attendance-name"><?= e(trim($p['nombres'] . ' ' . $p['apellidos'])) ?></span>
          </label>
          <div class="attendance-meta"><?= e($p['nombre_familia'] ?? 'Sin familia') ?></div>
          <input class="input" name="observacion[<?= (int) $p['id_miembro'] ?>]" value="<?= e($p['observacion'] ?? '') ?>" placeholder="Observación opcional">
        </article>
      <?php endforeach; ?>
      <?php if (!$participantes): ?>
        <div class="empty">No hay miembros disponibles para este evento con el filtro aplicado.</div>
      <?php endif; ?>
    </div>
  </form>
</section>

<script>
  (function () {
    const form = document.getElementById('form-asistencia');
    if (!form) return;
    const toggles = Array.from(form.querySelectorAll('.attendance-toggle'));
    const marcar = document.getElementById('marcar-todos');
    const limpiar = document.getElementById('limpiar-todos');
    if (marcar) marcar.addEventListener('click', () => toggles.forEach(item => item.checked = true));
    if (limpiar) limpiar.addEventListener('click', () => toggles.forEach(item => item.checked = false));
  })();
</script>
