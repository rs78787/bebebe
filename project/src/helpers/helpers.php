<?php
declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function render_error(string $message, int $statusCode = 500): void
{
    http_response_code($statusCode);
    $title = 'Ошибка';
    $error = $message;
    include __DIR__ . '/../../views/errors/error.php';
    exit;
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function set_flash(string $message, string $type = 'success'): void
{
    $_SESSION['flash_' . $type] = $message;
}

function get_flash(string $type = 'success'): ?string
{
    if (isset($_SESSION['flash_' . $type])) {
        $msg = $_SESSION['flash_' . $type];
        unset($_SESSION['flash_' . $type]);
        return $msg;
    }
    return null;
}

function generate_csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token(?string $token): void
{
    if (empty($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        render_error('Ошибка безопасности (CSRF). Обновите страницу и попробуйте снова.', 403);
    }
}