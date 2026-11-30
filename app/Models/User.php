<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class User
{
    public static function findByEmail(string $email): ?array
    {
        $email = strtolower(trim($email));
        $pdo = Database::connect();
        if ($pdo) {
            $st = $pdo->prepare('SELECT * FROM users WHERE LOWER(email) = ? LIMIT 1');
            $st->execute([$email]);
            $row = $st->fetch();
            return $row ?: null;
        }
        $store = Database::readStore();
        foreach ($store['users'] as $u) {
            if (strtolower((string)$u['email']) === $email) {
                return $u;
            }
        }
        return null;
    }

    public static function findById(int $id): ?array
    {
        $pdo = Database::connect();
        if ($pdo) {
            $st = $pdo->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
            $st->execute([$id]);
            $row = $st->fetch();
            return $row ?: null;
        }
        $store = Database::readStore();
        foreach ($store['users'] as $u) {
            if ((int)$u['id'] === $id) {
                return $u;
            }
        }
        return null;
    }

    public static function allByRole(?string $role = null): array
    {
        $pdo = Database::connect();
        if ($pdo) {
            if ($role !== null) {
                $st = $pdo->prepare('SELECT id, full_name, email, role, customer_tier, vip_pin, access_code_25, phone, department, status, created_at FROM users WHERE role = ? ORDER BY id ASC');
                $st->execute([$role]);
                return $st->fetchAll();
            }
            return $pdo->query('SELECT id, full_name, email, role, customer_tier, vip_pin, access_code_25, phone, department, status, created_at FROM users ORDER BY id ASC')->fetchAll();
        }
        $store = Database::readStore();
        $out = [];
        foreach ($store['users'] as $u) {
            if ($role === null || ($u['role'] ?? '') === $role) {
                $copy = $u;
                unset($copy['password_hash']);
                $out[] = $copy;
            }
        }
        return $out;
    }

    public static function createCustomer(string $fullName, string $email, string $password, string $phone): int
    {
        $email = strtolower(trim($email));
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $pdo = Database::connect();
        if ($pdo) {
            $st = $pdo->prepare('INSERT INTO users (full_name, email, password_hash, role, customer_tier, phone, status) VALUES (?, ?, ?, "customer", "standard", ?, "Active")');
            $st->execute([$fullName, $email, $hash, $phone]);
            return (int)$pdo->lastInsertId();
        }
        $store = Database::readStore();
        $maxId = 0;
        foreach ($store['users'] as $u) {
            $maxId = max($maxId, (int)$u['id']);
        }
        $newId = $maxId + 1;
        $store['users'][] = [
            'id' => $newId,
            'full_name' => $fullName,
            'email' => $email,
            'password_hash' => $hash,
            'role' => 'customer',
            'customer_tier' => 'standard',
            'vip_pin' => null,
            'access_code_25' => null,
            'phone' => $phone,
            'department' => null,
            'status' => 'Active',
            'created_at' => date('Y-m-d H:i:s'),
        ];
        Database::writeStore($store);
        return $newId;
    }

    public static function grantVipPin(int $userId, string $pin, int $adminId): bool
    {
        $pdo = Database::connect();
        if ($pdo) {
            $u = self::findById($userId);
            if (!$u) {
                return false;
            }
            $pdo->prepare('UPDATE users SET customer_tier = "vip", vip_pin = ? WHERE id = ?')->execute([$pin, $userId]);
            $pdo->prepare('INSERT INTO vip_pins (pin_code, issued_to_email, issued_by_admin_id, is_active) VALUES (?, ?, ?, 1) ON DUPLICATE KEY UPDATE issued_to_email = VALUES(issued_to_email), is_active = 1')->execute([$pin, $u['email'], $adminId]);
            return true;
        }
        $store = Database::readStore();
        $foundEmail = null;
        foreach ($store['users'] as &$u) {
            if ((int)$u['id'] === $userId) {
                $u['customer_tier'] = 'vip';
                $u['vip_pin'] = $pin;
                $foundEmail = $u['email'];
                break;
            }
        }
        unset($u);
        if ($foundEmail === null) {
            return false;
        }
        $store['vip_pins'][] = [
            'id' => count($store['vip_pins']) + 1,
            'pin_code' => $pin,
            'issued_to_email' => $foundEmail,
            'issued_by_admin_id' => $adminId,
            'is_active' => 1,
            'created_at' => date('Y-m-d H:i:s'),
        ];
        Database::writeStore($store);
        return true;
    }

    public static function updateRoleAndStatus(int $userId, string $role, string $status, string $tier): void
    {
        $pdo = Database::connect();
        if ($pdo) {
            $pdo->prepare('UPDATE users SET role = ?, status = ?, customer_tier = ? WHERE id = ?')->execute([$role, $status, $tier, $userId]);
            return;
        }
        $store = Database::readStore();
        foreach ($store['users'] as &$u) {
            if ((int)$u['id'] === $userId) {
                $u['role'] = $role;
                $u['status'] = $status;
                $u['customer_tier'] = $tier;
                break;
            }
        }
        unset($u);
        Database::writeStore($store);
    }
}
