<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class OpsModel
{
    public static function addAttendance(int $empId, string $empName, string $shiftType, string $photoPath, string $locationNote): int
    {
        $pdo = Database::connect();
        if ($pdo) {
            $st = $pdo->prepare('INSERT INTO attendance_logs (employee_id, employee_name, shift_type, photo_path, location_note, admin_verified) VALUES (?, ?, ?, ?, ?, "Pending")');
            $st->execute([$empId, $empName, $shiftType, $photoPath, $locationNote]);
            $id = (int)$pdo->lastInsertId();
            self::logAudit($empId, 'employee', 'EMP_CAM_CHECKIN', "ATT#{$id}", "{$shiftType} tại {$locationNote}");
            return $id;
        }
        $store = Database::readStore();
        $id = count($store['attendance_logs']) + 1;
        $store['attendance_logs'][] = [
            'id' => $id,
            'employee_id' => $empId,
            'employee_name' => $empName,
            'shift_type' => $shiftType,
            'photo_path' => $photoPath,
            'location_note' => $locationNote,
            'checked_at' => date('Y-m-d H:i:s'),
            'admin_verified' => 'Pending',
            'admin_note' => null,
        ];
        Database::writeStore($store);
        self::logAudit($empId, 'employee', 'EMP_CAM_CHECKIN', "ATT#{$id}", "{$shiftType} tại {$locationNote}");
        return $id;
    }

    public static function attendanceList(?int $empId = null): array
    {
        $pdo = Database::connect();
        if ($pdo) {
            if ($empId !== null) {
                $st = $pdo->prepare('SELECT * FROM attendance_logs WHERE employee_id = ? ORDER BY id DESC');
                $st->execute([$empId]);
                return $st->fetchAll();
            }
            return $pdo->query('SELECT * FROM attendance_logs ORDER BY id DESC')->fetchAll();
        }
        $store = Database::readStore();
        $out = [];
        foreach (array_reverse($store['attendance_logs'] ?? []) as $a) {
            if ($empId === null || (int)$a['employee_id'] === $empId) {
                $out[] = $a;
            }
        }
        return $out;
    }

    public static function verifyAttendance(int $id, string $status, string $note): void
    {
        $pdo = Database::connect();
        if ($pdo) {
            $pdo->prepare('UPDATE attendance_logs SET admin_verified = ?, admin_note = ? WHERE id = ?')->execute([$status, $note, $id]);
            return;
        }
        $store = Database::readStore();
        foreach ($store['attendance_logs'] as &$a) {
            if ((int)$a['id'] === $id) {
                $a['admin_verified'] = $status;
                $a['admin_note'] = $note;
                break;
            }
        }
        unset($a);
        Database::writeStore($store);
    }

    public static function addCustomerCheck(
        int $orderId,
        string $orderCode,
        int $customerId,
        string $customerName,
        int $employeeId,
        string $employeeName,
        string $arrivalStatus,
        float $credit,
        ?string $photoPath,
        string $note
    ): int {
        $checkDate = date('Y-m-d');
        $pdo = Database::connect();
        if ($pdo) {
            $st = $pdo->prepare('INSERT INTO customer_attendance_checks (order_id, customer_id, employee_id, attendance_id, check_date, arrival_status, re_marked_credit, customer_photo_path, customer_note) VALUES (?, ?, ?, NULL, ?, ?, ?, ?, ?)');
            $st->execute([$orderId, $customerId, $employeeId, $checkDate, $arrivalStatus, $credit, $photoPath, $note]);
            $id = (int)$pdo->lastInsertId();
            self::logAudit($customerId, 'customer', 'CUST_CAM_VERIFY', $orderCode, "{$arrivalStatus} ({$credit} công) cho {$employeeName}");
            return $id;
        }
        $store = Database::readStore();
        if (!isset($store['customer_attendance_checks'])) {
            $store['customer_attendance_checks'] = [];
        }
        $id = count($store['customer_attendance_checks']) + 1;
        $store['customer_attendance_checks'][] = [
            'id' => $id,
            'order_id' => $orderId,
            'order_code' => $orderCode,
            'customer_id' => $customerId,
            'customer_name' => $customerName,
            'employee_id' => $employeeId,
            'employee_name' => $employeeName,
            'attendance_id' => null,
            'check_date' => $checkDate,
            'arrival_status' => $arrivalStatus,
            're_marked_credit' => $credit,
            'customer_photo_path' => $photoPath,
            'customer_note' => $note,
            'created_at' => date('Y-m-d H:i:s'),
        ];
        Database::writeStore($store);
        self::logAudit($customerId, 'customer', 'CUST_CAM_VERIFY', $orderCode, "{$arrivalStatus} ({$credit} công) cho {$employeeName}");
        return $id;
    }

    public static function customerChecks(?int $customerId = null, ?int $empId = null): array
    {
        $pdo = Database::connect();
        if ($pdo) {
            $sql = 'SELECT c.*, o.order_code, cu.full_name AS customer_name, em.full_name AS employee_name
                    FROM customer_attendance_checks c
                    LEFT JOIN service_orders o ON c.order_id = o.id
                    LEFT JOIN users cu ON c.customer_id = cu.id
                    LEFT JOIN users em ON c.employee_id = em.id WHERE 1=1';
            $params = [];
            if ($customerId !== null) {
                $sql .= ' AND c.customer_id = ?';
                $params[] = $customerId;
            }
            if ($empId !== null) {
                $sql .= ' AND c.employee_id = ?';
                $params[] = $empId;
            }
            $sql .= ' ORDER BY c.id DESC';
            $st = $pdo->prepare($sql);
            $st->execute($params);
            return $st->fetchAll();
        }
        $store = Database::readStore();
        $out = [];
        foreach (array_reverse($store['customer_attendance_checks'] ?? []) as $row) {
            if ($customerId !== null && (int)$row['customer_id'] !== $customerId) {
                continue;
            }
            if ($empId !== null && (int)$row['employee_id'] !== $empId) {
                continue;
            }
            $out[] = $row;
        }
        return $out;
    }

    public static function chatMessages(?int $roomEmpId = null, string $channelType = 'direct'): array
    {
        $pdo = Database::connect();
        if ($pdo) {
            if ($channelType === 'team_broadcast') {
                return $pdo->query("SELECT * FROM chat_messages WHERE channel_type = 'team_broadcast' ORDER BY id ASC")->fetchAll();
            }
            $st = $pdo->prepare("SELECT * FROM chat_messages WHERE channel_type = 'direct' AND room_employee_id = ? ORDER BY id ASC");
            $st->execute([(int)$roomEmpId]);
            return $st->fetchAll();
        }
        $store = Database::readStore();
        $out = [];
        foreach ($store['chat_messages'] ?? [] as $m) {
            $ch = (string)($m['channel_type'] ?? 'direct');
            if ($channelType === 'team_broadcast') {
                if ($ch === 'team_broadcast') {
                    $out[] = $m;
                }
            } else {
                if ($ch === 'direct' && (int)($m['room_employee_id'] ?? 0) === (int)$roomEmpId) {
                    $out[] = $m;
                }
            }
        }
        return $out;
    }

    public static function addChatMessage(
        ?int $roomEmpId,
        int $senderId,
        string $senderRole,
        string $senderName,
        string $text,
        ?string $jobCode = null,
        ?string $jobTitle = null,
        ?string $jobAddr = null,
        string $channelType = 'direct',
        string $messageType = 'chat',
        string $priority = 'Normal'
    ): void {
        $pdo = Database::connect();
        if ($pdo) {
            $st = $pdo->prepare('INSERT INTO chat_messages (channel_type, room_employee_id, sender_id, sender_role, sender_name, message_type, priority, message_text, attached_job_code, attached_job_title, attached_job_address) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $st->execute([$channelType, $channelType === 'team_broadcast' ? null : $roomEmpId, $senderId, $senderRole, $senderName, $messageType, $priority, $text, $jobCode, $jobTitle, $jobAddr]);
            return;
        }
        $store = Database::readStore();
        $store['chat_messages'][] = [
            'id' => count($store['chat_messages']) + 1,
            'channel_type' => $channelType,
            'room_employee_id' => $channelType === 'team_broadcast' ? 0 : (int)$roomEmpId,
            'sender_id' => $senderId,
            'sender_role' => $senderRole,
            'sender_name' => $senderName,
            'message_type' => $messageType,
            'priority' => $priority,
            'message_text' => $text,
            'attached_job_code' => $jobCode,
            'attached_job_title' => $jobTitle,
            'attached_job_address' => $jobAddr,
            'created_at' => date('Y-m-d H:i:s'),
        ];
        Database::writeStore($store);
    }

    public static function recentReminders(?int $empId = null, int $limit = 8): array
    {
        $pdo = Database::connect();
        if ($pdo) {
            if ($empId !== null) {
                $st = $pdo->prepare("SELECT * FROM chat_messages WHERE message_type = 'reminder' AND (channel_type = 'team_broadcast' OR room_employee_id = ?) ORDER BY id DESC LIMIT " . (int)$limit);
                $st->execute([$empId]);
                return $st->fetchAll();
            }
            return $pdo->query("SELECT * FROM chat_messages WHERE message_type = 'reminder' ORDER BY id DESC LIMIT " . (int)$limit)->fetchAll();
        }
        $store = Database::readStore();
        $out = [];
        foreach (array_reverse($store['chat_messages'] ?? []) as $m) {
            if (($m['message_type'] ?? 'chat') !== 'reminder') {
                continue;
            }
            if ($empId !== null && ($m['channel_type'] ?? 'direct') !== 'team_broadcast' && (int)($m['room_employee_id'] ?? 0) !== $empId) {
                continue;
            }
            $out[] = $m;
            if (count($out) >= $limit) {
                break;
            }
        }
        return $out;
    }

    public static function logAudit(int $actorId, string $actorRole, string $actionCode, string $targetRef, string $details): void
    {
        $pdo = Database::connect();
        if ($pdo) {
            $st = $pdo->prepare('INSERT INTO audit_logs (actor_id, actor_role, action_code, target_ref, details) VALUES (?, ?, ?, ?, ?)');
            $st->execute([$actorId, $actorRole, $actionCode, $targetRef, $details]);
            return;
        }
        $store = Database::readStore();
        if (!isset($store['audit_logs'])) {
            $store['audit_logs'] = [];
        }
        $store['audit_logs'][] = [
            'id' => count($store['audit_logs']) + 1,
            'actor_id' => $actorId,
            'actor_role' => $actorRole,
            'action_code' => $actionCode,
            'target_ref' => $targetRef,
            'details' => $details,
            'created_at' => date('Y-m-d H:i:s'),
        ];
        Database::writeStore($store);
    }

    public static function auditLogs(int $limit = 40): array
    {
        $pdo = Database::connect();
        if ($pdo) {
            return $pdo->query('SELECT a.*, u.full_name AS actor_name FROM audit_logs a LEFT JOIN users u ON a.actor_id = u.id ORDER BY a.id DESC LIMIT ' . (int)$limit)->fetchAll();
        }
        $store = Database::readStore();
        $usersById = [];
        foreach ($store['users'] ?? [] as $u) {
            $usersById[(int)$u['id']] = $u['full_name'];
        }
        $out = [];
        foreach (array_slice(array_reverse($store['audit_logs'] ?? []), 0, $limit) as $row) {
            $row['actor_name'] = $usersById[(int)$row['actor_id']] ?? ('User #' . $row['actor_id']);
            $out[] = $row;
        }
        return $out;
    }

    public static function getSmtpSettings(): array
    {
        $pdo = Database::connect();
        if ($pdo) {
            $row = $pdo->query('SELECT smtp_email, smtp_app_password FROM smtp_settings WHERE id = 1')->fetch();
            if ($row) {
                return $row;
            }
        }
        $store = Database::readStore();
        return $store['smtp_settings'] ?? ['smtp_email' => '', 'smtp_app_password' => ''];
    }

    public static function saveSmtpSettings(string $email, string $pass): void
    {
        $pdo = Database::connect();
        if ($pdo) {
            $pdo->prepare('INSERT INTO smtp_settings (id, smtp_email, smtp_app_password) VALUES (1, ?, ?) ON DUPLICATE KEY UPDATE smtp_email = VALUES(smtp_email), smtp_app_password = VALUES(smtp_app_password)')->execute([$email, $pass]);
            return;
        }
        $store = Database::readStore();
        $store['smtp_settings'] = ['smtp_email' => $email, 'smtp_app_password' => $pass];
        Database::writeStore($store);
    }

    public static function logEmail(int $adminId, string $toGmail, string $subject, string $bodyHtml, string $mode, string $note): void
    {
        $pdo = Database::connect();
        if ($pdo) {
            $st = $pdo->prepare('INSERT INTO email_logs (admin_id, to_gmail, subject, body_html, delivery_mode, status_note) VALUES (?, ?, ?, ?, ?, ?)');
            $st->execute([$adminId, $toGmail, $subject, $bodyHtml, $mode, $note]);
            return;
        }
        $store = Database::readStore();
        $store['email_logs'][] = [
            'id' => count($store['email_logs']) + 1,
            'admin_id' => $adminId,
            'to_gmail' => $toGmail,
            'subject' => $subject,
            'body_html' => $bodyHtml,
            'delivery_mode' => $mode,
            'status_note' => $note,
            'sent_at' => date('Y-m-d H:i:s'),
        ];
        Database::writeStore($store);
    }

    public static function emailLogs(): array
    {
        $pdo = Database::connect();
        if ($pdo) {
            return $pdo->query('SELECT * FROM email_logs ORDER BY id DESC LIMIT 30')->fetchAll();
        }
        $store = Database::readStore();
        return array_slice(array_reverse($store['email_logs'] ?? []), 0, 30);
    }
}
