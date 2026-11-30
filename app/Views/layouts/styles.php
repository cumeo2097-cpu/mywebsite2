<style>
  :root {
    --hp-bg: #FFFFFF;
    --hp-surface: #FAF8F5;
    --hp-ink: #0F172A;
    --hp-muted: #334155;
    --hp-coral: #E11D48;
    --hp-coral-dark: #BE123C;
    --hp-blurple: #5865F2;
    --hp-indigo-deep: #06071C;
    --hp-indigo-mid: #131BB4;
    --hp-indigo-bright: #2533E2;
    --hp-border: rgba(15, 23, 42, 0.14);
    --hp-radius: 6px;
  }
  *, *::before, *::after { box-sizing: border-box; }
  html, body {
    margin: 0; padding: 0; overflow-x: hidden; max-width: 100vw;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    background: var(--hp-bg); color: var(--hp-ink);
    -webkit-font-smoothing: antialiased;
  }
  [v-cloak] { display: none !important; }
  a { color: inherit; text-decoration: none; }
  img { max-width: 100%; display: block; }
  h1, h2, h3, h4 { font-family: 'Plus Jakarta Sans', 'Inter', sans-serif; letter-spacing: -0.025em; margin: 0; }
  .hp-container { width: 100%; max-width: 1320px; margin: 0 auto; padding: 0 24px; }

  /* WCAG AAA Skip Link & Visible Focus Ring */
  .hp-skip-link {
    position: absolute; left: -9999px; top: 8px; z-index: 999;
    background: #FDE047; color: #090D28; font-weight: 800; padding: 10px 18px; border-radius: 4px;
  }
  .hp-skip-link:focus { left: 16px; outline: 3px solid #090D28; }
  :focus-visible { outline: 3px solid #FDE047; outline-offset: 2px; }

  /* Banner-Free Living Navbar */
  .hp-navbar { position: sticky; top: 0; z-index: 60; transition: background 0.22s ease, border-color 0.22s ease; }
  .hp-nav-living {
    position: fixed; left: 0; right: 0; top: 0;
    background: linear-gradient(180deg, rgba(6,7,28,0.72) 0%, rgba(6,7,28,0) 100%);
    border-bottom: 1px solid transparent;
  }
  .hp-nav-living.scrolled, .hp-nav-solid {
    background: rgba(8, 11, 34, 0.96);
    backdrop-filter: blur(12px);
    border-bottom: 1px solid rgba(255,255,255,0.12);
  }
  .hp-nav-inner { display: flex; align-items: center; justify-content: space-between; height: 76px; gap: 18px; }
  .hp-logo-img { height: 34px; width: auto; object-fit: contain; }
  .hp-nav-links { display: flex; align-items: center; gap: 6px; }
  .hp-nav-link {
    background: transparent; border: 0; color: #FFFFFF; font-size: 14.5px; font-weight: 600;
    padding: 8px 13px; border-radius: 6px; cursor: pointer; display: inline-flex; align-items: center; gap: 5px;
    transition: background 0.16s ease;
  }
  .hp-nav-link:hover, .hp-nav-link.active { background: rgba(255,255,255,0.14); color: #FFFFFF; }
  .hp-nav-actions { display: flex; align-items: center; gap: 12px; }
  .hp-nav-signin { font-size: 14px; font-weight: 700; color: #FFFFFF; padding: 8px 12px; border-radius: 6px; }
  .hp-nav-signin:hover { background: rgba(255,255,255,0.12); }
  .hp-cart-trigger {
    background: rgba(255,255,255,0.10); border: 1px solid rgba(255,255,255,0.28); border-radius: var(--hp-radius);
    padding: 8px 12px; cursor: pointer; display: inline-flex; align-items: center; gap: 7px;
    font-weight: 700; font-size: 13.5px; color: #FFFFFF;
  }
  .hp-cart-count { background: #E11D48; color: #FFFFFF; font-size: 11px; font-weight: 800; padding: 1px 7px; border-radius: 999px; font-variant-numeric: tabular-nums; }
  .hp-btn-nav-white {
    display: inline-flex; align-items: center; justify-content: center; gap: 7px;
    background: #FFFFFF; color: #090D28; font-weight: 800; font-size: 13.5px;
    padding: 9px 18px; border-radius: var(--hp-radius); max-width: 210px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
  }
  .hp-btn-nav-white:hover { background: #E2E8F0; }
  .hp-mobile-toggle { display: none; background: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.28); color: #FFFFFF; border-radius: 6px; padding: 8px 10px; font-size: 20px; cursor: pointer; }

  .hp-btn-primary {
    display: inline-flex; align-items: center; justify-content: center; gap: 7px;
    background: var(--hp-coral); color: #FFFFFF; font-weight: 700; font-size: 14.5px;
    padding: 12px 22px; border-radius: var(--hp-radius); border: 0; cursor: pointer;
    transition: background 0.16s ease, transform 0.15s ease;
  }
  .hp-btn-primary:hover { background: var(--hp-coral-dark); transform: translateY(-1px); }
  .hp-btn-blurple {
    display: inline-flex; align-items: center; justify-content: center; gap: 8px;
    background: var(--hp-blurple); color: #FFFFFF; font-weight: 700; font-size: 14.5px;
    padding: 12px 22px; border-radius: var(--hp-radius); border: 0; cursor: pointer;
    transition: background 0.16s ease, transform 0.15s ease;
  }
  .hp-btn-blurple:hover { background: #4752C4; transform: translateY(-1px); }
  .hp-btn-outline {
    display: inline-flex; align-items: center; justify-content: center; gap: 7px;
    background: transparent; color: var(--hp-ink); font-weight: 700; font-size: 14px;
    padding: 10px 18px; border-radius: var(--hp-radius); border: 1px solid rgba(15,23,42,0.28); cursor: pointer;
  }
  .hp-btn-outline:hover { border-color: var(--hp-ink); background: #F8FAFC; }
  .hp-link-arrow { display: inline-flex; align-items: center; gap: 6px; font-size: 14px; font-weight: 700; color: #E11D48; }

  /* 4-Column ServiceTitan Mega-Menu */
  .hp-mega-drop { position: absolute; left: 0; right: 0; top: 100%; background: #FFFFFF; color: #0F172A; border-bottom: 1px solid var(--hp-border); box-shadow: 0 24px 60px rgba(6,7,28,0.28); padding: 28px 0; }
  .hp-mega-grid { display: grid; grid-template-columns: 1.2fr 1fr 1fr 0.85fr; gap: 24px; }
  .hp-mega-scroll { max-height: 360px; overflow-y: auto; padding-right: 6px; }
  .hp-mega-kicker { font-size: 11px; font-weight: 800; letter-spacing: 0.08em; color: #334155; margin-bottom: 10px; text-transform: uppercase; }
  .hp-mega-list { display: flex; flex-direction: column; gap: 5px; }
  .hp-mega-item { display: flex; gap: 10px; align-items: flex-start; padding: 8px 10px; border-radius: 6px; transition: background 0.15s ease; }
  .hp-mega-item:hover { background: #F1F5F9; }
  .hp-mega-item i { font-size: 18px; color: var(--hp-coral); margin-top: 2px; flex-shrink: 0; }
  .hp-mega-item strong { display: block; font-size: 13.5px; color: #0F172A; }
  .hp-mega-item span { display: block; font-size: 12px; color: #334155; margin-top: 2px; line-height: 1.35; }
  .hp-mega-photo { width: 100%; height: 150px; object-fit: cover; border-radius: 8px; }

  .hp-flash { padding: 12px 0; font-size: 14px; font-weight: 700; }
  .hp-flash-ok { background: #ECFDF5; color: #064E3B; border-bottom: 1px solid #A7F3D0; }
  .hp-flash-err { background: #FEF2F2; color: #7F1D1D; border-bottom: 1px solid #FECACA; }

  /* LIVING DISCORD-GRADE CANVAS HERO (NO BOXED CARD WRAPPER) */
  .hp-living-stage {
    position: relative;
    overflow: hidden;
    background:
      radial-gradient(920px 640px at var(--hx, 74%) var(--hy, 38%), rgba(68, 86, 255, 0.56), transparent 65%),
      radial-gradient(760px 520px at 14% 88%, rgba(88, 101, 242, 0.34), transparent 62%),
      linear-gradient(155deg, #050618 0%, #0D1252 44%, #1A24BD 78%, #090D2E 100%);
    color: #FFFFFF;
    padding: 134px 0 88px;
  }
  .hp-living-ambient {
    position: absolute; inset: -10%; pointer-events: none;
    background: radial-gradient(circle at 65% 32%, rgba(129, 140, 248, 0.20) 0%, transparent 48%);
    animation: hpDrift 14s ease-in-out infinite alternate;
  }
  @keyframes hpDrift {
    0% { transform: translate3d(-1.5%, -1%, 0) scale(1); }
    100% { transform: translate3d(1.5%, 1.5%, 0) scale(1.04); }
  }
  .hp-hero-open-grid {
    position: relative; z-index: 2;
    display: grid; grid-template-columns: 1.05fr 0.95fr; gap: 48px; align-items: center;
  }
  .hp-hero-kicker {
    font-size: 12.5px; font-weight: 800; letter-spacing: 0.10em; color: #C7D2FE;
    text-transform: uppercase; margin-bottom: 14px;
  }
  .hp-living-h1 {
    font-size: clamp(2.35rem, 4.6vw, 4.0rem);
    font-weight: 800; line-height: 1.04; color: #FFFFFF;
    margin: 0 0 20px; text-transform: uppercase; letter-spacing: -0.03em;
  }
  .hp-living-sub {
    font-size: 17.5px; line-height: 1.65; color: #E2E8F0;
    margin: 0 0 28px; max-width: 580px;
  }
  .hp-hero-search-row { display: flex; gap: 10px; max-width: 560px; flex-wrap: wrap; }
  .hp-hero-input-open {
    flex: 1; min-width: 220px; padding: 13px 16px; border-radius: var(--hp-radius);
    border: 1px solid rgba(255,255,255,0.30); background: rgba(6, 7, 28, 0.52);
    color: #FFFFFF; font-size: 15px; font-family: inherit;
  }
  .hp-hero-input-open::placeholder { color: #CBD5E1; }

  /* Borderless Open-Canvas Photo Cluster (NOT inside a card box) */
  .hp-hero-mosaic {
    position: relative; display: grid; grid-template-columns: 1.15fr 0.85fr; gap: 16px; align-items: end;
    transform: translate3d(var(--px, 0px), var(--py, 0px), 0);
    transition: transform 0.22s ease-out;
  }
  .hp-hero-float-img {
    width: 100%; height: 340px; object-fit: cover; border-radius: 16px;
    mask-image: linear-gradient(180deg, rgba(0,0,0,1) 82%, rgba(0,0,0,0.86) 100%);
    box-shadow: 0 28px 70px rgba(3, 5, 22, 0.65);
  }
  .hp-hero-float-stack { display: flex; flex-direction: column; gap: 16px; }
  .hp-hero-float-sub {
    width: 100%; height: 162px; object-fit: cover; border-radius: 14px;
    box-shadow: 0 20px 50px rgba(3, 5, 22, 0.55);
  }

  .hp-hero-metrics-strip {
    position: relative; z-index: 2;
    margin-top: 64px; padding-top: 32px;
    border-top: 1px solid rgba(255,255,255,0.18);
    display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px;
  }
  .hp-hero-metrics-strip strong {
    display: block; font-size: clamp(1.8rem, 3vw, 2.55rem); font-weight: 800; color: #FFFFFF; font-variant-numeric: tabular-nums;
  }
  .hp-hero-metrics-strip span { display: block; font-size: 13.5px; color: #CBD5E1; margin-top: 4px; }

  /* Discord Continuous Atmospheric Band (Inner Pages & Operations) */
  .hp-discord-band {
    position: relative; overflow: hidden;
    background: radial-gradient(900px 600px at var(--mx, 70%) var(--my, 30%), rgba(88,101,242,0.45), transparent 65%),
                linear-gradient(160deg, #06071C 0%, #101754 48%, #1B25A8 100%);
    color: #FFFFFF; padding: 84px 0;
  }

  .hp-section { padding: 76px 0; }
  .hp-eyebrow { font-size: 12px; font-weight: 800; letter-spacing: 0.09em; color: #334155; text-transform: uppercase; }
  .hp-section-head { max-width: 720px; margin-bottom: 36px; }
  .hp-section-head h2 { font-size: clamp(1.75rem, 3vw, 2.5rem); margin: 8px 0 12px; color: #0F172A; }
  .hp-section-head p { font-size: 16px; color: #334155; line-height: 1.65; margin: 0; }

  /* ServiceTitan Trade Scope Workbench (Directly on Deep Canvas) */
  .hp-trade-pills { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 28px; }
  .hp-trade-btn {
    background: rgba(255,255,255,0.08); color: #E2E8F0; border: 1px solid rgba(255,255,255,0.22);
    border-radius: 6px; padding: 9px 14px; font-size: 13px; font-weight: 700; cursor: pointer;
    transition: background 0.15s ease, color 0.15s ease;
  }
  .hp-trade-btn:hover { background: rgba(255,255,255,0.18); color: #FFFFFF; }
  .hp-trade-btn.active { background: #FFFFFF; color: #090D28; border-color: #FFFFFF; }

  /* Cursor Showcase Frame */
  .hp-mat-showcase { background: #EFECE6; border-radius: 16px; padding: 24px; }
  .hp-tabs-pills { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 18px; }
  .hp-pill-tab {
    background: #FFFFFF; color: #1E293B; border: 1px solid var(--hp-border);
    border-radius: 6px; padding: 9px 14px; font-size: 13px; font-weight: 700; cursor: pointer;
  }
  .hp-pill-tab.active { background: #090D28; color: #FFFFFF; border-color: #090D28; }
  .hp-demo-window { background: #FFFFFF; border-radius: 12px; overflow: hidden; box-shadow: 0 24px 56px rgba(15,23,42,0.12); }
  .hp-demo-split { display: grid; grid-template-columns: 1.45fr 0.85fr; align-items: stretch; }
  .hp-demo-video { width: 100%; height: 100%; min-height: 360px; max-height: 450px; object-fit: cover; display: block; background: #090D28; }
  .hp-demo-side { padding: 24px; display: flex; flex-direction: column; justify-content: space-between; border-left: 1px solid var(--hp-border); }
  .hp-gif-frame { width: 100%; border-radius: 8px; border: 1px solid var(--hp-border); margin-top: 14px; }

  /* Grids & Catalog Cards */
  .hp-grid-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }
  .hp-grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 22px; }
  .hp-grid-2 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 24px; }
  .hp-villa-detail-grid { display: grid; grid-template-columns: 1.35fr 0.85fr; gap: 32px; align-items: start; }
  .hp-shop-filter-grid { display: grid; grid-template-columns: 1.3fr 1fr; gap: 12px; margin-bottom: 14px; }
  .hp-ins-card-grid { display: grid; grid-template-columns: 220px 1fr; }
  .hp-item-card { background: #FFFFFF; border: 1px solid var(--hp-border); border-radius: 10px; overflow: hidden; display: flex; flex-direction: column; }
  .hp-item-photo { width: 100%; height: 185px; object-fit: cover; }
  .hp-item-body { padding: 16px; flex: 1; display: flex; flex-direction: column; justify-content: space-between; }
  .hp-price { font-size: 18px; font-weight: 800; font-variant-numeric: tabular-nums; color: #0F172A; }
  .hp-input, .hp-select, .hp-textarea {
    width: 100%; padding: 10px 13px; border: 1px solid #94A3B8; border-radius: 6px;
    font-size: 14px; font-family: inherit; color: #0F172A; background: #FFFFFF;
  }

  /* Cart Drawer */
  .hp-cart-backdrop { position: fixed; inset: 0; background: rgba(6,7,28,0.55); z-index: 90; }
  .hp-cart-drawer {
    position: fixed; top: 0; right: -440px; width: 420px; max-width: 100vw; height: 100vh;
    background: #FFFFFF; z-index: 100; display: flex; flex-direction: column;
    box-shadow: -12px 0 40px rgba(0,0,0,0.22); transition: right 0.22s ease;
  }
  .hp-cart-drawer.open { right: 0; }
  .hp-cart-head { padding: 18px 20px; border-bottom: 1px solid var(--hp-border); display: flex; justify-content: space-between; align-items: center; }
  .hp-icon-btn { background: transparent; border: 1px solid var(--hp-border); border-radius: 6px; padding: 6px 8px; cursor: pointer; font-size: 16px; }
  .hp-cart-bonus { padding: 14px 20px; background: #FAF8F5; border-bottom: 1px solid var(--hp-border); }
  .hp-cart-body { flex: 1; overflow-y: auto; padding: 16px 20px; }
  .hp-cart-empty { text-align: center; padding: 48px 16px; color: #475569; }
  .hp-cart-row { display: flex; align-items: center; gap: 12px; padding: 10px 0; border-bottom: 1px solid #F1F5F9; }
  .hp-cart-thumb { width: 58px; height: 46px; border-radius: 6px; object-fit: cover; flex-shrink: 0; }
  .hp-qty-ctrl { display: flex; gap: 4px; }
  .hp-qty-ctrl button { width: 26px; height: 26px; border: 1px solid #94A3B8; background: #FFFFFF; border-radius: 4px; cursor: pointer; font-weight: 700; }
  .hp-cart-foot { padding: 16px 20px; border-top: 1px solid var(--hp-border); background: #F8FAFC; }
  .hp-cart-total { display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; font-size: 15px; }

  /* Footer */
  .hp-footer { background: #06071C; color: #E2E8F0; padding: 64px 0 28px; }
  .hp-footer-grid { display: grid; grid-template-columns: 1.5fr 1fr 1fr 1fr; gap: 36px; padding-bottom: 40px; border-bottom: 1px solid rgba(255,255,255,0.12); }
  .hp-footer h4 { font-size: 13.5px; color: #FFFFFF; margin-bottom: 14px; text-transform: uppercase; letter-spacing: 0.06em; }
  .hp-footer a { display: block; font-size: 13.5px; color: #CBD5E1; margin-bottom: 8px; }
  .hp-footer a:hover { color: #FFFFFF; }
  .hp-footer-bottom { display: flex; justify-content: space-between; flex-wrap: wrap; gap: 12px; padding-top: 22px; font-size: 12.5px; color: #94A3B8; }

  .hp-mobile-drawer { display: none; }
  @media (prefers-reduced-motion: reduce) {
    .hp-living-ambient, .hp-hero-mosaic { animation: none !important; transition: none !important; transform: none !important; }
  }
  @media (max-width: 1024px) {
    .hp-nav-links { display: none; }
    .hp-mobile-toggle { display: inline-flex; }
    .hp-mobile-drawer { display: flex; flex-direction: column; gap: 6px; padding: 16px 24px 20px; background: #080B22; color: #FFFFFF; border-top: 1px solid rgba(255,255,255,0.14); }
    .hp-mobile-drawer a { padding: 10px 8px; font-weight: 600; border-bottom: 1px solid rgba(255,255,255,0.10); }
    .hp-mega-drop { display: none !important; }
    .hp-hero-open-grid, .hp-demo-split, .hp-grid-4, .hp-footer-grid, .hp-villa-detail-grid { grid-template-columns: 1fr; }
    .hp-hero-metrics-strip { grid-template-columns: repeat(2, 1fr); }
    .hp-grid-3 { grid-template-columns: repeat(2, 1fr); }
  }
  @media (max-width: 640px) {
    .hp-container { padding: 0 16px; }
    .hp-nav-inner { height: 64px; gap: 10px; }
    .hp-logo-img { height: 28px; }
    .hp-btn-nav-white, .hp-nav-signin { display: none; }
    .hp-living-stage { padding: 92px 0 56px; }
    .hp-hero-mosaic, .hp-grid-3, .hp-grid-2, .hp-shop-filter-grid, .hp-ins-card-grid, .hp-hero-metrics-strip { grid-template-columns: 1fr; }
  }
</style>
