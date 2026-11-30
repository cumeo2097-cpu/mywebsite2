<section class="hp-discord-band" style="padding:72px 0 84px;">
  <div class="hp-container">
    <div style="max-width:780px; margin-bottom:44px;">
      <div class="hp-eyebrow" style="color:#A5B4FC;">12 CHUYÊN NGÀNH KỸ THUẬT HOA KỲ</div>
      <h1 style="font-size:clamp(2rem, 3.6vw, 3.1rem); color:#FFFFFF; margin:10px 0 14px; line-height:1.1;">
        Chúng tôi làm chính xác những gì cho Ngôi nhà của bạn?
      </h1>
      <p style="font-size:17px; color:#E2E8F0; line-height:1.65; margin:0;">
        Mỗi chuyên ngành dưới đây liệt kê rõ ràng đầu việc thực địa, quy chuẩn kiểm định kỹ thuật Hoa Kỳ, thiết bị lắp đặt và chế độ bảo hành minh bạch trước khi thợ đặt chân tới công trình.
      </p>
    </div>

    <div class="hp-grid-2">
      <?php foreach ($trades as $idx => $tr):
        $num = str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT);
      ?>
        <article class="hp-trade-open-item" style="background:rgba(15,23,42,0.52); border:1px solid rgba(255,255,255,0.16); border-radius:10px; overflow:hidden; display:flex; flex-direction:column;">
          <div style="display:grid; grid-template-columns:220px 1fr;" class="hp-ins-card-grid">
            <img src="<?= e(hp_img($tr['hero_image'])) ?>" alt="<?= e($tr['key']) ?>" style="width:100%; height:100%; min-height:240px; object-fit:cover;">
            <div style="padding:22px; display:flex; flex-direction:column; justify-content:space-between;">
              <div>
                <div style="font-size:11.5px; font-weight:700; letter-spacing:0.08em; color:#FCA5A5;"><?= $num ?> • <?= e($tr['warranty_sla']) ?></div>
                <h2 style="font-size:21px; color:#FFFFFF; margin:6px 0 10px;"><?= e($tr['key']) ?></h2>
                <p style="font-size:13.5px; color:#CBD5E1; line-height:1.55; margin:0 0 12px;"><?= e($tr['tagline']) ?></p>
                <ul style="margin:0 0 16px; padding-left:18px; color:#E2E8F0; font-size:13px; line-height:1.55;">
                  <?php foreach (array_slice($tr['what_we_do'], 0, 2) as $w): ?>
                    <li style="margin-bottom:5px;"><?= e($w) ?></li>
                  <?php endforeach; ?>
                </ul>
              </div>
              <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <a href="<?= e(url('/services/' . $tr['slug'])) ?>" class="hp-btn-primary">Xem Quy trình 5 Bước &amp; Bảng giá</a>
                <a href="<?= e(url('/shop?cat=' . rawurlencode($tr['key']))) ?>" class="hp-btn-outline" style="color:#FFFFFF; border-color:rgba(255,255,255,0.34);">Đặt ngay</a>
              </div>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
