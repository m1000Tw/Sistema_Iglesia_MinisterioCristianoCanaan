<?php
$acciones = [
  ['modulo' => 'miembros', 'accion' => 'index', 'titulo' => 'Gestión de miembros', 'texto' => 'Registrar, buscar, editar y eliminar feligreses.', 'icono' => '👤'],
  ['modulo' => 'familias', 'accion' => 'index', 'titulo' => 'Gestión de familias', 'texto' => 'Organizar grupos familiares y contactos.', 'icono' => '👨‍👩‍👧‍👦'],
  ['modulo' => 'ministerios', 'accion' => 'index', 'titulo' => 'Gestión de ministerios', 'texto' => 'Administrar ministerios y responsables.', 'icono' => '⛪'],
  ['modulo' => 'inventario', 'accion' => 'index', 'titulo' => 'Inventario', 'texto' => 'Control de artículos y existencias disponibles.', 'icono' => '🎙️'],
  ['modulo' => 'prestamos', 'accion' => 'index', 'titulo' => 'Préstamos', 'texto' => 'Registrar entregas y devoluciones con comprobante firmado.', 'icono' => '🔄'],
  ['modulo' => 'mantenimientos', 'accion' => 'index', 'titulo' => 'Mantenimiento', 'texto' => 'Registrar reparaciones y devolver equipos a disponibilidad.', 'icono' => '🛠️'],
  ['modulo' => 'reportes', 'accion' => 'index', 'titulo' => 'Reportes', 'texto' => 'Estadísticas, PDF y Excel con información consolidada.', 'icono' => '📊'],
  ['modulo' => 'eventos', 'accion' => 'index', 'titulo' => 'Eventos', 'texto' => 'Crear actividades con coordinador, horario, lugar e imagen.', 'icono' => '📅'],
  ['modulo' => 'eventos', 'accion' => 'index', 'query' => ['panel' => 'asistencia'], 'titulo' => 'Asistencia', 'texto' => 'Seleccionar evento, pasar lista y exportar registros.', 'icono' => '✅'],
  ['modulo' => 'notificaciones', 'accion' => 'index', 'titulo' => 'Notificaciones', 'texto' => 'Avisos compartidos por nuevas actividades.', 'icono' => '🔔'],
];
if ((Seguridad::usuario()['rol'] ?? '') === 'ADMIN') {
  $acciones[] = ['modulo' => 'usuarios', 'accion' => 'index', 'titulo' => 'Usuarios', 'texto' => 'Accesos y permisos por rol.', 'icono' => '⚙️'];
}
?>
<section class="page-heading dashboard-hero">
  <div>
    <div class="eyebrow">PANEL GENERAL</div>
    <h1>Bienvenido al Sistema Iglesia</h1>
    <p>Control de miembros, inventario, préstamos, usuarios, eventos y asistencia con una vista centralizada.</p>
  </div>
  <div class="hero-actions">
    <span class="pill">Base activa: <?= e($resumen['base_datos']) ?></span>
    <?php if (puedeGestionar()): ?><a class="btn btn-primary" href="<?= e(ruta('prestamos', 'nuevo')) ?>">+ Registrar salida</a><?php endif; ?>
  </div>
</section>
<div class="notice"><span class="notice-dot"></span> Panel actualizado con accesos visuales rápidos y métricas principales para la operación diaria.</div>
<div class="stats">
  <?php foreach ([['miembros','Miembros','👤'], ['visitantes','Visitantes','🧑‍🤝‍🧑'], ['familias','Familias','👥'], ['ministerios','Ministerios','⛪'], ['equipos','Equipos','🎙️'], ['eventos','Eventos','🗓️'], ['asistencias','Asistencias','✅']] as $item): ?>
    <div class="stat"><div class="stat-icon"><?= e($item[2]) ?></div><div class="stat-value"><?= (int)$resumen[$item[0]] ?></div><div class="stat-label"><?= e($item[1]) ?></div></div>
  <?php endforeach; ?>
</div>
<section class="panel quick-actions">
  <div class="section-head">
    <div>
      <h2>Accesos rápidos</h2>
      <p>Accede a las operaciones principales y controla los movimientos de la iglesia.</p>
    </div>
  </div>
  <div class="action-grid">
    <?php foreach ($acciones as $item): ?>
      <a class="quick-link" href="<?= e(ruta($item['modulo'], $item['accion'], $item['query'] ?? [])) ?>">
        <span class="quick-link-icon" aria-hidden="true"><?= e($item['icono']) ?></span>
        <div class="quick-link-content">
          <strong><?= e($item['titulo']) ?></strong>
          <span><?= e($item['texto']) ?></span>
        </div>
      </a>
    <?php endforeach; ?>
  </div>
</section>
