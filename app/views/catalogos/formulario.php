<?php
$esFamilia = $tipo === 'familias';
$editando = isset($registro[$clave]);
$get = static fn(string $c): string => (string)($registro[$c] ?? '');
?>
<section class="page-heading"><div><div class="eyebrow">GESTIÓN DE <?= e(strtoupper($nombreTipo)) ?></div><h1><?= $editando ? 'Editar' : 'Registrar' ?> <?= $esFamilia ? 'familia' : 'ministerio' ?></h1><p>Completa los datos básicos del registro.</p></div><a class="btn" href="<?= e(ruta($tipo)) ?>">← Volver al listado</a></section>
<section class="panel form-card"><form method="post" action="<?= e(ruta($tipo)) ?>">
<input type="hidden" name="accion" value="guardar"><input type="hidden" name="csrf" value="<?= e(tokenCsrf()) ?>"><input type="hidden" name="id" value="<?= $editando ? (int)$registro[$clave] : '' ?>">
<div class="form-grid">
<?php if ($esFamilia): ?>
  <div class="form-field col-2"><label for="nombre_familia">Nombre de la familia *</label><input class="input" id="nombre_familia" name="nombre_familia" maxlength="100" required value="<?= e($get('nombre_familia')) ?>" placeholder="Ej.: Familia Hernández"></div>
  <div class="form-field"><label for="telefono">Teléfono de contacto</label><input class="input" id="telefono" type="tel" name="telefono" maxlength="20" value="<?= e($get('telefono')) ?>"></div>
  <div class="form-field"><label for="direccion">Dirección</label><input class="input" id="direccion" name="direccion" maxlength="255" value="<?= e($get('direccion')) ?>"></div>
<?php else: ?>
  <div class="form-field col-2"><label for="nombre">Nombre del ministerio *</label><input class="input" id="nombre" name="nombre" maxlength="100" required value="<?= e($get('nombre')) ?>" placeholder="Ej.: Ministerio de Jóvenes"></div>
  <div class="form-field"><label for="responsable">Responsable</label><input class="input" id="responsable" name="responsable" maxlength="150" value="<?= e($get('responsable')) ?>"></div>
  <div class="form-field"><label for="descripcion">Descripción</label><input class="input" id="descripcion" name="descripcion" maxlength="255" value="<?= e($get('descripcion')) ?>"></div>
<?php endif; ?>
  <div class="form-field"><label for="estado">Estado</label><select class="select" id="estado" name="estado"><option value="1" <?= $get('estado') !== '0' ? 'selected' : '' ?>>Activo</option><option value="0" <?= $get('estado') === '0' ? 'selected' : '' ?>>Inactivo</option></select></div>
</div><div class="form-actions"><a class="btn" href="<?= e(ruta($tipo)) ?>">Cancelar</a><button class="btn btn-primary" type="submit"><?= $editando ? 'Guardar cambios' : 'Registrar' ?></button></div>
</form></section>
