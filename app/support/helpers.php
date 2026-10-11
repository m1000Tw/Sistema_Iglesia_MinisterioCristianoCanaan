<?php
declare(strict_types=1);
date_default_timezone_set('America/El_Salvador');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function e($valor): string
{
    return htmlspecialchars((string) ($valor ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function ruta(string $modulo = 'inicio', string $accion = 'index', array $query = []): string
{
    return 'index.php?' . http_build_query(array_merge(['modulo' => $modulo, 'accion' => $accion], $query));
}

function redirigir(string $modulo, string $accion = 'index', array $query = []): never
{
    header('Location: ' . ruta($modulo, $accion, $query), true, 303);
    exit;
}

function tokenCsrf(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function validarCsrf(): void
{
    if (!isset($_POST['csrf']) || !is_string($_POST['csrf']) ||
        !hash_equals(tokenCsrf(), $_POST['csrf'])) {
        http_response_code(419);
        exit('Solicitud no válida. Recarga la página e intenta de nuevo.');
    }
}

function mensaje(string $tipo, string $texto): void
{
    $_SESSION['mensaje'] = ['tipo' => $tipo, 'texto' => $texto];
}

function verMensaje(): ?array
{
    $item = $_SESSION['mensaje'] ?? null;
    unset($_SESSION['mensaje']);
    return $item;
}

function mostrarVista(string $plantilla, array $datos = []): void
{
    extract($datos, EXTR_SKIP);
    require __DIR__ . '/../views/layout/cabecera.php';
    require __DIR__ . '/../views/' . $plantilla . '.php';
    require __DIR__ . '/../views/layout/pie.php';
}

function idFormulario(): int
{
    return filter_var($_POST['id'] ?? 0, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]) ?: 0;
}

function fechaValida(string $fecha): bool
{
    if ($fecha === '') return true;
    $obj = DateTimeImmutable::createFromFormat('!Y-m-d', $fecha);
    return $obj !== false && $obj->format('Y-m-d') === $fecha;
}

function puedeGestionar(): bool
{
    return in_array($_SESSION['usuario']['rol'] ?? '', ['ADMIN','GESTOR'], true);
}
