<div class="page-heading">
  <div>
    <div class="eyebrow">GESTIÓN DE EVENTOS</div>
    <h1><?= e($titulo) ?></h1>
    <p>Un único registro para organizar la actividad. Al guardarla, podrás pasar lista y generar el reporte de asistencia.</p>
  </div>
  <a class="btn" href="<?= e(ruta('eventos')) ?>">Volver a eventos</a>
</div>

<section class="panel form-card event-form-panel">
  <form method="post" action="<?= e(ruta('eventos', 'guardar')) ?>" enctype="multipart/form-data">
    <input type="hidden" name="csrf" value="<?= e(tokenCsrf()) ?>">
    <input type="hidden" name="id" value="<?= (int) ($r['id_evento'] ?? 0) ?>">
    <div class="event-form-section">
      <div class="event-section-heading"><span class="event-step">01</span><div><h2>Información general</h2><p>Nombre, responsable y propósito del encuentro.</p></div></div>
      <div class="form-grid">
        <div class="form-field col-2">
          <label for="ev-nombre">Nombre del evento *</label>
          <input id="ev-nombre" class="input" name="nombre" required maxlength="150" placeholder="Ej. Retiro de hombres" value="<?= e($r['nombre'] ?? '') ?>">
        </div>
        <div class="form-field">
          <label for="ev-tipo">Tipo de actividad</label>
          <select id="ev-tipo" class="select" name="tipo_evento">
            <?php foreach (['General', 'Culto', 'Reunión', 'Capacitación', 'Retiro', 'Grupo pequeño', 'Servicio', 'Convivio', 'Otro'] as $tipo): ?>
              <option value="<?= e($tipo) ?>" <?= ($r['tipo_evento'] ?? 'General') === $tipo ? 'selected' : '' ?>><?= e($tipo) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-field">
          <label for="ev-coordinador">Líder / coordinador</label>
          <input id="ev-coordinador" class="input" name="coordinador" maxlength="150" list="coordinadores-evento" placeholder="Nombre del responsable" value="<?= e(!empty($r['coordinador']) ? $r['coordinador'] : ($r['coordinador_visible'] ?? '')) ?>">
          <datalist id="coordinadores-evento">
            <?php foreach ($miembros as $miembro): ?>
              <option value="<?= e(trim($miembro['nombres'] . ' ' . $miembro['apellidos'])) ?>"></option>
            <?php endforeach; ?>
          </datalist>
          <small>Puedes seleccionar un miembro existente o escribir otro responsable.</small>
        </div>
        <div class="form-field col-2">
          <label for="ev-descripcion">Descripción del evento</label>
          <textarea id="ev-descripcion" class="input" name="descripcion" rows="3" maxlength="255" placeholder="Objetivo, detalles importantes y otras indicaciones..."><?= e($r['descripcion'] ?? '') ?></textarea>
        </div>
      </div>
    </div>

    <div class="event-form-section">
      <div class="event-section-heading"><span class="event-step">02</span><div><h2>Fecha y ubicación</h2><p>Indica cuándo y dónde se desarrollará la actividad.</p></div></div>
      <div class="form-grid">
        <div class="form-field">
          <label for="ev-fecha">Fecha del evento *</label>
          <input id="ev-fecha" class="input" type="date" name="fecha" required value="<?= e($r['fecha'] ?? '') ?>">
        </div>
        <div class="form-field">
          <label for="ev-lugar">Lugar</label>
          <input id="ev-lugar" class="input" name="lugar" maxlength="150" placeholder="Iglesia, salón o ubicación" value="<?= e($r['lugar'] ?? '') ?>">
        </div>
        <div class="form-field">
          <label for="ev-inicio">Hora de inicio</label>
          <input id="ev-inicio" class="input" type="time" name="hora_inicio" value="<?= e($r['hora_inicio'] ?? '') ?>">
        </div>
        <div class="form-field">
          <label for="ev-fin">Hora de finalización</label>
          <input id="ev-fin" class="input" type="time" name="hora_fin" value="<?= e($r['hora_fin'] ?? '') ?>">
        </div>
        <div class="form-field col-2">
          <label for="ev-estado">Estado del evento</label>
          <select id="ev-estado" class="select" name="estado">
            <?php foreach (['Programado', 'Realizado', 'Cancelado'] as $v): ?>
              <option value="<?= e($v) ?>" <?= ($r['estado'] ?? 'Programado') === $v ? 'selected' : '' ?>><?= e($v) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
    </div>

    <div class="event-form-section">
      <div class="event-section-heading"><span class="event-step">03</span><div><h2>Imagen de referencia</h2><p>Opcional. Agrega un afiche o fotografía que permita identificar rápidamente el evento.</p></div></div>
      <div class="event-image-form">
        <?php if (!empty($r['imagen_evento'])): ?>
          <div class="event-image-preview"><img src="<?= e($r['imagen_evento']) ?>" alt="Imagen actual de <?= e($r['nombre'] ?? 'evento') ?>"></div>
          <label class="event-image-remove"><input type="checkbox" name="quitar_imagen" value="1"> Quitar imagen actual</label>
        <?php endif; ?>
        <div class="form-field">
          <label for="ev-imagen"><?= empty($r['imagen_evento']) ? 'Seleccionar imagen' : 'Reemplazar imagen (opcional)' ?></label>
          <input id="ev-imagen" class="input" name="imagen_evento" type="file" accept="image/png,image/jpeg,image/webp">
          <small>Formatos JPG, PNG o WEBP · Máximo 3 MB.</small>
        </div>
      </div>
    </div>

    <div class="form-actions">
      <a class="btn" href="<?= e(ruta('eventos')) ?>">Cancelar</a>
      <button class="btn btn-primary" type="submit">Guardar evento</button>
    </div>
  </form>
</section>
