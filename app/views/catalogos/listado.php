<?php if(!puedeGestionar()): ?><style>.page-heading>.btn,.row-actions{display:none}</style><?php endif; ?>
<?php $esFamilia = $tipo === 'familias'; ?>
<section class="page-heading"><div><div class="eyebrow">ORGANIZACIÓN DE LA CONGREGACIÓN</div><h1>Gestión de <?= e($nombreTipo) ?></h1><p><?= $esFamilia ? 'Organiza los grupos familiares y sus datos de contacto.' : 'Administra los ministerios y sus responsables.' ?></p></div><a class="btn btn-primary" href="<?= e(ruta($tipo,'nuevo')) ?>">+ <?= $esFamilia ? 'Nueva familia' : 'Nuevo ministerio' ?></a></section>
<section class="panel">
<form class="toolbar" method="get" action="index.php"><input type="hidden" name="modulo" value="<?= e($tipo) ?>"><input class="input" name="buscar" type="search" placeholder="Buscar por nombre..." value="<?= e($buscar) ?>"><button class="btn btn-primary" type="submit">Buscar</button><a class="btn" href="<?= e(ruta($tipo)) ?>">Limpiar</a></form>
<div class="tagline"><h2>Registros</h2><span class="help"><?= count($filas) ?> registro(s) mostrados</span></div>
<div class="table-wrap"><table><thead><tr><th><?= $esFamilia ? 'FAMILIA' : 'MINISTERIO' ?></th><th><?= $esFamilia ? 'TELÉFONO' : 'RESPONSABLE' ?></th><th><?= $esFamilia ? 'DIRECCIÓN' : 'DESCRIPCIÓN' ?></th><th>ESTADO</th><th>ACCIONES</th></tr></thead><tbody>
<?php foreach ($filas as $r): ?>
  <tr><td><strong><?= e($r[$esFamilia ? 'nombre_familia' : 'nombre']) ?></strong></td><td><?= e($r[$esFamilia ? 'telefono' : 'responsable'] ?: '—') ?></td><td><?= e($r[$esFamilia ? 'direccion' : 'descripcion'] ?: '—') ?></td><td><span class="badge <?= (int)$r['estado'] === 1 ? '' : 'inactivo' ?>"><?= (int)$r['estado'] === 1 ? 'Activo' : 'Inactivo' ?></span></td>
  <td><div class="row-actions"><a class="btn btn-small" href="<?= e(ruta($tipo,'editar',['id'=>$r[$clave]])) ?>">Editar</a>
    <form method="post" action="<?= e(ruta($tipo)) ?>" data-confirmar="¿Eliminar el registro? Esta acción no se puede deshacer."><input type="hidden" name="accion" value="eliminar"><input type="hidden" name="csrf" value="<?= e(tokenCsrf()) ?>"><input type="hidden" name="id" value="<?= (int)$r[$clave] ?>"><button class="btn btn-small btn-danger" type="submit">Eliminar</button></form></div></td></tr>
<?php endforeach; ?>
<?php if (!$filas): ?><tr><td colspan="5" class="empty">Aún no hay registros. Puedes añadir el primero con el botón superior.</td></tr><?php endif; ?>
</tbody></table></div>
</section>
