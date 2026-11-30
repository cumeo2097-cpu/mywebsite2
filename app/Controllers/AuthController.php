<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\User;

class AuthController extends Controller
{
    public function step1Role(): void
    {
        if (Auth::check()) {
            $role = Auth::role();
            redirect($role === 'admin' ? '/admin' : ($role === 'employee' ? '/employee' : '/portal'));
        }
        $this->render('auth/step1_role', [
            'title' => 'Chọn Vai trò Đăng nhập — Bước 1/3 | HOMEPRO®',
            'metaDesc' => 'Cổng xác thực đa vai trò HOMEPRO®: Quản trị viên, Nhân viên Kỹ thuật và Khách hàng.',
        ], true);
    }

    public function step2Domain(): void
    {
        $role = (string)($_GET['role'] ?? $_SESSION['_hp_flow']['role'] ?? 'customer');
        if (!in_array($role, ['admin', 'employee', 'customer'], true)) {
            $role = 'customer';
        }
        $_SESSION['_hp_flow']['role'] = $role;

        $this->render('auth/step2_domain', [
            'title' => 'Chọn Miền Email & Cấp Tài khoản — Bước 2/3 | HOMEPRO®',
            'metaDesc' => 'Chọn đúng miền xác thực @adservpro.com, @servpro.com hoặc @gmail.com (Thường / VIP).',
            'selectedRole' => $role,
        ], true);
    }

    public function step3Auth(): void
    {
        $role = (string)($_GET['role'] ?? $_SESSION['_hp_flow']['role'] ?? 'customer');
        if (!in_array($role, ['admin', 'employee', 'customer'], true)) {
            $role = 'customer';
        }
        $domain = (string)($_GET['domain'] ?? match ($role) {
            'admin' => '@adservpro.com',
            'employee' => '@servpro.com',
            default => '@gmail.com',
        });
        $tier = (string)($_GET['tier'] ?? $_SESSION['_hp_flow']['tier'] ?? 'standard');
        if (!in_array($tier, ['standard', 'vip'], true)) {
            $tier = 'standard';
        }
        $_SESSION['_hp_flow'] = ['role' => $role, 'domain' => $domain, 'tier' => $tier];

        $this->render('auth/step3_auth', [
            'title' => 'Xác thực Tài khoản & Mã Bảo mật — Bước 3/3 | HOMEPRO®',
            'metaDesc' => 'Đăng nhập bằng mật khẩu, mã PIN VIP cho Khách hàng VIP hoặc mã 25 chữ số cho Nhân viên & Quản trị.',
            'selectedRole' => $role,
            'selectedDomain' => $domain,
            'selectedTier' => $tier,
        ], true);
    }

