<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\SmtpMailer;
use App\Models\CatalogData;
use App\Models\OpsModel;
use App\Models\OrderModel;
use App\Models\User;

class AdminController extends Controller
{
    public function index(): void
    {
        $admin = Auth::requireRole('admin');
        $employees = User::allByRole('employee');
        $customers = User::allByRole('customer');
        $allUsers = User::allByRole(null);
        $orders = OrderModel::allOrders();
        $policies = OrderModel::policiesForUser(null);
        $villas = OrderModel::villaInquiriesForUser(null);
        $attendance = OpsModel::attendanceList(null);
        $custChecks = OpsModel::customerChecks(null, null);
        $activeEmpId = (int)($_GET['chat_emp'] ?? (!empty($employees) ? $employees[0]['id'] : 2));
        $chat = OpsModel::chatMessages($activeEmpId, 'direct');
        $reminders = OpsModel::recentReminders(null, 8);
        $emailLogs = OpsModel::emailLogs();
        $smtp = OpsModel::getSmtpSettings();
        $auditLogs = OpsModel::auditLogs(40);
        $servicesCatalog = CatalogData::services();

        $this->render('admin/index', [
            'title' => 'Executive Command Dashboard | HOMEPRO® Admin',
            'user' => $admin,
            'employees' => $employees,
            'customers' => $customers,
            'allUsers' => $allUsers,
            'orders' => $orders,
            'policies' => $policies,
            'villas' => $villas,
            'attendance' => $attendance,
            'custChecks' => $custChecks,
            'activeEmpId' => $activeEmpId,
            'chat' => $chat,
            'reminders' => $reminders,
            'emailLogs' => $emailLogs,
            'smtp' => $smtp,
            'auditLogs' => $auditLogs,
            'servicesCatalog' => $servicesCatalog,
        ], true);
    }

    public function assignOrder(): void
    {
        verify_csrf();
        Auth::requireRole('admin');
        $orderId = (int)($_POST['order_id'] ?? 0);
        $empId = (int)($_POST['employee_id'] ?? 0);
        $status = trim((string)($_POST['status'] ?? 'Assigned'));
        OrderModel::assignAndUpdate($orderId, $empId > 0 ? $empId : null, $status);
        flash('success', "Đã phân công và cập nhật đơn #{$orderId} -> {$status}.");
        redirect('/admin?tab=orders');
    }

    public function chatAssign(): void
    {
        verify_csrf();
        $admin = Auth::requireRole('admin');
        $empId = (int)($_POST['room_employee_id'] ?? 2);
        $msg = trim((string)($_POST['message_text'] ?? ''));
        $orderId = (int)($_POST['attach_order_id'] ?? 0);

        $jobCode = null;
        $jobTitle = null;
        $jobAddr = null;
        if ($orderId > 0) {
            foreach (OrderModel::allOrders() as $o) {
                if ((int)$o['id'] === $orderId) {
                    $jobCode = (string)$o['order_code'];
                    $items = json_decode((string)$o['items_json'], true);
                    $jobTitle = !empty($items[0]['title']) ? (string)$items[0]['title'] : 'US Home Service Package';
                    $jobAddr = (string)$o['address'];
                    OrderModel::assignAndUpdate($orderId, $empId, 'Assigned');
                    break;
                }
            }
        }

        if ($msg === '' && $jobCode !== null) {
            $msg = "Admin vừa giao công việc {$jobCode} ({$jobTitle}) tại {$jobAddr} cho bạn trong khung Chat.";
        }
        if ($msg !== '') {
            OpsModel::addChatMessage($empId, (int)$admin['id'], 'admin', (string)$admin['full_name'], $msg, $jobCode, $jobTitle, $jobAddr);
        }

        if (strtolower((string)($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '')) === 'xmlhttprequest') {
            $this->json(['ok' => true, 'messages' => OpsModel::chatMessages($empId)]);
        }
        flash('success', $jobCode ? "Đã gửi tin nhắn & giao việc {$jobCode} trong Chat!" : 'Đã gửi tin nhắn cho Nhân viên.');
        redirect('/admin?tab=chat&chat_emp=' . $empId);
    }

    public function verifyAttendance(): void
    {
        verify_csrf();
        Auth::requireRole('admin');
        $attId = (int)($_POST['attendance_id'] ?? 0);
        $decision = trim((string)($_POST['decision'] ?? 'Approved'));
        if (!in_array($decision, ['Approved', 'Flagged', 'Pending'], true)) {
            $decision = 'Approved';
        }
        $note = trim((string)($_POST['admin_note'] ?? 'Đã kiểm duyệt ảnh Camera'));
        OpsModel::verifyAttendance($attId, $decision, $note);
        flash('success', "Đã cập nhật trạng thái ảnh chấm công #{$attId} -> {$decision}.");
        redirect('/admin?tab=attendance');
    }

