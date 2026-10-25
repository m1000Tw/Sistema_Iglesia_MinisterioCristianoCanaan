<div class="page-heading">
  <div>
    <div class="eyebrow">GRUPOS PEQUEÑOS</div>
    <h1><?= e($titulo) ?></h1>
    <p>Define líder, horario, lugar y los miembros asignados al grupo.</p>
  </div>
  <a class="btn" href="<?= e(ruta('eventos')) ?>">Volver</a>
</div>

<section class="panel form-card">
  <form method="post" action="<?= e(ruta('eventos', 'guardarGrupo')) ?>">
    <input type="hidden" name="csrf" value="<?= e(tokenCsrf()) ?>">
    <input type="hidden" name="id" value="<?= (int) ($r['id_grupo'] ?? 0) ?>">
    <div class="form-grid">
      <div class="form-field col-2">
        <label>Nombre del grupo *</label>
        <input class="input" name="nombre" required maxlength="120" value="<?= e($r['nombre'] ?? '') ?>">
      </div>
      <div class="form-field">
        <label>Líder</label>
        <input class="input" name="lider" maxlength="120" value="<?= e($r['lider'] ?? '') ?>">
      </div>
      <div class="form-field">
        <label>Día de reunión</label>
        <input class="input" name="dia_reunion" maxlength="30" placeholder="Ejemplo: Miércoles" value="<?= e($r['dia_reunion'] ?? '') ?>">
      </div>
      <div class="form-field">
        <label>Hora de reunión</label>
        <input class="input" type="time" name="hora_reunion" value="<?= e($r['hora_reunion'] ?? '') ?>">
      </div>
      <div class="form-field">
        <label>Lugar</label>
        <input class="input" name="lugar" maxlength="150" value="<?= e($r['lugar'] ?? '') ?>">
      </div>
      <div class="form-field">
        <label>Estado</label>
        <select class="select" name="estado">
          <?php foreach (['Activo', 'Inactivo'] as $v): ?>
            <option value="<?= e($v) ?>" <?= ($r['estado'] ?? 'Activo') === $v ? 'selected' : '' ?>><?= e($v) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-field col-2">
        <label>Descripción</label>
        <textarea class="input" name="descripcion" rows="3" maxlength="255"><?= e($r['descripcion'] ?? '') ?></textarea>
      </div>
      <div class="form-field col-2">
        <label>Miembros asignados</label>
        <div class="checkbox-grid members-grid">
          <?php foreach ($miembros as $miembro): ?>
            <label>
              <input type="checkbox" name="miembros[]" value="<?= (int) $miembro['id_miembro'] ?>" <?= in_array((int) $miembro['id_miembro'], $seleccionados, true) ? 'checked' : '' ?>>
              <span>
                <strong><?= e(trim($miembro['nombres'] . ' ' . $miembro['apellidos'])) ?></strong><br>
                <small><?= e($miembro['nombre_familia'] ?? 'Sin familia') ?></small>
              </span>
            </label>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
    <div class="form-actions">
      <button class="btn btn-primary">Guardar grupo</button>
    </div>
  </form>
</section>