    public function login(): void
    {
        verify_csrf();
        $channel = trim((string)($_POST['auth_channel'] ?? 'customer'));
        $email = strtolower(trim((string)($_POST['email'] ?? '')));
        $password = (string)($_POST['password'] ?? '');
        $tier = trim((string)($_POST['customer_tier'] ?? 'standard'));
        $vipPin = trim((string)($_POST['vip_pin'] ?? ''));
        $code25 = trim((string)($_POST['access_code_25'] ?? ''));

        $_SESSION['_hp_old'] = ['email' => $email, 'vip_pin' => $vipPin, 'access_code_25' => $code25];

        $fallbackUrl = "/login/auth?role={$channel}&tier={$tier}";
        if ($email === '' || $password === '') {
            flash('error', 'Vui lòng nhập đầy đủ địa chỉ Email và Mật khẩu.');
            redirect($fallbackUrl);
        }

        $user = User::findByEmail($email);
        if (!$user || !password_verify($password, (string)$user['password_hash'])) {
            flash('error', 'Email hoặc mật khẩu không chính xác. Vui lòng kiểm tra lại.');
            redirect($fallbackUrl);
        }

        if (strcasecmp(trim((string)($user['status'] ?? 'Active')), 'Suspended') === 0) {
            flash('error', 'Tài khoản này đang bị tạm khóa bởi Quản trị viên.');
            redirect($fallbackUrl);
        }

        $actualRole = (string)$user['role'];

        if ($channel === 'staff') {
            if (!in_array($actualRole, ['admin', 'employee'], true)) {
                flash('error', 'Khách hàng vui lòng đăng nhập tại khu vực bên trái (@gmail.com).');
                redirect($fallbackUrl);
            }
            if (!Auth::validateDomain($email, $actualRole)) {
                $reqDomain = $actualRole === 'admin' ? '@adservpro.com' : '@servpro.com';
                flash('error', "Sai miền email! Vai trò {$actualRole} bắt buộc sử dụng miền {$reqDomain}.");
                redirect($fallbackUrl);
            }
            $inputDigits = Auth::digitsOnly($code25);
            $expectedDigits = Auth::digitsOnly((string)($user['access_code_25'] ?? ''));
            if (strlen($inputDigits) !== 25 || $inputDigits !== $expectedDigits) {
                flash('error', 'Mã bảo mật 25 chữ số (có dấu gạch) không khớp hồ sơ Nhân viên / Quản trị viên.');
                redirect($fallbackUrl);
            }
        } else {
            if ($actualRole !== 'customer') {
                flash('error', 'Nhân viên (@servpro.com) và Quản trị viên (@adservpro.com) vui lòng đăng nhập ở khu vực Nhân sự bên phải kèm mã 25 chữ số.');
                redirect('/login/auth?role=' . $actualRole . '&tier=standard');
            }
            if (!Auth::validateDomain($email, 'customer')) {
                flash('error', 'Tài khoản Khách hàng bắt buộc sử dụng miền @gmail.com.');
                redirect($fallbackUrl);
            }
            if ($tier === 'vip') {
                if (($user['customer_tier'] ?? 'standard') !== 'vip') {
                    flash('error', 'Tài khoản Thường không thể đăng nhập vào cổng Khách hàng VIP. Vui lòng chọn chế độ Khách hàng Thường hoặc liên hệ Admin cấp mã PIN VIP.');
                    redirect('/login/auth?role=customer&tier=standard');
                }
                if ($vipPin === '' || $vipPin !== (string)($user['vip_pin'] ?? '')) {
                    flash('error', 'Mã PIN VIP (do Quản trị viên cấp) không chính xác.');
                    redirect($fallbackUrl);
                }
            }
        }

        Auth::loginUser($user);
        clear_old();
        flash('success', 'Đăng nhập thành công. Chào mừng ' . $user['full_name'] . ' quay trở lại HOMEPRO®.');

        if ($actualRole === 'admin') {
            redirect('/admin');
        }
        if ($actualRole === 'employee') {
            redirect('/employee');
        }
        if ($tier === 'vip' && ($user['customer_tier'] ?? 'standard') === 'vip') {
            redirect('/portal/vip');
        }
        redirect('/portal');
    }

    public function showRegister(): void
    {
        if (Auth::check()) {
            redirect('/portal');
        }
        $this->render('auth/register', [
            'title' => 'Đăng ký Tài khoản Khách hàng (@gmail.com) | HOMEPRO®',
            'metaDesc' => 'Tạo tài khoản @gmail.com để đặt mua dịch vụ nhà ở, mua bảo hiểm và đặt lịch xem biệt thự Mỹ.',
        ], true);
    }

    public function register(): void
    {
        verify_csrf();
        $name = trim((string)($_POST['full_name'] ?? ''));
        $email = strtolower(trim((string)($_POST['email'] ?? '')));
        $phone = trim((string)($_POST['phone'] ?? ''));
        $pass = (string)($_POST['password'] ?? '');
        $confirm = (string)($_POST['password_confirm'] ?? '');
        $_SESSION['_hp_old'] = ['full_name' => $name, 'email' => $email, 'phone' => $phone];

        if ($name === '' || $phone === '' || strlen($pass) < 6 || $pass !== $confirm) {
            flash('error', 'Vui lòng điền đủ Họ tên, SĐT, mật khẩu tối thiểu 6 ký tự và khớp xác nhận.');
            redirect('/register');
        }
        if (!Auth::validateDomain($email, 'customer')) {
            flash('error', 'Tài khoản Khách hàng mới bắt buộc sử dụng địa chỉ @gmail.com.');
            redirect('/register');
        }
        if (User::findByEmail($email)) {
            flash('error', 'Địa chỉ Gmail này đã tồn tại trên hệ thống.');
            redirect('/register');
        }

        $id = User::createCustomer($name, $email, $pass, $phone);
        $newUser = User::findById($id);
        if ($newUser) {
            Auth::loginUser($newUser);
        }
        clear_old();
        flash('success', 'Đăng ký tài khoản Khách hàng Thường thành công!');
        redirect('/portal');
    }

    public function logout(): void
    {
        verify_csrf();
        Auth::logout();
        flash('success', 'Bạn đã đăng xuất an toàn khỏi HOMEPRO®.');
        redirect('/login');
    }
}