    public function saveSmtp(): void
    {
        verify_csrf();
        Auth::requireRole('admin');
        $email = trim((string)($_POST['smtp_email'] ?? ''));
        $pass = trim((string)($_POST['smtp_app_password'] ?? ''));
        OpsModel::saveSmtpSettings($email, $pass);
        flash('success', 'Đã lưu cấu hình Gmail SMTP TLS (smtp.gmail.com:587).');
        redirect('/admin?tab=gmail');
    }

    public function sendGmail(): void
    {
        verify_csrf();
        $admin = Auth::requireRole('admin');
        $toGmail = trim((string)($_POST['to_gmail'] ?? ''));
        $subject = trim((string)($_POST['subject'] ?? 'Thư xác nhận dịch vụ từ HOMEPRO® US'));
        $bodyText = trim((string)($_POST['body_text'] ?? ''));

        if (!filter_var($toGmail, FILTER_VALIDATE_EMAIL)) {
            flash('error', 'Địa chỉ Gmail khách hàng không hợp lệ.');
            redirect('/admin?tab=gmail');
        }
        if ($bodyText === '') {
            flash('error', 'Vui lòng nhập nội dung bức thư gửi khách hàng.');
            redirect('/admin?tab=gmail');
        }

        $htmlBody = '<div style="font-family:Arial,sans-serif;max-width:620px;margin:0 auto;padding:24px;border:1px solid #e2e8f0;border-radius:8px;">'
            . '<h2 style="color:#141519;margin-top:0;">HOMEPRO® US Concierge</h2>'
            . '<p style="color:#334155;line-height:1.6;">' . nl2br(e($bodyText)) . '</p>'
            . '<hr style="border:none;border-top:1px solid #e2e8f0;margin:20px 0;"/>'
            . '<p style="color:#64748b;font-size:12px;">Gửi bởi: ' . e((string)$admin['full_name']) . ' (' . e((string)$admin['email']) . ')</p></div>';

        $smtp = OpsModel::getSmtpSettings();
        $res = SmtpMailer::sendGmail((string)$smtp['smtp_email'], (string)$smtp['smtp_app_password'], $toGmail, $subject, $htmlBody);
        OpsModel::logEmail((int)$admin['id'], $toGmail, $subject, $bodyText, (string)$res['mode'], (string)$res['note']);

        $gmailDeepLink = 'https://mail.google.com/mail/?view=cm&fs=1&to=' . rawurlencode($toGmail) . '&su=' . rawurlencode($subject) . '&body=' . rawurlencode($bodyText);
        $_SESSION['_hp_last_gmail_link'] = $gmailDeepLink;
        flash('success', (string)$res['note']);
        redirect('/admin?tab=gmail');
    }

    public function grantVip(): void
    {
        verify_csrf();
        $admin = Auth::requireRole('admin');
        $uid = (int)($_POST['user_id'] ?? 0);
        $pin = trim((string)($_POST['vip_pin'] ?? ''));
        if ($pin === '') {
            $pin = (string)random_int(100000, 999999);
        }
        if (User::grantVipPin($uid, $pin, (int)$admin['id'])) {
            flash('success', "Đã nâng cấp Khách hàng #{$uid} lên VIP với mã PIN: {$pin}.");
        } else {
            flash('error', 'Không tìm thấy khách hàng để cấp mã PIN VIP.');
        }
        redirect('/admin?tab=users');
    }

    public function updateUser(): void
    {
        verify_csrf();
        Auth::requireRole('admin');
        $uid = (int)($_POST['user_id'] ?? 0);
        $role = trim((string)($_POST['role'] ?? 'customer'));
        $status = trim((string)($_POST['status'] ?? 'Active'));
        $tier = trim((string)($_POST['customer_tier'] ?? 'standard'));
        if (!in_array($role, ['admin', 'employee', 'customer'], true)) {
            $role = 'customer';
        }
        if (!in_array($status, ['Active', 'Suspended'], true)) {
            $status = 'Active';
        }
        if (!in_array($tier, ['standard', 'vip'], true)) {
            $tier = 'standard';
        }
        User::updateRoleAndStatus($uid, $role, $status, $tier);
        flash('success', "Đã cập nhật phân quyền người dùng #{$uid} ({$role} / {$tier} / {$status}).");
        redirect('/admin?tab=users');
    }
}
