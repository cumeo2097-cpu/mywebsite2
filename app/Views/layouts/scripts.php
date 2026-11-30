<script>
window.__HP_BOOT__ = <?= json_encode([
    'baseUrl' => BASE_URL,
    'assetUrl' => url('assets/'),
    'menuVideos' => \App\Models\CatalogData::menuVideos(),
    'trades' => \App\Models\CatalogData::trades(),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;

const { createApp } = Vue;
createApp({
  data() {
    let savedCart = [];
    try { savedCart = JSON.parse(localStorage.getItem('hp_cart_v7') || '[]'); } catch (e) {}
    return {
      navScrolled: false,
      openMega: null,
      mobileNav: false,
      cartOpen: false,
      cart: Array.isArray(savedCart) ? savedCart : [],
      menuVideos: (window.__HP_BOOT__ && window.__HP_BOOT__.menuVideos) || [],
      trades: (window.__HP_BOOT__ && window.__HP_BOOT__.trades) || [],
      activeVidIdx: 0,
      activeTradeIdx: 0,
      openFaqIdx: 0,
      shopSearch: new URLSearchParams(window.location.search).get('q') || '',
      shopCat: new URLSearchParams(window.location.search).get('cat') || 'All',
      villaRoomIdx: 0,
      mortgageDownPct: 20,
      mortgageYears: 30,
      heroEmailInput: '',
      insFilter: 'all',
    };
  },
  computed: {
    cartCount() {
      return this.cart.reduce((s, it) => s + (Number(it.qty) || 1), 0);
    },
    cartSubtotal() {
      return this.cart.reduce((s, it) => s + (Number(it.price_usd) * (Number(it.qty) || 1)), 0);
    },
    activeMenuVideo() {
      return this.menuVideos[this.activeVidIdx] || this.menuVideos[0] || null;
    },
    activeTrade() {
      return this.trades[this.activeTradeIdx] || this.trades[0] || null;
    }
  },
  mounted() {
    const onScroll = () => { this.navScrolled = window.scrollY > 40; };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    const hero = document.getElementById('hp-living-hero');
    if (hero) {
      hero.addEventListener('mousemove', (e) => {
        const rect = hero.getBoundingClientRect();
        const rx = ((e.clientX - rect.left) / rect.width);
        const ry = ((e.clientY - rect.top) / rect.height);
        hero.style.setProperty('--hx', Math.round(rx * 100) + '%');
        hero.style.setProperty('--hy', Math.round(ry * 100) + '%');
        hero.style.setProperty('--px', ((rx - 0.5) * -14).toFixed(1) + 'px');
        hero.style.setProperty('--py', ((ry - 0.5) * -10).toFixed(1) + 'px');
      });
    }

    const band = document.getElementById('hp-discord-band');
    if (band) {
      band.addEventListener('mousemove', (e) => {
        const rect = band.getBoundingClientRect();
        band.style.setProperty('--mx', (e.clientX - rect.left) + 'px');
        band.style.setProperty('--my', (e.clientY - rect.top) + 'px');
      });
    }
  },
  methods: {
    persistCart() {
      try { localStorage.setItem('hp_cart_v7', JSON.stringify(this.cart)); } catch (e) {}
    },
    addToCart(srv) {
      const found = this.cart.find(x => x.sku === srv.sku);
      if (found) { found.qty += 1; }
      else { this.cart.push({ sku: srv.sku, title: srv.title, price_usd: Number(srv.price_usd), imgUrl: srv.imgUrl, qty: 1 }); }
      this.persistCart();
      this.cartOpen = true;
    },
    incCart(sku) {
      const it = this.cart.find(x => x.sku === sku);
      if (it) { it.qty++; this.persistCart(); }
    },
    decCart(sku) {
      const idx = this.cart.findIndex(x => x.sku === sku);
      if (idx > -1) {
        if (this.cart[idx].qty > 1) this.cart[idx].qty--;
        else this.cart.splice(idx, 1);
        this.persistCart();
      }
    },
    selectMenuVideo(idx) {
      this.activeVidIdx = idx;
      this.$nextTick(() => {
        const v = this.$refs.menuShowcasePlayer;
        if (v) { v.load(); v.play().catch(() => {}); }
      });
    },
    formatUsd(val) {
      return '$' + Math.round(Number(val || 0)).toLocaleString('en-US');
    },
    calcMonthlyPayment(price, grant, apr) {
      const principal = Math.max(0, (price - grant) * (1 - this.mortgageDownPct / 100));
      const r = (apr / 100) / 12;
      const n = this.mortgageYears * 12;
      if (r <= 0 || n <= 0) return principal / Math.max(1, n);
      return principal * (r * Math.pow(1 + r, n)) / (Math.pow(1 + r, n) - 1);
    },
    submitHeroEmail() {
      const dest = '<?= e(url('/shop')) ?>' + (this.heroEmailInput.trim() ? ('?q=' + encodeURIComponent(this.heroEmailInput.trim())) : '');
      window.location.href = dest;
    }
  }
}).mount('#hp-app');
</script>
