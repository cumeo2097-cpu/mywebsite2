<?php
$isStaff = in_array($selectedRole, ['admin', 'employee'], true);
$isVip = ($selectedTier === 'vip');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/png" href="<?= e(hp_img('brand/favicon_homepro.png')) ?>">
  <title><?= e($title) ?></title>
  <meta name="description" content="<?= e($metaDesc) ?>">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://unpkg.com/@phosphor-icons/web@2.1.1/src/bold/style.css">
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'Inter', sans-serif; min-height: 100vh; background: #FFFFFF; color: #1E293B; }
    .au-split { display: grid; grid-template-columns: 0.78fr 1.22fr; min-height: 100vh; }
    .au-left { position: relative; background: #141519; overflow: hidden; min-height: 360px; }
    .au-left-img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
    .au-left-scrim { position: absolute; inset: 0; background: linear-gradient(180deg, rgba(20,21,25,0.22) 0%, rgba(20,21,25,0.82) 100%); }
    .au-left-info { position: relative; z-index: 2; height: 100%; display: flex; flex-direction: column; justify-content: space-between; padding: 28px; color: #FFFFFF; }
    .au-right { display: flex; flex-direction: column; background: #FFFFFF; }
    /* Image 4 Dark Top Strip */
    .au-top-strip { background: #343A40; color: #FFFFFF; padding: 14px 28px; display: flex; align-items: center; justify-content: space-between; gap: 14px; }
    .au-main { padding: 28px 34px 40px; flex: 1; }
    .au-heading { font-size: 26px; font-weight: 700; color: #1E293B; margin-bottom: 6px; }
    .au-sub { font-size: 13.5px; color: #64748B; margin-bottom: 20px; }
    /* Image 4 Reference Two-Box Auth Layout */
    .au-two-boxes { display: grid; grid-template-columns: 1fr 1fr; gap: 22px; align-items: start; }
    .au-card { border: 1px solid #D1D5DB; border-radius: 6px; background: #FFFFFF; overflow: hidden; transition: border-color 0.16s ease; }
    .au-card.focused { border-color: #2563EB; box-shadow: 0 0 0 3px rgba(37,99,235,0.1); }
    .au-card-hdr { background: #F8FAFC; border-bottom: 1px solid #E5E7EB; padding: 12px 16px; font-weight: 700; font-size: 14.5px; color: #0F172A; display: flex; justify-content: space-between; align-items: center; }
    .au-card-body { padding: 18px 16px; }
    .au-lbl { display: block; font-size: 12.5px; font-weight: 600; color: #374151; margin-bottom: 5px; }
    .au-input { width: 100%; padding: 9px 12px; border: 1px solid #CBD5E1; border-radius: 5px; font-size: 13.5px; margin-bottom: 12px; font-family: inherit; }
    .au-input:focus { outline: none; border-color: #2563EB; }
    .au-submit {
      width: 100%; padding: 10px 14px; border-radius: 5px; border: 1px solid #1E293B; background: #141519;
      color: #FFFFFF; font-weight: 700; font-size: 13.5px; cursor: pointer;
    }
    .au-submit:hover { background: #EF4A4B; border-color: #EF4A4B; }
    .au-vip-box { background: #FFF7ED; border: 1px solid #FED7AA; border-radius: 5px; padding: 10px 12px; margin-bottom: 12px; }
    .au-demo-wrap { margin-top: 14px; padding-top: 12px; border-top: 1px dashed #E2E8F0; }
    .au-demo-btn {
      width: 100%; text-align: left; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 5px;
      padding: 7px 10px; font-size: 12px; color: #334155; cursor: pointer; margin-top: 6px;
    }
    .au-demo-btn:hover { border-color: #2563EB; background: #EFF6FF; }
    .au-alert { padding: 11px 14px; border-radius: 6px; font-size: 13px; font-weight: 600; margin-bottom: 16px; }
    .au-alert-err { background: #FEF2F2; color: #991B1B; border: 1px solid #FECACA; }
    .au-alert-ok { background: #ECFDF5; color: #065F46; border: 1px solid #A7F3D0; }
    .au-tier-tabs { display: flex; gap: 6px; margin-bottom: 12px; }
    .au-tier-btn { flex: 1; padding: 7px 8px; border-radius: 5px; border: 1px solid #CBD5E1; background: #FFFFFF; font-size: 12px; font-weight: 600; cursor: pointer; text-align: center; text-decoration: none; color: #334155; }
    .au-tier-btn.active { background: #1E293B; color: #FFFFFF; border-color: #1E293B; }
    @media (max-width: 1024px) {
      .au-split { grid-template-columns: 1fr; }
      .au-left { min-height: 240px; }
      .au-two-boxes { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>
  <div class="au-split">
    <!-- Left Vertical Architectural Photo -->
    <aside class="au-left">
      <img src="<?= e(hp_img('editorial/login_vertical_auth.jpg')) ?>" alt="HOMEPRO US Villa Architecture" class="au-left-img">
      <div class="au-left-scrim"></div>
      <div class="au-left-info">
        <a href="<?= e(url('/')) ?>" style="background:rgba(255,255,255,0.95); padding:7px 12px; border-radius:6px; display:inline-block; width:fit-content;">
          <img src="<?= e(hp_img('brand/logo_homepro_light.png')) ?>" alt="HOMEPRO®" style="height:28px;">
        </a>
        <div>
          <div style="font-size:11px; font-weight:700; letter-spacing:0.08em; color:#FCA5A5; margin-bottom:6px;">BƯỚC 3 / 3 • XÁC THỰC BẢO MẬT</div>
          <h2 style="font-size:22px; line-height:1.25; margin-bottom:8px;">HOMEPRO® US Residence &amp; Operations Security</h2>
          <p style="font-size:13px; color:#CBD5E1; line-height:1.5;">
            Tách biệt tuyệt đối giữa Khách hàng (@gmail.com), Khách VIP (mã PIN Admin) và Nhân sự Kỹ thuật (@servpro.com / @adservpro.com kèm mã 25 chữ số).
          </p>
        </div>
      </div>
    </aside>

    <!-- Right Dual-Zone Authentication Workspace (Image 4 Structure) -->
    <main class="au-right">
      <div class="au-top-strip">
        <span style="font-size:13.5px; font-weight:700;">Cổng Xác thực HOMEPRO® Hoa Kỳ</span>
        <div style="display:flex; gap:14px; font-size:12.5px;">
          <a href="<?= e(url('/login')) ?>" style="color:#E2E8F0; text-decoration:none;">Bước 1: Vai trò</a>
          <a href="<?= e(url('/login/gateway?role=' . $selectedRole)) ?>" style="color:#E2E8F0; text-decoration:none;">Bước 2: Miền</a>
          <a href="<?= e(url('/')) ?>" style="color:#FCA5A5; text-decoration:none; font-weight:700;">Trang chủ</a>
        </div>
      </div>

      <div class="au-main">
        <h1 class="au-heading">Đăng nhập Hệ thống HOMEPRO®</h1>
        <p class="au-sub">Vai trò đã chọn: <strong><?= e($selectedRole) ?></strong> • Miền: <strong><?= e($selectedDomain) ?></strong> <?= $isVip ? '• Chế độ Khách hàng VIP' : '' ?></p>

        <?php if ($err = flash('error')): ?><div class="au-alert au-alert-err"><?= e($err) ?></div><?php endif; ?>
        <?php if ($ok = flash('success')): ?><div class="au-alert au-alert-ok"><?= e($ok) ?></div><?php endif; ?>

        <div class="au-two-boxes">
          <!-- LEFT BOX: CUSTOMER LOGIN (@gmail.com + Optional VIP PIN at bottom) -->
          <section class="au-card <?= !$isStaff ? 'focused' : '' ?>">
            <div class="au-card-hdr">
              <span>Khách hàng (@gmail.com)</span>
              <span style="font-size:11px; color:#64748B;"><?= $isVip ? 'Hạng VIP' : 'Hạng Thường' ?></span>
            </div>
            <div class="au-card-body">
              <div class="au-tier-tabs">
                <a href="<?= e(url('/login/auth?role=customer&domain=@gmail.com&tier=standard')) ?>" class="au-tier-btn <?= !$isVip ? 'active' : '' ?>">Khách Thường</a>
                <a href="<?= e(url('/login/auth?role=customer&domain=@gmail.com&tier=vip')) ?>" class="au-tier-btn <?= $isVip ? 'active' : '' ?>">Khách VIP (PIN)</a>
              </div>

              <form action="<?= e(url('/login')) ?>" method="POST">
                <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="auth_channel" value="customer">
                <input type="hidden" name="customer_tier" value="<?= $isVip ? 'vip' : 'standard' ?>">

                <label class="au-lbl">Email Khách hàng (@gmail.com)</label>
                <input type="email" name="email" id="custEmail" class="au-input" required value="<?= e(!$isStaff ? old('email') : '') ?>" placeholder="name@gmail.com">

                <label class="au-lbl">Mật khẩu</label>
                <input type="password" name="password" id="custPass" class="au-input" required placeholder="Nhập mật khẩu">

                <?php if ($isVip): ?>
                  <div class="au-vip-box">
                    <label class="au-lbl" style="color:#9A3412;">Mã PIN Khách hàng VIP (Cấp bởi Admin)</label>
                    <input type="text" name="vip_pin" id="custPin" class="au-input" style="margin-bottom:0;" required value="<?= e(old('vip_pin')) ?>" placeholder="Nhập mã PIN VIP 6 số (vd: 882491)">
                  </div>
                <?php endif; ?>

                <button type="submit" class="au-submit"><?= $isVip ? 'Đăng nhập Khách hàng VIP' : 'Đăng nhập Khách hàng Thường' ?></button>
              </form>

              <div style="margin-top:10px; font-size:12.5px;">
                <a href="<?= e(url('/register')) ?>" style="color:#2563EB; text-decoration:none; font-weight:600;">Chưa có tài khoản? Đăng ký @gmail.com mới</a>
              </div>

              <div class="au-demo-wrap">
                <div style="font-size:11px; font-weight:700; color:#64748B;">TÀI KHOẢN DEMO KHÁCH HÀNG</div>
                <button type="button" class="au-demo-btn" onclick="fillCustomer('david.nguyen@gmail.com','Guest@2026','')">
                  <strong>Khách Thường:</strong> david.nguyen@gmail.com / Guest@2026
                </button>
                <button type="button" class="au-demo-btn" onclick="fillCustomer('victoria.sterling@gmail.com','Vip@2026','882491')">
                  <strong>Khách VIP:</strong> victoria.sterling@gmail.com / Vip@2026 / PIN: <strong>882491</strong>
                </button>
              </div>
            </div>
          </section>

          <!-- RIGHT BOX: STAFF & ADMIN LOGIN (@servpro.com / @adservpro.com + 25-DIGIT CODE) -->
          <section class="au-card <?= $isStaff ? 'focused' : '' ?>">
            <div class="au-card-hdr">
              <span>Nhân viên &amp; Quản trị viên</span>
              <span style="font-size:11px; color:#EF4A4B;">Mã 25 Chữ số</span>
            </div>
            <div class="au-card-body">
              <form action="<?= e(url('/login')) ?>" method="POST">
                <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="auth_channel" value="staff">

                <label class="au-lbl">Email Nội bộ (@servpro.com hoặc @adservpro.com)</label>
                <input type="email" name="email" id="staffEmail" class="au-input" required value="<?= e($isStaff ? old('email') : '') ?>" placeholder="name@servpro.com hoặc name@adservpro.com">

                <label class="au-lbl">Mật khẩu Nhân sự</label>
                <input type="password" name="password" id="staffPass" class="au-input" required placeholder="Nhập mật khẩu">

                <label class="au-lbl" style="display:flex; justify-content:space-between;">
                  <span>Mã Xác thực 25 Chữ số (có dấu gạch)</span>
                  <span id="digitCounter" style="color:#64748B; font-variant-numeric:tabular-nums;">0 / 25</span>
                </label>
                <input type="text" name="access_code_25" id="staffCode25" class="au-input" required value="<?= e($isStaff ? old('access_code_25') : '') ?>" placeholder="562-651-1145-2120-12541-849201" oninput="formatCode25(this)">

                <button type="submit" class="au-submit" style="background:#1E3A8A; border-color:#1E3A8A;">Đăng nhập Nhân viên / Quản trị</button>
              </form>

              <div class="au-demo-wrap">
                <div style="font-size:11px; font-weight:700; color:#64748B;">TÀI KHOẢN DEMO NHÂN VIÊN &amp; ADMIN</div>
                <button type="button" class="au-demo-btn" onclick="fillStaff('marcus.vance@servpro.com','Staff@2026','784-912-3305-6418-90234-517628')">
                  <strong>Nhân viên (@servpro.com):</strong> marcus.vance@servpro.com / Staff@2026<br>
                  Mã 25 số: <code>784-912-3305-6418-90234-517628</code>
                </button>
                <button type="button" class="au-demo-btn" onclick="fillStaff('director@adservpro.com','Admin@2026','562-651-1145-2120-12541-849201')">
                  <strong>Quản trị (@adservpro.com):</strong> director@adservpro.com / Admin@2026<br>
                  Mã 25 số: <code>562-651-1145-2120-12541-849201</code>
                </button>
              </div>
            </div>
          </section>
        </div>
      </div>
    </main>
  </div>

  <script>
    function formatCode25(el) {
      const digits = (el.value || '').replace(/\D+/g, '').slice(0, 25);
      const groups = [digits.slice(0,3), digits.slice(3,6), digits.slice(6,10), digits.slice(10,14), digits.slice(14,19), digits.slice(19,25)].filter(Boolean);
      el.value = groups.join('-');
      const cnt = document.getElementById('digitCounter');
      if (cnt) {
        cnt.textContent = digits.length + ' / 25';
        cnt.style.color = digits.length === 25 ? '#15803D' : '#64748B';
      }
    }
    function fillCustomer(em, pw, pin) {
      if (pin && !document.getElementById('custPin')) {
        window.location.href = '<?= e(url('/login/auth?role=customer&domain=@gmail.com&tier=vip')) ?>';
        return;
      }
      document.getElementById('custEmail').value = em;
      document.getElementById('custPass').value = pw;
      const pinEl = document.getElementById('custPin');
      if (pinEl) pinEl.value = pin;
    }
    function fillStaff(em, pw, code) {
      document.getElementById('staffEmail').value = em;
      document.getElementById('staffPass').value = pw;
      const c = document.getElementById('staffCode25');
      c.value = code;
      formatCode25(c);
    }
    const existing = document.getElementById('staffCode25');
    if (existing && existing.value) formatCode25(existing);
  </script>
</body>
</html>
