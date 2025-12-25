<?php

declare(strict_types=1);

function db(): PDO
{
    return $GLOBALS['pdo'];
}

function esc(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function url(string $path): string
{
    $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
    if ($base === '.' || $base === '/' || $base === '\\') {
        $base = '';
    }
    return $base . $path;
}

function redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST';
}

function set_flash(string $key, string $message): void
{
    $_SESSION['flash'][$key] = $message;
}

function get_flash(string $key): ?string
{
    if (!isset($_SESSION['flash'][$key])) {
        return null;
    }
    $message = $_SESSION['flash'][$key];
    unset($_SESSION['flash'][$key]);
    return $message;
}

function require_admin(): void
{
    if (empty($_SESSION['admin_id'])) {
        redirect(url('/admin/login'));
    }
}

function days_list(): array
{
    return ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
}

function sendTeacherNotification(array $payload): void
{
    // Stub for future email notification integration.
    // Example payload keys: teacher_email, subject, message.
}

