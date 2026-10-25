<section class="page-heading">
  <div><div class="eyebrow">PANEL GENERAL</div><h1>Bienvenido al Sistema Iglesia</h1><p>Control de miembros, inventario, préstamos, usuarios y el nuevo panel de asistencia y eventos.</p></div>
  <?php if(puedeGestionar()):?><a class="btn btn-primary" href="<?= e(ruta('prestamos','nuevo')) ?>">+ Registrar salida</a><?php endif;?>
</section>
<div class="notice"><span class="notice-dot"></span> Base de datos conectada: <strong><?= e($resumen['base_datos']) ?></strong></div>
<div class="stats">
  <?php foreach ([['miembros','Miembros','👤'], ['familias','Familias','👥'], ['ministerios','Ministerios','⛪'], ['equipos','Equipos','🎙️'], ['eventos','Eventos','🗓️'], ['asistencias','Asistencias','✅']] as $item): ?>
    <div class="stat"><div class="stat-icon"><?= e($item[2]) ?></div><div class="stat-value"><?= (int)$resumen[$item[0]] ?></div><div class="stat-label"><?= e($item[1]) ?></div></div>
  <?php endforeach; ?>
</div>
<section class="panel quick-actions"><h2>Accesos rápidos</h2><p>Accede a las operaciones principales y controla los movimientos de la iglesia.</p>
  <div class="action-grid">
    <a href="<?= e(ruta('miembros')) ?>"><strong>Gestión de miembros</strong><span>Registrar, buscar, editar y eliminar feligreses.</span></a>
    <a href="<?= e(ruta('familias')) ?>"><strong>Gestión de familias</strong><span>Organizar grupos familiares y contactos.</span></a>
    <a href="<?= e(ruta('ministerios')) ?>"><strong>Gestión de ministerios</strong><span>Administrar ministerios y responsables.</span></a>
    <a href="<?= e(ruta('inventario')) ?>"><strong>Inventario</strong><span>Control de artículos y existencias disponibles.</span></a>
    <a href="<?= e(ruta('prestamos')) ?>"><strong>Préstamos</strong><span>Registrar entregas y devoluciones con comprobante firmado.</span></a>
    <a href="<?= e(ruta('mantenimientos')) ?>"><strong>Mantenimiento</strong><span>Registrar reparaciones y devolver equipos a disponibilidad.</span></a>
    <a href="<?= e(ruta('reportes')) ?>"><strong>Reportes</strong><span>Salidas de inventario y control por fechas.</span></a>
    <a href="<?= e(ruta('eventos')) ?>"><strong>Eventos</strong><span>Crear actividades con coordinador, horario, lugar e imagen.</span></a>
    <a href="<?= e(ruta('eventos','index',['panel'=>'asistencia'])) ?>"><strong>Asistencia</strong><span>Seleccionar evento, pasar lista e imprimir registros.</span></a>
    <a href="<?= e(ruta('notificaciones')) ?>"><strong>Notificaciones</strong><span>Avisos compartidos por nuevas actividades.</span></a>
    <?php if((Seguridad::usuario()['rol']??'')==='ADMIN'):?><a href="<?= e(ruta('usuarios')) ?>"><strong>Usuarios</strong><span>Accesos y permisos por rol.</span></a><?php endif;?>
  </div>
</section>
