<div class="page-heading">
  <div>
    <div class="eyebrow">SEMANA 7 · CONTROL DE ASISTENCIA</div>
    <h1>Asistencia a eventos</h1>
    <p>Selecciona una actividad creada previamente para marcar presentes, registrar observaciones o imprimir su lista.</p>
  </div>
  <?php if (puedeGestionar()): ?>
    <a class="btn btn-primary" href="<?= e(ruta('eventos','nuevo')) ?>">+ Crear evento</a>
  <?php endif; ?>
</div>

<div class="summary-grid summary-grid-3">
  <article class="kpi-card"><div class="kpi-label">Eventos programados</div><div class="kpi-value"><?= (int)$resumen['programados'] ?></div></article>
  <article class="kpi-card"><div class="kpi-label">Eventos realizados</div><div class="kpi-value"><?= (int)$resumen['realizados'] ?></div></article>
  <article class="kpi-card"><div class="kpi-label">Asistentes presentes este mes</div><div class="kpi-value"><?= (int)$resumen['asistencias_mes'] ?></div></article>
</div>

<form method="get" action="index.php" class="toolbar panel compact-panel">
  <input type="hidden" name="modulo" value="eventos">
  <input type="hidden" name="panel" value="asistencia">
  <label class="form-field toolbar-field"><span>Buscar evento</span><input class="input" name="buscar" value="<?= e($buscar) ?>" placeholder="Nombre, lugar o coordinador"></label>
  <label class="form-field toolbar-field">
    <span>Estado</span>
    <select class="select" name="estado">
      <option value="">Todos</option>
      <?php foreach (['Programado','Realizado','Cancelado'] as $opcion): ?>
        <option value="<?= e($opcion) ?>" <?= $estado===$opcion ? 'selected' : '' ?>><?= e($opcion) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <label class="form-field toolbar-field"><span>Mes</span><input type="month" class="input" name="mes" value="<?= e($mes) ?>"></label>
  <button class="btn btn-primary" type="submit">Filtrar</button>
  <a class="btn" href="<?= e(ruta('eventos','index',['panel'=>'asistencia'])) ?>">Limpiar</a>
</form>

<section class="panel event-panel">
  <div class="tagline section-head"><div><h2>Eventos disponibles para asistencia</h2><p>Los eventos anteriores y realizados permanecen accesibles para consultar su historial.</p></div></div>
  <div class="events-feed">
    <?php foreach ($filas as $f): ?>
      <article class="attendance-event-row">
        <div class="attendance-event-art">
          <?php if (!empty($f['imagen_evento'])): ?>
            <img src="<?= e($f['imagen_evento']) ?>" alt="Imagen de <?= e($f['nombre']) ?>" loading="lazy">
          <?php else: ?>
            <span aria-hidden="true">📅</span>
          <?php endif; ?>
        </div>
        <div class="attendance-event-info">
          <strong><?= e($f['nombre']) ?></strong>
          <p><?= e($f['fecha']) ?><?= !empty($f['hora_inicio']) ? ' · ' . e(substr((string)$f['hora_inicio'], 0, 5)) : '' ?> · <?= e($f['lugar'] ?: 'Lugar por confirmar') ?></p>
          <p>Coordinador: <?= e($f['coordinador_visible'] ?: 'Por asignar') ?></p>
        </div>
        <div class="attendance-event-result">
          <strong><?= (int)$f['presentes'] ?> / <?= (int)$f['registrados'] ?></strong>
          <span>Presentes / registros</span>
        </div>
        <div class="row-actions row-actions-wrap attendance-event-buttons">
          <?php if (puedeGestionar()): ?>
            <a class="btn btn-small btn-primary" href="<?= e(ruta('eventos','asistencia',['id'=>$f['id_evento']])) ?>">Pasar lista</a>
          <?php endif; ?>
          <a class="btn btn-small" href="<?= e(ruta('eventos','lista',['id'=>$f['id_evento']])) ?>">Ver lista</a>
        </div>
      </article>
    <?php endforeach; ?>
    <?php if (!$filas): ?>
      <div class="event-empty"><strong>Sin eventos para mostrar.</strong><p>Crea primero una actividad en el módulo Eventos.</p></div>
    <?php endif; ?>
  </div>
</section>
