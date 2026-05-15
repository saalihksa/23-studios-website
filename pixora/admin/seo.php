<!doctype html>
<html class="no-js" lang="tr">
<head>
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <title>SEO / Meta | 23 Studios Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="shortcut icon" type="image/x-icon" href="../assets/img/logo/favicon.png">
  <link rel="stylesheet" href="../assets/css/bootstrap.css">
  <link rel="stylesheet" href="../assets/css/main.css">
  <link rel="stylesheet" href="../assets/css/font-awesome-pro.css">
  <link rel="stylesheet" href="../assets/css/spacing.css">
  <link rel="stylesheet" href="../assets/css/admin-panel.css">
  <script src="../assets/js/admin-dropzone.js"></script>
  <script src="../assets/js/admin-lang.js"></script>
  <script src="../assets/js/admin-api.js"></script>
</head>
<body class="px-admin-body">

<div class="px-admin-layout">
  <aside class="px-admin-sidebar">
    <div class="px-admin-brand">
      <a href="index" class="px-admin-brand-link"><img src="../assets/img/logo/logo-orange.png" alt="23 Studios" class="px-admin-logo-img">


      </a>
    </div>
    <nav class="px-admin-nav">
      <h6 class="px-admin-nav-title">İçerik Yönetimi</h6>
      <ul>
        <li><a href="index"><i class="fa-light fa-grid-2"></i> Genel Bakış</a></li>
        <li><a href="home"><i class="fa-light fa-house"></i> Anasayfa</a></li>
        <li><a href="about"><i class="fa-light fa-circle-info"></i> Hakkımızda</a></li>
        <li><a href="projects"><i class="fa-light fa-folder-open"></i> Projeler</a></li>
        <li><a href="indiesync"><i class="fa-light fa-gamepad"></i> IndieSync</a></li>
        <li><a href="blog"><i class="fa-light fa-newspaper"></i> Blog</a></li>
        <li><a href="services"><i class="fa-light fa-sparkles"></i> Hizmetler</a></li>
        <li><a href="team"><i class="fa-light fa-users"></i> Ekip</a></li>
        <li><a href="contact"><i class="fa-light fa-envelope"></i> İletişim</a></li>
      </ul>
      <h6 class="px-admin-nav-title mt-30">Genel Ayarlar</h6>
      <ul>
        <li><a href="navigation"><i class="fa-light fa-bars"></i> Navbar</a></li>
        <li><a href="footer"><i class="fa-light fa-border-bottom"></i> Footer</a></li>
        <li><a href="seo" class="active"><i class="fa-light fa-magnifying-glass-chart"></i> SEO / Meta</a></li>
      </ul>
    </nav>
  </aside>

  <main class="px-admin-main">
    <header class="px-admin-topbar">
      <div class="px-admin-topbar-left">
        <h1 class="px-admin-page-title">SEO / Meta</h1>
        <p class="px-admin-page-subtitle">Sayfa başlıkları, meta açıklamaları ve Open Graph ayarları.</p>
      </div>
      <div class="px-admin-topbar-right" style="display:flex;align-items:center;gap:10px;">
        <button class="px-admin-user-btn" type="button">
          <span class="px-admin-user-avatar">23</span>
          <span class="px-admin-user-name">Admin</span>
        </button>
      </div>
    </header>

    <section class="px-admin-section">

      <!-- ── Dil Seçici ──────────────────────────────────── -->
      <div id="adm-lang-bar" class="adm-lang-bar">
        <span class="adm-lang-bar-label"><i class="fa-light fa-language"></i> Dil / Language</span>
        <button type="button" class="adm-lang-btn" data-lang="tr">TR — Türkçe</button>
        <button type="button" class="adm-lang-btn" data-lang="en">EN — English</button>
        <button type="button" class="adm-lang-btn" data-lang="ar">AR — العربية</button>
      </div>

      <!-- Genel -->
      <div class="ap-card">
        <div class="ap-card-head">
          <div class="ap-card-head-info">
            <h3><i class="fa-light fa-globe" style="color:var(--adm-accent);margin-right:7px;"></i>Genel Site Meta</h3>
            <p>Tüm sayfalarda geçerli olan genel ayarlar</p>
          </div>
        </div>
        <div class="ap-grid-2" style="gap:14px;">
          <div class="ap-field">
            <label class="ap-label">Site Adı</label>
            <input type="text" class="ap-input" id="seo-site-name" placeholder="23 Studios">
          </div>
          <div class="ap-field">
            <label class="ap-label">Canonical URL</label>
            <input type="url" class="ap-input" id="seo-canonical" placeholder="https://23studios.org/">
          </div>
          <div class="ap-field ap-span-2">
            <label class="ap-label">Varsayılan Meta Açıklama</label>
            <textarea class="ap-textarea" id="seo-default-desc" rows="2" placeholder="Professional game localization, voice-over production..."></textarea>
          </div>
          <div class="ap-field ap-span-2">
            <label class="ap-label">Varsayılan Open Graph Görseli</label>
            <div class="ap-dz ap-dz-landscape" id="seo-og-image-dz" data-dims="1200×630px · JPG/PNG · Sosyal Medya"></div>
          </div>
        </div>
      </div>

      <!-- Sayfa bazlı SEO -->
      <div class="ap-card">
        <div class="ap-card-head">
          <div class="ap-card-head-info">
            <h3><i class="fa-light fa-file-lines" style="color:var(--adm-accent);margin-right:7px;"></i>Sayfa Bazlı SEO</h3>
            <p>Her sayfanın &lt;title&gt; ve meta açıklaması</p>
          </div>
        </div>

        <!-- Sayfa seçici sekmeler -->
        <div class="ap-tabs" style="margin-bottom:20px;flex-wrap:wrap;">
          <button type="button" class="ap-tab is-active" data-seo-page="home">Anasayfa</button>
          <button type="button" class="ap-tab" data-seo-page="about">Hakkımızda</button>
          <button type="button" class="ap-tab" data-seo-page="projects">Projeler</button>
          <button type="button" class="ap-tab" data-seo-page="services">Hizmetler</button>
          <button type="button" class="ap-tab" data-seo-page="indiesync">IndieSync</button>
          <button type="button" class="ap-tab" data-seo-page="blog">Blog</button>
          <button type="button" class="ap-tab" data-seo-page="team">Ekip</button>
          <button type="button" class="ap-tab" data-seo-page="contact">İletişim</button>
        </div>

        <div id="seo-page-fields">
          <div class="ap-grid-2" style="gap:14px;">
            <div class="ap-field ap-span-2">
              <label class="ap-label">&lt;title&gt; Etiketi</label>
              <input type="text" class="ap-input" id="seo-page-title" placeholder="23 Studios | Game Localization...">
            </div>
            <div class="ap-field ap-span-2">
              <label class="ap-label">Meta Açıklama</label>
              <textarea class="ap-textarea" id="seo-page-desc" rows="2" placeholder="Bu sayfa hakkında kısa açıklama..."></textarea>
              <span class="ap-hint">Önerilen: 150–160 karakter</span>
            </div>
            <div class="ap-field">
              <label class="ap-label">OG Başlık (isteğe bağlı)</label>
              <input type="text" class="ap-input" id="seo-page-og-title" placeholder="Farklı bir sosyal medya başlığı">
            </div>
          <div class="ap-field">
            <label class="ap-label">OG Görsel (isteğe bağlı)</label>
            <div class="ap-dz ap-dz-landscape ap-dz-sm" id="seo-page-og-img-dz" data-dims="1200×630px · Sayfa OG Görseli"></div>
          </div>
            <div class="ap-field ap-span-2">
              <label class="ap-label">Anahtar Kelimeler</label>
              <input type="text" class="ap-input" id="seo-page-keywords" placeholder="game localization, Turkish, voice-over, ...">
              <span class="ap-hint">Virgülle ayır. Modern SEO'da zorunlu değil ama isteğe bağlı.</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Teknik -->
      <div class="ap-card">
        <div class="ap-card-head">
          <div class="ap-card-head-info">
            <h3><i class="fa-light fa-code" style="color:var(--adm-accent);margin-right:7px;"></i>Teknik SEO</h3>
            <p>Doğrulama kodları ve script'ler</p>
          </div>
        </div>
        <div class="ap-grid-2" style="gap:14px;">
          <div class="ap-field">
            <label class="ap-label">Google Analytics ID</label>
            <input type="text" class="ap-input" id="seo-ga-id" placeholder="G-XXXXXXXXXX">
          </div>
          <div class="ap-field">
            <label class="ap-label">Google Tag Manager ID</label>
            <input type="text" class="ap-input" id="seo-gtm-id" placeholder="GTM-XXXXXXX">
          </div>
          <div class="ap-field">
            <label class="ap-label">Google Search Console Kodu</label>
            <input type="text" class="ap-input" id="seo-gsc" placeholder="google-site-verification=...">
          </div>
          <div class="ap-field ap-span-2">
            <label class="ap-label">Ek &lt;head&gt; Kodu (isteğe bağlı)</label>
            <textarea class="ap-textarea" id="seo-head-code" rows="4" placeholder="&lt;!-- Custom scripts or tracking codes --&gt;"></textarea>
          </div>
        </div>
      </div>

      <div class="ap-save-bar">
        <button type="button" class="ap-btn ap-btn-primary" id="seo-save-btn">
          <i class="fa-light fa-floppy-disk"></i> Kaydet
        </button>
      </div>
    </section>
  </main>
