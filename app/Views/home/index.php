<!-- 1. BANNER-FREE DISCORD-VIVID LIVING CANVAS HERO (UNBOXED TYPOGRAPHY & BORDERLESS FIELD PHOTOGRAPHY) -->
<section id="hp-living-hero" class="hp-living-stage">
  <div class="hp-living-ambient"></div>
  <div class="hp-container">
    <div class="hp-hero-open-grid">
      <div>
        <div class="hp-hero-kicker">US RESIDENTIAL SERVICES · INSURANCE · LUXURY VILLAS</div>
        <h1 class="hp-living-h1">Dịch vụ Nhà ở, Bảo hiểm &amp; Biệt thự Chuẩn Hoa Kỳ</h1>
        <p class="hp-living-sub">
          Chọn từ 112+ hạng mục kỹ thuật nhà ở có mô tả thi công từng bước như ServiceTitan, hợp nhất Bảo hiểm Y tế PPO với Bảo hiểm Tài sản HO-5, và kiểm chứng thợ tới nhà bằng Camera hai chiều ngay trên cổng khách hàng.
        </p>

        <form class="hp-hero-search-row" @submit.prevent="submitHeroEmail">
          <input type="text" v-model="heroEmailInput" class="hp-hero-input-open" placeholder="Tìm dịch vụ tại nhà (vd: HVAC, Solar, Repiping, Roof)..." aria-label="Tìm dịch vụ nhà ở">
          <button type="submit" class="hp-btn-primary">Mở Cửa hàng 112+ <i class="ph-bold ph-arrow-right"></i></button>
          <a href="<?= e(url('/services')) ?>" class="hp-btn-blurple">Xem 12 Quy trình Thi công</a>
        </form>
      </div>

      <!-- Borderless Parallax Real Photography Cluster Directly on Living Indigo Canvas -->
      <div class="hp-hero-mosaic">
        <img src="<?= e(hp_img('editorial/hero_estate_tech.jpg')) ?>" alt="Kỹ thuật viên HOMEPRO tại công trình Hoa Kỳ" class="hp-hero-float-img">
        <div class="hp-hero-float-stack">
          <img src="<?= e(hp_img('villas/villa_01_r1.jpg')) ?>" alt="Nội thất biệt thự Mỹ đạt chuẩn" class="hp-hero-float-sub">
          <img src="<?= e(hp_img('services/srv_001.jpg')) ?>" alt="Lắp đặt hệ thống HVAC Variable-Speed" class="hp-hero-float-sub">
        </div>
      </div>
    </div>

    <!-- Unboxed Architectural Proof Strip on Living Canvas -->
    <div class="hp-hero-metrics-strip">
      <div>
        <strong>112+</strong>
        <span>Hạng mục Thi công Niêm yết USD</span>
      </div>
      <div>
        <strong>12 Ngành</strong>
        <span>Quy trình Kiểm định &amp; Bảo hành Rõ</span>
      </div>
      <div>
        <strong>Dual-Cam</strong>
        <span>Khách hàng Tự chấm lại công Thợ</span>
      </div>
      <div>
        <strong>$5M HO-5</strong>
        <span>Bảo hiểm Y tế PPO &amp; Biệt thự Kép</span>
      </div>
    </div>
  </div>
</section>

