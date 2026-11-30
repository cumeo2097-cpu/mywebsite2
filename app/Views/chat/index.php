<?php
$backUrl = ($user['role'] === 'admin') ? '/admin' : '/employee';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/png" href="<?= e(hp_img('brand/favicon_homepro.png')) ?>">
  <title><?= e($title) ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://unpkg.com/@phosphor-icons/web@2.1.1/src/bold/style.css">
  <?php require dirname(__DIR__) . '/layouts/dash_styles.php'; ?>
  <style>
    .ch-shell { display: grid; grid-template-columns: 270px 1fr 310px; min-height: 100vh; background: #0B0F28; color: #F8FAFC; }
    .ch-rail-left { background: #06071C; border-right: 1px solid rgba(255,255,255,0.12); padding: 18px 14px; display: flex; flex-direction: column; gap: 14px; }
    .ch-chan-link { display: flex; flex-direction: column; gap: 2px; padding: 11px 12px; border-radius: 6px; color: #CBD5E1; font-size: 13.5px; font-weight: 600; border: 1px solid transparent; }
    .ch-chan-link:hover { background: rgba(255,255,255,0.08); color: #FFFFFF; }
    .ch-chan-link.active { background: #5865F2; color: #FFFFFF; }
    .ch-center { display: flex; flex-direction: column; background: #0F1435; min-width: 0; }
    .ch-topbar { padding: 14px 22px; border-bottom: 1px solid rgba(255,255,255,0.12); display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; background: rgba(6,7,28,0.65); }
    .ch-feed { flex: 1; overflow-y: auto; padding: 20px 24px; display: flex; flex-direction: column; gap: 12px; max-height: calc(100vh - 200px); }
    .ch-msg { padding: 12px 15px; border-radius: 8px; max-width: 82%; font-size: 14px; line-height: 1.55; }
    .ch-msg.mine { align-self: flex-end; background: #1D4ED8; color: #FFFFFF; }
    .ch-msg.theirs { align-self: flex-start; background: rgba(255,255,255,0.09); color: #F8FAFC; border: 1px solid rgba(255,255,255,0.12); }
    .ch-msg.is-reminder { align-self: stretch; max-width: 100%; background: rgba(225, 29, 72, 0.16); border: 1px solid #FB7185; color: #FFFFFF; }
    .ch-compose { padding: 14px 20px; border-top: 1px solid rgba(255,255,255,0.12); background: #080B22; }
    .ch-rail-right { background: #080B22; border-left: 1px solid rgba(255,255,255,0.12); padding: 18px 16px; overflow-y: auto; }
    .ch-rem-card { background: rgba(255,255,255,0.06); border-left: 4px solid #FB7185; padding: 10px 12px; border-radius: 4px; margin-bottom: 10px; font-size: 12.5px; line-height: 1.5; }
    @media (max-width: 1080px) { .ch-shell { grid-template-columns: 1fr; } .ch-rail-right { border-left: 0; border-top: 1px solid rgba(255,255,255,0.12); } }
  </style>
</head>
<body>
  <div class="ch-shell">
    <!-- Left Channel Rail -->
    <aside class="ch-rail-left">
      <div style="display:flex; justify-content:space-between; align-items:center; padding-bottom:10px; border-bottom:1px solid rgba(255,255,255,0.12);">
        <a href="<?= e(url('/')) ?>"><img src="<?= e(hp_img('brand/logo_homepro_dark.png')) ?>" alt="HOMEPRO®" style="height:28px;"></a>
        <a href="<?= e(url($backUrl)) ?>" style="font-size:12px; color:#93C5FD; font-weight:700;"><i class="ph-bold ph-arrow-left"></i> Bảng điều khiển</a>
      </div>

      <div>
        <div style="font-size:11px; font-weight:800; color:#94A3B8; letter-spacing:0.08em; margin-bottom:8px;">KÊNH THÔNG BÁO CHUNG</div>
        <a href="<?= e(url('/chat?channel=team')) ?>" class="ch-chan-link <?= $channel === 'team' ? 'active' : '' ?>">
          <span># kênh-chung-kỹ-thuật</span>
          <small style="font-weight:400; opacity:0.8;">Nhắc nhở toàn đội từ Admin</small>
        </a>
      </div>

      <div>
        <div style="font-size:11px; font-weight:800; color:#94A3B8; letter-spacing:0.08em; margin-bottom:8px;">TRÒ CHUYỆN TRỰC TIẾP 1-1</div>
        <?php foreach ($employees as $em):
          if ($user['role'] === 'employee' && (int)$em['id'] !== (int)$user['id']) continue;
        ?>
          <a href="<?= e(url('/chat?channel=direct&emp=' . (int)$em['id'])) ?>" class="ch-chan-link <?= ($channel === 'direct' && (int)$em['id'] === (int)$activeEmpId) ? 'active' : '' ?>" style="margin-bottom:6px;">
            <span><?= e($em['full_name']) ?></span>
            <small style="font-weight:400; opacity:0.8;"><?= e($em['email']) ?></small>
          </a>
        <?php endforeach; ?>
      </div>
    </aside>

    <!-- Center Live Chat & Admin Reminder Stream -->
    <section class="ch-center">
      <header class="ch-topbar">
        <div>
          <strong style="font-size:16px; color:#FFFFFF;">
            <?= $channel === 'team' ? '# kênh-chung-kỹ-thuật — Phòng Chat &amp; Nhắc nhở Toàn đội' : 'Kênh Riêng cùng Nhân viên #' . (int)$activeEmpId ?>
          </strong>
          <div style="font-size:12px; color:#CBD5E1;">Đăng nhập với: <?= e($user['full_name']) ?> (<?= strtoupper(e($user['role'])) ?>)</div>
        </div>
        <div style="display:flex; gap:10px; align-items:center;">
          <a href="<?= e(url($backUrl)) ?>" class="ds-btn-outline" style="background:transparent; color:#FFFFFF; border-color:rgba(255,255,255,0.3);">Quay lại Cổng <?= $user['role'] === 'admin' ? 'Admin' : 'Nhân viên' ?></a>
        </div>
      </header>

      <?php if ($ok = flash('success')): ?><div class="ds-alert ds-alert-ok" style="margin:12px 20px 0;"><?= e($ok) ?></div><?php endif; ?>

      <div class="ch-feed" id="dedicatedChatFeed">
        <?php if (empty($messages)): ?>
          <p style="color:#CBD5E1;">Chưa có tin nhắn nào trong kênh này.</p>
        <?php else: foreach ($messages as $m):
          $isMine = ((int)$m['sender_id'] === (int)$user['id']);
          $isRem  = (($m['message_type'] ?? 'chat') === 'reminder');
          $cls = $isRem ? 'is-reminder' : ($isMine ? 'mine' : 'theirs');
        ?>
          <div class="ch-msg <?= $cls ?>">
            <div style="font-size:11.5px; opacity:0.85; margin-bottom:4px; display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
              <strong><?= e($m['sender_name']) ?></strong>
              <?php if ($isRem): ?>
                <span style="background:#E11D48; color:#FFFFFF; padding:1px 7px; border-radius:4px; font-weight:800; font-size:10.5px;">NHẮC NHỞ ADMIN • <?= e(strtoupper((string)($m['priority'] ?? 'Normal'))) ?></span>
              <?php endif; ?>
              <span><?= e($m['created_at']) ?></span>
            </div>
            <div><?= e($m['message_text']) ?></div>
            <?php if (!empty($m['attached_job_code'])): ?>
              <div style="margin-top:8px; padding:8px 10px; background:rgba(6,7,28,0.55); border:1px solid rgba(255,255,255,0.22); border-radius:6px; font-size:12.5px;">
                <strong>ĐƠN GIAO VIỆC: <?= e($m['attached_job_code']) ?></strong><br>
                <?= e((string)$m['attached_job_title']) ?> — <?= e((string)$m['attached_job_address']) ?>
              </div>
            <?php endif; ?>
          </div>
        <?php endforeach; endif; ?>
      </div>

      <form action="<?= e(url('/chat/send')) ?>" method="POST" class="ch-compose">
        <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="channel" value="<?= e($channel) ?>">
        <input type="hidden" name="room_employee_id" value="<?= (int)$activeEmpId ?>">
        <?php if ($user['role'] === 'admin'): ?>
          <div style="display:grid; grid-template-columns:1fr 1fr 1.2fr; gap:8px; margin-bottom:8px;" class="ds-att-form">
            <select name="message_type" class="ds-sel" style="background:#0F172A; color:#FFFFFF; border-color:rgba(255,255,255,0.22);">
              <option value="chat">Tin nhắn trao đổi thường</option>
              <option value="reminder">Phát Nhắc nhở Chính thức từ Admin</option>
              <option value="job_dispatch">Giao việc &amp; Điều phối</option>
            </select>
            <select name="priority" class="ds-sel" style="background:#0F172A; color:#FFFFFF; border-color:rgba(255,255,255,0.22);">
              <option value="Normal">Mức độ: Bình thường</option>
              <option value="Urgent">Mức độ: KHẨN CẤP (Ưu tiên)</option>
            </select>
            <select name="attach_order_id" class="ds-sel" style="background:#0F172A; color:#FFFFFF; border-color:rgba(255,255,255,0.22);">
              <option value="0">-- Không đính kèm đơn --</option>
              <?php foreach ($orders as $ord): ?>
                <option value="<?= (int)$ord['id'] ?>">Gán <?= e($ord['order_code']) ?> (<?= e($ord['address']) ?>)</option>
              <?php endforeach; ?>
            </select>
          </div>
        <?php endif; ?>
        <div style="display:flex; gap:10px;">
          <input type="text" name="message_text" required class="ds-in" style="background:#0F172A; color:#FFFFFF; border-color:rgba(255,255,255,0.28);" placeholder="Nhập nội dung chat hoặc lời nhắc nhở tiến độ hiện trường...">
          <button type="submit" class="ds-btn-coral" style="white-space:nowrap;">Gửi Tin nhắn</button>
        </div>
      </form>
    </section>

    <!-- Right Rail: Admin Reminders & Customer Camera Check Summary -->
    <aside class="ch-rail-right">
      <div style="font-size:11.5px; font-weight:800; color:#FCA5A5; letter-spacing:0.08em; margin-bottom:10px;">LỜI NHẮC NHỞ TỪ ADMIN</div>
      <?php foreach ($reminders as $rm): ?>
        <div class="ch-rem-card">
          <div style="font-weight:700; color:#FDE047; margin-bottom:4px;"><?= e($rm['priority'] ?? 'Normal') ?> • <?= e($rm['created_at']) ?></div>
          <div><?= e($rm['message_text']) ?></div>
        </div>
      <?php endforeach; ?>

      <div style="font-size:11.5px; font-weight:800; color:#93C5FD; letter-spacing:0.08em; margin:18px 0 10px;">KHÁCH CHẤM LẠI CÔNG GẦN ĐÂY</div>
      <?php foreach ($custChecks as $ck): ?>
        <div style="background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.10); border-radius:6px; padding:9px 11px; margin-bottom:8px; font-size:12px;">
          <strong><?= e($ck['order_code'] ?? ('ORD#' . $ck['order_id'])) ?></strong> — <?= e($ck['arrival_status']) ?> (<strong><?= e((string)$ck['re_marked_credit']) ?> công</strong>)<br>
          <span style="color:#CBD5E1;"><?= e((string)$ck['customer_note']) ?></span>
        </div>
      <?php endforeach; ?>
    </aside>
  </div>

  <script>
    const cf = document.getElementById('dedicatedChatFeed');
    if (cf) cf.scrollTop = cf.scrollHeight;
  </script>
</body>
</html>
