<?php if(!puedeGestionar()): ?><style>.page-heading>.btn,.row-actions{display:none}</style><?php endif; ?>
<section class="page-heading">
  <div><div class="eyebrow">ADMINISTRACIÓN DE PERSONAS</div><h1>Gestión de miembros</h1><p>Consulta y organiza los registros de los feligreses.</p></div>
  <a class="btn btn-primary" href="<?= e(ruta('miembros','nuevo')) ?>">+ Nuevo miembro</a>
</section>
<section class="panel">
<form class="toolbar" method="get" action="index.php">
  <input type="hidden" name="modulo" value="miembros">
  <input class="input" type="search" name="buscar" placeholder="Buscar por nombre, contacto o familia..." value="<?= e($buscar) ?>">
  <select class="select" name="estado"><option value="">Todos los estados</option><option value="Activo" <?= $estado === 'Activo' ? 'selected' : '' ?>>Activo</option><option value="Inactivo" <?= $estado === 'Inactivo' ? 'selected' : '' ?>>Inactivo</option></select>
  <button class="btn btn-primary" type="submit">Buscar</button>
  <a class="btn" href="<?= e(ruta('miembros')) ?>">Limpiar</a>
</form>
<div class="tagline"><h2>Listado de miembros</h2><span class="help"><?= count($filas) ?> registro(s) mostrados · máximo 500</span></div>
<div class="table-wrap"><table><thead><tr><th>MIEMBRO</th><th>CONTACTO</th><th>FAMILIA</th><th>MINISTERIOS</th><th>ESTADO</th><th>ACCIONES</th></tr></thead><tbody>
<?php foreach ($filas as $m): ?>
<tr>
  <td><strong><?= e($m['nombres'] . ' ' . $m['apellidos']) ?></strong><br><span class="muted">ID #<?= (int)$m['id_miembro'] ?></span></td>
  <td><?= e($m['telefono'] ?: '—') ?><br><span class="muted"><?= e($m['correo'] ?: '—') ?></span></td>
  <td><?= e($m['nombre_familia'] ?: 'Sin asignar') ?></td>
  <td><?= e($m['ministerios'] ?: 'Sin asignar') ?></td>
  <td><span class="badge <?= $m['estado'] === 'Activo' ? '' : 'inactivo' ?>"><?= e($m['estado']) ?></span></td>
  <td><div class="row-actions">
    <a class="btn btn-small" href="<?= e(ruta('miembros','editar',['id'=>$m['id_miembro']])) ?>">Editar</a>
    <form method="post" action="<?= e(ruta('miembros')) ?>" data-confirmar="¿Eliminar este miembro? Esta acción no se puede deshacer.">
      <input type="hidden" name="accion" value="eliminar"><input type="hidden" name="csrf" value="<?= e(tokenCsrf()) ?>"><input type="hidden" name="id" value="<?= (int)$m['id_miembro'] ?>">
      <button class="btn btn-small btn-danger" type="submit">Eliminar</button>
    </form></div></td>
</tr>
<?php endforeach; ?>
<?php if (!$filas): ?><tr><td colspan="6" class="empty">No se encontraron miembros. Usa «Nuevo miembro» para registrar el primero.</td></tr><?php endif; ?>
</tbody></table></div>
</section>
