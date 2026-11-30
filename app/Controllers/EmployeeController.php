<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\CatalogData;
use App\Models\OpsModel;
use App\Models\OrderModel;
use App\Models\User;

class EmployeeController extends Controller
{
    public function index(): void
    {
        $user = Auth::requireRole('employee', 'admin');
        $empId = (int)$user['id'];
        if ($user['role'] === 'admin') {
            $employees = User::allByRole('employee');
            $empId = !empty($employees) ? (int)$employees[0]['id'] : 2;
        }

        $orders = OrderModel::ordersForEmployee($empId);
        $attendance = OpsModel::attendanceList($empId);
        $custChecks = OpsModel::customerChecks(null, $empId);
        $chat = OpsModel::chatMessages($empId, 'direct');
        $reminders = OpsModel::recentReminders($empId, 8);
        $trades = CatalogData::trades();

        $this->render('employee/index', [
            'title' => 'Bảng Nhân viên Kỹ thuật (@servpro.com) | HOMEPRO®',
            'user' => $user,
            'empId' => $empId,
            'orders' => $orders,
            'attendance' => $attendance,
            'custChecks' => $custChecks,
            'chat' => $chat,
            'reminders' => $reminders,
            'trades' => $trades,
        ], true);
    }

    public function submitAttendance(): void
    {
        verify_csrf();
        $user = Auth::requireRole('employee', 'admin');
        $empId = (int)$user['id'];
        $shiftType = trim((string)($_POST['shift_type'] ?? 'Check-In Sáng'));
        if (!in_array($shiftType, ['Check-In Sáng', 'Check-Out Chiều', 'Xác nhận Hiện trường'], true)) {
            $shiftType = 'Check-In Sáng';
        }
        $locationNote = trim((string)($_POST['location_note'] ?? 'US Field Route Active'));
        $dataUri = (string)($_POST['snapshot_base64'] ?? '');

        if (!preg_match('#^data:image/(png|jpeg|jpg);base64,(.+)$#is', $dataUri, $m)) {
            flash('error', 'Vui lòng mở Camera và chụp ảnh khuôn mặt / hiện trường trước khi chấm công.');
            redirect('/employee?tab=camera');
        }

        $ext = strtolower($m[1]) === 'png' ? 'png' : 'jpg';
        $bin = base64_decode($m[2], true);
        if ($bin === false || strlen($bin) < 600 || strlen($bin) > 4500000) {
            flash('error', 'Dữ liệu ảnh camera không hợp lệ.');
            redirect('/employee?tab=camera');
        }

        $uploadDir = dirname(__DIR__, 2) . '/uploads/attendance';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }
        $fileName = 'att_emp' . $empId . '_' . date('Ymd_His') . '_' . bin2hex(random_bytes(3)) . '.' . $ext;
        file_put_contents($uploadDir . '/' . $fileName, $bin);

        $relPath = 'uploads/attendance/' . $fileName;
        OpsModel::addAttendance($empId, (string)$user['full_name'], $shiftType, $relPath, $locationNote);
        flash('success', "Đã lưu ảnh chấm công Camera ({$shiftType}) lúc " . date('H:i:s') . ' để Quản trị viên & Khách hàng đối chiếu.');
        redirect('/employee?tab=camera');
    }

    public function updateJob(): void
    {
        verify_csrf();
        $user = Auth::requireRole('employee', 'admin');
        $orderId = (int)($_POST['order_id'] ?? 0);
        $status = trim((string)($_POST['status'] ?? 'In Progress'));
        $notes = trim((string)($_POST['notes'] ?? ''));
        if (!in_array($status, ['Assigned', 'In Progress', 'Completed'], true)) {
            $status = 'In Progress';
        }
        $empId = $user['role'] === 'admin' ? (int)($_POST['emp_id'] ?? 2) : (int)$user['id'];
        OrderModel::updateByEmployee($orderId, $empId, $status, $notes);
        OpsModel::logAudit((int)$user['id'], (string)$user['role'], 'JOB_PROGRESS', "ORD#{$orderId}", "Cập nhật -> {$status}: {$notes}");
        flash('success', "Đã cập nhật trạng thái đơn công việc #{$orderId} -> {$status}.");
        redirect('/employee?tab=jobs');
    }

    public function sendChat(): void
    {
        verify_csrf();
        $user = Auth::requireRole('employee', 'admin');
        $roomEmpId = $user['role'] === 'admin' ? (int)($_POST['room_employee_id'] ?? 2) : (int)$user['id'];
        $msg = trim((string)($_POST['message_text'] ?? ''));
        if ($msg !== '') {
            OpsModel::addChatMessage($roomEmpId, (int)$user['id'], 'employee', (string)$user['full_name'], $msg, null, null, null, 'direct', 'chat', 'Normal');
        }
        if (strtolower((string)($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '')) === 'xmlhttprequest') {
            $this->json(['ok' => true, 'messages' => OpsModel::chatMessages($roomEmpId, 'direct')]);
        }
        redirect('/employee?tab=overview');
    }

    public function pollChat(): void
    {
        $user = Auth::requireRole('employee', 'admin');
        $empId = $user['role'] === 'admin' ? (int)($_GET['emp'] ?? 2) : (int)$user['id'];
        $this->json(['ok' => true, 'messages' => OpsModel::chatMessages($empId, 'direct')]);
    }
}
