<div class="page-heading">
  <div>
    <div class="eyebrow">SEMANA 7 · EVENTOS Y ASISTENCIA</div>
    <h1>Gestión de eventos y asistencia</h1>
    <p>Organiza cada evento con su coordinador, lugar e imagen. Luego registra y consulta la asistencia desde el mismo evento.</p>
  </div>
  <?php if (puedeGestionar()): ?>
    <a class="btn btn-primary" href="<?= e(ruta('eventos', 'nuevo')) ?>">+ Crear evento</a>
  <?php endif; ?>
</div>

<div class="summary-grid">
  <article class="kpi-card">
    <div class="kpi-label">Eventos programados</div>
    <div class="kpi-value"><?= (int) ($resumen['programados'] ?? 0) ?></div>
    <p>Actividades pendientes de cerrar.</p>
  </article>
  <article class="kpi-card">
    <div class="kpi-label">Eventos realizados</div>
    <div class="kpi-value"><?= (int) ($resumen['realizados'] ?? 0) ?></div>
    <p>Actividades completadas.</p>
  </article>
  <article class="kpi-card">
    <div class="kpi-label">Presentes registrados este mes</div>
    <div class="kpi-value"><?= (int) ($resumen['asistencias_mes'] ?? 0) ?></div>
    <p>Personas marcadas como presentes este mes.</p>
  </article>
  <article class="kpi-card kpi-highlight">
    <div class="kpi-label">Próximo evento</div>
    <?php if (!empty($resumen['proximo'])): ?>
      <div class="kpi-title"><?= e($resumen['proximo']['nombre']) ?></div>
      <p><?= e($resumen['proximo']['fecha']) ?><?= !empty($resumen['proximo']['hora_inicio']) ? ' · ' . e(substr((string)$resumen['proximo']['hora_inicio'], 0, 5)) : '' ?></p>
    <?php else: ?>
      <div class="kpi-title">Sin agenda próxima</div>
      <p>No hay eventos futuros programados.</p>
    <?php endif; ?>
  </article>
</div>

<form method="get" action="index.php" class="toolbar panel compact-panel">
  <input type="hidden" name="modulo" value="eventos">
  <label class="form-field toolbar-field">
    <span>Buscar</span>
    <input class="input" name="buscar" value="<?= e($buscar) ?>" placeholder="Evento, coordinador o lugar">
  </label>
  <label class="form-field toolbar-field">
    <span>Estado</span>
    <select class="select" name="estado">
      <option value="">Todos</option>
      <?php foreach (['Programado', 'Realizado', 'Cancelado'] as $opcion): ?>
        <option value="<?= e($opcion) ?>" <?= $estado === $opcion ? 'selected' : '' ?>><?= e($opcion) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <label class="form-field toolbar-field">
    <span>Mes</span>
    <input class="input" type="month" name="mes" value="<?= e($mes) ?>">
  </label>
  <button class="btn btn-primary" type="submit">Filtrar</button>
  <a class="btn" href="<?= e(ruta('eventos')) ?>">Limpiar</a>
</form>

<section class="panel event-panel">
  <div class="tagline section-head">
    <div><h2>Eventos registrados</h2><p>Cada evento tiene sus propios asistentes y su lista imprimible.</p></div>
    <span class="event-count"><?= count($filas) ?> evento(s) mostrado(s)</span>
  </div>
  <div class="events-feed">
    <?php foreach ($filas as $f): ?>
      <article class="event-entry">
        <div class="event-thumb">
          <?php if (!empty($f['imagen_evento'])): ?>
            <img src="<?= e($f['imagen_evento']) ?>" alt="Imagen de <?= e($f['nombre']) ?>" loading="lazy">
          <?php else: ?>
            <div class="event-no-image" aria-label="Evento sin imagen"><span>📅</span><small>Sin imagen</small></div>
          <?php endif; ?>
        </div>
        <div class="event-entry-body">
          <div class="event-entry-top">
            <span class="event-type"><?= e($f['tipo_evento'] ?: 'General') ?></span>
            <span class="badge <?= $f['estado']==='Cancelado' ? 'inactivo' : '' ?>"><?= e($f['estado']) ?></span>
          </div>
          <h3><?= e($f['nombre']) ?></h3>
          <?php if (!empty($f['descripcion'])): ?><p class="event-entry-description"><?= e($f['descripcion']) ?></p><?php endif; ?>
          <div class="event-info-grid">
            <span><strong>Fecha</strong><?= e($f['fecha']) ?></span>
            <span><strong>Horario</strong><?= !empty($f['hora_inicio']) ? e(substr((string)$f['hora_inicio'], 0, 5)) : 'Por definir' ?><?= !empty($f['hora_fin']) ? ' – ' . e(substr((string)$f['hora_fin'], 0, 5)) : '' ?></span>
            <span><strong>Lugar</strong><?= e($f['lugar'] ?: 'Por confirmar') ?></span>
            <span><strong>Coordinador</strong><?= e($f['coordinador_visible'] ?: 'Por asignar') ?></span>
          </div>
          <div class="event-entry-footer">
            <span class="attendance-count"><strong><?= (int)$f['presentes'] ?></strong> presentes / <strong><?= (int)$f['registrados'] ?></strong> registrados</span>
            <div class="row-actions row-actions-wrap">
              <?php if (puedeGestionar()): ?>
                <a class="btn btn-small" href="<?= e(ruta('eventos', 'editar', ['id'=>$f['id_evento']])) ?>">Editar evento</a>
                <a class="btn btn-small btn-primary" href="<?= e(ruta('eventos', 'asistencia', ['id'=>$f['id_evento']])) ?>">Registrar asistencia</a>
              <?php endif; ?>
              <a class="btn btn-small" href="<?= e(ruta('eventos', 'lista', ['id'=>$f['id_evento']])) ?>">Ver / imprimir lista</a>
            </div>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
    <?php if (!$filas): ?>
      <div class="event-empty"><strong>No se encontraron eventos.</strong><p>Prueba con otros filtros o registra una nueva actividad.</p></div>
    <?php endif; ?>
  </div>
</section>
