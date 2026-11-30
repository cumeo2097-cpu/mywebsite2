<?php
$bgImg = match ($selectedRole) {
    'admin' => hp_img('editorial/login_bg_3.jpg'),
    'employee' => hp_img('editorial/login_bg_2.jpg'),
    default => hp_img('editorial/login_bg_1.jpg'),
};
$roleLabel = match ($selectedRole) {
    'admin' => 'Quản trị viên Điều hành (@adservpro.com)',
    'employee' => 'Nhân viên Kỹ thuật (@servpro.com)',
    default => 'Khách hàng Dịch vụ & Biệt thự (@gmail.com)',
};
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/png" href="<?= e(hp_img('brand/favicon_homepro.png')) ?>">
  <title><?= e($title) ?></title>
  <meta name="description" content="<?= e($metaDesc) ?>">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://unpkg.com/@phosphor-icons/web@2.1.1/src/bold/style.css">
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'Inter', sans-serif; height: 100vh; overflow: hidden; background: #0F172A; color: #FFFFFF; }
    .lp-stage { position: relative; width: 100%; height: 100vh; }
    .lp-bg { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
    .lp-scrim { position: absolute; inset: 0; background: linear-gradient(180deg, rgba(15,23,42,0.72) 0%, rgba(15,23,42,0.18) 55%, rgba(15,23,42,0.55) 100%); }
    .lp-topbar {
      position: relative; z-index: 3; max-width: 1380px; margin: 0 auto; padding: 24px 32px;
      display: flex; align-items: flex-start; justify-content: space-between; gap: 20px; flex-wrap: wrap;
    }
    .lp-logo { height: 38px; width: auto; background: rgba(255,255,255,0.95); padding: 6px 14px; border-radius: 6px; }
    .lp-gateway-group { display: flex; gap: 12px; align-items: flex-start; flex-wrap: wrap; }
    .lp-drop-wrap { position: relative; }
    .lp-main-pill {
      display: inline-flex; align-items: center; gap: 10px;
      background: #1A243B; color: #FFFFFF; border: 1px solid rgba(255,255,255,0.22);
      border-radius: 6px; padding: 11px 20px; font-size: 14px; font-weight: 600; cursor: pointer;
      text-decoration: none;
    }
    .lp-main-pill:hover { background: #263556; }
    /* Image 3 Pattern: Clean white floating option box directly under selector */
    .lp-dropdown-card {
      margin-top: 8px; background: #FFFFFF; border-radius: 8px; padding: 10px;
      box-shadow: 0 20px 50px rgba(0,0,0,0.35); display: flex; flex-direction: column; gap: 8px; min-width: 260px;
    }
    .lp-sub-choice {
      display: flex; justify-content: space-between; align-items: center; gap: 8px;
      background: #1A243B; color: #FFFFFF; text-decoration: none; font-size: 13.5px; font-weight: 700;
      padding: 12px 16px; border-radius: 6px; transition: background 0.15s ease;
    }
    .lp-sub-choice:hover { background: #EF4A4B; }
    .lp-bottom-info {
      position: absolute; bottom: 32px; left: 32px; right: 32px; z-index: 3;
      max-width: 560px; background: rgba(20,21,25,0.84); backdrop-filter: blur(10px);
      padding: 20px 24px; border-radius: 10px; border: 1px solid rgba(255,255,255,0.14);
    }
    .lp-bottom-info h1 { font-size: 20px; margin-bottom: 6px; }
    .lp-bottom-info p { font-size: 13.5px; color: #CBD5E1; line-height: 1.5; margin-bottom: 12px; }
    .lp-back { color: #FCA5A5; text-decoration: none; font-size: 13px; font-weight: 700; }
  </style>
</head>
<body>
  <div class="lp-stage">
    <img src="<?= e($bgImg) ?>" alt="HOMEPRO Gateway Backdrop" class="lp-bg">
    <div class="lp-scrim"></div>

    <header class="lp-topbar">
      <a href="<?= e(url('/')) ?>"><img src="<?= e(hp_img('brand/logo_homepro_light.png')) ?>" alt="HOMEPRO®" class="lp-logo"></a>

      <!-- Image 2 & Image 3 Pattern: Domain Selection & Customer Normal / VIP Tiers -->
      <div class="lp-gateway-group">
        <?php if ($selectedRole === 'admin' || $selectedRole === 'employee'): ?>
          <div class="lp-drop-wrap">
            <a href="<?= e(url('/login/auth?role=employee&domain=@servpro.com&tier=standard')) ?>" class="lp-main-pill">
              <i class="ph-bold ph-wrench"></i>
              <span>Login with @servpro.com (Nhân viên)</span>
              <i class="ph-bold ph-caret-right"></i>
            </a>
          </div>
          <div class="lp-drop-wrap">
            <a href="<?= e(url('/login/auth?role=admin&domain=@adservpro.com&tier=standard')) ?>" class="lp-main-pill" style="<?= $selectedRole === 'admin' ? 'border-color:#EF4A4B;background:#291B22;' : '' ?>">
              <i class="ph-bold ph-shield-check"></i>
              <span>Login with @adservpro.com (Admin)</span>
              <i class="ph-bold ph-caret-right"></i>
            </a>
          </div>
        <?php else: ?>
          <div class="lp-drop-wrap">
            <div class="lp-main-pill">
              <i class="ph-bold ph-google-logo"></i>
              <span>Chọn Hạng Khách hàng (@gmail.com)</span>
              <i class="ph-bold ph-caret-down"></i>
            </div>
            <div class="lp-dropdown-card">
              <a href="<?= e(url('/login/auth?role=customer&domain=@gmail.com&tier=standard')) ?>" class="lp-sub-choice">
                <span>Khách hàng Bình thường</span>
                <span style="font-size:11px; color:#CBD5E1;">@gmail.com</span>
              </a>
              <a href="<?= e(url('/login/auth?role=customer&domain=@gmail.com&tier=vip')) ?>" class="lp-sub-choice">
                <span>Khách hàng VIP (Cần mã PIN)</span>
                <span style="font-size:11px; color:#FCA5A5;">PIN Admin</span>
              </a>
            </div>
          </div>
          <a href="<?= e(url('/login/gateway?role=employee')) ?>" class="lp-main-pill">
            <span>Cổng Nhân viên / Admin</span>
            <i class="ph-bold ph-caret-right"></i>
          </a>
        <?php endif; ?>
      </div>
    </header>

    <div class="lp-bottom-info">
      <div style="font-size:11px; font-weight:700; color:#FCA5A5; letter-spacing:0.08em; margin-bottom:6px;">BƯỚC 2 / 3 • XÁC ĐỊNH MIỀN ĐĂNG NHẬP</div>
      <h1><?= e($roleLabel) ?></h1>
      <p>
        <?php if ($selectedRole === 'customer'): ?>
          Khách hàng Bình thường sử dụng @gmail.com để đặt dịch vụ và mua bảo hiểm. Tài khoản Khách hàng VIP yêu cầu thêm mã PIN bảo mật do Quản trị viên HOMEPRO® cấp riêng.
        <?php else: ?>
          Nhân viên Kỹ thuật bắt buộc sử dụng miền @servpro.com và Quản trị viên sử dụng miền @adservpro.com kèm mã định danh bảo mật 25 chữ số ở Bước 3.
        <?php endif; ?>
      </p>
      <a href="<?= e(url('/login')) ?>" class="lp-back"><i class="ph-bold ph-arrow-left"></i> Đổi vai trò ở Bước 1</a>
    </div>
  </div>
</body>
</html>
