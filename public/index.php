<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/support/helpers.php';
require_once __DIR__ . '/../app/support/Seguridad.php';

$modulo=(string)($_GET['modulo']??'inicio');
$esPost=($_SERVER['REQUEST_METHOD']==='POST');
$accion=(string)($esPost?($_POST['accion']??($_GET['accion']??'')):($_GET['accion']??'index'));
$permitidasGet=['index','nuevo','editar','login','instalar','comprobante','feed','asistencia','lista','nuevoGrupo','editarGrupo','exportar','plantilla','listaMensual'];
$permitidasPost=['guardar','eliminar','devolver','categoria','finalizar','crearadmin','entrar','salir','leer','guardarGrupo','guardarAsistencia','registrarVisitante'];
if(!in_array($accion,$esPost?$permitidasPost:$permitidasGet,true)){http_response_code(404);exit('Acción desconocida.');}
try {
 if($modulo==='auth') {
    if(!in_array($accion,['login','instalar','crearadmin','entrar','salir'],true))throw new RuntimeException('Acción inválida');
    require_once __DIR__.'/../app/controllers/AuthController.php';
    (new AuthController())->$accion();exit;
 }
 if(!Seguridad::inicializada())redirigir('auth','instalar');
 Seguridad::exigirSesion();Seguridad::refrescar();
 $clases=[
  'inicio'=>['InicioController','InicioController.php'],
  'miembros'=>['MiembroController','MiembroController.php'],
  'familias'=>['CatalogoController','CatalogoController.php'],
  'ministerios'=>['CatalogoController','CatalogoController.php'],
  'inventario'=>['InventarioController','InventarioController.php'],
  'prestamos'=>['PrestamoController','PrestamoController.php'],
  'mantenimientos'=>['MantenimientoController','MantenimientoController.php'],
  'crecimiento'=>['CrecimientoController','CrecimientoController.php'],
  'reportes'=>['ReporteController','ReporteController.php'],
  'eventos'=>['EventoController','EventoController.php'],
  'notificaciones'=>['NotificacionController','NotificacionController.php'],
  'usuarios'=>['UsuarioController','UsuarioController.php'],
 ];
 if(!isset($clases[$modulo]))throw new RuntimeException('Módulo inválido');
 if($esPost) {
  $accionesEscritura=['guardar','eliminar','devolver','categoria','finalizar','guardarGrupo','guardarAsistencia','registrarVisitante'];
  if(in_array($accion,$accionesEscritura,true))Seguridad::gestionar();
 }elseif(in_array($accion,['nuevo','editar','nuevoGrupo','editarGrupo'],true) && $modulo!=='notificaciones'){Seguridad::gestionar();}
 if($modulo==='inicio'&&($accion!=='index'||$esPost))throw new RuntimeException('Acción inválida');
 if($modulo==='crecimiento'&&!in_array($accion,['index','editar','comprobante','guardar','plantilla','listaMensual'],true))throw new RuntimeException('Acción inválida');
 if($modulo==='reportes'&&($esPost||!in_array($accion,['index','exportar'],true)))throw new RuntimeException('Acción inválida');
 if($modulo==='notificaciones'&&!in_array($accion,['index','feed','leer'],true))throw new RuntimeException('Acción inválida');
 if($modulo==='eventos'&&!in_array($accion,['index','nuevo','editar','guardar','asistencia','lista','exportar','nuevoGrupo','editarGrupo','guardarGrupo','guardarAsistencia','registrarVisitante'],true))throw new RuntimeException('Acción inválida');
 if($modulo==='prestamos'&&!in_array($accion,['index','nuevo','guardar','devolver','comprobante'],true))throw new RuntimeException('Acción inválida');
 if($modulo==='inventario'&&!in_array($accion,['index','nuevo','editar','guardar','eliminar','categoria'],true))throw new RuntimeException('Acción inválida');
 if($modulo==='mantenimientos'&&!in_array($accion,['index','nuevo','guardar','finalizar'],true))throw new RuntimeException('Acción inválida');
 if($modulo==='usuarios'&&!in_array($accion,['index','nuevo','editar','guardar'],true))throw new RuntimeException('Acción inválida');
 if(in_array($modulo,['miembros','familias','ministerios'],true)&&!in_array($accion,['index','nuevo','editar','guardar','eliminar'],true))throw new RuntimeException('Acción inválida');
 require_once __DIR__.'/../app/controllers/'.$clases[$modulo][1];
 $controlador=($modulo==='familias'||$modulo==='ministerios')?new CatalogoController($modulo):new $clases[$modulo][0]();
 $controlador->$accion();
 } catch (PDOException $e) {
  error_log('[Sistema Iglesia] Error SQL en ' . $modulo . '/' . $accion . ': ' . $e->getMessage());
  http_response_code(500);
  echo '<!doctype html><html lang="es"><meta charset="utf-8"><title>Error de base de datos</title>';
  echo '<div style="font:16px system-ui;max-width:750px;margin:45px auto;padding:24px;border:1px solid #e4eaf0;border-radius:12px">';
  echo '<h2>No se pudo consultar la base de datos</h2><p>Revisa que MySQL esté activo y que la base <strong>iglesia_db</strong> contenga las tablas necesarias. Puedes revisar los detalles en el registro de errores de Apache/XAMPP.</p>';
  echo '<p><a href="index.php">Volver al inicio</a></p></div></html>';
} catch (RuntimeException $e) {
  error_log('[Sistema Iglesia] Ruta inválida: ' . $e->getMessage());
  http_response_code(404);
  echo 'Página no encontrada. <a href="index.php">Volver al inicio</a>';
}
