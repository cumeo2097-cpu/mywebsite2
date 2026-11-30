<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/png" href="<?= e(hp_img('brand/favicon_homepro.png')) ?>">
  <title><?= e($title) ?></title>
  <meta name="description" content="<?= e($metaDesc) ?>">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'Inter', sans-serif; min-height: 100vh; display: grid; grid-template-columns: 0.85fr 1.15fr; background: #FFFFFF; color: #1E293B; }
    .rg-left { position: relative; background: #141519; }
    .rg-left img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
    .rg-right { padding: 42px 48px; display: flex; flex-direction: column; justify-content: center; max-width: 560px; margin: 0 auto; width: 100%; }
    .rg-lbl { display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px; }
    .rg-in { width: 100%; padding: 10px 12px; border: 1px solid #CBD5E1; border-radius: 6px; margin-bottom: 14px; font-size: 14px; }
    .rg-btn { width: 100%; padding: 12px; border-radius: 6px; border: 0; background: #EF4A4B; color: #FFFFFF; font-weight: 700; font-size: 14px; cursor: pointer; }
    .rg-err { background: #FEF2F2; color: #991B1B; padding: 10px 14px; border-radius: 6px; margin-bottom: 14px; font-size: 13px; font-weight: 600; }
    @media (max-width: 900px) { body { grid-template-columns: 1fr; } .rg-left { min-height: 220px; } .rg-right { padding: 28px 20px; } }
  </style>
</head>
<body>
  <div class="rg-left">
    <img src="<?= e(hp_img('editorial/login_vertical_auth.jpg')) ?>" alt="HOMEPRO US Villa">
  </div>
  <div class="rg-right">
    <a href="<?= e(url('/')) ?>"><img src="<?= e(hp_img('brand/logo_homepro_light.png')) ?>" alt="HOMEPRO®" style="height:34px; margin-bottom:24px;"></a>
    <h1 style="font-size:26px; margin-bottom:6px;">Đăng ký Tài khoản Khách hàng</h1>
    <p style="font-size:14px; color:#64748B; margin-bottom:20px;">Sử dụng địa chỉ @gmail.com để đặt 112+ dịch vụ, đăng ký bảo hiểm y tế/nhà ở và đặt lịch xem biệt thự.</p>
    <?php if ($err = flash('error')): ?><div class="rg-err"><?= e($err) ?></div><?php endif; ?>
    <form action="<?= e(url('/register')) ?>" method="POST">
      <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
      <label class="rg-lbl">Họ và tên đầy đủ</label>
      <input type="text" name="full_name" required class="rg-in" value="<?= e(old('full_name')) ?>" placeholder="Ví dụ: Sophia Tran">
      <label class="rg-lbl">Địa chỉ Gmail (@gmail.com)</label>
      <input type="email" name="email" required class="rg-in" value="<?= e(old('email')) ?>" placeholder="sophia.tran@gmail.com">
      <label class="rg-lbl">Số điện thoại liên hệ</label>
      <input type="text" name="phone" required class="rg-in" value="<?= e(old('phone')) ?>" placeholder="(310) 555-0190">
      <label class="rg-lbl">Mật khẩu (tối thiểu 6 ký tự)</label>
      <input type="password" name="password" required class="rg-in">
      <label class="rg-lbl">Xác nhận Mật khẩu</label>
      <input type="password" name="password_confirm" required class="rg-in">
      <button type="submit" class="rg-btn">Tạo Tài khoản Khách hàng</button>
    </form>
    <div style="margin-top:16px; font-size:13.5px;">
      <a href="<?= e(url('/login')) ?>" style="color:#2563EB; text-decoration:none; font-weight:600;">Đã có tài khoản? Quay lại Đăng nhập 3 Bước</a>
    </div>
  </div>
</body>
</html>
