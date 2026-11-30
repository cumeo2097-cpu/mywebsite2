<?php
declare(strict_types=1);

namespace App\Core;

use App\Models\CatalogData;
use PDO;

class Database
{
    private static ?PDO $pdo = null;
    private static bool $attempted = false;

    public static function connect(): ?PDO
    {
        if (self::$attempted) {
            return self::$pdo;
        }
        self::$attempted = true;
        try {
            $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', DB_HOST, DB_PORT, DB_NAME);
            self::$pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_TIMEOUT => 2,
            ]);
            self::ensureSeeded(self::$pdo);
            return self::$pdo;
        } catch (\Throwable) {
            self::$pdo = null;
            return null;
        }
    }

    public static function storePath(): string
    {
        return dirname(__DIR__, 2) . '/database/runtime_store.json';
    }

    public static function readStore(): array
    {
        $file = self::storePath();
        if (is_file($file)) {
            $raw = file_get_contents($file);
            if ($raw !== false) {
                $data = json_decode($raw, true);
                if (is_array($data) && !empty($data['users'])) {
                    return $data;
                }
            }
        }
        $seed = self::buildSeedData();
        self::writeStore($seed);
        return $seed;
    }

    public static function writeStore(array $store): void
    {
        $file = self::storePath();
        $dir = dirname($file);
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        file_put_contents($file, json_encode($store, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), LOCK_EX);
    }

    private static function ensureSeeded(PDO $pdo): void
    {
        $cnt = (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
        if ($cnt > 0) {
            return;
        }
        $seed = self::buildSeedData();
        $uStmt = $pdo->prepare('INSERT INTO users (id, full_name, email, password_hash, role, customer_tier, vip_pin, access_code_25, phone, department, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        foreach ($seed['users'] as $u) {
            $uStmt->execute([$u['id'], $u['full_name'], $u['email'], $u['password_hash'], $u['role'], $u['customer_tier'], $u['vip_pin'], $u['access_code_25'], $u['phone'], $u['department'], $u['status']]);
        }

        $sStmt = $pdo->prepare('INSERT INTO service_catalog (id, sku, slug, title, category, price_usd, duration_label, warranty_label, bonus_insurance, image_path, summary) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        foreach (CatalogData::services() as $s) {
            $sStmt->execute([$s['id'], $s['sku'], $s['slug'], $s['title'], $s['category'], $s['price_usd'], $s['duration_label'], $s['warranty_label'], $s['bonus_insurance'], $s['image'], $s['summary']]);
        }

        $pStmt = $pdo->prepare('INSERT INTO insurance_plans (plan_code, name, pillar, monthly_usd, coverage_cap, deductible, free_bonus, image_path, features_json) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
        foreach (CatalogData::insurancePlans() as $pl) {
            $pStmt->execute([$pl['code'], $pl['name'], $pl['pillar'], $pl['monthly_usd'], $pl['coverage_cap'], $pl['deductible'], $pl['free_bonus'], $pl['image'], json_encode($pl['features'], JSON_UNESCAPED_UNICODE)]);
        }

        $vStmt = $pdo->prepare('INSERT INTO villa_listings (id, slug, title, city_state, price_usd, beds, baths, sqft, sponsorship_grant_usd, apr_rate, ext_image, rooms_json, included_perks_json, summary) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        foreach (CatalogData::villas() as $vl) {
            $vStmt->execute([$vl['id'], $vl['slug'], $vl['title'], $vl['city_state'], $vl['price_usd'], $vl['beds'], $vl['baths'], $vl['sqft'], $vl['sponsorship_grant_usd'], $vl['apr_rate'], $vl['ext_image'], json_encode($vl['rooms'], JSON_UNESCAPED_UNICODE), json_encode($vl['included_perks'], JSON_UNESCAPED_UNICODE), $vl['summary']]);
        }

        $oStmt = $pdo->prepare('INSERT INTO service_orders (order_code, user_id, assigned_employee_id, items_json, subtotal_usd, vip_discount_usd, total_usd, bonus_insurance_granted, address, scheduled_date, status, notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        foreach ($seed['service_orders'] as $o) {
            $oStmt->execute([$o['order_code'], $o['user_id'], $o['assigned_employee_id'], $o['items_json'], $o['subtotal_usd'], $o['vip_discount_usd'], $o['total_usd'], $o['bonus_insurance_granted'], $o['address'], $o['scheduled_date'], $o['status'], $o['notes']]);
        }

        $polStmt = $pdo->prepare('INSERT INTO insurance_policies (policy_number, user_id, plan_code, plan_name, pillar, monthly_usd, beneficiary_name, property_or_dob, bonus_perk, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        foreach ($seed['insurance_policies'] as $pol) {
            $polStmt->execute([$pol['policy_number'], $pol['user_id'], $pol['plan_code'], $pol['plan_name'], $pol['pillar'], $pol['monthly_usd'], $pol['beneficiary_name'], $pol['property_or_dob'], $pol['bonus_perk'], $pol['status']]);
        }

        $viStmt = $pdo->prepare('INSERT INTO villa_inquiries (inquiry_code, user_id, villa_slug, villa_title, inquiry_type, financing_plan, preferred_date, notes, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
        foreach ($seed['villa_inquiries'] as $vi) {
            $viStmt->execute([$vi['inquiry_code'], $vi['user_id'], $vi['villa_slug'], $vi['villa_title'], $vi['inquiry_type'], $vi['financing_plan'], $vi['preferred_date'], $vi['notes'], $vi['status']]);
        }

        $cStmt = $pdo->prepare('INSERT INTO chat_messages (channel_type, room_employee_id, sender_id, sender_role, sender_name, message_type, priority, message_text, attached_job_code, attached_job_title, attached_job_address) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        foreach ($seed['chat_messages'] as $cm) {
            $cStmt->execute([
                $cm['channel_type'] ?? 'direct',
                $cm['room_employee_id'],
                $cm['sender_id'],
                $cm['sender_role'],
                $cm['sender_name'],
                $cm['message_type'] ?? 'chat',
                $cm['priority'] ?? 'Normal',
                $cm['message_text'],
                $cm['attached_job_code'],
                $cm['attached_job_title'],
                $cm['attached_job_address'],
            ]);
        }

        $aStmt = $pdo->prepare('INSERT INTO attendance_logs (employee_id, employee_name, shift_type, photo_path, location_note, admin_verified, admin_note) VALUES (?, ?, ?, ?, ?, ?, ?)');
        foreach ($seed['attendance_logs'] as $att) {
            $aStmt->execute([$att['employee_id'], $att['employee_name'], $att['shift_type'], $att['photo_path'], $att['location_note'], $att['admin_verified'], $att['admin_note']]);
        }

        $chkStmt = $pdo->prepare('INSERT INTO customer_attendance_checks (order_id, customer_id, employee_id, attendance_id, check_date, arrival_status, re_marked_credit, customer_photo_path, customer_note) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
        foreach ($seed['customer_attendance_checks'] as $chk) {
            $chkStmt->execute([$chk['order_id'], $chk['customer_id'], $chk['employee_id'], $chk['attendance_id'], $chk['check_date'], $chk['arrival_status'], $chk['re_marked_credit'], $chk['customer_photo_path'], $chk['customer_note']]);
        }

        $audStmt = $pdo->prepare('INSERT INTO audit_logs (actor_id, actor_role, action_code, target_ref, details) VALUES (?, ?, ?, ?, ?)');
        foreach ($seed['audit_logs'] as $al) {
            $audStmt->execute([$al['actor_id'], $al['actor_role'], $al['action_code'], $al['target_ref'], $al['details']]);
        }

        $pinStmt = $pdo->prepare('INSERT INTO vip_pins (pin_code, issued_to_email, issued_by_admin_id, is_active) VALUES (?, ?, ?, 1)');
        $pinStmt->execute(['882491', 'victoria.sterling@gmail.com', 1]);
    }

    public static function buildSeedData(): array
    {
        $admH = password_hash('Admin@2026', PASSWORD_DEFAULT);
        $empH = password_hash('Staff@2026', PASSWORD_DEFAULT);
        $stdH = password_hash('Guest@2026', PASSWORD_DEFAULT);
        $vipH = password_hash('Vip@2026', PASSWORD_DEFAULT);

        return [
            'users' => [
                [
                    'id' => 1,
                    'full_name' => 'Alexander Sterling — Executive Director',
                    'email' => 'director@adservpro.com',
                    'password_hash' => $admH,
                    'role' => 'admin',
                    'customer_tier' => 'vip',
                    'vip_pin' => null,
                    'access_code_25' => '562-651-1145-2120-12541-849201',
                    'phone' => '(855) 742-9801',
                    'department' => 'National Operations Command',
                    'status' => 'Active',
                    'created_at' => '2026-10-01 08:00:00',
                ],
                [
                    'id' => 2,
                    'full_name' => 'Marcus Vance — Master HVAC & Smart Lead',
                    'email' => 'marcus.vance@servpro.com',
                    'password_hash' => $empH,
                    'role' => 'employee',
                    'customer_tier' => 'standard',
                    'vip_pin' => null,
                    'access_code_25' => '784-912-3305-6418-90234-517628',
                    'phone' => '(310) 555-0194',
                    'department' => 'HVAC & Smart Home Systems',
                    'status' => 'Active',
                    'created_at' => '2026-10-02 08:30:00',
                ],
                [
                    'id' => 3,
                    'full_name' => 'Elena Brooks — Plumbing & Remodel Specialist',
                    'email' => 'elena.brooks@servpro.com',
                    'password_hash' => $empH,
                    'role' => 'employee',
                    'customer_tier' => 'standard',
                    'vip_pin' => null,
                    'access_code_25' => '419-208-7751-3940-62815-930472',
                    'phone' => '(512) 555-0147',
                    'department' => 'Plumbing & Luxury Remodeling',
                    'status' => 'Active',
                    'created_at' => '2026-10-03 09:00:00',
                ],
                [
                    'id' => 4,
                    'full_name' => 'David Nguyen',
                    'email' => 'david.nguyen@gmail.com',
                    'password_hash' => $stdH,
                    'role' => 'customer',
                    'customer_tier' => 'standard',
                    'vip_pin' => null,
                    'access_code_25' => null,
                    'phone' => '(408) 555-0162',
                    'department' => null,
                    'status' => 'Active',
                    'created_at' => '2026-11-10 10:15:00',
                ],
                [
                    'id' => 5,
                    'full_name' => 'Victoria Sterling-Hayes',
                    'email' => 'victoria.sterling@gmail.com',
                    'password_hash' => $vipH,
                    'role' => 'customer',
                    'customer_tier' => 'vip',
                    'vip_pin' => '882491',
                    'access_code_25' => null,
                    'phone' => '(310) 555-0188',
                    'department' => null,
                    'status' => 'Active',
                    'created_at' => '2026-11-12 14:20:00',
                ],
            ],
            'service_orders' => [
                [
                    'id' => 1,
                    'order_code' => 'HP-ORD-2026-901',
                    'user_id' => 4,
                    'assigned_employee_id' => 2,
                    'items_json' => json_encode([
                        ['sku' => 'HP-004', 'title' => '24-Point Seasonal HVAC Tune-Up & Coil Flush', 'price_usd' => 189, 'qty' => 1],
                        ['sku' => 'HP-014', 'title' => 'Smart Automatic Water Shutoff Valve (Flo by Moen)', 'price_usd' => 1150, 'qty' => 1],
                    ], JSON_UNESCAPED_UNICODE),
                    'subtotal_usd' => 1339.00,
                    'vip_discount_usd' => 0.00,
                    'total_usd' => 1339.00,
                    'bonus_insurance_granted' => 'Giảm 12% Phí Bảo hiểm Nhà ở HO-5 & Bảo hành Lỗi thiết bị 12 tháng',
                    'address' => '2418 Oak Creek Ln, Austin, TX 78746',
                    'scheduled_date' => '2026-11-30',
                    'status' => 'Assigned',
                    'notes' => 'Bấm chuông cổng phụ bên phải trước khi lắp đặt.',
                    'created_at' => '2026-11-26 09:30:00',
                ],
                [
                    'id' => 2,
                    'order_code' => 'HP-ORD-2026-902',
                    'user_id' => 5,
                    'assigned_employee_id' => 2,
                    'items_json' => json_encode([
                        ['sku' => 'HP-038', 'title' => '10.4 kW Monocrystalline Black-on-Black Solar Array', 'price_usd' => 22400, 'qty' => 1],
                    ], JSON_UNESCAPED_UNICODE),
                    'subtotal_usd' => 22400.00,
                    'vip_discount_usd' => 2240.00,
                    'total_usd' => 20160.00,
                    'bonus_insurance_granted' => 'Tặng 1 Năm Bảo hiểm Y tế Gia đình PPO + Bảo hiểm Tấm pin Thiên tai',
                    'address' => '1140 Loma Linda Dr, Beverly Hills, CA 90210',
                    'scheduled_date' => '2026-12-02',
                    'status' => 'In Progress',
                    'notes' => 'Khách VIP có mặt lúc 09:00 AM để nghiệm thu tiến độ lắp đặt pin.',
                    'created_at' => '2026-11-27 11:00:00',
                ],
            ],
            'insurance_policies' => [
                [
                    'id' => 1,
                    'policy_number' => 'INS-HP-88401',
                    'user_id' => 4,
                    'plan_code' => 'WRT-PLATINUM',
                    'plan_name' => 'Whole-Home Systems & Appliance Warranty Pro',
                    'pillar' => 'warranty',
                    'monthly_usd' => 79.00,
                    'beneficiary_name' => 'David Nguyen',
                    'property_or_dob' => '2418 Oak Creek Ln, Austin, TX 78746',
                    'bonus_perk' => 'Miễn phí Bảo vệ Tai nạn Sinh hoạt Gia đình',
                    'status' => 'Active',
                    'created_at' => '2026-11-20 15:00:00',
                ],
                [
                    'id' => 2,
                    'policy_number' => 'INS-HP-99120',
                    'user_id' => 5,
                    'plan_code' => 'FIN-BUNDLE-VIP',
                    'plan_name' => 'All-In-One Family Health + Villa Asset + Warranty',
                    'pillar' => 'health',
                    'monthly_usd' => 495.00,
                    'beneficiary_name' => 'Victoria Sterling-Hayes & Gia đình',
                    'property_or_dob' => '1140 Loma Linda Dr, Beverly Hills, CA 90210',
                    'bonus_perk' => 'Gói Tài trợ $2,500 Nâng cấp Smart Home + Đặc quyền PIN VIP',
                    'status' => 'Active',
                    'created_at' => '2026-11-22 10:00:00',
                ],
            ],
            'villa_inquiries' => [
                [
                    'id' => 1,
                    'inquiry_code' => 'VIL-2026-304',
                    'user_id' => 5,
                    'villa_slug' => 'beverly-hills-trousdale-limestone-estate',
                    'villa_title' => 'Beverly Hills Trousdale Limestone Estate',
                    'inquiry_type' => 'Private Tour',
                    'financing_plan' => 'Gói Jumbo Elite 5.15% APR + Tài trợ $125,000 Closing Cost',
                    'preferred_date' => '2026-12-05',
                    'notes' => 'Yêu cầu xem kỹ 5 không gian nội thất và kiểm tra chứng nhận Solar + Roof.',
                    'status' => 'Scheduled',
                    'created_at' => '2026-11-27 16:00:00',
                ],
            ],
            'attendance_logs' => [
                [
                    'id' => 1,
                    'employee_id' => 2,
                    'employee_name' => 'Marcus Vance — Master HVAC & Smart Lead',
                    'shift_type' => 'Check-In Sáng',
                    'photo_path' => 'assets/images/editorial/hero_estate_tech.jpg',
                    'location_note' => 'Beverly Hills Zone • Vehicle #VAN-CA-04',
                    'checked_at' => '2026-11-29 08:05:00',
                    'admin_verified' => 'Approved',
                    'admin_note' => 'Đủ đồng phục, thiết bị đo áp suất HVAC & kiểm tra pin Solar.',
                ],
                [
                    'id' => 2,
                    'employee_id' => 3,
                    'employee_name' => 'Elena Brooks — Plumbing & Remodel Specialist',
                    'shift_type' => 'Xác nhận Hiện trường',
                    'photo_path' => 'assets/images/services/srv_011.jpg',
                    'location_note' => 'Austin Westlake • Vehicle #VAN-TX-09',
                    'checked_at' => '2026-11-29 08:40:00',
                    'admin_verified' => 'Approved',
                    'admin_note' => 'Đã có mặt kiểm tra van đóng nước thông minh tại Austin.',
                ],
            ],
            'customer_attendance_checks' => [
                [
                    'id' => 1,
                    'order_id' => 2,
                    'order_code' => 'HP-ORD-2026-902',
                    'customer_id' => 5,
                    'customer_name' => 'Victoria Sterling-Hayes',
                    'employee_id' => 2,
                    'employee_name' => 'Marcus Vance — Master HVAC & Smart Lead',
                    'attendance_id' => 1,
                    'check_date' => '2026-11-29',
                    'arrival_status' => 'Confirmed On-Time',
                    're_marked_credit' => 1.0,
                    'customer_photo_path' => 'assets/images/services/srv_038.jpg',
                    'customer_note' => 'Khách xác nhận qua camera cổng chính: Kỹ thuật viên Marcus có mặt đúng 08:55 AM.',
                    'created_at' => '2026-11-29 08:58:00',
                ],
            ],
            'chat_messages' => [
                [
                    'id' => 1,
                    'channel_type' => 'team_broadcast',
                    'room_employee_id' => 0,
                    'sender_id' => 1,
                    'sender_role' => 'admin',
                    'sender_name' => 'Alexander Sterling (Admin)',
                    'message_type' => 'reminder',
                    'priority' => 'Urgent',
                    'message_text' => 'NHẮC NHỞ TOÀN ĐỘI: Bắt buộc chụp Camera Check-In trước 08:30 AM và nhờ khách hàng chụp xác nhận trên Cổng Khách hàng khi vừa tới nhà để tính đủ 1.0 công.',
                    'attached_job_code' => null,
                    'attached_job_title' => null,
                    'attached_job_address' => null,
                    'created_at' => '2026-11-29 07:45:00',
                ],
                [
                    'id' => 2,
                    'channel_type' => 'direct',
                    'room_employee_id' => 2,
                    'sender_id' => 1,
                    'sender_role' => 'admin',
                    'sender_name' => 'Alexander Sterling (Admin)',
                    'message_type' => 'job_dispatch',
                    'priority' => 'Normal',
                    'message_text' => 'Chào Marcus, anh vừa giao ca lắp Solar 10.4kW tại Beverly Hills. Em chụp camera chấm công buổi sáng trước khi xuất xe nhé.',
                    'attached_job_code' => 'HP-ORD-2026-902',
                    'attached_job_title' => '10.4 kW Monocrystalline Black-on-Black Solar Array',
                    'attached_job_address' => '1140 Loma Linda Dr, Beverly Hills, CA 90210',
                    'created_at' => '2026-11-29 08:00:00',
                ],
                [
                    'id' => 3,
                    'channel_type' => 'direct',
                    'room_employee_id' => 2,
                    'sender_id' => 2,
                    'sender_role' => 'employee',
                    'sender_name' => 'Marcus Vance',
                    'message_type' => 'chat',
                    'priority' => 'Normal',
                    'message_text' => 'Rõ thưa sếp, em đã chụp Camera Check-In và khách hàng Victoria đã xác nhận có mặt đúng giờ trên cổng khách hàng.',
                    'attached_job_code' => null,
                    'attached_job_title' => null,
                    'attached_job_address' => null,
                    'created_at' => '2026-11-29 09:02:00',
                ],
                [
                    'id' => 4,
                    'channel_type' => 'direct',
                    'room_employee_id' => 3,
                    'sender_id' => 1,
                    'sender_role' => 'admin',
                    'sender_name' => 'Alexander Sterling (Admin)',
                    'message_type' => 'reminder',
                    'priority' => 'Normal',
                    'message_text' => 'Nhắc nhở Elena: Lưu ý kiểm tra áp suất nước tổng sau khi gắn van ngắt tự động Flo by Moen ở khu vực Austin.',
                    'attached_job_code' => null,
                    'attached_job_title' => null,
                    'attached_job_address' => null,
                    'created_at' => '2026-11-29 08:30:00',
                ],
            ],
            'audit_logs' => [
                ['id' => 1, 'actor_id' => 1, 'actor_role' => 'admin', 'action_code' => 'VIP_PIN_ISSUE', 'target_ref' => 'victoria.sterling@gmail.com', 'details' => 'Cấp mã PIN VIP 882491 cho khách hàng hạng biệt thự.', 'created_at' => '2026-11-28 09:00:00'],
                ['id' => 2, 'actor_id' => 1, 'actor_role' => 'admin', 'action_code' => 'TEAM_REMINDER', 'target_ref' => '#team_broadcast', 'details' => 'Gửi nhắc nhở chấm công camera 2 chiều trước 08:30 AM.', 'created_at' => '2026-11-29 07:45:00'],
                ['id' => 3, 'actor_id' => 2, 'actor_role' => 'employee', 'action_code' => 'EMP_CAM_CHECKIN', 'target_ref' => 'ATT#1', 'details' => 'Marcus Vance chụp Camera Check-In Sáng tại Beverly Hills Zone.', 'created_at' => '2026-11-29 08:05:00'],
                ['id' => 4, 'actor_id' => 5, 'actor_role' => 'customer', 'action_code' => 'CUST_CAM_VERIFY', 'target_ref' => 'HP-ORD-2026-902', 'details' => 'Khách Victoria Sterling xác nhận kỹ thuật viên có mặt đúng giờ (1.0 công).', 'created_at' => '2026-11-29 08:58:00'],
            ],
            'email_logs' => [],
            'smtp_settings' => ['smtp_email' => '', 'smtp_app_password' => ''],
            'vip_pins' => [
                ['id' => 1, 'pin_code' => '882491', 'issued_to_email' => 'victoria.sterling@gmail.com', 'issued_by_admin_id' => 1, 'is_active' => 1, 'created_at' => '2026-11-12 14:20:00'],
            ],
        ];
    }
}
