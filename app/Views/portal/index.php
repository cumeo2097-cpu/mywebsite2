<?php
$tab = (string)($_GET['tab'] ?? 'overview');
$isVip = (($user['customer_tier'] ?? 'standard') === 'vip');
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
    <!-- Customer Portal Sidebar: EXACTLY 7 Items -->
    <aside class="ds-side" aria-label="Menu Cổng Khách hàng">
      <a href="<?= e(url('/')) ?>" class="ds-brand"><img src="<?= e(hp_img('brand/logo_homepro_light.png')) ?>" alt="HOMEPRO®"></a>
      <nav class="ds-menu">
        <a href="<?= e(url('/portal?tab=overview')) ?>" class="ds-link <?= $tab === 'overview' ? 'active' : '' ?>"><i class="ph-bold ph-house"></i> 1. Trang tổng quan</a>
        <a href="<?= e(url('/portal?tab=verify-camera')) ?>" class="ds-link <?= $tab === 'verify-camera' ? 'active' : '' ?>"><i class="ph-bold ph-camera"></i> 2. Camera Kiểm tra &amp; Chấm công NV (<?= count($custChecks) ?>)</a>
        <a href="<?= e(url('/portal?tab=orders')) ?>" class="ds-link <?= $tab === 'orders' ? 'active' : '' ?>"><i class="ph-bold ph-shopping-bag"></i> 3. Đơn Dịch vụ Nhà ở (<?= count($orders) ?>)</a>
        <a href="<?= e(url('/portal?tab=insurance')) ?>" class="ds-link <?= $tab === 'insurance' ? 'active' : '' ?>"><i class="ph-bold ph-shield-check"></i> 4. Hợp đồng Bảo hiểm (<?= count($policies) ?>)</a>
        <a href="<?= e(url('/portal?tab=villas')) ?>" class="ds-link <?= $tab === 'villas' ? 'active' : '' ?>"><i class="ph-bold ph-buildings"></i> 5. Hồ sơ Biệt thự &amp; Tài trợ (<?= count($inquiries) ?>)</a>
        <a href="<?= e(url('/portal?tab=inbox')) ?>" class="ds-link <?= $tab === 'inbox' ? 'active' : '' ?>"><i class="ph-bold ph-envelope"></i> 6. Hộp thư từ Quản trị viên (<?= count($emails) ?>)</a>
        <a href="<?= e(url('/portal?tab=manual')) ?>" class="ds-link <?= $tab === 'manual' ? 'active' : '' ?>"><i class="ph-bold ph-file-pdf"></i> 7. Tài liệu Hướng dẫn Khách hàng (PDF)</a>
      </nav>
    </aside>

    <div class="ds-main">
      <header class="ds-topbar">
        <div class="ds-crumb">
          <a href="<?= e(url('/')) ?>">Trang chủ</a> <span>/</span>
          <strong><?= $isVipView ? 'Cổng Khách hàng VIP (Đã xác thực PIN)' : 'Cổng Khách hàng HOMEPRO® (7 Mục)' ?></strong>
        </div>
        <div class="ds-user-bar">
          <span>Xin chào, <strong><?= e($user['full_name']) ?></strong> (<?= e($user['email']) ?>)</span>
          <span class="ds-badge <?= $isVip ? 'ds-badge-warn' : 'ds-badge-info' ?>"><?= $isVip ? 'KHÁCH HÀNG VIP • PIN: ' . e((string)$user['vip_pin']) : 'KHÁCH HÀNG THƯỜNG' ?></span>
          <form action="<?= e(url('/logout')) ?>" method="POST" style="display:inline;">
            <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
            <button type="submit" class="ds-btn-outline">Đăng xuất</button>
          </form>
        </div>
      </header>

      <main class="ds-content">
        <?php if ($ok = flash('success')): ?><div class="ds-alert ds-alert-ok"><?= e($ok) ?></div><?php endif; ?>
        <?php if ($err = flash('error')): ?><div class="ds-alert ds-alert-err"><?= e($err) ?></div><?php endif; ?>

        <?php if ($isVipView || $isVip): ?>
          <div class="ds-panel" style="background:#080B22; color:#FFFFFF; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px;">
            <div>
              <div style="font-size:11px; font-weight:800; letter-spacing:0.08em; color:#FDE047;">ĐẶC QUYỀN KHÁCH HÀNG VIP • MÃ PIN <?= e((string)$user['vip_pin']) ?></div>
              <h2 style="font-size:20px; margin:6px 0;">Giảm tự động 10% tại Cửa hàng 112+ Dịch vụ &amp; Tài trợ Lãi suất Biệt thự 5.15% APR</h2>
              <p style="font-size:13.5px; color:#CBD5E1;">Bạn có quyền mở Camera đối chiếu thợ tới nhà để chấm công minh bạch và tải sổ tay VIP PDF.</p>
            </div>
            <a href="<?= e(url('/villas')) ?>" class="ds-btn-coral">Xem Biệt thự Ưu đãi VIP</a>
          </div>
        <?php endif; ?>

        <?php if ($tab === 'overview'): ?>
          <section class="ds-board-4">
            <div class="ds-board-col">
              <div>
                <div class="ds-board-title">Thông tin Tài khoản</div>
                <div style="font-size:14px; font-weight:700; color:#0F172A; margin-bottom:4px;"><?= e($user['full_name']) ?></div>
                <div class="ds-board-desc">Gmail: <?= e($user['email']) ?><br>SĐT: <?= e((string)($user['phone'] ?? 'Chưa cập nhật')) ?><br>Hạng: <strong><?= $isVip ? 'VIP (PIN ' . e((string)$user['vip_pin']) . ')' : 'Khách hàng Thường' ?></strong></div>
              </div>
              <a href="<?= e(url('/shop')) ?>" class="ds-btn-blue">Đặt Dịch vụ 112+</a>
            </div>
            <div class="ds-board-col">
              <div>
                <div class="ds-board-title">Camera Kiểm tra Thợ</div>
                <div class="ds-board-metric"><?= count($custChecks) ?> Lượt</div>
                <div class="ds-board-desc">Mở Camera xác nhận thợ có tới nhà đúng hẹn hay không và chấm lại công ngày (1.0 / 0.5 / 0.0).</div>
              </div>
              <a href="<?= e(url('/portal?tab=verify-camera')) ?>" class="ds-btn-coral">Mở Camera Xác nhận</a>
            </div>
            <div class="ds-board-col">
              <div>
                <div class="ds-board-title">Bảo hiểm Y tế &amp; Tài sản</div>
                <div class="ds-board-metric"><?= count($policies) ?> Hợp đồng</div>
                <div class="ds-board-desc">Gói BHYT PPO Gia đình, Bảo hiểm Nhà ở HO-5 và Bảo hành Thiết bị đang hiệu lực.</div>
              </div>
              <a href="<?= e(url('/insurance')) ?>" class="ds-btn-blue">Quản lý Bảo hiểm</a>
            </div>
            <div class="ds-board-col">
              <div>
                <div class="ds-board-title">Sổ tay Hướng dẫn PDF</div>
                <div class="ds-board-metric">PDF Guide</div>
                <div class="ds-board-desc">Xem trực tiếp hoặc tải về tài liệu PDF hướng dẫn từng bước cho Khách hàng HOMEPRO®.</div>
              </div>
              <a href="<?= e(url('/portal?tab=manual')) ?>" class="ds-btn-blue">Mở Tài liệu PDF</a>
            </div>
          </section>
        <?php endif; ?>

        <!-- TAB 2: CUSTOMER VERIFICATION CAMERA (CHECK IF TECHNICIAN ARRIVED & RE-MARK ATTENDANCE CREDIT) -->
        <?php if ($tab === 'overview' || $tab === 'verify-camera'): ?>
          <section class="ds-panel">
            <div class="ds-cam-grid">
              <div>
                <h3 style="font-size:18px; margin-bottom:6px;">Camera Khách hàng: Kiểm tra Thợ Tới Nhà &amp; Chấm lại Công</h3>
                <p style="font-size:13.5px; color:#334155; margin-bottom:14px;">
                  Khi kỹ thuật viên @servpro.com đến nhà thực hiện đơn dịch vụ, quý khách bật Camera chụp ảnh thực tế để đối chiếu giờ đến và chấm lại công ngày cho nhân viên đó (1.0 công đúng giờ / 0.5 công trễ / 0.0 công nếu không tới).
                </p>

                <div style="background:#06071C; border-radius:8px; overflow:hidden; aspect-ratio:16/9; position:relative; margin-bottom:12px;">
                  <video id="custCamVideo" autoplay playsinline muted style="width:100%; height:100%; object-fit:cover;"></video>
                  <img id="custCamPreview" alt="Ảnh khách hàng chụp xác nhận thợ" style="display:none; position:absolute; inset:0; width:100%; height:100%; object-fit:cover;">
                  <canvas id="custCamCanvas" style="display:none;"></canvas>
                </div>

                <div style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:12px;">
                  <button type="button" class="ds-btn-blue" onclick="startCustCamera()"><i class="ph-bold ph-video-camera"></i> Bật Camera Kiểm tra</button>
                  <button type="button" class="ds-btn-coral" onclick="captureCustPhoto()"><i class="ph-bold ph-camera"></i> Chụp Ảnh Thợ / Cổng nhà</button>
                  <button type="button" class="ds-btn-outline" onclick="retakeCustPhoto()">Chụp lại</button>
                </div>
                <div id="custCamStatus" style="font-size:12.5px; color:#334155; margin-bottom:10px;">Trạng thái: Sẵn sàng kết nối Camera thiết bị khách hàng.</div>

                <form action="<?= e(url('/portal/verify-attendance')) ?>" method="POST" class="ds-att-form">
                  <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
                  <input type="hidden" name="snapshot_base64" id="custSnapshotInput">
                  <select name="order_id" required class="ds-sel">
                    <?php if (empty($orders)): ?>
                      <option value="0">-- Chưa có đơn hàng --</option>
                    <?php else: foreach ($orders as $ord): ?>
                      <option value="<?= (int)$ord['id'] ?>"><?= e($ord['order_code']) ?> — <?= e((string)($ord['assigned_name'] ?? 'KTV @servpro.com')) ?></option>
                    <?php endforeach; endif; ?>
                  </select>
                  <select name="arrival_status" class="ds-sel">
                    <option value="Confirmed On-Time">Đã có mặt Đúng giờ (1.0 công)</option>
                    <option value="Confirmed Late">Có tới nhưng Đến trễ (0.5 công)</option>
                    <option value="No-Show Rejected">Không tới / Vắng mặt (0.0 công)</option>
                  </select>
                  <input type="text" name="customer_note" class="ds-in" style="grid-column:1 / -1;" placeholder="Ghi chú của chủ nhà (vd: Thợ mặc đồng phục HOMEPRO tới đúng 09:00 AM)">
                  <button type="submit" class="ds-btn-blue" style="grid-column:1 / -1; background:#14532D;">Gửi Kết quả Chấm công Khách hàng Về Hệ thống</button>
                </form>
              </div>

              <div>
                <h4 style="font-size:15.5px; margin-bottom:12px;">Lịch sử Bạn đã Chấm công Nhân viên</h4>
                <?php if (empty($custChecks)): ?>
                  <p style="font-size:13.5px; color:#475569;">Chưa có bản ghi đối chiếu nào. Hãy chọn đơn dịch vụ bên trái và chụp ảnh camera xác nhận.</p>
                <?php else: foreach ($custChecks as $ck): ?>
                  <div style="display:flex; gap:12px; align-items:center; padding:10px; border:1px solid #E2E8F0; border-radius:6px; margin-bottom:10px;">
                    <?php if (!empty($ck['customer_photo_path'])): ?>
                      <img src="<?= e(url($ck['customer_photo_path'])) ?>" alt="Ảnh đối chiếu khách hàng" style="width:92px; height:68px; object-fit:cover; border-radius:5px; flex-shrink:0;">
                    <?php endif; ?>
                    <div style="flex:1; min-width:0;">
                      <div style="font-weight:700; font-size:13.5px;"><?= e($ck['order_code'] ?? ('ORD#' . $ck['order_id'])) ?> • <?= e($ck['arrival_status']) ?></div>
                      <div style="font-size:12px; color:#475569;">Chấm: <strong><?= e((string)$ck['re_marked_credit']) ?> công</strong> • <?= e($ck['created_at']) ?></div>
                      <div style="font-size:12px; color:#334155; margin-top:3px;"><?= e((string)$ck['customer_note']) ?></div>
                    </div>
                  </div>
                <?php endforeach; endif; ?>
              </div>
            </div>
          </section>
        <?php endif; ?>

        <?php if ($tab === 'orders'): ?>
          <section class="ds-panel">
            <h3 style="font-size:17px; margin-bottom:14px;">Danh sách Đơn Dịch vụ Nhà ở của bạn</h3>
            <div class="ds-table-wrap">
              <table class="ds-table">
                <thead><tr><th>Mã đơn</th><th>Hạng mục đã đặt</th><th>Kỹ thuật viên</th><th>Quà Bảo hiểm Kèm</th><th>Tổng USD</th><th>Trạng thái</th></tr></thead>
                <tbody>
                  <?php foreach ($orders as $o):
                    $its = json_decode((string)$o['items_json'], true) ?: [];
                    $titles = array_map(static fn($x) => $x['title'] . ' (x' . $x['qty'] . ')', $its);
                  ?>
                    <tr>
                      <td><strong><?= e($o['order_code']) ?></strong><br><small style="color:#475569;"><?= e($o['scheduled_date']) ?></small></td>
                      <td><?= e(implode(', ', $titles)) ?><br><small style="color:#475569;"><?= e($o['address']) ?></small></td>
                      <td><?= e((string)($o['assigned_name'] ?? 'Chờ Admin điều phối')) ?></td>
                      <td style="color:#14532D; font-weight:600;"><?= e((string)$o['bonus_insurance_granted']) ?></td>
                      <td><strong><?= money_usd((float)$o['total_usd']) ?></strong></td>
                      <td><span class="ds-badge ds-badge-info"><?= e($o['status']) ?></span></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </section>
        <?php endif; ?>

        <?php if ($tab === 'insurance'): ?>
          <section class="ds-panel">
            <h3 style="font-size:17px; margin-bottom:14px;">Hợp đồng Bảo hiểm Y tế &amp; Tài sản Đang Hiệu lực</h3>
            <div class="ds-table-wrap">
              <table class="ds-table">
                <thead><tr><th>Số Hợp đồng</th><th>Tên Gói Bảo hiểm</th><th>Người thụ hưởng / Địa chỉ</th><th>Phí tháng</th><th>Ưu đãi Tặng kèm</th><th>Trạng thái</th></tr></thead>
                <tbody>
                  <?php foreach ($policies as $pol): ?>
                    <tr>
                      <td><strong><?= e($pol['policy_number']) ?></strong></td>
                      <td><?= e($pol['plan_name']) ?></td>
                      <td><?= e($pol['beneficiary_name']) ?><br><small style="color:#475569;"><?= e($pol['property_or_dob']) ?></small></td>
                      <td><strong><?= money_usd((float)$pol['monthly_usd']) ?>/tháng</strong></td>
                      <td style="color:#14532D; font-weight:600;"><?= e((string)$pol['bonus_perk']) ?></td>
                      <td><span class="ds-badge ds-badge-ok"><?= e($pol['status']) ?></span></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </section>
        <?php endif; ?>

        <?php if ($tab === 'villas'): ?>
          <section class="ds-panel">
            <h3 style="font-size:17px; margin-bottom:14px;">Lịch Tham quan &amp; Hồ sơ Biệt thự Hoa Kỳ</h3>
            <div class="ds-table-wrap">
              <table class="ds-table">
                <thead><tr><th>Mã Hồ sơ</th><th>Biệt thự Mỹ</th><th>Loại yêu cầu</th><th>Gói Tài trợ / Lãi suất</th><th>Ngày hẹn</th><th>Trạng thái</th></tr></thead>
                <tbody>
                  <?php if (empty($inquiries)): ?>
                    <tr><td colspan="6" style="color:#475569;">Chưa có lịch hẹn biệt thự nào.</td></tr>
                  <?php else: foreach ($inquiries as $inq): ?>
                    <tr>
                      <td><strong><?= e($inq['inquiry_code']) ?></strong></td>
                      <td><a href="<?= e(url('/villas/' . $inq['villa_slug'])) ?>" style="color:#1D4ED8; font-weight:700;"><?= e($inq['villa_title']) ?></a></td>
                      <td><?= e($inq['inquiry_type']) ?></td>
                      <td><?= e($inq['financing_plan']) ?></td>
                      <td><?= e($inq['preferred_date']) ?></td>
                      <td><span class="ds-badge ds-badge-info"><?= e($inq['status']) ?></span></td>
                    </tr>
                  <?php endforeach; endif; ?>
                </tbody>
              </table>
            </div>
          </section>
        <?php endif; ?>

        <?php if ($tab === 'inbox'): ?>
          <section class="ds-panel">
            <h3 style="font-size:17px; margin-bottom:14px;">Hộp thư Thông báo gửi từ Quản trị viên tới <?= e($user['email']) ?></h3>
            <?php if (empty($emails)): ?>
              <p style="color:#475569; font-size:14px;">Chưa có bức thư nào được Admin gửi tới hộp thư Gmail của bạn.</p>
            <?php else: foreach ($emails as $em): ?>
              <div style="border:1px solid #CBD5E1; border-radius:6px; padding:14px; margin-bottom:10px;">
                <div style="display:flex; justify-content:space-between; margin-bottom:6px;">
                  <strong><?= e($em['subject']) ?></strong>
                  <small style="color:#475569;"><?= e($em['sent_at']) ?> (<?= e($em['delivery_mode']) ?>)</small>
                </div>
                <p style="font-size:13.5px; color:#1E293B; white-space:pre-line;"><?= e($em['body_html']) ?></p>
              </div>
            <?php endforeach; endif; ?>
          </section>
        <?php endif; ?>

        <!-- TAB 7: CUSTOMER PDF MANUAL -->
        <?php if ($tab === 'manual'): ?>
          <section class="ds-panel">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:16px;">
              <div>
                <h3 style="font-size:18px; margin-bottom:4px;">Tài liệu Hướng dẫn Sử dụng dành cho Khách hàng (PDF)</h3>
                <p style="font-size:13.5px; color:#475569;">Hướng dẫn đặt 112+ dịch vụ, kích hoạt bảo hiểm, xem 5 phòng biệt thự, dùng PIN VIP và mở Camera kiểm tra chấm công thợ.</p>
              </div>
              <a href="<?= e(url('assets/docs/HOMEPRO_Customer_Guide.pdf')) ?>" download class="ds-btn-coral"><i class="ph-bold ph-download-simple"></i> Tải về PDF Khách hàng</a>
            </div>
            <iframe src="<?= e(url('assets/docs/HOMEPRO_Customer_Guide.pdf')) ?>" title="Tài liệu Hướng dẫn Khách hàng HOMEPRO" style="width:100%; height:680px; border:1px solid #CBD5E1; border-radius:6px;"></iframe>
          </section>
        <?php endif; ?>
      </main>
    </div>
  </div>

  <script>
    let custCamStream = null;
    async function startCustCamera() {
      const st = document.getElementById('custCamStatus');
      try {
        custCamStream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment', width: 960, height: 540 } });
        document.getElementById('custCamVideo').srcObject = custCamStream;
        document.getElementById('custCamPreview').style.display = 'none';
        st.textContent = 'Camera đã bật! Hướng camera về phía kỹ thuật viên hoặc cổng nhà và nhấn Chụp.';
        st.style.color = '#14532D';
      } catch (err) {
        st.textContent = 'Không tìm thấy camera hoặc chưa cấp quyền trình duyệt (' + err.message + ').';
        st.style.color = '#991B1B';
      }
    }
    function captureCustPhoto() {
      const vid = document.getElementById('custCamVideo');
      const cvs = document.getElementById('custCamCanvas');
      const prv = document.getElementById('custCamPreview');
      if (!vid || !vid.videoWidth) {
        document.getElementById('custCamStatus').textContent = 'Vui lòng nhấn "Bật Camera Kiểm tra" trước khi chụp ảnh!';
        return;
      }
      cvs.width = vid.videoWidth;
      cvs.height = vid.videoHeight;
      cvs.getContext('2d').drawImage(vid, 0, 0, cvs.width, cvs.height);
      const dataUrl = cvs.toDataURL('image/jpeg', 0.88);
      document.getElementById('custSnapshotInput').value = dataUrl;
      prv.src = dataUrl;
      prv.style.display = 'block';
      document.getElementById('custCamStatus').textContent = 'Đã chụp ảnh xác thực! Chọn trạng thái đúng giờ/trễ và nhấn Gửi.';
    }
    function retakeCustPhoto() {
      document.getElementById('custCamPreview').style.display = 'none';
      document.getElementById('custSnapshotInput').value = '';
    }
  </script>
</body>
</html>
