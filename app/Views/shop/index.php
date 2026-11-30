<section class="hp-section" style="padding:44px 0 72px;">
  <div class="hp-container">
    <div style="display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:20px; margin-bottom:28px;">
      <div>
        <div class="hp-eyebrow">DANH MỤC 112+ DỊCH VỤ NHÀ Ở HOA KỲ</div>
        <h1 style="font-size:clamp(1.85rem, 3vw, 2.6rem); margin-top:8px;">Cửa hàng Dịch vụ Kỹ thuật &amp; Tặng Bảo hiểm</h1>
        <p style="color:#475569; margin:8px 0 0; max-width:660px;">Chọn dịch vụ từ 12 chuyên ngành tại Mỹ. Đơn hàng từ $1,500 được tặng 6 tháng Bảo hiểm Thiết bị; đơn từ $5,000 nhận trọn gói 1 Năm BHYT PPO + Bảo hiểm Nhà ở Platinum.</p>
      </div>
      <button type="button" class="hp-btn-primary" @click="cartOpen = true">
        <i class="ph-bold ph-shopping-bag"></i> Giỏ hàng (<span v-text="cartCount"></span>) • <span v-text="formatUsd(cartSubtotal)"></span>
      </button>
    </div>

    <!-- Live Search & Category Filter Bar -->
    <div style="background:#FAF8F5; border:1px solid var(--hp-border); border-radius:10px; padding:16px; margin-bottom:28px;">
      <div class="hp-shop-filter-grid">
        <input type="text" v-model="shopSearch" class="hp-input" placeholder="Tìm nhanh trong 112 dịch vụ (vd: Trane, Tesla, Solar, Marble, Water)...">
        <select v-model="shopCat" class="hp-select">
          <option value="All">Tất cả 12 Chuyên ngành (<?= count($services) ?> dịch vụ)</option>
          <?php foreach ($trades as $tr): ?>
            <option value="<?= e($tr['key']) ?>"><?= e($tr['key']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="hp-tabs-pills" style="margin-bottom:0;">
        <button type="button" class="hp-pill-tab" :class="{ active: shopCat === 'All' }" @click="shopCat = 'All'">Tất cả (<?= count($services) ?>)</button>
        <?php foreach ($trades as $tr): ?>
          <button type="button" class="hp-pill-tab" :class="{ active: shopCat === <?= e(json_encode($tr['key'], JSON_UNESCAPED_UNICODE)) ?> }" @click="shopCat = <?= e(json_encode($tr['key'], JSON_UNESCAPED_UNICODE)) ?>"><?= e($tr['key']) ?></button>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- 112 Unique-Photo Service Grid -->
    <div class="hp-grid-4">
      <?php foreach ($services as $srv):
        $imgUrl = hp_img($srv['image']);
        $srvJs = json_encode(['sku' => $srv['sku'], 'title' => $srv['title'], 'price_usd' => $srv['price_usd'], 'imgUrl' => $imgUrl], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
      ?>
        <article class="hp-item-card"
                 v-show="(shopCat === 'All' || shopCat === <?= e(json_encode($srv['category'], JSON_UNESCAPED_UNICODE)) ?>) && (!shopSearch || <?= e(json_encode(strtolower($srv['title'] . ' ' . $srv['category'] . ' ' . $srv['sku']), JSON_UNESCAPED_UNICODE)) ?>.includes(shopSearch.toLowerCase()))">
          <img src="<?= e($imgUrl) ?>" alt="<?= e($srv['title']) ?>" loading="lazy" class="hp-item-photo">
          <div class="hp-item-body">
            <div>
              <div style="font-size:11px; font-weight:700; color:#64748B; text-transform:uppercase; letter-spacing:0.06em;">
                <?= e($srv['sku']) ?> • <?= e($srv['category']) ?>
              </div>
              <h3 style="font-size:15px; margin:6px 0; line-height:1.35;"><?= e($srv['title']) ?></h3>
              <p style="font-size:12px; color:#334155; line-height:1.45; margin:0 0 6px;"><?= e($srv['summary']) ?></p>
              <p style="font-size:12px; color:#64748B; margin:0 0 8px;">Thời gian: <?= e($srv['duration_label']) ?> • <?= e($srv['warranty_label']) ?></p>
              <div style="font-size:12px; color:#15803D; font-weight:600; margin-bottom:12px;"><?= e($srv['bonus_insurance']) ?></div>
            </div>
            <div>
              <div style="display:flex; justify-content:space-between; align-items:center; gap:8px;">
                <span class="hp-price"><?= money_usd((float)$srv['price_usd']) ?></span>
                <button type="button" class="hp-btn-primary" style="padding:8px 13px; font-size:13px;" @click="addToCart(<?= e($srvJs) ?>)">
                  <i class="ph-bold ph-plus"></i> Thêm
                </button>
              </div>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