<!-- 2. SERVICETITAN-STYLE INTERACTIVE 12-TRADE SCOPE WORKBENCH (WHAT WE ACTUALLY DO IN YOUR HOME) -->
<section class="hp-section" style="background:#0B0F30; color:#FFFFFF; border-top:1px solid rgba(255,255,255,0.10);">
  <div class="hp-container">
    <div style="display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:16px; margin-bottom:28px;">
      <div>
        <div class="hp-eyebrow" style="color:#FDE047;">THỢ HOMEPRO® LÀM CHÍNH XÁC NHỮNG GÌ TẠI NHÀ BẠN?</div>
        <h2 style="font-size:clamp(1.75rem, 3vw, 2.55rem); color:#FFFFFF; margin-top:8px;">Chi tiết Đầu việc Thực địa Theo 12 Chuyên ngành Mỹ</h2>
      </div>
      <a href="<?= e(url('/services')) ?>" class="hp-btn-nav-white">Mở Toàn bộ 12 Chuyên ngành <i class="ph-bold ph-arrow-right"></i></a>
    </div>

    <div class="hp-trade-pills" role="tablist">
      <button type="button" v-for="(tr, tIdx) in trades" :key="tr.slug"
              class="hp-trade-btn" :class="{ active: activeTradeIdx === tIdx }"
              @click="activeTradeIdx = tIdx" v-text="tr.key"></button>
    </div>

    <div v-if="activeTrade" style="display:grid; grid-template-columns:1.1fr 0.9fr; gap:36px; align-items:center;" class="hp-hero-open-grid">
      <div>
        <div style="font-size:12px; font-weight:800; color:#FCA5A5; letter-spacing:0.08em;" v-text="activeTrade.brands"></div>
        <h3 style="font-size:clamp(1.5rem, 2.5vw, 2.1rem); color:#FFFFFF; margin:8px 0 12px;" v-text="activeTrade.key"></h3>
        <p style="font-size:15.5px; color:#E2E8F0; line-height:1.65; margin:0 0 18px;" v-text="activeTrade.tagline"></p>

        <div style="border-top:1px solid rgba(255,255,255,0.18); margin-bottom:20px;">
          <div v-for="(item, wIdx) in activeTrade.what_we_do" :key="wIdx"
               style="display:grid; grid-template-columns:36px 1fr; gap:10px; padding:11px 0; border-bottom:1px solid rgba(255,255,255,0.12); font-size:14px; color:#F8FAFC;">
            <strong style="color:#FDE047;" v-text="'0' + (wIdx + 1)"></strong>
            <span v-text="item"></span>
          </div>
        </div>

        <div style="display:flex; gap:12px; flex-wrap:wrap; align-items:center;">
          <a :href="'<?= e(url('/services/')) ?>' + activeTrade.slug" class="hp-btn-primary">
            Xem Checklist 5 Bước &amp; Bảng giá <i class="ph-bold ph-arrow-right"></i>
          </a>
          <a :href="'<?= e(url('/shop?cat=')) ?>' + encodeURIComponent(activeTrade.key)" class="hp-btn-blurple">
            Đặt lịch Gói <span v-text="activeTrade.key"></span>
          </a>
        </div>
      </div>

      <div>
        <img :src="'<?= e(url('assets/images/')) ?>' + activeTrade.hero_image" :alt="activeTrade.key"
             style="width:100%; height:360px; object-fit:cover; border-radius:14px; box-shadow:0 24px 60px rgba(0,0,0,0.45);">
        <div style="margin-top:14px; font-size:13.5px; color:#CBD5E1; font-weight:600;" v-text="activeTrade.warranty_sla"></div>
      </div>
    </div>
  </div>
</section>

<!-- 3. CURSOR-INSPIRED 6 MENU VIDEOS (1080p) & ANIMATED GIF SHOWCASE -->
<section id="video-showcase" class="hp-section" style="background:#FAF8F5;">
  <div class="hp-container">
    <div class="hp-section-head">
      <div class="hp-eyebrow">TRÌNH DIỄN HỆ THỐNG ĐA PHƯƠNG TIỆN</div>
      <h2>6 Video Full-HD 1080p &amp; Ảnh GIF Chuyển động Thực tế</h2>
      <p>Chạm từng mục bên dưới để xem mô phỏng trực tiếp quy trình đặt dịch vụ, bảo hiểm y tế, tham quan 5 phòng biệt thự, chấm công camera và khung chat điều hành.</p>
    </div>

    <div class="hp-mat-showcase">
      <div class="hp-tabs-pills" role="tablist">
        <button type="button" v-for="(mv, idx) in menuVideos" :key="mv.id"
                class="hp-pill-tab" :class="{ active: activeVidIdx === idx }"
                @click="selectMenuVideo(idx)" v-text="mv.tab"></button>
      </div>

      <div class="hp-demo-window" v-if="activeMenuVideo">
        <div class="hp-demo-split">
          <div>
            <video ref="menuShowcasePlayer"
                   class="hp-demo-video"
                   :src="'<?= e(url('assets/videos/')) ?>' + activeMenuVideo.video"
                   controls autoplay muted loop playsinline preload="metadata"></video>
          </div>
          <div class="hp-demo-side">
            <div>
              <div class="hp-eyebrow" style="color:#E11D48;">CHUYÊN MỤC ĐANG PHÁT</div>
              <h3 style="font-size:21px; margin:8px 0 10px; color:#0F172A;" v-text="activeMenuVideo.title"></h3>
              <p style="font-size:14.5px; color:#334155; line-height:1.55; margin:0;" v-text="activeMenuVideo.desc"></p>
              <img :src="'<?= e(url('assets/gifs/')) ?>' + activeMenuVideo.gif" :alt="activeMenuVideo.title" class="hp-gif-frame">
            </div>
            <div style="margin-top:18px;">
              <a :href="'<?= e(url('/')) ?>'.replace(/\/$/, '') + activeMenuVideo.href" class="hp-btn-primary" style="width:100%;">
                Mở Phân hệ Này <i class="ph-bold ph-arrow-right"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 4. DISCORD LIVING OPERATIONS SPOTLIGHT + DUAL-CAMERA VERIFICATION & DEDICATED CHAT -->
