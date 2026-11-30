<section class="hp-section" style="padding:48px 0 76px;">
  <div class="hp-container">
    <div class="hp-section-head">
      <div class="hp-eyebrow">GÓI TÀI TRỢ &amp; HỖ TRỢ TÀI CHÍNH HOMEPRO®</div>
      <h1>Tài trợ Nâng cấp Nhà ở 0% APR &amp; Quỹ Hỗ trợ Biệt thự Mỹ</h1>
      <p>Khách hàng sử dụng dịch vụ nhà ở hoặc mua biệt thự qua hệ thống đều nhận trực tiếp các khoản tài trợ phí chuyển nhượng, ưu đãi lãi suất cố định và bảo hiểm y tế gia đình miễn phí.</p>
    </div>

    <div class="hp-grid-3" style="margin-bottom:44px;">
      <?php foreach ($financing as $fn): ?>
        <article class="hp-item-card" style="padding:26px; justify-content:space-between;">
          <div>
            <div class="hp-eyebrow" style="color:#EF4A4B;"><?= e($fn['badge']) ?></div>
            <h2 style="font-size:20px; margin:8px 0 10px; line-height:1.3;"><?= e($fn['name']) ?></h2>
            <div style="font-size:22px; font-weight:800; color:#0F172A; margin-bottom:6px;"><?= e($fn['amount']) ?></div>
            <div style="font-size:13.5px; font-weight:700; color:#15803D; margin-bottom:12px;"><?= e($fn['apr']) ?></div>
            <p style="font-size:14px; color:#475569; line-height:1.55; margin:0 0 18px;"><?= e($fn['benefit']) ?></p>
          </div>
          <a href="<?= e(url('/villas')) ?>" class="hp-btn-primary">Chọn Biệt thự Áp dụng Tài trợ</a>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
