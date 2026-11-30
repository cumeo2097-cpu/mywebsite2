<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\CatalogData;
use App\Models\OpsModel;
use App\Models\OrderModel;

class PortalController extends Controller
{
    public function index(): void
    {
        $user = Auth::requireRole('customer', 'admin');
        $uid = (int)$user['id'];
        $this->renderPortal($user, $uid, false);
    }

    public function vip(): void
    {
        $user = Auth::requireVipCustomer();
        $uid = (int)$user['id'];
        $this->renderPortal($user, $uid, true);
    }

    private function renderPortal(array $user, int $uid, bool $isVipView): void
    {
        $orders = ($user['role'] === 'admin') ? OrderModel::allOrders() : OrderModel::ordersForUser($uid);
        $policies = OrderModel::policiesForUser($user['role'] === 'admin' ? null : $uid);
        $inquiries = OrderModel::villaInquiriesForUser($user['role'] === 'admin' ? null : $uid);
        $emails = array_values(array_filter(OpsModel::emailLogs(), static fn($e) => strtolower((string)$e['to_gmail']) === strtolower((string)$user['email'])));
        $checks = OpsModel::customerChecks($user['role'] === 'admin' ? null : $uid, null);

        $this->render('portal/index', [
            'title' => ($isVipView ? 'VIP Private Lounge | HOMEPRO®' : 'Cổng Khách hàng | HOMEPRO®'),
            'user' => $user,
            'orders' => $orders,
            'policies' => $policies,
            'inquiries' => $inquiries,
            'emails' => $emails,
            'custChecks' => $checks,
            'villas' => CatalogData::villas(),
            'isVipView' => $isVipView,
        ], true);
    }

    public function verifyAttendance(): void
    {
        verify_csrf();
        $user = Auth::requireRole('customer', 'admin');
        $uid = (int)$user['id'];
        $orderId = (int)($_POST['order_id'] ?? 0);
        $arrivalStatus = trim((string)($_POST['arrival_status'] ?? 'Confirmed On-Time'));
        $note = trim((string)($_POST['customer_note'] ?? ''));
        $dataUri = (string)($_POST['snapshot_base64'] ?? '');

        if (!in_array($arrivalStatus, ['Confirmed On-Time', 'Confirmed Late', 'No-Show Rejected'], true)) {
            $arrivalStatus = 'Confirmed On-Time';
        }

        $orders = ($user['role'] === 'admin') ? OrderModel::allOrders() : OrderModel::ordersForUser($uid);
        $targetOrder = null;
        foreach ($orders as $o) {
            if ((int)$o['id'] === $orderId) {
                $targetOrder = $o;
                break;
            }
        }
        if ($targetOrder === null) {
            flash('error', 'Không tìm thấy đơn dịch vụ hợp lệ để xác nhận thợ tới nhà.');
            redirect('/portal?tab=verify-camera');
        }

        $empId = (int)($targetOrder['assigned_employee_id'] ?? 2);
        if ($empId <= 0) {
            $empId = 2;
        }
        $empName = (string)($targetOrder['assigned_name'] ?? 'Kỹ thuật viên @servpro.com');

        $photoPath = null;
        if (preg_match('#^data:image/(png|jpeg|jpg);base64,(.+)$#is', $dataUri, $m)) {
            $ext = strtolower($m[1]) === 'png' ? 'png' : 'jpg';
            $bin = base64_decode($m[2], true);
            if ($bin !== false && strlen($bin) >= 600 && strlen($bin) <= 4500000) {
                $uploadDir = dirname(__DIR__, 2) . '/uploads/customer_checks';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0775, true);
                }
                $fileName = 'chk_ord' . $orderId . '_' . date('Ymd_His') . '_' . bin2hex(random_bytes(3)) . '.' . $ext;
                file_put_contents($uploadDir . '/' . $fileName, $bin);
                $photoPath = 'uploads/customer_checks/' . $fileName;
            }
        }

        if ($arrivalStatus !== 'No-Show Rejected' && $photoPath === null) {
            flash('error', 'Vui lòng bật Camera trên trình duyệt và chụp ảnh xác thực thợ có mặt trước khi chấm công.');
            redirect('/portal?tab=verify-camera');
        }

        $credit = match ($arrivalStatus) {
            'Confirmed On-Time' => 1.0,
            'Confirmed Late' => 0.5,
            default => 0.0,
        };

        OpsModel::addCustomerCheck(
            (int)$targetOrder['id'],
            (string)$targetOrder['order_code'],
            (int)$targetOrder['user_id'],
            (string)$user['full_name'],
            $empId,
            $empName,
            $arrivalStatus,
            $credit,
            $photoPath,
            $note !== '' ? $note : 'Xác nhận trực tiếp từ Camera Khách hàng.'
        );

        flash('success', "Đã chấm lại công ({$credit} công — {$arrivalStatus}) cho đơn {$targetOrder['order_code']} và đồng bộ tới Quản trị viên & Nhân viên.");
        redirect('/portal?tab=verify-camera');
    }
}
