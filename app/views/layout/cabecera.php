<?php
$moduloActivo = $moduloActivo ?? 'inicio';
$titulo = $titulo ?? 'Panel principal';
$alerta = verMensaje();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titulo) ?> | Sistema Iglesia</title>
  <link rel="stylesheet" href="css/estilos.css?v=20261206-mobile1">
  <link rel="stylesheet" href="css/ajustes_navegacion.css?v=20261206-mobile1">
  <?php if ($moduloActivo === 'reportes'): ?><link rel="stylesheet" href="css/reportes.css?v=20261107"><?php endif; ?>
  <?php if ($moduloActivo === 'crecimiento'): ?><link rel="stylesheet" href="css/crecimiento.css?v=2"><?php endif; ?>
  </head>
<body>
<div class="app">
  <aside class="sidebar" id="menu-principal">
    <a class="brand" href="index.php">
      <span class="brand-icon brand-logo-box"><img class="brand-logo" src="img/logo-iglesia.png?v=20261025-2" alt="Logo Sistema Iglesia"></span>
      <span>Sistema Iglesia<small>Administración institucional</small></span>
    </a>
    <div class="nav-label">MENÚ PRINCIPAL</div>
    <nav>
      <a class="nav-link <?= $moduloActivo === 'inicio' ? 'activo' : '' ?>" href="<?= e(ruta()) ?>"><span class="nav-emoji" aria-hidden="true">🏠</span> <span>Inicio</span></a>
      <a class="nav-link <?= $moduloActivo === 'miembros' ? 'activo' : '' ?>" href="<?= e(ruta('miembros')) ?>"><span class="nav-emoji" aria-hidden="true">👤</span> <span>Miembros</span></a>
      <a class="nav-link <?= $moduloActivo === 'familias' ? 'activo' : '' ?>" href="<?= e(ruta('familias')) ?>"><span class="nav-emoji" aria-hidden="true">👨‍👩‍👧‍👦</span> <span>Familias</span></a>
      <a class="nav-link <?= $moduloActivo === 'ministerios' ? 'activo' : '' ?>" href="<?= e(ruta('ministerios')) ?>"><span class="nav-emoji" aria-hidden="true">⛪</span> <span>Ministerios</span></a>
    </nav>
    <div class="nav-label">OPERACIONES</div>
    <nav>
      <a class="nav-link <?= $moduloActivo==='inventario'?'activo':'' ?>" href="<?=e(ruta('inventario'))?>"><span class="nav-emoji" aria-hidden="true">🎙️</span> <span>Inventario</span></a>
      <a class="nav-link <?= $moduloActivo==='prestamos'?'activo':'' ?>" href="<?=e(ruta('prestamos'))?>"><span class="nav-emoji" aria-hidden="true">🔄</span> <span>Préstamos</span></a>
      <a class="nav-link <?= $moduloActivo==='mantenimientos'?'activo':'' ?>" href="<?=e(ruta('mantenimientos'))?>"><span class="nav-emoji" aria-hidden="true">🛠️</span> <span>Mantenimiento</span></a>
      <a class="nav-link <?= $moduloActivo==='reportes'?'activo':'' ?>" href="<?=e(ruta('reportes'))?>"><span class="nav-emoji" aria-hidden="true">📊</span> <span>Reportes</span></a>
      <a class="nav-link <?= $moduloActivo==='eventos'?'activo':'' ?>" href="<?=e(ruta('eventos'))?>"><span class="nav-emoji" aria-hidden="true">📅</span> <span>Eventos</span></a>
      <a class="nav-link <?= $moduloActivo==='crecimiento'?'activo':'' ?>" href="<?=e(ruta('crecimiento'))?>"><span class="nav-emoji" aria-hidden="true">📋</span> <span>Grupos de Crecimiento</span></a>
      <a class="nav-link <?= $moduloActivo==='asistencia'?'activo':'' ?>" href="<?=e(ruta('eventos','index',['panel'=>'asistencia']))?>"><span class="nav-emoji" aria-hidden="true">✅</span> <span>Asistencia</span></a>
      <a class="nav-link <?= $moduloActivo==='notificaciones'?'activo':'' ?>" href="<?=e(ruta('notificaciones'))?>"><span class="nav-emoji" aria-hidden="true">🔔</span> <span>Notificaciones <b class="counter" data-avisos hidden></b></span></a>
      <?php if ((Seguridad::usuario()['rol']??'')==='ADMIN'): ?>
      <a class="nav-link <?= $moduloActivo==='usuarios'?'activo':'' ?>" href="<?=e(ruta('usuarios'))?>"><span class="nav-emoji" aria-hidden="true">⚙️</span> <span>Usuarios</span></a>
      <?php endif; ?>
    </nav>
    <div class="sidebar-foot">Sistema Iglesia · Gestión integral</div>
  </aside>
  <main class="main">
    <header class="topbar">
      <button type="button" class="mobile-menu-toggle" aria-label="Abrir menú" aria-controls="menu-principal" aria-expanded="false" data-menu-toggle>☰</button>
      <div class="topbar-brand"><img src="img/logo-iglesia.png?v=20261025-2" alt="Logo"><span>Ministerio Cristiano Canaán</span></div>
      <div class="topright"><a href="<?=e(ruta('notificaciones'))?>" class="pill" data-avisos-enlace title="Abrir centro de notificaciones">🔔 Avisos <b class="avisos-badge" data-avisos hidden></b></a><span><?=e(Seguridad::usuario()['nombre_usuario']??'') ?> · <?=e(Seguridad::usuario()['rol']??'') ?></span><form method="post" action="<?=e(ruta('auth','salir'))?>"><input type="hidden" name="csrf" value="<?=e(tokenCsrf())?>"><button type="submit" class="btn btn-small">Salir</button></form></div></header>
    <div class="content">
      <?php if ($alerta): ?>
        <div class="alert <?= $alerta['tipo'] === 'error' ? 'alert-error' : 'alert-ok' ?>" role="alert"><?= e($alerta['texto']) ?></div>
      <?php endif; ?>