<section id="hp-discord-band" class="hp-discord-band">
  <div class="hp-container hp-hero-open-grid" style="align-items:center;">
    <div>
      <div class="hp-eyebrow" style="color:#A5B4FC;">MINH BẠCH HAI CHIỀU TẠI CÔNG TRÌNH</div>
      <h2 style="font-size:clamp(1.85rem, 3.2vw, 2.75rem); line-height:1.12; margin:12px 0 18px; color:#FFFFFF;">
        Khách hàng Mở Camera Chấm lại Công Thợ &amp; Kênh Chat Nhắc nhở Riêng
      </h2>
      <p style="color:#E2E8F0; font-size:16px; line-height:1.65; margin:0 0 22px;">
        Không còn cảnh thợ báo có mặt nhưng thực tế chưa đến. Khách hàng chụp ảnh thực tế qua Camera để xác nhận Đúng giờ (1.0 công), Trễ (0.5 công) hoặc Vắng mặt (0.0 công), đồng bộ thẳng về bảng công Admin và Nhân viên.
      </p>

      <!-- Operational Comparison Table (ServiceTitan Pattern) -->
      <div style="border-top:1px solid rgba(255,255,255,0.20); margin-bottom:24px; font-size:14px;">
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; padding:10px 0; border-bottom:1px solid rgba(255,255,255,0.16); color:#CBD5E1; font-weight:700;">
          <span>Nhà thầu truyền thống</span>
          <span style="color:#FDE047;">Chuẩn HOMEPRO® Dual-Check</span>
        </div>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; padding:10px 0; border-bottom:1px solid rgba(255,255,255,0.12);">
          <span style="color:#CBD5E1;">Báo giờ thủ công qua tin nhắn rời rạc</span>
          <span style="color:#FFFFFF; font-weight:600;">Camera NV + Camera Khách đối chiếu 1.0/0.5/0.0</span>
        </div>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; padding:10px 0; border-bottom:1px solid rgba(255,255,255,0.12);">
          <span style="color:#CBD5E1;">Không có kênh nhắc nhở công trình tập trung</span>
          <span style="color:#FFFFFF; font-weight:600;">Trang Chat nội bộ + Nhắc nhở Khẩn từ Admin</span>
        </div>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; padding:10px 0; border-bottom:1px solid rgba(255,255,255,0.12);">
          <span style="color:#CBD5E1;">Tài liệu hướng dẫn thiếu hoặc khó tra cứu</span>
          <span style="color:#FFFFFF; font-weight:600;">3 Sổ tay PDF riêng trong từng Cổng</span>
        </div>
      </div>

      <div style="display:flex; gap:12px; flex-wrap:wrap;">
        <a href="<?= e(url('/login')) ?>" class="hp-btn-nav-white">Đăng nhập 3 Bước</a>
        <a href="<?= e(url('/register')) ?>" class="hp-btn-blurple">Tạo Tài khoản Khách @gmail.com</a>
      </div>
    </div>

    <div>
      <img src="<?= e(hp_img('editorial/discord_atmosphere_villa.jpg')) ?>" alt="Không gian biệt thự Hoa Kỳ được bảo vệ bởi HOMEPRO" style="width:100%; height:240px; object-fit:cover; border-radius:14px; margin-bottom:16px;">
      <div class="hp-grid-2" style="gap:16px;">
        <div>
          <div style="font-size:12px; color:#A5B4FC; font-weight:700; margin-bottom:6px;">CAMERA CHẤM CÔNG HAI CHIỀU</div>
          <img src="<?= e(hp_gif('demo_camera_checkin.gif')) ?>" alt="Camera chấm công trực tiếp" style="width:100%; border-radius:8px;">
        </div>
        <div>
          <div style="font-size:12px; color:#FCA5A5; font-weight:700; margin-bottom:6px;">CHAT NỘI BỘ &amp; NHẮC NHỞ ADMIN</div>
          <img src="<?= e(hp_gif('demo_live_chat_dispatch.gif')) ?>" alt="Chat phân công và nhắc nhở" style="width:100%; border-radius:8px;">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 5. FEATURED US LUXURY VILLAS WITH UNIQUE PHOTOS & PERKS -->
