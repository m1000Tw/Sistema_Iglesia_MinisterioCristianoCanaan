<?php
$vistaAsistencia = ($vistaAsistencia ?? 'miembros') === 'visitantes' ? 'visitantes' : 'miembros';
$idEvento = (int)$evento['id_evento'];
?>
<div class="page-heading">
  <div>
    <div class="eyebrow">CONTROL DE ASISTENCIA</div>
    <h1><?= e($evento['nombre']) ?></h1>
    <p><?= e($evento['fecha']) ?><?= !empty($evento['hora_inicio']) ? ' · ' . e(substr((string)$evento['hora_inicio'], 0, 5)) : '' ?> · <?= e($evento['lugar'] ?? 'Lugar por definir') ?></p>
  </div>
  <div class="page-actions">
    <a class="btn" href="<?= e(ruta('eventos', 'lista', ['id' => $idEvento])) ?>">Ver lista</a>
    <a class="btn" href="<?= e(ruta('eventos', 'exportar', ['id' => $idEvento, 'formato' => 'pdf'])) ?>">PDF</a>
    <a class="btn" href="<?= e(ruta('eventos', 'exportar', ['id' => $idEvento, 'formato' => 'xlsx'])) ?>">Excel</a>
    <a class="btn" href="<?= e(ruta('eventos','index',['panel'=>'asistencia'])) ?>">Volver</a>
  </div>
</div>

<div class="event-attendance-overview">
  <?php if (!empty($evento['imagen_evento'])): ?>
    <img src="<?= e($evento['imagen_evento']) ?>" alt="Foto del evento" class="event-attendance-image">
  <?php endif; ?>
  <div>
    <strong><?= e($evento['nombre']) ?></strong>
    <p>Coordinador: <?= e($evento['coordinador_visible'] ?: 'Por asignar') ?></p>
    <p>Controla las asistencias de miembros y visitantes por separado, sin duplicar el padrón.</p>
  </div>
</div>

<div class="summary-grid summary-grid-3">
  <article class="kpi-card"><div class="kpi-label">Registros cargados</div><div class="kpi-value"><?= (int) ($resumenAsistencia['registrados'] ?? 0) ?></div></article>
  <article class="kpi-card"><div class="kpi-label">Presentes</div><div class="kpi-value"><?= (int) ($resumenAsistencia['presentes'] ?? 0) ?></div></article>
  <article class="kpi-card"><div class="kpi-label">Ausentes</div><div class="kpi-value"><?= (int) ($resumenAsistencia['ausentes'] ?? 0) ?></div></article>
</div>

<nav class="attendance-tabs" aria-label="Tipo de asistentes">
  <a class="attendance-tab <?= $vistaAsistencia === 'miembros' ? 'is-active' : '' ?>"
     href="<?= e(ruta('eventos', 'asistencia', ['id' => $idEvento, 'vista' => 'miembros'])) ?>"
     <?= $vistaAsistencia === 'miembros' ? 'aria-current="page"' : '' ?>>
    <span class="attendance-tab-title">👥 Miembros de la iglesia</span>
    <small><?= (int)($resumenAsistencia['miembros'] ?? 0) ?> con asistencia registrada · padrón oficial</small>
  </a>
  <a class="attendance-tab <?= $vistaAsistencia === 'visitantes' ? 'is-active' : '' ?>"
     href="<?= e(ruta('eventos', 'asistencia', ['id' => $idEvento, 'vista' => 'visitantes'])) ?>"
     <?= $vistaAsistencia === 'visitantes' ? 'aria-current="page"' : '' ?>>
    <span class="attendance-tab-title">🧑‍🤝‍🧑 Visitantes</span>
    <small><?= (int)($resumenAsistencia['visitantes'] ?? 0) ?> inscritos · registro ocasional</small>
  </a>
</nav>

