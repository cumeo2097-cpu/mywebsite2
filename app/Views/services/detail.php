<section class="hp-discord-band" style="padding:56px 0 64px;">
  <div class="hp-container">
    <div style="margin-bottom:18px;">
      <a href="<?= e(url('/services')) ?>" style="color:#CBD5E1; font-size:13.5px; font-weight:600; display:inline-flex; align-items:center; gap:6px;">
        <i class="ph-bold ph-arrow-left"></i> Tất cả 12 Chuyên ngành Kỹ thuật Mỹ
      </a>
    </div>

    <div class="hp-hero-open-grid" style="align-items:center;">
      <div>
        <div class="hp-eyebrow" style="color:#FDE047;"><?= e($trade['brands']) ?></div>
        <h1 style="font-size:clamp(2rem, 3.8vw, 3.2rem); color:#FFFFFF; margin:10px 0 14px; line-height:1.08;"><?= e($trade['key']) ?></h1>
        <p style="font-size:17px; color:#E2E8F0; line-height:1.65; margin:0 0 22px;"><?= e($trade['tagline']) ?></p>
        <div style="font-size:13.5px; color:#A5B4FC; font-weight:700; margin-bottom:22px;"><?= e($trade['warranty_sla']) ?></div>
        <div style="display:flex; gap:12px; flex-wrap:wrap;">
          <a href="#trade-catalog" class="hp-btn-primary">Chọn Gói Dịch vụ (<?= count($matchingServices) ?> hạng mục)</a>
          <a href="<?= e(url('/login')) ?>" class="hp-btn-outline" style="color:#FFFFFF; border-color:rgba(255,255,255,0.38);">Đăng nhập theo dõi thợ qua Camera</a>
        </div>
      </div>

      <div>
        <img src="<?= e(hp_img($trade['hero_image'])) ?>" alt="<?= e($trade['key']) ?>" class="hp-hero-float-img" style="height:380px;">
      </div>
    </div>
  </div>
</section>

<!-- SERVICETITAN-STYLE FIELD EXECUTION & 5-POINT CHECKLIST -->
<section class="hp-section" style="padding:64px 0; background:#FFFFFF;">
  <div class="hp-container">
    <div class="hp-grid-2" style="gap:40px; align-items:start;">
      <div>
        <div class="hp-eyebrow">HẠNG MỤC THỰC THI TẠI NHÀ GIA CHỦ</div>
        <h2 style="font-size:28px; margin:8px 0 18px;">Kỹ thuật viên <?= e($trade['key']) ?> làm gì từng bước?</h2>
        <div style="border-top:1px solid var(--hp-border);">
          <?php foreach ($trade['what_we_do'] as $i => $step): ?>
            <div style="display:grid; grid-template-columns:46px 1fr; gap:12px; padding:16px 0; border-bottom:1px solid var(--hp-border);">
              <div style="font-size:18px; font-weight:800; color:#EF4A4B; font-variant-numeric:tabular-nums;">0<?= $i + 1 ?></div>
              <div style="font-size:15px; line-height:1.6; color:#1E293B;"><?= e($step) ?></div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div style="background:#F8FAFC; border:1px solid var(--hp-border); border-radius:8px; padding:26px;">
        <div class="hp-eyebrow" style="color:#15803D;">CHECKLIST KIỂM ĐỊNH 5 ĐIỂM TRƯỚC KHI NGHIỆM THU</div>
        <h3 style="font-size:21px; margin:8px 0 16px;">Tiêu chuẩn Bàn giao Bắt buộc</h3>
        <ul style="margin:0; padding-left:20px; color:#1E293B; font-size:14.5px; line-height:1.7;">
          <?php foreach ($trade['field_checklist'] as $chk): ?>
            <li style="margin-bottom:8px;"><?= e($chk) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- LIVE SERVICES IN THIS TRADE -->
<section id="trade-catalog" class="hp-section" style="padding:56px 0 80px; background:#FAF8F5;">
  <div class="hp-container">
    <div style="display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:16px; margin-bottom:28px;">
      <div>
        <div class="hp-eyebrow">BẢNG GIÁ NIÊM YẾT CHUẨN USD</div>
        <h2 style="font-size:28px; margin-top:6px;">Các Gói <?= e($trade['key']) ?> Đặt Trực tuyến (<?= count($matchingServices) ?>)</h2>
      </div>
      <a href="<?= e(url('/shop')) ?>" class="hp-btn-outline">Xem toàn bộ 112 Dịch vụ</a>
    </div>

    <div class="hp-grid-3">
      <?php foreach ($matchingServices as $srv):
        $imgUrl = hp_img($srv['image']);
        $srvJs = json_encode(['sku' => $srv['sku'], 'title' => $srv['title'], 'price_usd' => $srv['price_usd'], 'imgUrl' => $imgUrl], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
      ?>
        <article class="hp-item-card">
          <img src="<?= e($imgUrl) ?>" alt="<?= e($srv['title']) ?>" loading="lazy" class="hp-item-photo">
          <div class="hp-item-body">
            <div>
              <div style="font-size:11px; font-weight:700; color:#64748B; text-transform:uppercase;"><?= e($srv['sku']) ?> • <?= e($srv['duration_label']) ?> • <?= e($srv['warranty_label']) ?></div>
              <h3 style="font-size:16.5px; margin:6px 0 8px; line-height:1.35;"><?= e($srv['title']) ?></h3>
              <p style="font-size:13px; color:#475569; line-height:1.5; margin:0 0 10px;"><?= e($srv['summary']) ?></p>
              <div style="font-size:12px; color:#15803D; font-weight:700; margin-bottom:14px;"><?= e($srv['bonus_insurance']) ?></div>
            </div>
            <div style="display:flex; justify-content:space-between; align-items:center; gap:8px;">
              <span class="hp-price"><?= money_usd((float)$srv['price_usd']) ?></span>
              <button type="button" class="hp-btn-primary" style="padding:8px 14px; font-size:13px;" @click="addToCart(<?= e($srvJs) ?>)">
                <i class="ph-bold ph-plus"></i> Thêm vào giỏ
              </button>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
