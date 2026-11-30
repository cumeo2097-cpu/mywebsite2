<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class OrderModel
{
    public static function createOrder(int $userId, array $items, float $subtotal, float $discount, float $total, string $bonus, string $address, string $date, string $notes): string
    {
        $code = 'HP-ORD-2026-' . random_int(100, 999);
        $itemsJson = json_encode($items, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $pdo = Database::connect();
        if ($pdo) {
            $st = $pdo->prepare('INSERT INTO service_orders (order_code, user_id, assigned_employee_id, items_json, subtotal_usd, vip_discount_usd, total_usd, bonus_insurance_granted, address, scheduled_date, status, notes) VALUES (?, ?, NULL, ?, ?, ?, ?, ?, ?, ?, "New", ?)');
            $st->execute([$code, $userId, $itemsJson, $subtotal, $discount, $total, $bonus, $address, $date, $notes]);
            return $code;
        }
        $store = Database::readStore();
        $store['service_orders'][] = [
            'id' => count($store['service_orders']) + 1,
            'order_code' => $code,
            'user_id' => $userId,
            'assigned_employee_id' => null,
            'items_json' => $itemsJson,
            'subtotal_usd' => $subtotal,
            'vip_discount_usd' => $discount,
            'total_usd' => $total,
            'bonus_insurance_granted' => $bonus,
            'address' => $address,
            'scheduled_date' => $date,
            'status' => 'New',
            'notes' => $notes,
            'created_at' => date('Y-m-d H:i:s'),
        ];
        Database::writeStore($store);
        return $code;
    }

    public static function ordersForUser(int $userId): array
    {
        $pdo = Database::connect();
        if ($pdo) {
            $st = $pdo->prepare('SELECT o.*, u.full_name AS assigned_name, u.email AS assigned_email FROM service_orders o LEFT JOIN users u ON o.assigned_employee_id = u.id WHERE o.user_id = ? ORDER BY o.id DESC');
            $st->execute([$userId]);
            return $st->fetchAll();
        }
        $store = Database::readStore();
        $usersById = [];
        foreach ($store['users'] as $u) {
            $usersById[(int)$u['id']] = $u;
        }
        $out = [];
        foreach (array_reverse($store['service_orders']) as $o) {
            if ((int)$o['user_id'] === $userId) {
                $empId = (int)($o['assigned_employee_id'] ?? 0);
                $o['assigned_name'] = $usersById[$empId]['full_name'] ?? null;
                $o['assigned_email'] = $usersById[$empId]['email'] ?? null;
                $out[] = $o;
            }
        }
        return $out;
    }

    public static function ordersForEmployee(int $empId): array
    {
        $pdo = Database::connect();
        if ($pdo) {
            $st = $pdo->prepare('SELECT o.*, c.full_name AS customer_name, c.email AS customer_email, c.phone AS customer_phone FROM service_orders o LEFT JOIN users c ON o.user_id = c.id WHERE o.assigned_employee_id = ? ORDER BY o.id DESC');
            $st->execute([$empId]);
            return $st->fetchAll();
        }
        $store = Database::readStore();
        $usersById = [];
        foreach ($store['users'] as $u) {
            $usersById[(int)$u['id']] = $u;
        }
        $out = [];
        foreach (array_reverse($store['service_orders']) as $o) {
            if ((int)($o['assigned_employee_id'] ?? 0) === $empId) {
                $cid = (int)$o['user_id'];
                $o['customer_name'] = $usersById[$cid]['full_name'] ?? 'Customer';
                $o['customer_email'] = $usersById[$cid]['email'] ?? '';
                $o['customer_phone'] = $usersById[$cid]['phone'] ?? '';
                $out[] = $o;
            }
        }
        return $out;
    }

    public static function allOrders(): array
    {
        $pdo = Database::connect();
        if ($pdo) {
            return $pdo->query('SELECT o.*, c.full_name AS customer_name, c.email AS customer_email, e.full_name AS assigned_name FROM service_orders o LEFT JOIN users c ON o.user_id = c.id LEFT JOIN users e ON o.assigned_employee_id = e.id ORDER BY o.id DESC')->fetchAll();
        }
        $store = Database::readStore();
        $usersById = [];
        foreach ($store['users'] as $u) {
            $usersById[(int)$u['id']] = $u;
        }
        $out = [];
        foreach (array_reverse($store['service_orders']) as $o) {
            $cid = (int)$o['user_id'];
            $eid = (int)($o['assigned_employee_id'] ?? 0);
            $o['customer_name'] = $usersById[$cid]['full_name'] ?? 'Customer';
            $o['customer_email'] = $usersById[$cid]['email'] ?? '';
            $o['assigned_name'] = $usersById[$eid]['full_name'] ?? null;
            $out[] = $o;
        }
        return $out;
    }

    public static function assignAndUpdate(int $orderId, ?int $empId, string $status): void
    {
        $pdo = Database::connect();
        if ($pdo) {
            $pdo->prepare('UPDATE service_orders SET assigned_employee_id = ?, status = ? WHERE id = ?')->execute([$empId, $status, $orderId]);
            return;
        }
        $store = Database::readStore();
        foreach ($store['service_orders'] as &$o) {
            if ((int)$o['id'] === $orderId) {
                $o['assigned_employee_id'] = $empId;
                $o['status'] = $status;
                break;
            }
        }
        unset($o);
        Database::writeStore($store);
    }

    public static function updateByEmployee(int $orderId, int $empId, string $status, string $notes): void
    {
        $pdo = Database::connect();
        if ($pdo) {
            $pdo->prepare('UPDATE service_orders SET status = ?, notes = ? WHERE id = ? AND assigned_employee_id = ?')->execute([$status, $notes, $orderId, $empId]);
            return;
        }
        $store = Database::readStore();
        foreach ($store['service_orders'] as &$o) {
            if ((int)$o['id'] === $orderId && (int)($o['assigned_employee_id'] ?? 0) === $empId) {
                $o['status'] = $status;
                $o['notes'] = $notes;
                break;
            }
        }
        unset($o);
        Database::writeStore($store);
    }

    public static function createInsurancePolicy(int $userId, array $plan, string $beneficiary, string $addrOrDob): string
    {
        $num = 'INS-HP-' . random_int(10000, 99999);
        $pdo = Database::connect();
        if ($pdo) {
            $st = $pdo->prepare('INSERT INTO insurance_policies (policy_number, user_id, plan_code, plan_name, pillar, monthly_usd, beneficiary_name, property_or_dob, bonus_perk, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, "Active")');
            $st->execute([$num, $userId, $plan['code'], $plan['name'], $plan['pillar'], $plan['monthly_usd'], $beneficiary, $addrOrDob, $plan['free_bonus']]);
            return $num;
        }
        $store = Database::readStore();
        $store['insurance_policies'][] = [
            'id' => count($store['insurance_policies']) + 1,
            'policy_number' => $num,
            'user_id' => $userId,
            'plan_code' => $plan['code'],
            'plan_name' => $plan['name'],
            'pillar' => $plan['pillar'],
            'monthly_usd' => $plan['monthly_usd'],
            'beneficiary_name' => $beneficiary,
            'property_or_dob' => $addrOrDob,
            'bonus_perk' => $plan['free_bonus'],
            'status' => 'Active',
            'created_at' => date('Y-m-d H:i:s'),
        ];
        Database::writeStore($store);
        return $num;
    }

    public static function policiesForUser(?int $userId = null): array
    {
        $pdo = Database::connect();
        if ($pdo) {
            if ($userId !== null) {
                $st = $pdo->prepare('SELECT * FROM insurance_policies WHERE user_id = ? ORDER BY id DESC');
                $st->execute([$userId]);
                return $st->fetchAll();
            }
            return $pdo->query('SELECT * FROM insurance_policies ORDER BY id DESC')->fetchAll();
        }
        $store = Database::readStore();
        $out = [];
        foreach (array_reverse($store['insurance_policies']) as $p) {
            if ($userId === null || (int)$p['user_id'] === $userId) {
                $out[] = $p;
            }
        }
        return $out;
    }

    public static function createVillaInquiry(int $userId, array $villa, string $type, string $finPlan, string $prefDate, string $notes): string
    {
        $code = 'VIL-2026-' . random_int(400, 999);
        $pdo = Database::connect();
        if ($pdo) {
            $st = $pdo->prepare('INSERT INTO villa_inquiries (inquiry_code, user_id, villa_slug, villa_title, inquiry_type, financing_plan, preferred_date, notes, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, "Submitted")');
            $st->execute([$code, $userId, $villa['slug'], $villa['title'], $type, $finPlan, $prefDate, $notes]);
            return $code;
        }
        $store = Database::readStore();
        $store['villa_inquiries'][] = [
            'id' => count($store['villa_inquiries']) + 1,
            'inquiry_code' => $code,
            'user_id' => $userId,
            'villa_slug' => $villa['slug'],
            'villa_title' => $villa['title'],
            'inquiry_type' => $type,
            'financing_plan' => $finPlan,
            'preferred_date' => $prefDate,
            'notes' => $notes,
            'status' => 'Submitted',
            'created_at' => date('Y-m-d H:i:s'),
        ];
        Database::writeStore($store);
        return $code;
    }

    public static function villaInquiriesForUser(?int $userId = null): array
    {
        $pdo = Database::connect();
        if ($pdo) {
            if ($userId !== null) {
                $st = $pdo->prepare('SELECT * FROM villa_inquiries WHERE user_id = ? ORDER BY id DESC');
                $st->execute([$userId]);
                return $st->fetchAll();
            }
            return $pdo->query('SELECT * FROM villa_inquiries ORDER BY id DESC')->fetchAll();
        }
        $store = Database::readStore();
        $out = [];
        foreach (array_reverse($store['villa_inquiries']) as $v) {
            if ($userId === null || (int)$v['user_id'] === $userId) {
                $out[] = $v;
            }
        }
        return $out;
    }
}