<?php if ($vistaAsistencia === 'miembros'): ?>
  <form method="get" action="index.php" class="toolbar panel compact-panel attendance-filter">
    <input type="hidden" name="modulo" value="eventos">
    <input type="hidden" name="accion" value="asistencia">
    <input type="hidden" name="id" value="<?= $idEvento ?>">
    <input type="hidden" name="vista" value="miembros">
    <label class="form-field toolbar-field">
      <span>Buscar miembro</span>
      <input class="input" name="buscar" value="<?= e($buscar) ?>" placeholder="Nombre, apellido o familia">
    </label>
    <button class="btn btn-primary" type="submit">Buscar</button>
    <a class="btn" href="<?= e(ruta('eventos', 'asistencia', ['id' => $idEvento, 'vista' => 'miembros'])) ?>">Restablecer</a>
  </form>

  <section class="panel attendance-section">
    <div class="tagline section-head">
      <div><h2>Lista de miembros</h2><p>Marca quién asistió y guarda observaciones. Solo aparecen los miembros activos de la iglesia.</p></div>
      <span class="pill"><?= count($participantes) ?> en pantalla</span>
    </div>
    <form method="post" action="<?= e(ruta('eventos', 'guardarAsistencia')) ?>" class="attendance-save-form">
      <input type="hidden" name="csrf" value="<?= e(tokenCsrf()) ?>">
      <input type="hidden" name="id_evento" value="<?= $idEvento ?>">
      <input type="hidden" name="vista" value="miembros">
      <div class="attendance-toolbar">
        <button class="btn" type="button" data-attendance-all>Marcar todos</button>
        <button class="btn" type="button" data-attendance-none>Desmarcar todos</button>
        <?php if (puedeGestionar()): ?><button class="btn btn-primary" type="submit">Guardar asistencia de miembros</button><?php endif; ?>
      </div>
      <div class="attendance-list">
        <?php foreach ($participantes as $p): ?>
          <article class="attendance-item">
            <input type="hidden" name="miembros[]" value="<?= (int)$p['id_miembro'] ?>">
            <label class="attendance-check">
              <input class="attendance-toggle" type="checkbox" name="asistio[<?= (int)$p['id_miembro'] ?>]" <?= (int)($p['asistio'] ?? 0) === 1 ? 'checked' : '' ?>>
              <span class="attendance-name"><?= e(trim($p['nombres'] . ' ' . $p['apellidos'])) ?></span>
            </label>
            <div class="attendance-meta"><?= e($p['nombre_familia'] ?? 'Sin familia') ?></div>
            <input class="input" name="observacion[<?= (int)$p['id_miembro'] ?>]" value="<?= e($p['observacion'] ?? '') ?>" placeholder="Observación opcional" maxlength="255">
          </article>
        <?php endforeach; ?>
        <?php if (!$participantes): ?><div class="empty">No hay miembros disponibles con ese filtro.</div><?php endif; ?>
      </div>
    </form>
    <p class="attendance-next-step">¿Asistió alguien que no es miembro? <a href="<?= e(ruta('eventos', 'asistencia', ['id'=>$idEvento, 'vista'=>'visitantes'])) ?>">Abrir registro de visitantes</a>.</p>
  </section>
