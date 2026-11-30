<section class="hp-section" style="padding:48px 0 76px;">
  <div class="hp-container">
    <div class="hp-section-head">
      <div class="hp-eyebrow">DANH MỤC 12 BIỆT THỰ CAO CẤP HOA KỲ</div>
      <h1>Mua &amp; Tham quan Nội thất 12 Biệt thự Mỹ Kèm Gói Tài trợ</h1>
      <p>Mỗi căn biệt thự đi kèm 5 góc ảnh nội thất thực tế từng phòng, gói Bảo hiểm Y tế + Tài sản HO-5 miễn phí và khoản tài trợ Closing Cost lên đến $160,000.</p>
    </div>

    <div class="hp-grid-3">
      <?php foreach ($villas as $v): ?>
        <article class="hp-item-card">
          <img src="<?= e(hp_img($v['ext_image'])) ?>" alt="<?= e($v['title']) ?>" style="width:100%; height:235px; object-fit:cover;">
          <div class="hp-item-body">
            <div>
              <div class="hp-eyebrow" style="color:#EF4A4B;"><?= e($v['city_state']) ?></div>
              <h2 style="font-size:18px; margin:6px 0 8px; line-height:1.3;"><?= e($v['title']) ?></h2>
              <p style="font-size:13.5px; color:#475569; line-height:1.5; margin:0 0 12px;"><?= e($v['summary']) ?></p>
              <div style="font-size:12.5px; font-weight:600; color:#0F172A; margin-bottom:10px;">
                <?= $v['beds'] ?> Phòng ngủ • <?= $v['baths'] ?> Phòng tắm • <?= number_format($v['sqft']) ?> sq.ft.
              </div>
              <div style="font-size:12.5px; color:#15803D; font-weight:600; margin-bottom:14px;">
                Tài trợ <?= money_usd((float)$v['sponsorship_grant_usd']) ?> + Tặng 2 Năm HO-5 &amp; 1 Năm BHYT PPO
              </div>
            </div>
            <div>
              <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
                <span class="hp-price" style="font-size:21px;"><?= money_usd((float)$v['price_usd']) ?></span>
                <span style="font-size:12px; color:#64748B;">Lãi suất <?= $v['apr_rate'] ?>% APR</span>
              </div>
              <a href="<?= e(url('/villas/' . $v['slug'])) ?>" class="hp-btn-primary" style="width:100%;">Xem Chi tiết &amp; 5 Phòng Bên trong</a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
