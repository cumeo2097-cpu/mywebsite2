<?php
declare(strict_types=1);

function e(?string $val): string
{
    return htmlspecialchars((string)($val ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = ''): string
{
    if ($path === '' || $path === '/') {
        return BASE_URL !== '' ? BASE_URL . '/' : '/';
    }
    if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
        return $path;
    }
    $clean = '/' . ltrim($path, '/');
    return BASE_URL . $clean;
}

function asset(string $relPath): string
{
    return url('assets/' . ltrim($relPath, '/'));
}

function hp_img(string $relPath): string
{
    return asset('images/' . ltrim($relPath, '/'));
}

function hp_video(string $file): string
{
    return asset('videos/' . ltrim($file, '/'));
}

function hp_gif(string $file): string
{
    return asset('gifs/' . ltrim($file, '/'));
}

function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

function csrf_token(): string
{
    if (empty($_SESSION['_hp_csrf'])) {
        $_SESSION['_hp_csrf'] = bin2hex(random_bytes(32));
    }
    return (string)$_SESSION['_hp_csrf'];
}

function verify_csrf(): void
{
    $sent = (string)($_POST['_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    $real = (string)($_SESSION['_hp_csrf'] ?? '');
    if ($sent === '' || $real === '' || !hash_equals($real, $sent)) {
        http_response_code(419);
        die('Invalid CSRF security token. Please refresh and try again.');
    }
}

function flash(string $key, ?string $msg = null): ?string
{
    if ($msg !== null) {
        $_SESSION['_hp_flash'][$key] = $msg;
        return null;
    }
    if (!empty($_SESSION['_hp_flash'][$key])) {
        $val = (string)$_SESSION['_hp_flash'][$key];
        unset($_SESSION['_hp_flash'][$key]);
        return $val;
    }
    return null;
}

function old(string $key, string $default = ''): string
{
    if (isset($_SESSION['_hp_old'][$key])) {
        return (string)$_SESSION['_hp_old'][$key];
    }
    return $default;
}

function clear_old(): void
{
    unset($_SESSION['_hp_old']);
}

function money_usd(float $amount): string
{
    return '$' . number_format($amount, 0, '.', ',');
}

function format_25_code(string $raw): string
{
    $digits = preg_replace('/\D+/', '', $raw) ?? '';
    if (strlen($digits) !== 25) {
        return $raw;
    }
    return implode('-', [
        substr($digits, 0, 3),
        substr($digits, 3, 3),
        substr($digits, 6, 4),
        substr($digits, 10, 4),
        substr($digits, 14, 5),
        substr($digits, 19, 6),
    ]);
}
