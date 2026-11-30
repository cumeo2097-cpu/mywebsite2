<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\OpsModel;
use App\Models\OrderModel;
use App\Models\User;

class ChatController extends Controller
{
    public function index(): void
    {
        $user = Auth::requireRole('employee', 'admin');
        $employees = User::allByRole('employee');
        $channel = (string)($_GET['channel'] ?? 'team');
        if (!in_array($channel, ['team', 'direct'], true)) {
            $channel = 'team';
        }
        $activeEmpId = (int)($_GET['emp'] ?? ($user['role'] === 'employee' ? (int)$user['id'] : (!empty($employees) ? (int)$employees[0]['id'] : 2)));
        $channelType = ($channel === 'team') ? 'team_broadcast' : 'direct';

        $messages = OpsModel::chatMessages($activeEmpId, $channelType);
        $reminders = OpsModel::recentReminders($user['role'] === 'employee' ? (int)$user['id'] : null, 8);
        $orders = ($user['role'] === 'admin') ? OrderModel::allOrders() : OrderModel::ordersForEmployee((int)$user['id']);
        $custChecks = OpsModel::customerChecks(null, $user['role'] === 'employee' ? (int)$user['id'] : null);

        $this->render('chat/index', [
            'title' => 'Phòng Chat Nội bộ & Nhắc nhở Công trình | HOMEPRO®',
            'user' => $user,
            'employees' => $employees,
            'channel' => $channel,
            'activeEmpId' => $activeEmpId,
            'messages' => $messages,
            'reminders' => $reminders,
            'orders' => $orders,
            'custChecks' => array_slice($custChecks, 0, 5),
        ], true);
    }

    public function send(): void
    {
        verify_csrf();
        $user = Auth::requireRole('employee', 'admin');
        $channel = (string)($_POST['channel'] ?? 'team');
        $channelType = ($channel === 'team') ? 'team_broadcast' : 'direct';
        $roomEmpId = ($user['role'] === 'admin') ? (int)($_POST['room_employee_id'] ?? 2) : (int)$user['id'];
        $msg = trim((string)($_POST['message_text'] ?? ''));

        $msgType = 'chat';
        $priority = 'Normal';
        $jobCode = null;
        $jobTitle = null;
        $jobAddr = null;

        if ($user['role'] === 'admin') {
            $reqType = trim((string)($_POST['message_type'] ?? 'chat'));
            if (in_array($reqType, ['chat', 'reminder', 'job_dispatch'], true)) {
                $msgType = $reqType;
            }
            $reqPrio = trim((string)($_POST['priority'] ?? 'Normal'));
            if (in_array($reqPrio, ['Normal', 'Urgent'], true)) {
                $priority = $reqPrio;
            }
            $orderId = (int)($_POST['attach_order_id'] ?? 0);
            if ($orderId > 0) {
                foreach (OrderModel::allOrders() as $o) {
                    if ((int)$o['id'] === $orderId) {
                        $jobCode = (string)$o['order_code'];
                        $items = json_decode((string)$o['items_json'], true);
                        $jobTitle = !empty($items[0]['title']) ? (string)$items[0]['title'] : 'US Home Service';
                        $jobAddr = (string)$o['address'];
                        $msgType = 'job_dispatch';
                        if ($channelType === 'direct') {
                            OrderModel::assignAndUpdate($orderId, $roomEmpId, 'Assigned');
                        }
                        break;
                    }
                }
            }
        }

        if ($msg === '' && $jobCode !== null) {
            $msg = "Giao công việc {$jobCode} ({$jobTitle}) tại {$jobAddr}.";
        }
        if ($msg !== '') {
            OpsModel::addChatMessage(
                $roomEmpId,
                (int)$user['id'],
                (string)$user['role'],
                (string)$user['full_name'],
                $msg,
                $jobCode,
                $jobTitle,
                $jobAddr,
                $channelType,
                $msgType,
                $priority
            );
            $auditCode = ($msgType === 'reminder') ? 'ADMIN_REMINDER' : (($jobCode !== null) ? 'CHAT_JOB_DISPATCH' : 'INTERNAL_CHAT');
            OpsModel::logAudit((int)$user['id'], (string)$user['role'], $auditCode, $channelType === 'team_broadcast' ? '#team_broadcast' : "EMP#{$roomEmpId}", $msg);
        }

        $redirectUrl = '/chat?channel=' . $channel . ($channel === 'direct' ? '&emp=' . $roomEmpId : '');
        flash('success', $msgType === 'reminder' ? 'Đã phát thông báo nhắc nhở tới đội kỹ thuật.' : 'Đã gửi tin nhắn thành công.');
        redirect($redirectUrl);
    }

    public function poll(): void
    {
        $user = Auth::requireRole('employee', 'admin');
        $channel = (string)($_GET['channel'] ?? 'team');
        $channelType = ($channel === 'team') ? 'team_broadcast' : 'direct';
        $empId = ($user['role'] === 'admin') ? (int)($_GET['emp'] ?? 2) : (int)$user['id'];
        $this->json([
            'ok' => true,
            'messages' => OpsModel::chatMessages($empId, $channelType),
            'reminders' => OpsModel::recentReminders($user['role'] === 'employee' ? (int)$user['id'] : null, 5),
        ]);
    }
}
