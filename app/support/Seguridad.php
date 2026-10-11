<?php
declare(strict_types=1);
require_once __DIR__ . '/../../config/database.php';
class Seguridad {
    public static function db(): PDO { return (new Database())->conectar(); }
    public static function usuario(): ?array { return $_SESSION['usuario'] ?? null; }
    public static function inicializada(): bool { return (int)self::db()->query('SELECT COUNT(*) FROM usuarios')->fetchColumn() > 0; }
    public static function exigirSesion(): void { if (!self::usuario()) redirigir('auth','login'); }
    public static function rol(string ...$roles): void {
        self::exigirSesion();
        if (!in_array(self::usuario()['rol'], $roles, true)) { http_response_code(403); exit('Acceso denegado para su rol.'); }
    }
    public static function gestionar(): void { self::rol('ADMIN','GESTOR'); }
    public static function refrescar(): void {
        if (!self::usuario()) return;
        $st=self::db()->prepare('SELECT id_usuario,nombre_usuario,rol,estado FROM usuarios WHERE id_usuario=?');
        $st->execute([self::usuario()['id_usuario']]);
        $u=$st->fetch(PDO::FETCH_ASSOC);
        if (!$u || !$u['estado']) { unset($_SESSION['usuario']); redirigir('auth','login'); }
        $_SESSION['usuario']=$u;
    }
}
