<?php
declare(strict_types=1);

namespace App\Core;

class Auth
{
    public static function user(): ?array
    {
        return !empty($_SESSION['hp_user']) && is_array($_SESSION['hp_user']) ? $_SESSION['hp_user'] : null;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function role(): string
    {
        return (string)(self::user()['role'] ?? 'guest');
    }

    public static function isAdmin(): bool
    {
        return self::role() === 'admin';
    }

    public static function isEmployee(): bool
    {
        return self::role() === 'employee';
    }

    public static function isVipCustomer(): bool
    {
        $u = self::user();
        return $u !== null && ($u['role'] ?? '') === 'customer' && ($u['customer_tier'] ?? 'standard') === 'vip';
    }

    public static function loginUser(array $user): void
    {
        session_regenerate_id(true);
        unset($user['password_hash']);
        $_SESSION['hp_user'] = $user;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], (bool)$p['secure'], (bool)$p['httponly']);
        }
        session_destroy();
    }

    public static function requireLogin(): array
    {
        $u = self::user();
        if ($u === null) {
            flash('error', 'Vui lòng hoàn tất đăng nhập 3 bước để truy cập khu vực này.');
            redirect('/login');
        }
        return $u;
    }

    public static function requireRole(string ...$roles): array
    {
        $u = self::requireLogin();
        if (!in_array((string)($u['role'] ?? ''), $roles, true)) {
            http_response_code(403);
            die('403 Forbidden — Tài khoản của bạn không có quyền truy cập khu vực này.');
        }
        return $u;
    }

    public static function requireVipCustomer(): array
    {
        $u = self::requireLogin();
        if (($u['role'] ?? '') === 'admin') {
            return $u;
        }
        if (($u['role'] ?? '') !== 'customer' || ($u['customer_tier'] ?? 'standard') !== 'vip') {
            http_response_code(403);
            die('403 Forbidden — Khu vực VIP yêu cầu tài khoản Khách hàng VIP kèm mã PIN do Quản trị viên cấp.');
        }
        return $u;
    }

    public static function validateDomain(string $email, string $role): bool
    {
        $email = strtolower(trim($email));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return false;
        }
        return match ($role) {
            'admin' => str_ends_with($email, '@adservpro.com'),
            'employee' => str_ends_with($email, '@servpro.com'),
            'customer' => str_ends_with($email, '@gmail.com'),
            default => false,
        };
    }

    public static function digitsOnly(string $input): string
    {
        return preg_replace('/\D+/', '', $input) ?? '';
    }
}
