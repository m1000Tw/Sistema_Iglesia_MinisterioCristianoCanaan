<?php
declare(strict_types=1);
require_once __DIR__ . '/../support/Seguridad.php';
class UsuarioController {
 private PDO $db;
 public function __construct(){$this->db=Seguridad::db();Seguridad::rol('ADMIN');}
 public function index():void{ $filas=$this->db->query('SELECT id_usuario,nombre_usuario,correo,rol,estado,ultimo_acceso FROM usuarios ORDER BY id_usuario')->fetchAll(PDO::FETCH_ASSOC);mostrarVista('usuarios/listado',['titulo'=>'Usuarios del sistema','moduloActivo'=>'usuarios','filas'=>$filas]); }
 public function nuevo():void{$this->formulario([]);}
 public function editar():void{$st=$this->db->prepare('SELECT id_usuario,nombre_usuario,correo,rol,estado FROM usuarios WHERE id_usuario=?');$st->execute([(int)($_GET['id']??0)]);$r=$st->fetch(PDO::FETCH_ASSOC);if(!$r)redirigir('usuarios');$this->formulario($r);}
 private function formulario(array $r):void{mostrarVista('usuarios/formulario',['titulo'=>$r?'Editar usuario':'Nuevo usuario','moduloActivo'=>'usuarios','r'=>$r]);}
 public function guardar():void{
  validarCsrf();$id=idFormulario();$nombre=trim((string)($_POST['nombre_usuario']??''));$correo=trim((string)($_POST['correo']??''))?:null;$rol=(string)($_POST['rol']??'LECTOR');$estado=(int)($_POST['estado']??1);$password=(string)($_POST['password']??'');
  if(!preg_match('/^[a-zA-Z0-9._-]{4,80}$/',$nombre)||($correo&&!filter_var($correo,FILTER_VALIDATE_EMAIL))||!in_array($rol,['ADMIN','GESTOR','LECTOR'],true)||!in_array($estado,[0,1],true)||(!$id&&strlen($password)<10)||($password!==''&&strlen($password)<10)){mensaje('error','Datos inválidos. Contraseña mínima de 10 caracteres.');redirigir('usuarios');}
  $actual=$id?(int)Seguridad::usuario()['id_usuario']:0;
  if($id&&$id===$actual&&($rol!=='ADMIN'||$estado!==1)){mensaje('error','No puede quitarse a sí mismo el acceso de administrador.');redirigir('usuarios');}
  try{
   if($id){
    $st=$this->db->prepare('UPDATE usuarios SET nombre_usuario=?,correo=?,rol=?,estado=? WHERE id_usuario=?');$st->execute([$nombre,$correo,$rol,$estado,$id]);
    if($password!=='')$this->db->prepare('UPDATE usuarios SET password=? WHERE id_usuario=?')->execute([password_hash($password,PASSWORD_DEFAULT),$id]);
   }else{$this->db->prepare('INSERT INTO usuarios (nombre_usuario,correo,rol,estado,password) VALUES (?,?,?,?,?)')->execute([$nombre,$correo,$rol,$estado,password_hash($password,PASSWORD_DEFAULT)]);}
   mensaje('ok','Usuario guardado correctamente.');
  }catch(PDOException $e){error_log($e->getMessage());mensaje('error','No se pudo guardar; usuario o correo duplicado.');}
  redirigir('usuarios');
 }
}
