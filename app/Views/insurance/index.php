<section class="hp-section" style="padding:48px 0 76px;">
  <div class="hp-container">
    <div style="display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:20px; margin-bottom:28px;">
      <div>
        <div class="hp-eyebrow">BẢO HIỂM Y TẾ GIA ĐÌNH &amp; TÀI SẢN HOA KỲ</div>
        <h1 style="font-size:clamp(1.85rem, 3vw, 2.6rem); margin-top:8px;">Các Gói Bảo hiểm Y tế PPO, Tài sản HO-5 &amp; Quà Tặng Kèm</h1>
        <p style="color:#475569; margin:8px 0 0; max-width:680px;">Đăng ký trực tuyến hợp đồng bảo hiểm sức khỏe, nhà ở, chống ngập lụt hoặc bảo hành thiết bị toàn diện với quyền lợi dịch vụ nhà ở tặng kèm.</p>
      </div>
      <div class="hp-tabs-pills" style="margin:0;">
        <button type="button" class="hp-pill-tab" :class="{ active: insFilter === 'all' }" @click="insFilter = 'all'">Tất cả (8)</button>
        <button type="button" class="hp-pill-tab" :class="{ active: insFilter === 'health' }" @click="insFilter = 'health'">Bảo hiểm Y tế</button>
        <button type="button" class="hp-pill-tab" :class="{ active: insFilter === 'property' }" @click="insFilter = 'property'">Nhà ở &amp; Biệt thự</button>
        <button type="button" class="hp-pill-tab" :class="{ active: insFilter === 'warranty' }" @click="insFilter = 'warranty'">Bảo hành Thiết bị</button>
      </div>
    </div>

    <div class="hp-grid-2">
      <?php foreach ($plans as $pl): ?>
        <article id="<?= e($pl['code']) ?>" class="hp-item-card" v-show="insFilter === 'all' || insFilter === <?= e(json_encode($pl['pillar'], JSON_UNESCAPED_UNICODE)) ?>">
          <div class="hp-ins-card-grid">
            <img src="<?= e(hp_img($pl['image'])) ?>" alt="<?= e($pl['name']) ?>" style="width:100%; height:100%; min-height:260px; object-fit:cover;">
            <div style="padding:22px; display:flex; flex-direction:column; justify-content:space-between;">
              <div>
                <div class="hp-eyebrow" style="color:#EF4A4B;"><?= e($pl['code']) ?> • <?= strtoupper(e($pl['pillar'])) ?></div>
                <h2 style="font-size:19px; margin:6px 0 8px;"><?= e($pl['name']) ?></h2>
                <div style="font-size:24px; font-weight:800; color:#0F172A; margin-bottom:8px;">
                  <?= money_usd((float)$pl['monthly_usd']) ?><span style="font-size:13px; font-weight:500; color:#64748B;"> / tháng</span>
                </div>
                <div style="font-size:12.5px; color:#334155; font-weight:600; margin-bottom:10px;">
                  Hạn mức: <?= e($pl['coverage_cap']) ?> • Mức khấu trừ: <?= e($pl['deductible']) ?>
                </div>
                <div style="font-size:12.5px; color:#15803D; font-weight:600; background:#F0FDF4; padding:8px 10px; border-radius:6px; margin-bottom:12px;">
                  Quà tặng kèm: <?= e($pl['free_bonus']) ?>
                </div>
                <ul style="margin:0 0 14px; padding-left:18px; font-size:13px; color:#475569; line-height:1.5;">
                  <?php foreach ($pl['features'] as $ft): ?>
                    <li><?= e($ft) ?></li>
                  <?php endforeach; ?>
                </ul>
              </div>

              <form action="<?= e(url('/insurance/enroll')) ?>" method="POST" style="display:grid; grid-template-columns:1fr 1fr; gap:8px;">
                <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="plan_code" value="<?= e($pl['code']) ?>">
                <input type="text" name="beneficiary_name" required placeholder="Họ tên người thụ hưởng" class="hp-input">
                <input type="text" name="property_or_dob" required placeholder="Địa chỉ / Năm sinh" class="hp-input">
                <button type="submit" class="hp-btn-primary" style="grid-column:1 / -1;">Kích hoạt Hợp đồng Bảo hiểm</button>
              </form>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
