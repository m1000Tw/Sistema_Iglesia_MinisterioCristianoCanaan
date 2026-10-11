<?php
$editando = !empty($miembro['id_miembro']);
$get = static fn(string $campo, string $default = ''): string => (string) ($miembro[$campo] ?? $default);
?>
<section class="page-heading"><div><div class="eyebrow">GESTIÓN DE MIEMBROS</div><h1><?= $editando ? 'Editar miembro' : 'Registrar nuevo miembro' ?></h1><p>Completa los datos personales, de contacto y de vinculación.</p></div><a class="btn" href="<?= e(ruta('miembros')) ?>">← Volver al listado</a></section>
<section class="panel form-card">
<form method="post" action="<?= e(ruta('miembros')) ?>">
<input type="hidden" name="accion" value="guardar"><input type="hidden" name="csrf" value="<?= e(tokenCsrf()) ?>"><input type="hidden" name="id" value="<?= $editando ? (int)$miembro['id_miembro'] : '' ?>">
<div class="form-grid">
  <div class="form-field"><label for="nombres">Nombres *</label><input class="input" id="nombres" name="nombres" required maxlength="100" value="<?= e($get('nombres')) ?>"></div>
  <div class="form-field"><label for="apellidos">Apellidos *</label><input class="input" id="apellidos" name="apellidos" required maxlength="100" value="<?= e($get('apellidos')) ?>"></div>
  <div class="form-field"><label for="fecha_nacimiento">Fecha de nacimiento</label><input class="input" id="fecha_nacimiento" type="date" name="fecha_nacimiento" value="<?= e($get('fecha_nacimiento')) ?>"></div>
  <div class="form-field"><label for="sexo">Sexo</label><select class="select" id="sexo" name="sexo"><option value="">Sin indicar</option><?php foreach (['Masculino','Femenino','Otro','Prefiero no indicar'] as $op): ?><option value="<?= e($op) ?>" <?= $get('sexo') === $op ? 'selected' : '' ?>><?= e($op) ?></option><?php endforeach; ?></select></div>
  <div class="form-field"><label for="telefono">Teléfono</label><input class="input" id="telefono" type="tel" name="telefono" maxlength="20" value="<?= e($get('telefono')) ?>"></div>
  <div class="form-field"><label for="correo">Correo electrónico</label><input class="input" id="correo" type="email" name="correo" maxlength="150" value="<?= e($get('correo')) ?>"></div>
  <div class="form-field col-2"><label for="direccion">Dirección</label><input class="input" id="direccion" name="direccion" maxlength="255" value="<?= e($get('direccion')) ?>"></div>
  <div class="form-field"><label for="fecha_ingreso">Fecha de ingreso</label><input class="input" id="fecha_ingreso" type="date" name="fecha_ingreso" value="<?= e($get('fecha_ingreso')) ?>"></div>
  <div class="form-field"><label for="estado">Estado *</label><select class="select" id="estado" name="estado" required><option value="Activo" <?= $get('estado','Activo') === 'Activo' ? 'selected' : '' ?>>Activo</option><option value="Inactivo" <?= $get('estado','Activo') === 'Inactivo' ? 'selected' : '' ?>>Inactivo</option></select></div>
  <div class="form-field col-2"><label for="id_familia">Familia</label><select class="select" id="id_familia" name="id_familia"><option value="">Sin familia asignada</option><?php foreach ($familias as $f): ?><option value="<?= (int)$f['id_familia'] ?>" <?= (int)$get('id_familia') === (int)$f['id_familia'] ? 'selected' : '' ?>><?= e($f['nombre_familia']) ?><?= (int)$f['estado'] === 0 ? ' (inactiva)' : '' ?></option><?php endforeach; ?></select><small>¿No aparece? Regístrala primero en la sección Familias.</small></div>
  <div class="form-field col-2"><div class="field-label">Ministerios a los que pertenece</div><div class="checkbox-grid"><?php foreach ($ministerios as $ministerio): ?><label><input type="checkbox" name="ministerios[]" value="<?= (int)$ministerio['id_ministerio'] ?>" <?= in_array((int)$ministerio['id_ministerio'], $asignados, true) ? 'checked' : '' ?>> <?= e($ministerio['nombre']) ?><?= (int)$ministerio['estado'] === 0 ? ' (inactivo)' : '' ?></label><?php endforeach; ?></div><?php if (!$ministerios): ?><small>No hay ministerios registrados todavía.</small><?php endif; ?></div>
</div>
<div class="form-actions"><a class="btn" href="<?= e(ruta('miembros')) ?>">Cancelar</a><button class="btn btn-primary" type="submit"><?= $editando ? 'Guardar cambios' : 'Registrar miembro' ?></button></div>
</form>
</section>