<?php else: ?>
  <section class="panel visitor-register-panel attendance-section">
    <div class="tagline section-head">
      <div><h2>Registrar asistentes visitantes</h2><p>Escribe una persona por fila. Las filas vacías no se guardan. No se crea ninguna membresía.</p></div>
      <span class="pill">Ingreso rápido</span>
    </div>
    <?php if (!$visitantesHabilitados): ?>
      <div class="alert alert-error">Primero importa <strong>database/SEMANA9_VISITANTES.sql</strong> desde phpMyAdmin.</div>
    <?php elseif (!$visitantesEdadHabilitada): ?>
      <div class="alert alert-error">Para registrar edades, importa <strong>database/SEMANA9_ACTUALIZACION_EDAD.sql</strong> en <strong>iglesia_db</strong>. Se conservan los visitantes anteriores.</div>
    <?php elseif (!puedeGestionar()): ?>
      <p class="help">Para registrar visitantes necesitas permisos de administrador o gestor.</p>
    <?php else: ?>
      <form method="post" action="<?= e(ruta('eventos','registrarVisitante')) ?>" id="visitor-batch-form" novalidate>
        <input type="hidden" name="csrf" value="<?= e(tokenCsrf()) ?>">
        <input type="hidden" name="id_evento" value="<?= $idEvento ?>">
        <input type="hidden" name="modo" value="multiple">
        <div class="visitor-grid-head" aria-hidden="true"><span>Nombres *</span><span>Apellidos *</span><span>Edad *</span><span>Teléfono <small>(opcional)</small></span><span>Observación <small>(opcional)</small></span><span></span></div>
        <div id="visitor-rows" class="visitor-rows">
          <?php for ($i = 0; $i < 3; $i++): ?>
            <div class="visitor-entry-row" data-visitor-row>
              <label><span>Nombres</span><input class="input" name="visitantes_nuevos[<?= $i ?>][nombres]" placeholder="Nombres" maxlength="100" autocomplete="off" data-new-required></label>
              <label><span>Apellidos</span><input class="input" name="visitantes_nuevos[<?= $i ?>][apellidos]" placeholder="Apellidos" maxlength="100" autocomplete="off" data-new-required></label>
              <label><span>Edad</span><input class="input visitor-age-input" type="number" min="0" max="120" step="1" inputmode="numeric" name="visitantes_nuevos[<?= $i ?>][edad]" placeholder="Años" data-new-required></label>
              <label><span>Teléfono opcional</span><input class="input" type="tel" name="visitantes_nuevos[<?= $i ?>][telefono]" placeholder="Opcional" maxlength="20" autocomplete="off"></label>
              <label><span>Observación opcional</span><input class="input" name="visitantes_nuevos[<?= $i ?>][observacion]" placeholder="Opcional" maxlength="255"></label>
              <button type="button" class="visitor-remove-btn" aria-label="Quitar fila" data-remove-visitor title="Quitar fila">×</button>
            </div>
          <?php endfor; ?>
        </div>
        <template id="visitor-row-template">
          <div class="visitor-entry-row" data-visitor-row>
            <label><span>Nombres</span><input class="input" name="visitantes_nuevos[__ROW__][nombres]" placeholder="Nombres" maxlength="100" autocomplete="off" data-new-required></label>
            <label><span>Apellidos</span><input class="input" name="visitantes_nuevos[__ROW__][apellidos]" placeholder="Apellidos" maxlength="100" autocomplete="off" data-new-required></label>
            <label><span>Edad</span><input class="input visitor-age-input" type="number" min="0" max="120" step="1" inputmode="numeric" name="visitantes_nuevos[__ROW__][edad]" placeholder="Años" data-new-required></label>
            <label><span>Teléfono opcional</span><input class="input" type="tel" name="visitantes_nuevos[__ROW__][telefono]" placeholder="Opcional" maxlength="20" autocomplete="off"></label>
            <label><span>Observación opcional</span><input class="input" name="visitantes_nuevos[__ROW__][observacion]" placeholder="Opcional" maxlength="255"></label>
            <button type="button" class="visitor-remove-btn" aria-label="Quitar fila" data-remove-visitor title="Quitar fila">×</button>
          </div>
        </template>
        <div class="visitor-form-actions">
          <button type="button" class="btn" data-add-visitor>+ Agregar fila</button>
          <span class="help">Edad al registrarse (0 a 120 años) · Teléfono siempre opcional</span>
          <button class="btn btn-primary" type="submit">Guardar visitantes presentes</button>
        </div>
        <p class="visitor-form-error" id="visitor-form-error" role="alert" hidden></p>
      </form>
    <?php endif; ?>
  </section>

  <?php if ($visitantesHabilitados && puedeGestionar()): ?>
    <section class="panel visitor-return-panel attendance-section">
      <div class="tagline section-head"><div><h2>Visitante que regresa</h2><p>Selecciona un registro existente para reutilizarlo, sin duplicar su historial.</p></div></div>
      <form method="post" action="<?= e(ruta('eventos', 'registrarVisitante')) ?>" class="visitor-return-form">
        <input type="hidden" name="csrf" value="<?= e(tokenCsrf()) ?>">
        <input type="hidden" name="id_evento" value="<?= $idEvento ?>">
        <input type="hidden" name="modo" value="existente">
        <label class="form-field"><span class="field-label">Buscar en visitantes anteriores</span>
          <select name="id_visitante" class="select" required <?= !$visitantesDisponibles ? 'disabled' : '' ?>>
            <option value="">Seleccionar visitante registrado...</option>
            <?php foreach ($visitantesDisponibles as $v): ?>
              <option value="<?= (int)$v['id_visitante'] ?>"><?= e($v['nombres'].' '.$v['apellidos'].(isset($v['edad']) ? ' · '.$v['edad'].' años' : '').($v['telefono'] ? ' · '.$v['telefono'] : '').' · '.(int)$v['veces_registrado'].' evento(s)') ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <button type="submit" class="btn btn-primary" <?= !$visitantesDisponibles ? 'disabled' : '' ?>>Agregar como presente</button>
      </form>
    </section>
  <?php endif; ?>

  <section class="panel attendance-section visitor-list-panel">
    <div class="tagline section-head">
      <div><h2>Visitantes inscritos en este evento</h2><p>Revisa los registros guardados, modifica su asistencia y deja observaciones.</p></div>
      <span class="pill"><?= (int)($resumenAsistencia['visitantes'] ?? 0) ?> inscritos</span>
    </div>
    <form method="get" action="index.php" class="toolbar attendance-visitor-search">
      <input type="hidden" name="modulo" value="eventos"><input type="hidden" name="accion" value="asistencia"><input type="hidden" name="id" value="<?= $idEvento ?>"><input type="hidden" name="vista" value="visitantes">
      <input class="input" type="search" name="buscar" value="<?= e($buscar) ?>" placeholder="Buscar visitante por nombre o teléfono">
      <button class="btn" type="submit">Buscar</button>
      <a class="btn" href="<?= e(ruta('eventos','asistencia',['id'=>$idEvento,'vista'=>'visitantes'])) ?>">Limpiar</a>
    </form>
    <form method="post" action="<?= e(ruta('eventos','guardarAsistencia')) ?>" class="attendance-save-form">
      <input type="hidden" name="csrf" value="<?= e(tokenCsrf()) ?>"><input type="hidden" name="id_evento" value="<?= $idEvento ?>"><input type="hidden" name="vista" value="visitantes">
      <?php if ($visitantesActivos): ?>
        <div class="attendance-toolbar">
          <button class="btn" type="button" data-attendance-all>Marcar todos</button>
          <button class="btn" type="button" data-attendance-none>Desmarcar todos</button>
          <?php if (puedeGestionar()): ?><button class="btn btn-primary" type="submit">Guardar asistencia de visitantes</button><?php endif; ?>
        </div>
      <?php endif; ?>
      <div class="attendance-list">
        <?php foreach ($visitantesActivos as $v): ?>
          <article class="attendance-item attendance-visitor">
            <input type="hidden" name="visitantes[]" value="<?= (int)$v['id_visitante'] ?>">
            <label class="attendance-check"><input class="attendance-toggle" type="checkbox" name="asistio_visitante[<?= (int)$v['id_visitante'] ?>]" <?= (int)$v['asistio'] === 1 ? 'checked' : '' ?>>
              <span class="attendance-name"><?= e(trim($v['nombres'].' '.$v['apellidos'])) ?></span></label>
            <div class="attendance-meta"><?= isset($v['edad']) ? (int)$v['edad'].' años' : 'Edad no registrada' ?> · <?= e($v['telefono'] ?: 'Sin teléfono') ?></div>
            <input class="input" name="observacion_visitante[<?= (int)$v['id_visitante'] ?>]" value="<?= e($v['observacion'] ?? '') ?>" placeholder="Observación opcional" maxlength="255">
          </article>
        <?php endforeach; ?>
        <?php if (!$visitantesActivos): ?><div class="empty">Aún no hay visitantes inscritos para mostrar con este filtro.</div><?php endif; ?>
      </div>
    </form>
  </section>
<?php endif; ?>
<script src="js/asistencia.js?v=20261111-2" defer></script>