<section class="hp-section">
  <div class="hp-container">
    <div style="display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:16px; margin-bottom:32px;">
      <div>
        <div class="hp-eyebrow">BẤT ĐỘNG SẢN HOA KỲ TUYỂN CHỌN</div>
        <h2 style="font-size:clamp(1.7rem, 2.6vw, 2.3rem); margin-top:8px;">Biệt thự Mỹ &amp; Quyền lợi Bảo hiểm Đi kèm</h2>
      </div>
      <a href="<?= e(url('/villas')) ?>" class="hp-btn-outline">Xem cả 12 Biệt thự <i class="ph-bold ph-arrow-right"></i></a>
    </div>

    <div class="hp-grid-3">
      <?php foreach ($featuredVillas as $v): ?>
        <article class="hp-item-card">
          <img src="<?= e(hp_img($v['ext_image'])) ?>" alt="<?= e($v['title']) ?>" class="hp-item-photo" style="height:215px;">
          <div class="hp-item-body">
            <div>
              <div class="hp-eyebrow" style="color:#E11D48;"><?= e($v['city_state']) ?></div>
              <h3 style="font-size:17px; margin:6px 0 8px; line-height:1.3;"><?= e($v['title']) ?></h3>
              <p style="font-size:13.5px; color:#475569; margin:0 0 12px;"><?= $v['beds'] ?> Phòng ngủ • <?= $v['baths'] ?> Phòng tắm • <?= number_format($v['sqft']) ?> sq.ft.</p>
            </div>
            <div>
              <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
                <span class="hp-price"><?= money_usd((float)$v['price_usd']) ?></span>
                <span style="font-size:12px; color:#14532D; font-weight:700;">Tài trợ <?= money_usd((float)$v['sponsorship_grant_usd']) ?></span>
              </div>
              <a href="<?= e(url('/villas/' . $v['slug'])) ?>" class="hp-btn-outline" style="width:100%;">Xem 5 Phòng Nội thất</a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 6. OPERATIONAL STANDARDS & INTERACTIVE FAQ ACCORDION -->
<section class="hp-section" style="background:#FAF8F5; border-top:1px solid var(--hp-border);">
  <div class="hp-container">
    <div class="hp-section-head">
      <div class="hp-eyebrow">QUY CHUẨN VẬN HÀNH &amp; GIẢI ĐÁP</div>
      <h2>Câu hỏi Thường gặp về Quy trình &amp; Kiểm định</h2>
    </div>
    <?php $faqs = [
      ['Khách hàng dùng Camera trên Cổng Khách hàng để chấm lại công nhân viên như thế nào?', 'Tại mục Camera Kiểm tra & Chấm công NV trong Cổng Khách hàng, chủ nhà chọn mã đơn hàng của kỹ thuật viên đang tới, bật Camera điện thoại hoặc máy tính chụp ảnh thực tế khi thợ tới cửa, rồi chọn Đã có mặt đúng giờ (1.0 công), Đến trễ (0.5 công) hoặc Không tới (0.0 công). Dữ liệu được đồng bộ lập tức sang Bảng điểm danh Admin và Nhân viên.'],
      ['Mã bảo mật 25 chữ số và Mã PIN VIP hoạt động ra sao?', 'Mỗi nhân viên (@servpro.com) và Quản trị viên (@adservpro.com) phải vượt qua đủ 3 bước đăng nhập gồm chọn vai trò, xác nhận miền nội bộ và nhập đúng chuỗi 25 chữ số có dấu gạch do tổ chức cấp. Khách hàng VIP dùng @gmail.com kèm mã PIN 6 số do Admin cấp phát trực tiếp để mở khu vực VIP Lounge.'],
      ['Khi mua dịch vụ nhà ở hoặc biệt thự, tôi nhận được quyền lợi bảo hiểm gì?', 'Các đơn dịch vụ từ $1,500 tự động tặng 6 tháng Bảo hiểm Thiết bị và giảm 12% phí Bảo hiểm Nhà ở HO-5; đơn từ $5,000 tặng trọn gói 1 năm BHYT PPO Gia đình và Bảo hành Hệ thống Platinum. Khách đặt mua 12 Biệt thự được tài trợ từ $70,000–$160,000 phí chuyển nhượng kèm 2 năm bảo hiểm công trình.'],
    ]; ?>
    <div style="border-top:1px solid var(--hp-border);">
      <?php foreach ($faqs as $fIdx => $fq): ?>
        <div style="border-bottom:1px solid var(--hp-border); padding:16px 0;">
          <button type="button" @click="openFaqIdx = openFaqIdx === <?= $fIdx ?> ? -1 : <?= $fIdx ?>"
                  style="width:100%; text-align:left; background:transparent; border:0; font-size:17px; font-weight:700; color:#0F172A; display:flex; justify-content:space-between; align-items:center; gap:16px; cursor:pointer; padding:4px 0;">
            <span><?= e($fq[0]) ?></span>
            <i class="ph-bold" :class="openFaqIdx === <?= $fIdx ?> ? 'ph-minus' : 'ph-plus'"></i>
          </button>
          <p v-show="openFaqIdx === <?= $fIdx ?>" style="margin:10px 0 0; font-size:15px; line-height:1.65; color:#334155; max-width:900px;"><?= e($fq[1]) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
