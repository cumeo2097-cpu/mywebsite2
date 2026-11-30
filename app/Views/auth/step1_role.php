<?php
$bgs = [
    hp_img('editorial/login_bg_1.jpg'),
    hp_img('editorial/login_bg_2.jpg'),
    hp_img('editorial/login_bg_3.jpg'),
];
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
    .lp-stage { position: relative; width: 100%; height: 100vh; overflow: hidden; }
    .lp-slide { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; opacity: 0; transition: opacity 0.8s ease; }
    .lp-slide.active { opacity: 1; }
    .lp-top-scrim { position: absolute; top: 0; left: 0; right: 0; height: 160px; background: linear-gradient(180deg, rgba(10,15,28,0.68) 0%, rgba(10,15,28,0) 100%); z-index: 2; }
    .lp-topbar {
      position: relative; z-index: 3; max-width: 1380px; margin: 0 auto; padding: 24px 32px;
      display: flex; align-items: center; justify-content: space-between; gap: 20px; flex-wrap: wrap;
    }
    .lp-logo { height: 38px; width: auto; background: rgba(255,255,255,0.94); padding: 6px 14px; border-radius: 6px; }
    .lp-role-row { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
    .lp-role-btn {
      background: #1A243B; color: #FFFFFF; text-decoration: none; font-size: 14px; font-weight: 600;
      padding: 11px 22px; border-radius: 6px; border: 1px solid rgba(255,255,255,0.16);
      transition: background 0.16s ease, transform 0.15s ease;
    }
    .lp-role-btn:hover { background: #EF4A4B; border-color: #EF4A4B; transform: translateY(-1px); }
    .lp-bottom-bar {
      position: absolute; bottom: 26px; left: 0; right: 0; z-index: 3;
      display: flex; flex-direction: column; align-items: center; gap: 12px;
    }
    .lp-dots { display: flex; gap: 8px; background: rgba(255,255,255,0.92); padding: 7px 14px; border-radius: 999px; }
    .lp-dot { width: 10px; height: 10px; border-radius: 999px; background: #CBD5E1; border: 0; cursor: pointer; }
    .lp-dot.active { background: #EF4A4B; width: 22px; }
    .lp-caption { background: rgba(15,23,42,0.78); backdrop-filter: blur(8px); padding: 8px 18px; border-radius: 6px; font-size: 13px; color: #E2E8F0; }
    .lp-caption a { color: #FCA5A5; font-weight: 700; text-decoration: none; margin-left: 10px; }
    .lp-flash { position: relative; z-index: 4; background: #FEF2F2; color: #991B1B; padding: 10px 24px; text-align: center; font-size: 13.5px; font-weight: 600; }
    @media (max-width: 720px) {
      .lp-topbar { padding: 18px 16px; }
      .lp-role-btn { padding: 9px 14px; font-size: 13px; }
    }
  </style>
</head>
<body>
  <div class="lp-stage">
    <?php if ($err = flash('error')): ?><div class="lp-flash"><?= e($err) ?></div><?php endif; ?>
    <?php if ($ok = flash('success')): ?><div class="lp-flash" style="background:#ECFDF5;color:#065F46;"><?= e($ok) ?></div><?php endif; ?>

    <?php foreach ($bgs as $idx => $src): ?>
      <img src="<?= e($src) ?>" alt="HOMEPRO US Architecture <?= $idx + 1 ?>" class="lp-slide <?= $idx === 0 ? 'active' : '' ?>">
    <?php endforeach; ?>
    <div class="lp-top-scrim"></div>

    <header class="lp-topbar">
      <a href="<?= e(url('/')) ?>"><img src="<?= e(hp_img('brand/logo_homepro_light.png')) ?>" alt="HOMEPRO®" class="lp-logo"></a>

      <!-- Image 1 Reference Pattern: Top-right Role Entry Buttons -->
      <nav class="lp-role-row" aria-label="Chọn vai trò đăng nhập">
        <a href="<?= e(url('/login/gateway?role=admin')) ?>" class="lp-role-btn">Quản trị viên</a>
        <a href="<?= e(url('/login/gateway?role=employee')) ?>" class="lp-role-btn">Nhân viên Kỹ thuật</a>
        <a href="<?= e(url('/login/gateway?role=customer')) ?>" class="lp-role-btn">Khách hàng</a>
      </nav>
    </header>

    <div class="lp-bottom-bar">
      <div class="lp-caption">
        Bước 1 / 3: Chọn vai trò truy cập hệ thống HOMEPRO® US
        <a href="<?= e(url('/')) ?>">Quay về Trang chủ</a>
      </div>
      <div class="lp-dots">
        <button type="button" class="lp-dot active" data-slide="0" aria-label="Ảnh 1"></button>
        <button type="button" class="lp-dot" data-slide="1" aria-label="Ảnh 2"></button>
        <button type="button" class="lp-dot" data-slide="2" aria-label="Ảnh 3"></button>
      </div>
    </div>
  </div>

  <script>
    const slides = document.querySelectorAll('.lp-slide');
    const dots = document.querySelectorAll('.lp-dot');
    let cur = 0;
    function setSlide(i) {
      cur = i % slides.length;
      slides.forEach((s, idx) => s.classList.toggle('active', idx === cur));
      dots.forEach((d, idx) => d.classList.toggle('active', idx === cur));
    }
    dots.forEach((d, i) => d.addEventListener('click', () => setSlide(i)));
    setInterval(() => setSlide(cur + 1), 4200);
  </script>
</body>
</html>
