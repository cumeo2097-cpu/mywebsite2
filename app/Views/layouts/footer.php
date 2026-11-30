  </main>
  <!-- Interactive Global Slide-Over Cart Drawer (For 112+ Services Shop) -->
  <div class="hp-cart-backdrop" v-show="cartOpen" v-cloak @click="cartOpen = false"></div>
  <aside class="hp-cart-drawer" :class="{ open: cartOpen }" v-cloak aria-label="Giỏ dịch vụ HOMEPRO">
    <div class="hp-cart-head">
      <h3>Giỏ Dịch vụ Nhà ở (<span v-text="cartCount"></span>)</h3>
      <button type="button" class="hp-icon-btn" @click="cartOpen = false" aria-label="Đóng giỏ hàng"><i class="ph-bold ph-x"></i></button>
    </div>

    <div class="hp-cart-bonus" :class="{ unlocked: cartSubtotal >= 1500 }">
      <div class="hp-kicker" style="color:#0F172A; font-weight:800; font-size:11.5px;">QUYỀN LỢI BẢO HIỂM TẶNG KÈM</div>
      <p v-if="cartSubtotal >= 5000" style="margin:4px 0 0; font-size:13px; color:#14532D; font-weight:700;">Đã mở khóa: TẶNG 1 Năm Bảo hiểm Hệ thống Platinum + BHYT Gia đình PPO ($1,200).</p>
      <p v-else-if="cartSubtotal >= 1500" style="margin:4px 0 0; font-size:13px; color:#0C4A6E; font-weight:700;">Đã mở khóa: TẶNG 6 Tháng Bảo hiểm Thiết bị + Giảm 12% HO-5.</p>
      <p v-else style="margin:4px 0 0; font-size:13px; color:#334155;">Đặt từ $1,500 để nhận miễn phí 6 tháng Bảo hiểm Thiết bị ($5,000 nhận trọn gói BHYT PPO).</p>
    </div>

    <div class="hp-cart-body">
      <div v-if="cart.length === 0" class="hp-cart-empty">
        <p>Chưa có dịch vụ nào trong giỏ hàng.</p>
        <a href="<?= e(url('/shop')) ?>" class="hp-btn-primary" @click="cartOpen = false">Khám phá 112+ Dịch vụ</a>
      </div>
      <div v-else class="hp-cart-list">
        <div v-for="item in cart" :key="item.sku" class="hp-cart-row">
          <img :src="item.imgUrl" :alt="item.title" class="hp-cart-thumb">
          <div style="flex:1; min-width:0;">
            <div style="font-size:13px; font-weight:700; color:#0F172A; line-height:1.3;" v-text="item.title"></div>
            <div style="font-size:12px; color:#475569; margin-top:2px;"><span v-text="formatUsd(item.price_usd)"></span> &times; <span v-text="item.qty"></span></div>
          </div>
          <div class="hp-qty-ctrl">
            <button type="button" @click="decCart(item.sku)">-</button>
            <button type="button" @click="incCart(item.sku)">+</button>
          </div>
        </div>
      </div>
    </div>

    <form v-if="cart.length > 0" action="<?= e(url('/shop/checkout')) ?>" method="POST" class="hp-cart-foot">
      <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
      <input type="hidden" name="cart_json" :value="JSON.stringify(cart)">
      <div class="hp-cart-total">
        <span>Tạm tính ước tính</span>
        <strong v-text="formatUsd(cartSubtotal)"></strong>
      </div>
      <input type="text" name="address" required placeholder="Địa chỉ công trình tại Mỹ (vd: 1040 Highland Blvd, LA)" class="hp-input" style="margin-bottom:8px;">
      <input type="date" name="scheduled_date" value="<?= e(date('Y-m-d', strtotime('+2 days'))) ?>" class="hp-input" style="margin-bottom:10px;">
      <button type="submit" class="hp-btn-primary" style="width:100%;">Xác nhận Đặt Dịch vụ &amp; Nhận Bảo hiểm</button>
    </form>
  </aside>

  <!-- Enterprise Dark Architectural Footer -->
  <footer class="hp-footer">
    <div class="hp-container hp-footer-grid">
      <div>
        <img src="<?= e(hp_img('brand/logo_homepro_dark.png')) ?>" alt="HOMEPRO®" class="hp-logo-img" style="margin-bottom:14px;">
        <p style="color:#CBD5E1; font-size:14px; line-height:1.65; max-width:340px;">
          Nền tảng Dịch vụ Nhà ở, Bảo hiểm Y tế &amp; Tài sản và Biệt thự Hoa Kỳ. Hỗ trợ kiểm tra thợ qua Camera hai chiều và đối chiếu công ngày minh bạch.
        </p>
      </div>
      <div>
        <h4>Chuyên ngành &amp; Cửa hàng</h4>
        <a href="<?= e(url('/services')) ?>">12 Ngành &amp; Quy trình Thực thi</a>
        <a href="<?= e(url('/shop')) ?>">Cửa hàng 112+ Dịch vụ Mỹ</a>
        <a href="<?= e(url('/insurance')) ?>">Bảo hiểm Y tế PPO &amp; Tài sản HO-5</a>
        <a href="<?= e(url('/financing')) ?>">Gói Tài trợ &amp; Lãi suất 0%</a>
      </div>
      <div>
        <h4>Bất động sản Biệt thự</h4>
        <a href="<?= e(url('/villas')) ?>">12 Biệt thự Cao cấp Hoa Kỳ</a>
        <a href="<?= e(url('/villas/beverly-hills-trousdale-limestone-estate')) ?>">Beverly Hills Limestone Estate</a>
        <a href="<?= e(url('/villas/malibu-carbon-beach-glass-pavilion')) ?>">Malibu Glass Pavilion</a>
        <a href="<?= e(url('/villas/aspen-red-mountain-timber-stone-chalet')) ?>">Aspen Timber Chalet</a>
      </div>
      <div>
        <h4>Cổng Truy cập &amp; Hỗ trợ</h4>
        <a href="<?= e(url('/login')) ?>">Đăng nhập 3 Bước</a>
        <a href="<?= e(url('/register')) ?>">Đăng ký Khách hàng (@gmail.com)</a>
        <a href="<?= e(url('/sitemap.xml')) ?>">Sơ đồ trang SEO (Sitemap XML)</a>
        <a href="tel:8557429800">Tổng đài Mỹ: <?= e(HP_SUPPORT_PHONE) ?></a>
      </div>
    </div>
    <div class="hp-container hp-footer-bottom">
      <span>&copy; 2026 HOMEPRO® US Holdings Inc. Bảo lưu mọi quyền.</span>
      <span>Miền nhân sự: @servpro.com • Miền điều hành: @adservpro.com • Khách hàng: @gmail.com</span>
    </div>
  </footer>
</div>
<script src="<?= e(url('assets/js/vue.global.prod.js')) ?>"></script>
<?php require __DIR__ . '/scripts.php'; ?>
</body>
</html>
