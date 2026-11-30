<?php
$tab = (string)($_GET['tab'] ?? 'overview');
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
    <!-- Employee Sidebar: EXACTLY 10 Items -->
    <aside class="ds-side" aria-label="Menu Cổng Nhân viên Kỹ thuật">
      <a href="<?= e(url('/')) ?>" class="ds-brand"><img src="<?= e(hp_img('brand/logo_homepro_light.png')) ?>" alt="HOMEPRO®"></a>
      <nav class="ds-menu">
        <a href="<?= e(url('/employee?tab=overview')) ?>" class="ds-link <?= $tab === 'overview' ? 'active' : '' ?>"><i class="ph-bold ph-squares-four"></i> 1. Tổng quan Công việc</a>
        <a href="<?= e(url('/employee?tab=camera')) ?>" class="ds-link <?= $tab === 'camera' ? 'active' : '' ?>"><i class="ph-bold ph-camera"></i> 2. Camera Chấm công (Live)</a>
        <a href="<?= e(url('/employee?tab=schedule')) ?>" class="ds-link <?= $tab === 'schedule' ? 'active' : '' ?>"><i class="ph-bold ph-calendar-check"></i> 3. Lịch Điểm danh &amp; Khách chấm (<?= count($custChecks) ?>)</a>
        <a href="<?= e(url('/employee?tab=jobs')) ?>" class="ds-link <?= $tab === 'jobs' ? 'active' : '' ?>"><i class="ph-bold ph-briefcase"></i> 4. Công việc Phân công (<?= count($orders) ?>)</a>
        <a href="<?= e(url('/employee?tab=fieldlog')) ?>" class="ds-link <?= $tab === 'fieldlog' ? 'active' : '' ?>"><i class="ph-bold ph-clipboard-text"></i> 5. Nhật ký Hiện trường &amp; QA</a>
        <a href="<?= e(url('/chat')) ?>" class="ds-link"><i class="ph-bold ph-chats"></i> 6. Phòng Chat &amp; Nhắc nhở (<?= count($reminders) ?>)</a>
        <a href="<?= e(url('/employee?tab=equipment')) ?>" class="ds-link <?= $tab === 'equipment' ? 'active' : '' ?>"><i class="ph-bold ph-truck"></i> 7. Xe trực &amp; Thiết bị Mỹ</a>
        <a href="<?= e(url('/employee?tab=specs')) ?>" class="ds-link <?= $tab === 'specs' ? 'active' : '' ?>"><i class="ph-bold ph-wrench"></i> 8. Quy chuẩn 12 Ngành Dịch vụ</a>
        <a href="<?= e(url('/employee?tab=profile')) ?>" class="ds-link <?= $tab === 'profile' ? 'active' : '' ?>"><i class="ph-bold ph-identification-card"></i> 9. Hồ sơ &amp; Mã 25 Chữ số</a>
        <a href="<?= e(url('/employee?tab=manual')) ?>" class="ds-link <?= $tab === 'manual' ? 'active' : '' ?>"><i class="ph-bold ph-file-pdf"></i> 10. Tài liệu Hướng dẫn NV (PDF)</a>
      </nav>
    </aside>

    <div class="ds-main">
      <header class="ds-topbar">
        <div class="ds-crumb">
          <a href="<?= e(url('/')) ?>">Trang chủ</a> <span>/</span>
          <strong>Bảng Nhân viên Kỹ thuật (@servpro.com — 10 Mục)</strong>
        </div>
        <div class="ds-user-bar">
          <span>Xin chào, <strong><?= e($user['full_name']) ?></strong></span>
          <span class="ds-badge ds-badge-ok"><?= e((string)($user['department'] ?? 'US Field Ops')) ?></span>
          <form action="<?= e(url('/logout')) ?>" method="POST" style="display:inline;">
            <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
            <button type="submit" class="ds-btn-outline">Đăng xuất</button>
          </form>
        </div>
      </header>

      <main class="ds-content">
        <?php if ($ok = flash('success')): ?><div class="ds-alert ds-alert-ok"><?= e($ok) ?></div><?php endif; ?>
        <?php if ($err = flash('error')): ?><div class="ds-alert ds-alert-err"><?= e($err) ?></div><?php endif; ?>

        <!-- Admin Urgent Reminders Strip -->
        <?php if (!empty($reminders)): ?>
          <div class="ds-panel" style="background:#FFF1F2; border:1px solid #FECDD3; border-left:5px solid #E11D48; padding:16px 20px;">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:8px;">
              <strong style="color:#9F1239; font-size:14px;">NHẮC NHỞ MỚI TỪ QUẢN TRỊ VIÊN (@adservpro.com)</strong>
              <a href="<?= e(url('/chat')) ?>" class="ds-btn-coral" style="padding:5px 12px; font-size:12px;">Vào Phòng Chat Trả lời</a>
            </div>
            <?php foreach (array_slice($reminders, 0, 2) as $rm): ?>
              <div style="font-size:13.5px; color:#0F172A; margin-top:4px;">
                <strong>[<?= e($rm['priority'] ?? 'Normal') ?>]</strong> <?= e($rm['message_text']) ?> <small style="color:#475569;">(<?= e($rm['created_at']) ?>)</small>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <?php if ($tab === 'overview'): ?>
          <section class="ds-board-4">
            <div class="ds-board-col">
              <div>
                <div class="ds-board-title">Chấm công Camera</div>
                <div class="ds-board-metric"><?= count($attendance) ?> Lần</div>
                <div class="ds-board-desc">Mở Camera thiết bị chụp ảnh xác thực đầu ca &amp; hiện trường gửi về Admin.</div>
              </div>
              <a href="<?= e(url('/employee?tab=camera')) ?>" class="ds-btn-coral">Mở Camera Điểm danh</a>
            </div>
            <div class="ds-board-col">
              <div>
                <div class="ds-board-title">Khách hàng Chấm lại</div>
                <div class="ds-board-metric"><?= count($custChecks) ?> Xác nhận</div>
                <div class="ds-board-desc">Khách chụp ảnh đối chiếu giờ tới nhà và xác nhận công ngày (1.0 / 0.5 / 0.0).</div>
              </div>
              <a href="<?= e(url('/employee?tab=schedule')) ?>" class="ds-btn-blue">Xem Lịch &amp; Điểm công</a>
            </div>
            <div class="ds-board-col">
              <div>
                <div class="ds-board-title">Phòng Chat Nội bộ</div>
                <div class="ds-board-metric"><?= count($reminders) ?> Nhắc nhở</div>
                <div class="ds-board-desc">Kênh chat riêng giữa Nhân viên &amp; Admin nhận lệnh việc và thông báo khẩn.</div>
              </div>
              <a href="<?= e(url('/chat')) ?>" class="ds-btn-blue">Mở Phòng Chat</a>
            </div>
            <div class="ds-board-col">
              <div>
                <div class="ds-board-title">Tài liệu Nhân viên (PDF)</div>
                <div class="ds-board-metric">Guide PDF</div>
                <div class="ds-board-desc">Xem quy chuẩn chấm công 2 chiều, checklist 12 ngành và hướng dẫn thao tác chi tiết.</div>
              </div>
              <a href="<?= e(url('/employee?tab=manual')) ?>" class="ds-btn-blue">Đọc Sổ tay PDF</a>
            </div>
          </section>
        <?php endif; ?>

        <?php if ($tab === 'overview' || $tab === 'camera'): ?>
          <section class="ds-panel">
            <div class="ds-cam-grid">
              <div>
                <h3 style="font-size:18px; margin-bottom:6px;">Camera chấm công trực tiếp nhân viên</h3>
                <p style="font-size:13.5px; color:#475569; margin-bottom:14px;">Chỉ dành cho Nhân viên Kỹ thuật. Bật Camera máy tính / điện thoại, chụp ảnh xác thực ca làm việc và gửi về Quản trị viên.</p>
                <div style="background:#06071C; border-radius:8px; overflow:hidden; aspect-ratio:16/9; position:relative; margin-bottom:12px;">
                  <video id="empCamVideo" autoplay playsinline muted style="width:100%; height:100%; object-fit:cover;"></video>
                  <img id="empCamPreview" alt="Ảnh chấm công vừa chụp" style="display:none; position:absolute; inset:0; width:100%; height:100%; object-fit:cover;">
                  <canvas id="empCamCanvas" style="display:none;"></canvas>
                </div>
                <div style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:12px;">
                  <button type="button" class="ds-btn-blue" onclick="startEmpCamera()"><i class="ph-bold ph-video-camera"></i> Bật Camera Thiết bị</button>
                  <button type="button" class="ds-btn-coral" onclick="captureEmpPhoto()"><i class="ph-bold ph-camera"></i> Chụp Ảnh Chấm công</button>
                  <button type="button" class="ds-btn-outline" onclick="retakeEmpPhoto()">Chụp lại</button>
                </div>
                <div id="camStatusTxt" style="font-size:12.5px; color:#334155; margin-bottom:10px;">Trạng thái: Sẵn sàng kết nối Camera trình duyệt.</div>
                <form action="<?= e(url('/employee/attendance')) ?>" method="POST" class="ds-att-form">
                  <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
                  <input type="hidden" name="snapshot_base64" id="snapshotInput">
                  <select name="shift_type" class="ds-sel">
                    <option value="Check-In Sáng">Check-In Sáng</option>
                    <option value="Xác nhận Hiện trường">Xác nhận Hiện trường</option>
                    <option value="Check-Out Chiều">Check-Out Chiều</option>
                  </select>
                  <input type="text" name="location_note" required class="ds-in" value="Beverly Hills Route • Vehicle #VAN-CA-04" placeholder="Vị trí công trình / Xe trực">
                  <button type="submit" class="ds-btn-blue" style="grid-column:1 / -1; background:#14532D;">Gửi Ảnh Chấm công Lên Hệ thống Admin</button>
                </form>
              </div>
              <div>
                <h4 style="font-size:15.5px; margin-bottom:12px;">Lịch sử Điểm danh Camera gần đây</h4>
                <?php foreach ($attendance as $att): ?>
                  <div style="display:flex; gap:12px; align-items:center; padding:10px; border:1px solid #CBD5E1; border-radius:6px; margin-bottom:10px;">
                    <img src="<?= e(url($att['photo_path'])) ?>" alt="Attendance Photo" style="width:88px; height:64px; object-fit:cover; border-radius:5px; flex-shrink:0;">
                    <div style="flex:1; min-width:0;">
                      <div style="font-weight:700; font-size:13.5px;"><?= e($att['shift_type']) ?></div>
                      <div style="font-size:12px; color:#475569;"><?= e($att['location_note']) ?> • <?= e($att['checked_at']) ?></div>
                      <div style="margin-top:4px;"><span class="ds-badge ds-badge-ok"><?= e($att['admin_verified']) ?></span></div>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          </section>
        <?php endif; ?>

        <?php if ($tab === 'schedule'): ?>
          <section class="ds-panel">
            <h3 style="font-size:17px; margin-bottom:14px;">Đối chiếu Chấm công Camera (Nhân viên Check-In vs Khách hàng Chấm lại công)</h3>
            <div class="ds-table-wrap">
              <table class="ds-table">
                <thead><tr><th>Mã Đơn</th><th>Khách hàng xác nhận</th><th>Ảnh đối chiếu</th><th>Trạng thái Tới nhà</th><th>Công ngày được tính</th><th>Ghi chú Khách</th></tr></thead>
                <tbody>
                  <?php if (empty($custChecks)): ?>
                    <tr><td colspan="6" style="color:#475569;">Chưa có khách hàng nào chấm công đối chiếu.</td></tr>
                  <?php else: foreach ($custChecks as $ck): ?>
                    <tr>
                      <td><strong><?= e($ck['order_code'] ?? ('ORD#' . $ck['order_id'])) ?></strong><br><small><?= e($ck['check_date']) ?></small></td>
                      <td><?= e((string)($ck['customer_name'] ?? 'Khách hàng')) ?></td>
                      <td><?php if (!empty($ck['customer_photo_path'])): ?><img src="<?= e(url($ck['customer_photo_path'])) ?>" alt="Verify" style="width:84px; height:58px; object-fit:cover; border-radius:4px;"><?php endif; ?></td>
                      <td><span class="ds-badge ds-badge-info"><?= e($ck['arrival_status']) ?></span></td>
                      <td><strong><?= e((string)$ck['re_marked_credit']) ?> công</strong></td>
                      <td><?= e((string)$ck['customer_note']) ?></td>
                    </tr>
                  <?php endforeach; endif; ?>
                </tbody>
              </table>
            </div>
          </section>
        <?php endif; ?>

        <?php if ($tab === 'overview' || $tab === 'jobs' || $tab === 'fieldlog'): ?>
          <section class="ds-panel">
            <h3 style="font-size:17px; margin-bottom:14px;"><?= $tab === 'fieldlog' ? 'Nhật ký Hiện trường &amp; Ghi chú Nghiệm thu Khách hàng' : 'Danh sách Công việc được Admin Giao' ?></h3>
            <div class="ds-table-wrap">
              <table class="ds-table">
                <thead><tr><th>Mã Đơn</th><th>Khách hàng &amp; Địa chỉ</th><th>Hạng mục Dịch vụ</th><th>Cập nhật Tiến độ / Nhật ký</th></tr></thead>
                <tbody>
                  <?php foreach ($orders as $o):
                    $its = json_decode((string)$o['items_json'], true) ?: [];
                    $titles = array_map(static fn($x) => $x['title'], $its);
                  ?>
                    <tr>
                      <td><strong><?= e($o['order_code']) ?></strong><br><small style="color:#475569;">Lịch hẹn: <?= e($o['scheduled_date']) ?></small></td>
                      <td><strong><?= e((string)($o['customer_name'] ?? 'Customer')) ?></strong><br><small><?= e($o['address']) ?></small></td>
                      <td><?= e(implode(', ', $titles)) ?></td>
                      <td>
                        <form action="<?= e(url('/employee/job-update')) ?>" method="POST" style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
                          <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
                          <input type="hidden" name="order_id" value="<?= (int)$o['id'] ?>">
                          <input type="hidden" name="emp_id" value="<?= (int)$empId ?>">
                          <select name="status" class="ds-sel" style="width:140px;">
                            <?php foreach (['Assigned', 'In Progress', 'Completed'] as $st): ?>
                              <option value="<?= e($st) ?>" <?= $o['status'] === $st ? 'selected' : '' ?>><?= e($st) ?></option>
                            <?php endforeach; ?>
                          </select>
                          <input type="text" name="notes" class="ds-in" style="width:200px;" value="<?= e((string)$o['notes']) ?>" placeholder="Ghi chú hiện trường">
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

        <?php if ($tab === 'equipment'): ?>
          <section class="ds-panel">
            <h3 style="font-size:17px; margin-bottom:12px;">Danh mục Xe trực &amp; Bộ Thiết bị Chuẩn Mỹ được Cấp phát</h3>
            <div class="ds-table-wrap">
              <table class="ds-table">
                <thead><tr><th>Mã Xe / Trạm</th><th>Thiết bị Chuyên dụng Mang Theo</th><th>Chứng nhận Kỹ thuật</th><th>Trạng thái</th></tr></thead>
                <tbody>
                  <tr><td><strong>VAN-CA-04 (Mercedes Sprinter)</strong></td><td>Máy đo áp suất tĩnh Testo, Bơm chân không 2 cấp, Camera nội soi cống 100ft, Kit đo Solar PV</td><td>EPA 608 Universal • OSHA-30</td><td><span class="ds-badge ds-badge-ok">Sẵn sàng Xuất xe</span></td></tr>
                  <tr><td><strong>VAN-TX-09 (Ford Transit High-Roof)</strong></td><td>Máy phun Hydro-Jetting 4,000 PSI, Máy dò rò rỉ sóng âm Slab, Camera nhiệt FLIR E8-XT</td><td>NEC Master • IICRC S500</td><td><span class="ds-badge ds-badge-ok">Đang trực Ca Sáng</span></td></tr>
                </tbody>
              </table>
            </div>
          </section>
        <?php endif; ?>

        <?php if ($tab === 'specs'): ?>
          <section class="ds-panel">
            <h3 style="font-size:17px; margin-bottom:14px;">Checklist Thi công Bắt buộc cho 12 Chuyên ngành Mỹ</h3>
            <?php foreach ($trades as $tr): ?>
              <div style="border-bottom:1px solid #E2E8F0; padding:12px 0;">
                <strong style="color:#0F172A; font-size:15px;"><?= e($tr['key']) ?></strong> — <small style="color:#475569;"><?= e($tr['brands']) ?></small>
                <ul style="margin:6px 0 0; padding-left:20px; font-size:13px; color:#334155;">
                  <?php foreach ($tr['field_checklist'] as $c): ?><li><?= e($c) ?></li><?php endforeach; ?>
                </ul>
              </div>
            <?php endforeach; ?>
          </section>
        <?php endif; ?>

        <?php if ($tab === 'profile'): ?>
          <section class="ds-panel">
            <h3 style="font-size:17px; margin-bottom:12px;">Hồ sơ Nhân viên Kỹ thuật HOMEPRO®</h3>
            <p style="font-size:14px; line-height:1.85;">
              Họ và tên: <strong><?= e($user['full_name']) ?></strong><br>
              Email công vụ: <strong><?= e($user['email']) ?></strong><br>
              Bộ phận: <strong><?= e((string)$user['department']) ?></strong><br>
              Mã xác thực 25 chữ số: <code><?= e((string)$user['access_code_25']) ?></code>
            </p>
          </section>
        <?php endif; ?>

        <?php if ($tab === 'manual'): ?>
          <section class="ds-panel">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:16px;">
              <div>
                <h3 style="font-size:18px; margin-bottom:4px;">Tài liệu Hướng dẫn Sử dụng cho Nhân viên Kỹ thuật (PDF)</h3>
                <p style="font-size:13.5px; color:#475569;">Quy trình mở Camera chấm công, đối chiếu khách hàng, nhận lệnh trong Phòng Chat và cập nhật trạng thái đơn.</p>
              </div>
              <a href="<?= e(url('assets/docs/HOMEPRO_Employee_Guide.pdf')) ?>" download class="ds-btn-coral"><i class="ph-bold ph-download-simple"></i> Tải về PDF Nhân viên</a>
            </div>
            <iframe src="<?= e(url('assets/docs/HOMEPRO_Employee_Guide.pdf')) ?>" title="Tài liệu Hướng dẫn Nhân viên HOMEPRO" style="width:100%; height:680px; border:1px solid #CBD5E1; border-radius:6px;"></iframe>
          </section>
        <?php endif; ?>
      </main>
    </div>
  </div>

  <script>
    let camStream = null;
    async function startEmpCamera() {
      const txt = document.getElementById('camStatusTxt');
      try {
        camStream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user', width: 960, height: 540 } });
        document.getElementById('empCamVideo').srcObject = camStream;
        document.getElementById('empCamPreview').style.display = 'none';
        txt.textContent = 'Camera đã bật! Hãy hướng khuôn mặt vào khung hình và nhấn Chụp Ảnh Chấm công.';
        txt.style.color = '#14532D';
      } catch (err) {
        txt.textContent = 'Trình duyệt không tìm thấy webcam thật hoặc chưa cấp quyền Camera (' + err.message + ').';
        txt.style.color = '#991B1B';
      }
    }
    function captureEmpPhoto() {
      const vid = document.getElementById('empCamVideo');
      const cvs = document.getElementById('empCamCanvas');
      const prv = document.getElementById('empCamPreview');
      if (!vid || !vid.videoWidth) {
        document.getElementById('camStatusTxt').textContent = 'Vui lòng nhấn "Bật Camera Thiết bị" trước khi chụp!';
        return;
      }
      cvs.width = vid.videoWidth;
      cvs.height = vid.videoHeight;
      cvs.getContext('2d').drawImage(vid, 0, 0, cvs.width, cvs.height);
      const dataUrl = cvs.toDataURL('image/jpeg', 0.88);
      document.getElementById('snapshotInput').value = dataUrl;
      prv.src = dataUrl;
      prv.style.display = 'block';
      document.getElementById('camStatusTxt').textContent = 'Đã chụp ảnh chấm công! Nhấn nút xanh bên dưới để gửi cho Admin.';
    }
    function retakeEmpPhoto() {
      document.getElementById('empCamPreview').style.display = 'none';
      document.getElementById('snapshotInput').value = '';
    }
  </script>
</body>
</html>
