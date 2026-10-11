<?php
declare(strict_types=1);
require_once __DIR__ . '/../support/Seguridad.php';
class AuthController {
    private function vista(string $titulo, string $mensaje=''): void {
        $inicial = Seguridad::inicializada();
        require __DIR__ . '/../views/auth/login.php';
    }
    public function login(): void { if (Seguridad::usuario()) redirigir('inicio'); $this->vista('Ingreso al sistema'); }
    public function instalar(): void { if (Seguridad::inicializada()) redirigir('auth','login'); $this->vista('Configurar administrador'); }
    public function crearadmin(): void {
        validarCsrf();
        if (Seguridad::inicializada()) { http_response_code(403); exit('La cuenta inicial ya existe.'); }
        $usuario=trim((string)($_POST['usuario'] ?? '')); $clave=(string)($_POST['password'] ?? '');
        if (!preg_match('/^[a-zA-Z0-9._-]{4,80}$/',$usuario) || strlen($clave)<10) { mensaje('error','Usuario de al menos 4 caracteres y contraseña de al menos 10.'); redirigir('auth','instalar'); }
        $st=Seguridad::db()->prepare("INSERT INTO usuarios (nombre_usuario,password,rol,estado) VALUES (?,?,'ADMIN',1)");
        try {$st->execute([$usuario,password_hash($clave,PASSWORD_DEFAULT)]); mensaje('ok','Administrador creado. Inicie sesión.'); }
        catch (PDOException $e) { mensaje('error','No se pudo crear el administrador.'); }
        redirigir('auth','login');
    }
    public function entrar(): void {
        validarCsrf();
        $user=trim((string)($_POST['usuario']??''));
        $st=Seguridad::db()->prepare('SELECT * FROM usuarios WHERE nombre_usuario=? AND estado=1 LIMIT 1'); $st->execute([$user]); $row=$st->fetch(PDO::FETCH_ASSOC);
        if (!$row || !password_verify((string)($_POST['password']??''),$row['password'])) {
            mensaje('error','Credenciales incorrectas.'); redirigir('auth','login');
        }
        session_regenerate_id(true);
        $_SESSION['usuario']=array_intersect_key($row,array_flip(['id_usuario','nombre_usuario','rol','estado']));
        Seguridad::db()->prepare('UPDATE usuarios SET ultimo_acceso=NOW() WHERE id_usuario=?')->execute([$row['id_usuario']]);
        redirigir('inicio');
    }
    public function salir(): void { validarCsrf(); unset($_SESSION['usuario']); session_regenerate_id(true); redirigir('auth','login'); }
}
