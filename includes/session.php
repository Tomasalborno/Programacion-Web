<?php

require_once __DIR__ . '/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function setFlash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function getFlash(): array
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}

function loggedInUser(): ?array
{
    return $_SESSION['user'] ?? null;
}

function isAdmin(): bool
{
    $user = loggedInUser();
    return $user !== null && $user['role'] === 'admin';
}

function requireAdmin(string $basePath): void
{
    if (loggedInUser() === null) {
        setFlash('error', 'Tenés que iniciar sesión para acceder al panel.');
        redirect($basePath . 'admin/login.php');
    }

    if (!isAdmin()) {
        setFlash('error', 'No tenés permisos de administrador.');
        redirect($basePath . 'index.php');
    }
}

function loginUser(array $user): void
{
    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id'   => (int) $user['id'],
        'name' => $user['nombre_usuario'],
        'role' => $user['rol'],
    ];
}

function logoutUser(): void
{
    $_SESSION = [];
    session_regenerate_id(true);
}

function csrfToken(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrfField(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrfToken()) . '">';
}

function isCsrfValid(): bool
{
    $submitted = postField('csrf');
    return $submitted !== '' && hash_equals(csrfToken(), $submitted);
}