</div>

<div class="ap-toast" id="seo-toast"><i class="fa-light fa-check"></i> <span>Kaydedildi</span></div>

<script>
(function () {
  var BASE_KEY = 'adm-seo-v1';
  function getKey() { return window.admLang ? window.admLang.langKey(BASE_KEY) : BASE_KEY; }
  var KEY = BASE_KEY;
  function parse(s) { try { return JSON.parse(s); } catch (_) { return null; } }

  var pages = ['home', 'about', 'projects', 'services', 'indiesync', 'blog', 'team', 'contact'];
  var pageDefaults = {
    home:     { title:'23 Studios | Game Localization & Voice-Over Production', desc:'Professional game localization, voice-over production and LQA services for AAA and indie game studios. Turkish localization experts.', ogTitle:'', ogImg:'', keywords:'game localization, Turkish, voice-over, LQA, 23 Studios' },
    about:    { title:'About | 23 Studios', desc:'23 Studios — Turkish-first game localization since 2009. 700+ titles shipped. Native linguists, dedicated QA, and a passion for games.', ogTitle:'', ogImg:'', keywords:'about 23 Studios, game localization company, Turkish localization' },
    projects: { title:'Projects | 23 Studios', desc:'Explore our 700+ game localization projects spanning AAA and indie titles across all major platforms.', ogTitle:'', ogImg:'', keywords:'game projects, portfolio, localization' },
    services: { title:'Services | 23 Studios', desc:'Full-service game localization: text translation, voice-over production, LQA, project management, marketing localization, cultural consultation.', ogTitle:'', ogImg:'', keywords:'game localization services, voice-over, LQA' },
    indiesync: { title:'IndieSync | Indie Game Localization | 23 Studios', desc:'AAA-quality game localization for indie studios. Flexible pricing, dedicated team, Turkish & multi-language support.', ogTitle:'', ogImg:'', keywords:'indie game localization, IndieSync, indie studio' },
    blog:     { title:'Blog | 23 Studios — Insights & Industry News', desc:'Industry insights, case studies and tips from the 23 Studios localization team.', ogTitle:'', ogImg:'', keywords:'game localization blog, tips, industry news' },
    team:     { title:'Team | 23 Studios', desc:'Meet the 23 Studios team — native Turkish gamers and language professionals behind your game\'s localization.', ogTitle:'', ogImg:'', keywords:'23 Studios team, localization experts, Turkish' },
    contact:  { title:'Contact | 23 Studios', desc:'Get in touch with 23 Studios to discuss your game localization project. We respond within 24 hours.', ogTitle:'', ogImg:'', keywords:'contact 23 Studios, game localization quote' }
  };

  function defaultState() {
    var s = {
      siteName:    '23 Studios',
      canonical:   'https://23studios.org/',
      defaultDesc: 'Professional game localization, voice-over production and LQA services for AAA and indie game studios. Turkish localization experts.',
      ogImage:    '',
      ogImageSrc: '',
      gaId:        '',
      gtmId:       '',
      gsc:         '',
      headCode:    '',
      pages:       {}
    };
    pages.forEach(function (p) { s.pages[p] = Object.assign({}, pageDefaults[p]); });
    return s;
  }

  function load() {
    var s = parse(localStorage.getItem(getKey()));
    if (!s) return defaultState();
    var ds = defaultState();
    ds = Object.assign(ds, s);
    pages.forEach(function (p) {
      ds.pages[p] = Object.assign({}, pageDefaults[p], (s.pages && s.pages[p]) || {});
    });
    return ds;
  }

  var state = load();
  var currentPage = 'home';

  function persist() { localStorage.setItem(getKey(), JSON.stringify(state)); if (window.admApi) window.admApi.saveSection(getKey(), state); }

  function toast(msg) {
    var el = document.getElementById('seo-toast');
    if (msg) el.querySelector('span').textContent = msg;
    el.classList.add('is-visible');
    setTimeout(function () { el.classList.remove('is-visible'); }, 2200);
  }

  /* Global OG görsel dropzone */
  var globalOgDz = null;
  /* Sayfa OG görseli dropzone'ları (sayfa başına) */
  var pageOgDzMap = {};

  function renderGeneral() {
    document.getElementById('seo-site-name').value    = state.siteName || '';
    document.getElementById('seo-canonical').value    = state.canonical || '';
    document.getElementById('seo-default-desc').value = state.defaultDesc || '';
    document.getElementById('seo-ga-id').value        = state.gaId || '';
    document.getElementById('seo-gtm-id').value     = state.gtmId || '';
    document.getElementById('seo-gsc').value          = state.gsc || '';
    document.getElementById('seo-head-code').value    = state.headCode || '';
    /* Global OG dropzone */
    if (!globalOgDz) {
      var ogEl = document.getElementById('seo-og-image-dz');
      if (ogEl) globalOgDz = makeAdminDz(ogEl, {
        dims: '1200×630px · JPG/PNG · Sosyal Medya',
        onChange: function (fn, src) {
          state.ogImage    = fn ? ('assets/img/' + fn) : '';
          state.ogImageSrc = src || '';
        }
      });
    }
    if (globalOgDz && state.ogImageSrc) globalOgDz.setPreview(state.ogImageSrc);
  }

  function renderPageFields() {
    var pg = state.pages[currentPage] || {};
    document.getElementById('seo-page-title').value    = pg.title || '';
    document.getElementById('seo-page-desc').value     = pg.desc || '';
    document.getElementById('seo-page-og-title').value = pg.ogTitle || '';
    document.getElementById('seo-page-keywords').value = pg.keywords || '';
    /* Sayfa OG dropzone */
    var dzEl = document.getElementById('seo-page-og-img-dz');
    if (dzEl && !pageOgDzMap[currentPage]) {
      pageOgDzMap[currentPage] = makeAdminDz(dzEl, {
        dims: '1200×630px · Sayfa OG Görseli',
        onChange: function (fn, src) {
          if (!state.pages[currentPage]) state.pages[currentPage] = {};
          state.pages[currentPage].ogImg    = fn ? ('assets/img/' + fn) : '';
          state.pages[currentPage].ogImgSrc = src || '';
        }
      });
    } else if (dzEl && pageOgDzMap[currentPage]) {
      /* Dropzone zaten init edilmiş, önizlemeyi güncelle */
      if (pg.ogImgSrc) pageOgDzMap[currentPage].setPreview(pg.ogImgSrc);
      else pageOgDzMap[currentPage].clear();
    }
  }

  function readGeneral() {
    state.siteName    = document.getElementById('seo-site-name').value;
    state.canonical   = document.getElementById('seo-canonical').value;
    state.defaultDesc = document.getElementById('seo-default-desc').value;
    state.gaId        = document.getElementById('seo-ga-id').value;
    state.gtmId       = document.getElementById('seo-gtm-id').value;
    state.gsc         = document.getElementById('seo-gsc').value;
    state.headCode    = document.getElementById('seo-head-code').value;
  }

  function readPageFields() {
    state.pages[currentPage] = Object.assign(state.pages[currentPage] || {}, {
      title:    document.getElementById('seo-page-title').value,
      desc:     document.getElementById('seo-page-desc').value,
      ogTitle:  document.getElementById('seo-page-og-title').value,
      keywords: document.getElementById('seo-page-keywords').value
    });
  }

  /* Sayfa sekmeleri */
  document.querySelectorAll('[data-seo-page]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      readPageFields();
      currentPage = btn.getAttribute('data-seo-page');
      document.querySelectorAll('[data-seo-page]').forEach(function (b) { b.classList.remove('is-active'); });
      btn.classList.add('is-active');
      renderPageFields();
    });
  });

  document.getElementById('seo-save-btn').addEventListener('click', function () {
    readGeneral();
    readPageFields();
    persist();
    toast();
  });


  renderGeneral();
  renderPageFields();
  if (window.admApi) { window.admApi.loadSection(getKey()).then(function(d) { if (d) { state = Object.assign(defaultState(), d); renderGeneral(); renderPageFields(); } }); }

  /* Dil değişimi */
  window.addEventListener('adm-lang-beforesave', function () { readGeneral(); readPageFields(); persist(); });
  window.addEventListener('adm-langchange', function () {
    if (window.admApi) { window.admApi.loadSection(getKey()).then(function(d) { state = d ? Object.assign(defaultState(), d) : defaultState(); renderGeneral(); renderPageFields(); }); }
    else { state = load(); renderGeneral(); renderPageFields(); }
  });
})();
</script>

</body>
</html>
