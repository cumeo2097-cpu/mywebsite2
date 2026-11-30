<?php
$tab = (string)($_GET['tab'] ?? 'overview');
$lastGmailLink = (string)($_SESSION['_hp_last_gmail_link'] ?? '');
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
</head>
<body>
  <div class="ds-shell">
    <!-- Admin Executive Sidebar: EXACTLY 12 Items -->
    <aside class="ds-side" aria-label="Menu Điều hành Quản trị viên">
      <a href="<?= e(url('/')) ?>" class="ds-brand"><img src="<?= e(hp_img('brand/logo_homepro_light.png')) ?>" alt="HOMEPRO®"></a>
      <nav class="ds-menu">
        <a href="<?= e(url('/admin?tab=overview')) ?>" class="ds-link <?= $tab === 'overview' ? 'active' : '' ?>"><i class="ph-bold ph-squares-four"></i> 1. Tổng quan Điều hành</a>
        <a href="<?= e(url('/admin?tab=orders')) ?>" class="ds-link <?= $tab === 'orders' ? 'active' : '' ?>"><i class="ph-bold ph-shopping-bag"></i> 2. Đơn Dịch vụ &amp; Giao việc (<?= count($orders) ?>)</a>
        <a href="<?= e(url('/admin?tab=services')) ?>" class="ds-link <?= $tab === 'services' ? 'active' : '' ?>"><i class="ph-bold ph-wrench"></i> 3. Danh mục 112+ Dịch vụ</a>
        <a href="<?= e(url('/admin?tab=insurance')) ?>" class="ds-link <?= $tab === 'insurance' ? 'active' : '' ?>"><i class="ph-bold ph-shield-check"></i> 4. Hợp đồng Bảo hiểm (<?= count($policies) ?>)</a>
        <a href="<?= e(url('/admin?tab=villas')) ?>" class="ds-link <?= $tab === 'villas' ? 'active' : '' ?>"><i class="ph-bold ph-buildings"></i> 5. Biệt thự Mỹ &amp; Tài trợ (<?= count($villas) ?>)</a>
        <a href="<?= e(url('/admin?tab=attendance')) ?>" class="ds-link <?= $tab === 'attendance' ? 'active' : '' ?>"><i class="ph-bold ph-camera"></i> 6. Camera NV &amp; Đối chiếu Khách (<?= count($attendance) ?>/<?= count($custChecks) ?>)</a>
        <a href="<?= e(url('/admin?tab=schedule')) ?>" class="ds-link <?= $tab === 'schedule' ? 'active' : '' ?>"><i class="ph-bold ph-calendar-check"></i> 7. Lịch Điểm danh &amp; Công Ngày</a>
        <a href="<?= e(url('/chat')) ?>" class="ds-link"><i class="ph-bold ph-chats"></i> 8. Phòng Chat &amp; Nhắc nhở NV</a>
        <a href="<?= e(url('/admin?tab=gmail')) ?>" class="ds-link <?= $tab === 'gmail' ? 'active' : '' ?>"><i class="ph-bold ph-envelope-simple"></i> 9. Gửi Thư tới App Gmail (<?= count($emailLogs) ?>)</a>
        <a href="<?= e(url('/admin?tab=users')) ?>" class="ds-link <?= $tab === 'users' ? 'active' : '' ?>"><i class="ph-bold ph-key"></i> 10. Cấp VIP PIN &amp; Mã 25 Số (<?= count($allUsers) ?>)</a>
        <a href="<?= e(url('/admin?tab=audit')) ?>" class="ds-link <?= $tab === 'audit' ? 'active' : '' ?>"><i class="ph-bold ph-list-checks"></i> 11. Nhật ký Kiểm toán Hệ thống</a>
        <a href="<?= e(url('/admin?tab=manual')) ?>" class="ds-link <?= $tab === 'manual' ? 'active' : '' ?>"><i class="ph-bold ph-file-pdf"></i> 12. Tài liệu Toàn hệ thống (PDF)</a>
      </nav>
    </aside>

    <div class="ds-main">
      <header class="ds-topbar">
        <div class="ds-crumb">
          <a href="<?= e(url('/')) ?>">Trang chủ</a> <span>/</span>
          <strong>Trung tâm Điều hành Quản trị (@adservpro.com — 12 Mục)</strong>
        </div>
        <div class="ds-user-bar">
          <span>Admin: <strong><?= e($user['full_name']) ?></strong></span>
          <span class="ds-badge ds-badge-info">QUYỀN CAO NHẤT</span>
          <form action="<?= e(url('/logout')) ?>" method="POST" style="display:inline;">
            <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
            <button type="submit" class="ds-btn-outline">Đăng xuất</button>
          </form>
        </div>
      </header>

      <main class="ds-content">
        <?php if ($ok = flash('success')): ?><div class="ds-alert ds-alert-ok"><?= e($ok) ?></div><?php endif; ?>
        <?php if ($err = flash('error')): ?><div class="ds-alert ds-alert-err"><?= e($err) ?></div><?php endif; ?>

        <?php if ($tab === 'overview'): ?>
          <section class="ds-board-4">
            <div class="ds-board-col">
              <div>
                <div class="ds-board-title">Phòng Chat &amp; Nhắc nhở</div>
                <div class="ds-board-metric"><?= count($employees) ?> Nhân sự</div>
                <div class="ds-board-desc">Mở phòng Chat toàn đội &amp; 1-1 gửi lời nhắc nhở khẩn, đính kèm đơn giao việc trực tiếp.</div>
              </div>
              <a href="<?= e(url('/chat')) ?>" class="ds-btn-blue">Mở Phòng Chat Riêng</a>
            </div>
            <div class="ds-board-col">
              <div>
                <div class="ds-board-title">Camera NV vs Khách Chấm</div>
                <div class="ds-board-metric"><?= count($attendance) ?> / <?= count($custChecks) ?></div>
                <div class="ds-board-desc">Đối chiếu ảnh Camera đầu ca của Thợ với ảnh Camera Khách xác nhận tại nhà.</div>
              </div>
              <a href="<?= e(url('/admin?tab=attendance')) ?>" class="ds-btn-blue">Kiểm duyệt &amp; Đối chiếu</a>
            </div>
            <div class="ds-board-col">
              <div>
                <div class="ds-board-title">Gửi Thư App Gmail</div>
                <div class="ds-board-metric"><?= count($emailLogs) ?> Đã gửi</div>
                <div class="ds-board-desc">Soạn thư đẩy qua SMTP TLS 587 hoặc mở thẳng App Gmail tới hộp thư khách hàng.</div>
              </div>
              <a href="<?= e(url('/admin?tab=gmail')) ?>" class="ds-btn-coral">Soạn &amp; Gửi Gmail</a>
            </div>
            <div class="ds-board-col">
              <div>
                <div class="ds-board-title">Tài liệu Toàn hệ thống (PDF)</div>
                <div class="ds-board-metric">12 Mục QA</div>
                <div class="ds-board-desc">Đọc/tải về sổ tay PDF giải thích toàn bộ phân hệ, RBAC, ERD và luồng vận hành web.</div>
              </div>
              <a href="<?= e(url('/admin?tab=manual')) ?>" class="ds-btn-blue">Mở Tài liệu PDF</a>
            </div>
          </section>
        <?php endif; ?>

        <!-- INLINE CHAT DISPATCH SECTION (ALSO LINKED TO DEDICATED /chat) -->
        <?php if ($tab === 'overview'): ?>
          <section class="ds-panel">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:14px;">
              <h3 style="font-size:17px;">Nhắn tin &amp; Giao việc Nhanh cho Nhân viên (Hoặc mở Phòng Chat đầy đủ)</h3>
              <a href="<?= e(url('/chat')) ?>" class="ds-btn-coral">Mở Phòng Chat &amp; Nhắc nhở Đầy đủ</a>
            </div>
            <div class="ds-chat-box">
              <div class="ds-chat-peers">
                <div style="font-size:11px; font-weight:700; color:#475569; margin-bottom:8px;">CHỌN NHÂN VIÊN (@servpro.com)</div>
                <?php foreach ($employees as $em): ?>
                  <a href="<?= e(url('/admin?tab=overview&chat_emp=' . (int)$em['id'])) ?>" class="ds-chat-peer <?= (int)$em['id'] === (int)$activeEmpId ? 'active' : '' ?>">
                    <div><?= e($em['full_name']) ?></div>
                    <small style="font-weight:400; color:#475569;"><?= e($em['email']) ?></small>
                  </a>
                <?php endforeach; ?>
              </div>
              <div class="ds-chat-stream">
                <div class="ds-chat-msgs" id="admChatList">
                  <?php foreach ($chat as $cm): ?>
                    <div class="ds-bubble <?= $cm['sender_role'] === 'admin' ? 'admin' : 'employee' ?>">
                      <div style="font-size:11px; opacity:0.8; margin-bottom:3px;"><?= e($cm['sender_name']) ?> • <?= e($cm['created_at']) ?></div>
                      <div><?= e($cm['message_text']) ?></div>
                      <?php if (!empty($cm['attached_job_code'])): ?>
                        <div class="ds-job-chip"><strong>ĐÃ GIAO VIỆC: <?= e($cm['attached_job_code']) ?></strong><br><?= e((string)$cm['attached_job_title']) ?></div>
                      <?php endif; ?>
                    </div>
                  <?php endforeach; ?>
                </div>
                <form action="<?= e(url('/admin/chat-assign')) ?>" method="POST" class="ds-chat-form">
                  <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
                  <input type="hidden" name="room_employee_id" value="<?= (int)$activeEmpId ?>">
                  <input type="text" name="message_text" class="ds-in" placeholder="Nhập tin nhắn / nhắc nhở...">
                  <select name="attach_order_id" class="ds-sel">
                    <option value="0">-- Chỉ nhắn tin --</option>
                    <?php foreach ($orders as $ord): ?>
                      <option value="<?= (int)$ord['id'] ?>">Giao kèm: <?= e($ord['order_code']) ?></option>
                    <?php endforeach; ?>
                  </select>
                  <button type="submit" class="ds-btn-blue">Gửi / Giao việc</button>
                </form>
              </div>
            </div>
          </section>
        <?php endif; ?>

        <!-- TAB 2: ORDERS & DISPATCH -->
        <?php if ($tab === 'orders'): ?>
          <section class="ds-panel">
            <h3 style="font-size:17px; margin-bottom:14px;">Quản trị Toàn bộ Đơn Dịch vụ Nhà ở &amp; Phân công Kỹ thuật (<?= count($orders) ?>)</h3>
            <div class="ds-table-wrap">
              <table class="ds-table">
                <thead><tr><th>Mã Đơn</th><th>Khách hàng</th><th>Tổng USD</th><th>Phân công Kỹ thuật (@servpro.com) &amp; Trạng thái</th></tr></thead>
                <tbody>
                  <?php foreach ($orders as $o): ?>
                    <tr>
                      <td><strong><?= e($o['order_code']) ?></strong><br><small><?= e($o['address']) ?></small></td>
                      <td><?= e((string)$o['customer_name']) ?><br><small><?= e((string)$o['customer_email']) ?></small></td>
                      <td><strong><?= money_usd((float)$o['total_usd']) ?></strong></td>
                      <td>
                        <form action="<?= e(url('/admin/assign-order')) ?>" method="POST" style="display:flex; gap:8px; flex-wrap:wrap;">
                          <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
                          <input type="hidden" name="order_id" value="<?= (int)$o['id'] ?>">
                          <select name="employee_id" class="ds-sel" style="width:210px;">
                            <option value="0">-- Chưa gán Nhân viên --</option>
                            <?php foreach ($employees as $em): ?>
                              <option value="<?= (int)$em['id'] ?>" <?= (int)($o['assigned_employee_id'] ?? 0) === (int)$em['id'] ? 'selected' : '' ?>><?= e($em['full_name']) ?></option>
                            <?php endforeach; ?>
                          </select>
                          <select name="status" class="ds-sel" style="width:140px;">
                            <?php foreach (['New', 'Assigned', 'In Progress', 'Completed', 'Cancelled'] as $st): ?>
                              <option value="<?= e($st) ?>" <?= $o['status'] === $st ? 'selected' : '' ?>><?= e($st) ?></option>
                            <?php endforeach; ?>
                          </select>
                          <button type="submit" class="ds-btn-blue">Cập nhật</button>
                        </form>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </section>
        <?php endif; ?>

        <!-- TAB 3: 112+ SERVICES CATALOG MONITOR -->
        <?php if ($tab === 'services'): ?>
          <section class="ds-panel">
            <h3 style="font-size:17px; margin-bottom:14px;">Danh mục 112+ Dịch vụ Nhà ở Hoa Kỳ &amp; Quyền lợi Bảo hiểm (<?= count($servicesCatalog) ?>)</h3>
            <div class="ds-table-wrap">
              <table class="ds-table">
                <thead><tr><th>SKU</th><th>Tên Dịch vụ</th><th>Chuyên ngành</th><th>Giá USD</th><th>Quà Bảo hiểm</th></tr></thead>
                <tbody>
                  <?php foreach (array_slice($servicesCatalog, 0, 24) as $sr): ?>
                    <tr>
                      <td><strong><?= e($sr['sku']) ?></strong></td>
                      <td><?= e($sr['title']) ?></td>
                      <td><?= e($sr['category']) ?></td>
                      <td><strong><?= money_usd((float)$sr['price_usd']) ?></strong></td>
                      <td style="color:#14532D;"><?= e($sr['bonus_insurance']) ?></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </section>
        <?php endif; ?>

        <!-- TAB 4: INSURANCE POLICIES -->
        <?php if ($tab === 'insurance'): ?>
          <section class="ds-panel">
            <h3 style="font-size:17px; margin-bottom:14px;">Quản lý Hợp đồng Bảo hiểm Y tế &amp; Tài sản (<?= count($policies) ?>)</h3>
            <div class="ds-table-wrap">
              <table class="ds-table">
                <thead><tr><th>Số Hợp đồng</th><th>Gói Bảo hiểm</th><th>Phân loại</th><th>Người thụ hưởng</th><th>Phí tháng</th><th>Trạng thái</th></tr></thead>
                <tbody>
                  <?php foreach ($policies as $pol): ?>
                    <tr>
                      <td><strong><?= e($pol['policy_number']) ?></strong></td>
                      <td><?= e($pol['plan_name']) ?></td>
                      <td><?= e($pol['pillar']) ?></td>
                      <td><?= e($pol['beneficiary_name']) ?></td>
                      <td><strong><?= money_usd((float)$pol['monthly_usd']) ?></strong></td>
                      <td><span class="ds-badge ds-badge-ok"><?= e($pol['status']) ?></span></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </section>
        <?php endif; ?>

        <!-- TAB 5: VILLAS & FINANCING -->
        <?php if ($tab === 'villas'): ?>
          <section class="ds-panel">
            <h3 style="font-size:17px; margin-bottom:14px;">Quản lý Hồ sơ Xem / Mua Biệt thự &amp; Tài trợ Closing Cost (<?= count($villas) ?>)</h3>
            <div class="ds-table-wrap">
              <table class="ds-table">
                <thead><tr><th>Mã Hồ sơ</th><th>Biệt thự</th><th>Loại yêu cầu</th><th>Gói Tài trợ</th><th>Ngày hẹn</th><th>Trạng thái</th></tr></thead>
                <tbody>
                  <?php foreach ($villas as $vl): ?>
                    <tr>
                      <td><strong><?= e($vl['inquiry_code']) ?></strong></td>
                      <td><?= e($vl['villa_title']) ?></td>
                      <td><?= e($vl['inquiry_type']) ?></td>
                      <td><?= e($vl['financing_plan']) ?></td>
                      <td><?= e($vl['preferred_date']) ?></td>
                      <td><span class="ds-badge ds-badge-info"><?= e($vl['status']) ?></span></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </section>
        <?php endif; ?>

        <!-- TAB 6 & 7: EMPLOYEE CAMERA + CUSTOMER CAMERA VERIFICATION + SCHEDULE -->
        <?php if ($tab === 'overview' || $tab === 'attendance' || $tab === 'schedule'): ?>
          <section class="ds-panel">
            <h3 style="font-size:17px; margin-bottom:14px;">1) Ảnh Chấm công Camera của Nhân viên (@servpro.com)</h3>
            <div class="ds-table-wrap" style="margin-bottom:24px;">
              <table class="ds-table">
                <thead><tr><th>Ảnh Camera NV</th><th>Nhân viên</th><th>Ca &amp; Giờ</th><th>Vị trí</th><th>Duyệt bởi Admin</th></tr></thead>
                <tbody>
                  <?php foreach ($attendance as $att): ?>
                    <tr>
                      <td><img src="<?= e(url($att['photo_path'])) ?>" alt="Employee Cam" style="width:110px; height:76px; object-fit:cover; border-radius:6px;"></td>
                      <td><strong><?= e($att['employee_name']) ?></strong></td>
                      <td><strong><?= e($att['shift_type']) ?></strong><br><small style="color:#475569;"><?= e($att['checked_at']) ?></small></td>
                      <td><?= e($att['location_note']) ?></td>
                      <td>
                        <form action="<?= e(url('/admin/attendance-verify')) ?>" method="POST" style="display:flex; gap:6px; flex-wrap:wrap;">
                          <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
                          <input type="hidden" name="attendance_id" value="<?= (int)$att['id'] ?>">
                          <select name="decision" class="ds-sel" style="width:120px;">
                            <?php foreach (['Approved', 'Pending', 'Flagged'] as $dc): ?>
                              <option value="<?= e($dc) ?>" <?= $att['admin_verified'] === $dc ? 'selected' : '' ?>><?= e($dc) ?></option>
                            <?php endforeach; ?>
                          </select>
                          <input type="text" name="admin_note" class="ds-in" style="width:150px;" value="<?= e((string)($att['admin_note'] ?? '')) ?>" placeholder="Nhận xét Admin">
                          <button type="submit" class="ds-btn-blue">Lưu duyệt</button>
                        </form>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>

            <h3 style="font-size:17px; margin-bottom:14px;">2) Ảnh Camera Khách hàng Kiểm tra &amp; Chấm lại Công Thợ</h3>
            <div class="ds-table-wrap">
              <table class="ds-table">
                <thead><tr><th>Mã Đơn &amp; Ngày</th><th>Khách xác nhận</th><th>Kỹ thuật viên</th><th>Ảnh Camera Khách</th><th>Trạng thái</th><th>Công Ngày</th></tr></thead>
                <tbody>
                  <?php foreach ($custChecks as $ck): ?>
                    <tr>
                      <td><strong><?= e($ck['order_code'] ?? ('ORD#' . $ck['order_id'])) ?></strong><br><small><?= e($ck['check_date']) ?></small></td>
                      <td><?= e((string)($ck['customer_name'] ?? 'Khách hàng')) ?></td>
                      <td><?= e((string)($ck['employee_name'] ?? 'KTV')) ?></td>
                      <td><?php if (!empty($ck['customer_photo_path'])): ?><img src="<?= e(url($ck['customer_photo_path'])) ?>" alt="Customer Check" style="width:100px; height:68px; object-fit:cover; border-radius:6px;"><?php else: ?><em>Vắng mặt</em><?php endif; ?></td>
                      <td><span class="ds-badge ds-badge-info"><?= e($ck['arrival_status']) ?></span></td>
                      <td><strong><?= e((string)$ck['re_marked_credit']) ?> công</strong><br><small><?= e((string)$ck['customer_note']) ?></small></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </section>
        <?php endif; ?>

        <!-- TAB 9: DIRECT GMAIL SENDER -->
        <?php if ($tab === 'gmail'): ?>
          <section class="ds-panel">
            <h3 style="font-size:17px; margin-bottom:6px;">Gửi Thư Trực tiếp từ Web tới App Gmail Khách hàng</h3>
            <p style="font-size:13.5px; color:#475569; margin-bottom:16px;">Nhập Gmail của khách hàng để gửi thư xác nhận hợp đồng, báo giá biệt thự hoặc mã PIN VIP trực tiếp qua Gmail SMTP TLS (<code>smtp.gmail.com:587</code>) hoặc mở thẳng trong ứng dụng Gmail.</p>
            <?php if ($lastGmailLink !== ''): ?>
              <div class="ds-alert ds-alert-ok" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
                <span>Liên kết chuyển tiếp nội dung thư vừa soạn tới ứng dụng Gmail đã sẵn sàng:</span>
                <a href="<?= e($lastGmailLink) ?>" target="_blank" rel="noopener noreferrer" class="ds-btn-coral">Mở App Gmail Để Gửi Ngay</a>
              </div>
            <?php endif; ?>
            <div class="ds-gmail-grid">
              <form action="<?= e(url('/admin/send-gmail')) ?>" method="POST" style="display:flex; flex-direction:column; gap:10px;">
                <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
                <label style="font-size:12.5px; font-weight:600;">Email Gmail Khách hàng nhận thư</label>
                <input type="email" name="to_gmail" list="custGmails" required class="ds-in" placeholder="david.nguyen@gmail.com">
                <datalist id="custGmails">
                  <?php foreach ($customers as $cu): ?><option value="<?= e($cu['email']) ?>"><?= e($cu['full_name']) ?></option><?php endforeach; ?>
                </datalist>
                <label style="font-size:12.5px; font-weight:600;">Tiêu đề Bức thư</label>
                <input type="text" name="subject" required class="ds-in" value="[HOMEPRO® US] Thư Xác nhận Hợp đồng Dịch vụ &amp; Đặc quyền Khách hàng">
                <label style="font-size:12.5px; font-weight:600;">Nội dung Bức thư</label>
                <textarea name="body_text" rows="5" required class="ds-txt" placeholder="Kính gửi Quý khách..."></textarea>
                <button type="submit" class="ds-btn-coral">Gửi Thư Trực tiếp Tới Gmail Khách hàng</button>
              </form>
              <form action="<?= e(url('/admin/save-smtp')) ?>" method="POST" style="background:#F8FAFC; border:1px solid #CBD5E1; border-radius:6px; padding:16px; display:flex; flex-direction:column; gap:10px;">
                <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
                <strong style="font-size:14px;">Cấu hình Gmail SMTP Thực tế (Tùy chọn)</strong>
                <input type="email" name="smtp_email" class="ds-in" value="<?= e((string)($smtp['smtp_email'] ?? '')) ?>" placeholder="sender@gmail.com">
                <input type="password" name="smtp_app_password" class="ds-in" value="<?= e((string)($smtp['smtp_app_password'] ?? '')) ?>" placeholder="Gmail App Password (16 ký tự)">
                <button type="submit" class="ds-btn-blue">Lưu Cấu hình SMTP</button>
              </form>
            </div>
          </section>
        <?php endif; ?>

        <!-- TAB 10: VIP PIN & 25-DIGIT CODES -->
        <?php if ($tab === 'users'): ?>
          <section class="ds-panel">
            <h3 style="font-size:17px; margin-bottom:14px;">Quản lý Tài khoản, Cấp Mã PIN VIP &amp; Mã Bảo mật 25 Chữ số</h3>
            <div class="ds-table-wrap">
              <table class="ds-table">
                <thead><tr><th>Họ tên &amp; Email</th><th>Vai trò / Hạng</th><th>Mã 25 Chữ số / PIN VIP</th><th>Cấp Mã PIN VIP Mới</th><th>Cập nhật Quyền</th></tr></thead>
                <tbody>
                  <?php foreach ($allUsers as $u): ?>
                    <tr>
                      <td><strong><?= e($u['full_name']) ?></strong><br><small style="color:#475569;"><?= e($u['email']) ?></small></td>
                      <td>
                        <span class="ds-badge ds-badge-info"><?= e($u['role']) ?></span>
                        <span class="ds-badge <?= $u['customer_tier'] === 'vip' ? 'ds-badge-warn' : '' ?>"><?= e($u['customer_tier']) ?></span>
                        <span class="ds-badge <?= $u['status'] === 'Active' ? 'ds-badge-ok' : '' ?>"><?= e($u['status']) ?></span>
                      </td>
                      <td style="font-family:monospace; font-size:12px;">
                        <?php if (!empty($u['access_code_25'])): ?>25-Digit: <?= e($u['access_code_25']) ?><?php elseif (!empty($u['vip_pin'])): ?>VIP PIN: <strong><?= e($u['vip_pin']) ?></strong><?php else: ?>Thường<?php endif; ?>
                      </td>
                      <td>
                        <?php if ($u['role'] === 'customer'): ?>
                          <form action="<?= e(url('/admin/grant-vip')) ?>" method="POST" style="display:flex; gap:6px;">
                            <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>">
                            <input type="text" name="vip_pin" class="ds-in" style="width:100px;" placeholder="Tự sinh PIN">
                            <button type="submit" class="ds-btn-coral">Cấp VIP PIN</button>
                          </form>
                        <?php endif; ?>
                      </td>
                      <td>
                        <form action="<?= e(url('/admin/user-update')) ?>" method="POST" style="display:flex; gap:6px; flex-wrap:wrap;">
                          <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
                          <input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>">
                          <select name="role" class="ds-sel" style="width:105px;">
                            <?php foreach (['customer', 'employee', 'admin'] as $rl): ?><option value="<?= e($rl) ?>" <?= $u['role'] === $rl ? 'selected' : '' ?>><?= e($rl) ?></option><?php endforeach; ?>
                          </select>
                          <select name="customer_tier" class="ds-sel" style="width:100px;">
                            <option value="standard" <?= $u['customer_tier'] === 'standard' ? 'selected' : '' ?>>standard</option>
                            <option value="vip" <?= $u['customer_tier'] === 'vip' ? 'selected' : '' ?>>vip</option>
                          </select>
                          <select name="status" class="ds-sel" style="width:105px;">
                            <option value="Active" <?= $u['status'] === 'Active' ? 'selected' : '' ?>>Active</option>
                            <option value="Suspended" <?= $u['status'] === 'Suspended' ? 'selected' : '' ?>>Suspended</option>
                          </select>
                          <button type="submit" class="ds-btn-blue">Lưu</button>
                        </form>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </section>
        <?php endif; ?>

        <!-- TAB 11: SYSTEM AUDIT LOGS -->
        <?php if ($tab === 'audit'): ?>
          <section class="ds-panel">
            <h3 style="font-size:17px; margin-bottom:14px;">Nhật ký Kiểm toán Hành động Toàn Hệ thống (Audit Logs)</h3>
            <div class="ds-table-wrap">
              <table class="ds-table">
                <thead><tr><th>Thời gian</th><th>Người thực hiện</th><th>Vai trò</th><th>Mã Hành động</th><th>Đối tượng</th><th>Chi tiết</th></tr></thead>
                <tbody>
                  <?php foreach ($auditLogs as $al): ?>
                    <tr>
                      <td><small><?= e($al['created_at']) ?></small></td>
                      <td><strong><?= e((string)($al['actor_name'] ?? ('User #' . $al['actor_id']))) ?></strong></td>
                      <td><span class="ds-badge ds-badge-info"><?= e($al['actor_role']) ?></span></td>
                      <td><code><?= e($al['action_code']) ?></code></td>
                      <td><?= e($al['target_ref']) ?></td>
                      <td><?= e($al['details']) ?></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </section>
        <?php endif; ?>

        <!-- TAB 12: ADMIN FULL-SYSTEM PDF MANUAL -->
        <?php if ($tab === 'manual'): ?>
          <section class="ds-panel">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:16px;">
              <div>
                <h3 style="font-size:18px; margin-bottom:4px;">Tài liệu Đặc tả Toàn Hệ thống dành cho Quản trị viên (PDF)</h3>
                <p style="font-size:13.5px; color:#475569;">Giải thích toàn bộ 12 phân hệ Quản trị, phân quyền RBAC 3 vai trò, đối chiếu Camera hai chiều, phòng Chat nhắc nhở và SMTP Gmail.</p>
              </div>
              <a href="<?= e(url('assets/docs/HOMEPRO_Admin_System_Manual.pdf')) ?>" download class="ds-btn-coral"><i class="ph-bold ph-download-simple"></i> Tải về PDF Quản trị</a>
            </div>
            <iframe src="<?= e(url('assets/docs/HOMEPRO_Admin_System_Manual.pdf')) ?>" title="Tài liệu Toàn hệ thống Admin HOMEPRO" style="width:100%; height:680px; border:1px solid #CBD5E1; border-radius:6px;"></iframe>
          </section>
        <?php endif; ?>
      </main>
    </div>
  </div>
  <script>
    const ac = document.getElementById('admChatList');
    if (ac) ac.scrollTop = ac.scrollHeight;
  </script>
</body>
</html>
