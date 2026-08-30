<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/icons.php';

// Deteksi otomatis folder tempat project ini berada (mis. "" jika di root,
// atau "/game" jika project ada di dalam folder htdocs/game, dst).
// Ini membuat semua link, redirect, dan file CSS/JS tetap benar
// tidak peduli project diakses lewat localhost/ atau localhost/game/.
if (!defined('BASE_URL')) {
    $projectRoot = str_replace('\\', '/', dirname(__DIR__));
    $docRoot     = str_replace('\\', '/', rtrim($_SERVER['DOCUMENT_ROOT'] ?? '', '/'));
    $base        = ($docRoot !== '' && str_starts_with($projectRoot, $docRoot))
        ? substr($projectRoot, strlen($docRoot))
        : '';
    define('BASE_URL', rtrim($base, '/'));
}

function is_logged_in(): bool
{
    return isset($_SESSION['user_id']);
}

function require_login(): void
{
    if (!is_logged_in()) {
        header('Location: ' . BASE_URL . '/auth/login.php');
        exit;
    }
}

function current_user(PDO $pdo): ?array
{
    if (!is_logged_in()) return null;
    $stmt = $pdo->prepare('SELECT id, username, email, avatar_seed, created_at FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    return $user ?: null;
}

function format_hours(int $seconds): string
{
    $hours = $seconds / 3600;
    return number_format($hours, 1) . 'h';
}

function flash(string $key, ?string $value = null)
{
    if ($value !== null) {
        $_SESSION['flash'][$key] = $value;
        return null;
    }
    $msg = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $msg;
}
