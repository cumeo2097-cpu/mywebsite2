<?php
declare(strict_types=1);

use App\Core\Auth;
use App\Models\CatalogData;

$curUser = Auth::user();
$megaTrades = CatalogData::trades();
$megaVillas = array_slice(CatalogData::villas(), 0, 4);
$megaPlans  = array_slice(CatalogData::insurancePlans(), 0, 4);
$isLivingHome = !empty($isLivingHome);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/png" href="<?= e(hp_img('brand/favicon_homepro.png')) ?>">
  <link rel="apple-touch-icon" href="<?= e(hp_img('brand/favicon_homepro.png')) ?>">
  <title><?= e($title ?? 'HOMEPRO® US — Dịch vụ Nhà ở, Bảo hiểm & Biệt thự Cao cấp') ?></title>
  <meta name="description" content="<?= e($metaDesc ?? 'Hệ sinh thái Dịch vụ Nhà ở Hoa Kỳ 112+ hạng mục, Bảo hiểm Y tế PPO & Tài sản HO-5, cùng Biệt thự Cao cấp Mỹ.') ?>">
  <meta name="robots" content="index, follow">
  <meta property="og:title" content="<?= e($title ?? 'HOMEPRO® US') ?>">
  <meta property="og:description" content="<?= e($metaDesc ?? 'HOMEPRO® US Home Services, Insurance & Luxury Real Estate') ?>">
  <meta property="og:type" content="website">
  <meta property="og:image" content="<?= e(hp_img('editorial/hero_estate_tech.jpg')) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://unpkg.com/@phosphor-icons/web@2.1.1/src/bold/style.css">
  <script type="application/ld+json">
  <?= json_encode([
      '@context' => 'https://schema.org',
      '@type' => 'HomeAndConstructionBusiness',
      'name' => 'HOMEPRO® US',
      'telephone' => HP_SUPPORT_PHONE,
      'email' => HP_SUPPORT_EMAIL,
      'areaServed' => 'United States',
      'url' => url('/'),
  ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>
  </script>
  <?php require __DIR__ . '/styles.php'; ?>
</head>
<body>
<a href="#main-content" class="hp-skip-link">Bỏ qua điều hướng đến nội dung chính</a>
<div id="hp-app">
  <!-- Banner-Free Discord-Vivid Enterprise Header (WCAG AAA Contrast, Single Primary CTA) -->
  <header class="hp-navbar <?= $isLivingHome ? 'hp-nav-living' : 'hp-nav-solid' ?>" :class="{ scrolled: navScrolled }" @mouseleave="openMega = null">
    <div class="hp-container hp-nav-inner">
      <a href="<?= e(url('/')) ?>" class="hp-brand-link" aria-label="HOMEPRO Trang chủ">
        <img src="<?= e(hp_img('brand/logo_homepro_dark.png')) ?>" alt="HOMEPRO®" class="hp-logo-img">
      </a>

      <nav class="hp-nav-links" aria-label="Điều hướng chính">
        <button type="button" class="hp-nav-link" :class="{ active: openMega === 'services' }" @mouseenter="openMega = 'services'" @click="openMega = openMega === 'services' ? null : 'services'">
          Dịch vụ Nhà ở <i class="ph-bold ph-caret-down"></i>
        </button>
        <a href="<?= e(url('/shop')) ?>" class="hp-nav-link">Cửa hàng 112+</a>
        <button type="button" class="hp-nav-link" :class="{ active: openMega === 'insurance' }" @mouseenter="openMega = 'insurance'" @click="openMega = openMega === 'insurance' ? null : 'insurance'">
          Bảo hiểm <i class="ph-bold ph-caret-down"></i>
        </button>
        <button type="button" class="hp-nav-link" :class="{ active: openMega === 'villas' }" @mouseenter="openMega = 'villas'" @click="openMega = openMega === 'villas' ? null : 'villas'">
          Biệt thự Mỹ <i class="ph-bold ph-caret-down"></i>
        </button>
        <a href="<?= e(url('/financing')) ?>" class="hp-nav-link">Gói Tài trợ</a>
      </nav>

      <div class="hp-nav-actions">
        <button type="button" class="hp-cart-trigger" @click="cartOpen = true" aria-label="Mở giỏ hàng dịch vụ">
          <i class="ph-bold ph-shopping-bag"></i>
          <span class="hp-cart-count" v-text="cartCount"></span>
        </button>
        <?php if ($curUser): ?>
          <?php $dashHref = ($curUser['role'] === 'admin') ? '/admin' : (($curUser['role'] === 'employee') ? '/employee' : (($curUser['customer_tier'] ?? '') === 'vip' ? '/portal/vip' : '/portal')); ?>
          <a href="<?= e(url($dashHref)) ?>" class="hp-btn-nav-white"><?= e($curUser['full_name']) ?></a>
        <?php else: ?>
          <a href="<?= e(url('/login')) ?>" class="hp-nav-signin">Đăng nhập</a>
          <a href="<?= e(url('/shop')) ?>" class="hp-btn-nav-white">Đặt Dịch vụ</a>
        <?php endif; ?>
        <button type="button" class="hp-mobile-toggle" @click="mobileNav = !mobileNav" aria-label="Mở menu điều hướng">
          <i class="ph-bold" :class="mobileNav ? 'ph-x' : 'ph-list'"></i>
        </button>
      </div>
    </div>

    <!-- 4-Column ServiceTitan Enterprise Mega-Menu -->
    <div class="hp-mega-drop" v-show="openMega" v-cloak>
      <div class="hp-container hp-mega-grid">
        <div class="hp-mega-col">
          <div class="hp-mega-kicker">12 CHUYÊN NGÀNH — CHI TIẾT VIỆC THỰC THI</div>
          <div class="hp-mega-list hp-mega-scroll">
            <?php foreach ($megaTrades as $t): ?>
              <a href="<?= e(url('/services/' . $t['slug'])) ?>" class="hp-mega-item">
                <i class="ph-bold <?= e($t['icon']) ?>"></i>
                <div>
                  <strong><?= e($t['key']) ?></strong>
                  <span><?= e($t['desc']) ?></span>
                </div>
              </a>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="hp-mega-col">
          <div class="hp-mega-kicker">BẢO HIỂM Y TẾ &amp; TÀI SẢN</div>
          <div class="hp-mega-list">
            <?php foreach ($megaPlans as $pl): ?>
              <a href="<?= e(url('/insurance#' . $pl['code'])) ?>" class="hp-mega-item">
                <i class="ph-bold ph-shield-check"></i>
                <div>
                  <strong><?= e($pl['name']) ?></strong>
                  <span><?= money_usd((float)$pl['monthly_usd']) ?>/tháng • <?= e($pl['coverage_cap']) ?></span>
                </div>
              </a>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="hp-mega-col">
          <div class="hp-mega-kicker">BIỆT THỰ MỸ NỔI BẬT</div>
          <div class="hp-mega-list">
            <?php foreach ($megaVillas as $vl): ?>
              <a href="<?= e(url('/villas/' . $vl['slug'])) ?>" class="hp-mega-item">
                <i class="ph-bold ph-buildings"></i>
                <div>
                  <strong><?= e($vl['title']) ?></strong>
                  <span><?= e($vl['city_state']) ?> • <?= money_usd((float)$vl['price_usd']) ?></span>
                </div>
              </a>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="hp-mega-feature">
          <img src="<?= e(hp_img('editorial/hero_estate_tech.jpg')) ?>" alt="HOMEPRO US Concierge" class="hp-mega-photo">
          <div class="hp-mega-kicker" style="margin-top:12px;">TẤT CẢ 12 QUY TRÌNH DỊCH VỤ</div>
          <p style="font-size:13px; color:#334155; margin:6px 0 12px;">Xem cụ thể thợ HOMEPRO® làm từng bước nào trong nhà bạn trước khi đặt.</p>
          <a href="<?= e(url('/services')) ?>" class="hp-link-arrow" @click="openMega = null">Xem 12 Chuyên ngành <i class="ph-bold ph-arrow-right"></i></a>
        </div>
      </div>
    </div>

    <!-- Mobile Navigation Panel -->
    <div class="hp-mobile-drawer" v-show="mobileNav" v-cloak>
      <a href="<?= e(url('/')) ?>">Trang chủ</a>
      <a href="<?= e(url('/services')) ?>">12 Ngành Dịch vụ Nhà ở</a>
      <a href="<?= e(url('/shop')) ?>">Cửa hàng 112+ Dịch vụ</a>
      <a href="<?= e(url('/insurance')) ?>">Bảo hiểm Y tế &amp; Tài sản</a>
      <a href="<?= e(url('/villas')) ?>">Biệt thự Mỹ &amp; Nội thất</a>
      <a href="<?= e(url('/financing')) ?>">Gói Tài trợ &amp; Trả góp</a>
      <?php if ($curUser): ?>
        <a href="<?= e(url($dashHref)) ?>" class="hp-btn-primary" style="text-align:center; margin-top:8px;">Mở Bảng điều khiển</a>
      <?php else: ?>
        <a href="<?= e(url('/login')) ?>" class="hp-btn-primary" style="text-align:center; margin-top:8px;">Đăng nhập Hệ thống</a>
      <?php endif; ?>
    </div>
  </header>

  <main id="main-content" tabindex="-1">
  <?php if ($okMsg = flash('success')): ?>
    <div class="hp-flash hp-flash-ok"><div class="hp-container"><?= e($okMsg) ?></div></div>
  <?php endif; ?>
  <?php if ($errMsg = flash('error')): ?>
    <div class="hp-flash hp-flash-err"><div class="hp-container"><?= e($errMsg) ?></div></div>
  <?php endif; ?>
