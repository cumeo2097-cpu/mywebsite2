<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\CatalogData;
use App\Models\OrderModel;

class ShopController extends Controller
{
    public function index(): void
    {
        $this->render('shop/index', [
            'title' => 'Shop 112+ US Home Services & Bonus Insurance | HOMEPRO®',
            'metaDesc' => 'Order 112+ transparent US home services with automatic VIP discounts and bundled health & homeowners insurance perks.',
            'services' => CatalogData::services(),
            'trades' => CatalogData::trades(),
        ]);
    }

    public function checkout(): void
    {
        verify_csrf();
        $user = Auth::user();
        if ($user === null) {
            flash('error', 'Vui lòng hoàn tất đăng nhập 3 bước bằng tài khoản @gmail.com để đặt mua dịch vụ.');
            redirect('/login');
        }

        $cartRaw = (string)($_POST['cart_json'] ?? '[]');
        $cartItems = json_decode($cartRaw, true);
        if (!is_array($cartItems) || empty($cartItems)) {
            flash('error', 'Giỏ hàng hiện đang trống. Vui lòng chọn ít nhất 1 dịch vụ.');
            redirect('/shop');
        }

        $catalogBySku = [];
        foreach (CatalogData::services() as $srv) {
            $catalogBySku[$srv['sku']] = $srv;
        }

        $cleanItems = [];
        $subtotal = 0.0;
        foreach ($cartItems as $ci) {
            $sku = (string)($ci['sku'] ?? '');
            $qty = max(1, min(10, (int)($ci['qty'] ?? 1)));
            if (!isset($catalogBySku[$sku])) {
                continue;
            }
            $srv = $catalogBySku[$sku];
            $subtotal += (float)$srv['price_usd'] * $qty;
            $cleanItems[] = [
                'sku' => $srv['sku'],
                'title' => $srv['title'],
                'price_usd' => (float)$srv['price_usd'],
                'qty' => $qty,
            ];
        }

        if (empty($cleanItems)) {
            flash('error', 'Không tìm thấy dịch vụ hợp lệ trong giỏ hàng.');
            redirect('/shop');
        }

        $isVip = ($user['customer_tier'] ?? 'standard') === 'vip';
        $discount = $isVip ? round($subtotal * 0.10, 2) : 0.0;
        $total = max(0.0, $subtotal - $discount);

        $bonus = 'Tặng Gói Bảo vệ Tai nạn Sinh hoạt & Khảo sát Nhiệt FLIR';
        if ($total >= 5000) {
            $bonus = 'TẶNG MIỄN PHÍ 1 Năm Bảo hiểm Hệ thống Nhà ở Platinum + BHYT Gia đình PPO (Hỗ trợ $1,200)';
        } elseif ($total >= 1500) {
            $bonus = 'TẶNG 6 Tháng Bảo hiểm Thiết bị Nhà ở + Giảm 12% Phí Bảo hiểm Tài sản HO-5';
        }

        $addr = trim((string)($_POST['address'] ?? ''));
        $date = trim((string)($_POST['scheduled_date'] ?? date('Y-m-d', strtotime('+2 days'))));
        $notes = trim((string)($_POST['notes'] ?? ''));
        if ($addr === '') {
            $addr = '1040 Highland Blvd, Los Angeles, CA 90038';
        }

        $orderCode = OrderModel::createOrder((int)$user['id'], $cleanItems, $subtotal, $discount, $total, $bonus, $addr, $date, $notes);
        flash('success', "Đặt đơn dịch vụ {$orderCode} thành công! Quyền lợi tặng kèm: {$bonus}.");
        redirect('/portal');
    }

    public function enrollInsurance(): void
    {
        verify_csrf();
        $user = Auth::user();
        if ($user === null) {
            flash('error', 'Vui lòng đăng nhập tài khoản Khách hàng (@gmail.com) để kích hoạt hợp đồng bảo hiểm.');
            redirect('/login');
        }

        $code = trim((string)($_POST['plan_code'] ?? ''));
        $plan = null;
        foreach (CatalogData::insurancePlans() as $pl) {
            if ($pl['code'] === $code) {
                $plan = $pl;
                break;
            }
        }
        if ($plan === null) {
            flash('error', 'Gói bảo hiểm không hợp lệ.');
            redirect('/insurance');
        }

        $beneficiary = trim((string)($_POST['beneficiary_name'] ?? $user['full_name']));
        $addrOrDob = trim((string)($_POST['property_or_dob'] ?? 'US Residential Policy'));
        $polNum = OrderModel::createInsurancePolicy((int)$user['id'], $plan, $beneficiary, $addrOrDob);
        flash('success', "Đã cấp hợp đồng bảo hiểm {$polNum} ({$plan['name']}) kèm quyền lợi: {$plan['free_bonus']}.");
        redirect('/portal');
    }

    public function bookVilla(): void
    {
        verify_csrf();
        $user = Auth::user();
        if ($user === null) {
            flash('error', 'Vui lòng đăng nhập tài khoản Khách hàng để đặt lịch tham quan hoặc đăng ký mua biệt thự.');
            redirect('/login');
        }

        $slug = trim((string)($_POST['villa_slug'] ?? ''));
        $villa = null;
        foreach (CatalogData::villas() as $v) {
            if ($v['slug'] === $slug) {
                $villa = $v;
                break;
            }
        }
        if ($villa === null) {
            flash('error', 'Không tìm thấy biệt thự được chọn.');
            redirect('/villas');
        }

        $type = trim((string)($_POST['inquiry_type'] ?? 'Private Tour'));
        if (!in_array($type, ['Private Tour', 'Purchase Offer', 'VIP Financing Application'], true)) {
            $type = 'Private Tour';
        }
        $finPlan = trim((string)($_POST['financing_plan'] ?? 'Jumbo Elite 5.15% APR + Tài trợ Closing Cost'));
        $prefDate = trim((string)($_POST['preferred_date'] ?? date('Y-m-d', strtotime('+5 days'))));
        $notes = trim((string)($_POST['notes'] ?? ''));

        $code = OrderModel::createVillaInquiry((int)$user['id'], $villa, $type, $finPlan, $prefDate, $notes);
        flash('success', "Đã ghi nhận hồ sơ {$code} cho biệt thự {$villa['title']}. Quản trị viên sẽ liên hệ qua Gmail của bạn.");
        redirect('/portal');
    }
}
