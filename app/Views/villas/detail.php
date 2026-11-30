<section class="hp-section" style="padding:40px 0 76px;">
  <div class="hp-container">
    <a href="<?= e(url('/villas')) ?>" class="hp-link-arrow" style="margin-bottom:18px; color:#0F172A;"><i class="ph-bold ph-arrow-left"></i> Quay lại Danh sách 12 Biệt thự</a>

    <div class="hp-villa-detail-grid">
      <div>
        <img src="<?= e(hp_img($villa['ext_image'])) ?>" alt="<?= e($villa['title']) ?>" style="width:100%; height:440px; object-fit:cover; border-radius:14px;">

        <!-- Interactive 5-Room Interior Photo Explorer -->
        <div style="margin-top:28px; background:#FAF8F5; border-radius:14px; padding:24px; border:1px solid var(--hp-border);">
          <div class="hp-eyebrow" style="color:#EF4A4B;">THAM QUAN CHI TIẾT NỘI THẤT BÊN TRONG (5 KHÔNG GIAN RIÊNG BIỆT)</div>
          <h2 style="font-size:22px; margin:8px 0 16px;">Khám phá Từng Phòng trong Biệt thự</h2>

          <div class="hp-tabs-pills">
            <?php foreach ($villa['rooms'] as $rIdx => $rm): ?>
              <button type="button" class="hp-pill-tab" :class="{ active: villaRoomIdx === <?= $rIdx ?> }" @click="villaRoomIdx = <?= $rIdx ?>">
                Phòng <?= $rIdx + 1 ?>
              </button>
            <?php endforeach; ?>
          </div>

          <?php foreach ($villa['rooms'] as $rIdx => $rm): ?>
            <div v-show="villaRoomIdx === <?= $rIdx ?>" style="background:#FFFFFF; border-radius:10px; overflow:hidden; border:1px solid var(--hp-border);">
              <img src="<?= e(hp_img($rm['image'])) ?>" alt="<?= e($rm['name']) ?>" style="width:100%; height:360px; object-fit:cover;">
              <div style="padding:18px;">
                <h3 style="font-size:18px; margin-bottom:6px;"><?= e($rm['name']) ?></h3>
                <p style="font-size:14px; color:#475569; margin:0;"><?= e($rm['spec']) ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Right Column: Perks, Sponsorship Mortgage Calculator & Booking Form -->
      <aside style="background:#FFFFFF; border:1px solid var(--hp-border); border-radius:14px; padding:26px; position:sticky; top:92px;">
        <div class="hp-eyebrow" style="color:#EF4A4B;"><?= e($villa['city_state']) ?></div>
        <h1 style="font-size:26px; margin:8px 0 10px; line-height:1.2;"><?= e($villa['title']) ?></h1>
        <div style="font-size:30px; font-weight:800; color:#0F172A; margin-bottom:8px;"><?= money_usd((float)$villa['price_usd']) ?></div>
        <div style="font-size:13.5px; color:#475569; margin-bottom:18px;"><?= $villa['beds'] ?> Phòng ngủ • <?= $villa['baths'] ?> Phòng tắm • <?= number_format($villa['sqft']) ?> sq.ft.</div>

        <div style="background:#F0FDF4; border:1px solid #BBF7D0; border-radius:10px; padding:14px; margin-bottom:20px;">
          <div class="hp-eyebrow" style="color:#15803D; margin-bottom:8px;">TẶNG KÈM BẢO HIỂM &amp; TÀI TRỢ CHÍNH THỨC</div>
          <ul style="margin:0; padding-left:18px; font-size:13px; color:#166534; line-height:1.55;">
            <?php foreach ($villa['included_perks'] as $pk): ?>
              <li><?= e($pk) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>

        <div style="background:#FAF8F5; border-radius:10px; padding:14px; margin-bottom:20px;">
          <div class="hp-eyebrow" style="margin-bottom:8px;">MÔ PHỎNG KHOẢN VAY &amp; GÓI TÀI TRỢ</div>
          <label style="font-size:12.5px; font-weight:600; display:block; margin-bottom:6px;">
            Trả trước: <strong v-text="mortgageDownPct + '%'"></strong> • Lãi suất ưu đãi: <?= $villa['apr_rate'] ?>% APR
          </label>
          <select v-model.number="mortgageDownPct" class="hp-select" style="margin-bottom:10px;">
            <option :value="10">Trả trước 10% (Hỗ trợ Jumbo)</option>
            <option :value="20">Trả trước 20% (Chuẩn Hoa Kỳ)</option>
            <option :value="35">Trả trước 35% (Giảm thêm 0.35% APR)</option>
          </select>
          <div style="font-size:13px; color:#334155;">
            Ước tính trả hàng tháng (30 năm, đã trừ tài trợ <?= money_usd((float)$villa['sponsorship_grant_usd']) ?>):
            <strong style="display:block; font-size:20px; color:#0F172A; margin-top:4px;" v-text="formatUsd(calcMonthlyPayment(<?= (float)$villa['price_usd'] ?>, <?= (float)$villa['sponsorship_grant_usd'] ?>, <?= (float)$villa['apr_rate'] ?>)) + ' / tháng'"></strong>
          </div>
        </div>

        <form action="<?= e(url('/villas/book')) ?>" method="POST" style="display:flex; flex-direction:column; gap:10px;">
          <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="villa_slug" value="<?= e($villa['slug']) ?>">
          <select name="inquiry_type" class="hp-select">
            <option value="Private Tour">Đặt lịch Tham quan Riêng Biệt thự</option>
            <option value="Purchase Offer">Gửi Đề nghị Mua Biệt thự Chính thức</option>
            <option value="VIP Financing Application">Đăng ký Gói Tài trợ Vay Jumbo VIP</option>
          </select>
          <input type="date" name="preferred_date" value="<?= e(date('Y-m-d', strtotime('+5 days'))) ?>" class="hp-input">
          <textarea name="notes" rows="2" class="hp-textarea" placeholder="Ghi chú yêu cầu nội thất / bảo hiểm đi kèm..."></textarea>
          <button type="submit" class="hp-btn-primary">Gửi Hồ sơ Đặt lịch / Mua Biệt thự</button>
        </form>
      </aside>
    </div>
  </div>
</section>
