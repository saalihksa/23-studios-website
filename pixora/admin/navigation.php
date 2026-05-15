<!doctype html>
<html class="no-js" lang="tr">
<head>
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <title>Navbar | 23 Studios Admin</title>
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
        <li><a href="navigation" class="active"><i class="fa-light fa-bars"></i> Navbar</a></li>
        <li><a href="footer"><i class="fa-light fa-border-bottom"></i> Footer</a></li>
        <li><a href="seo"><i class="fa-light fa-magnifying-glass-chart"></i> SEO / Meta</a></li>
      </ul>
    </nav>
  </aside>

  <main class="px-admin-main">
    <header class="px-admin-topbar">
      <div class="px-admin-topbar-left">
        <h1 class="px-admin-page-title">Navbar</h1>
        <p class="px-admin-page-subtitle">Logo, menü linkleri ve offcanvas panelini düzenle.</p>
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

      <!-- Menü İsimleri -->
      <div class="ap-card">
        <div class="ap-card-head">
          <div class="ap-card-head-info">
            <h3><i class="fa-light fa-bars-staggered" style="color:var(--adm-accent);margin-right:7px;"></i>Menü İsimleri</h3>
            <p>Navbar'da görünen menü linklerinin metinlerini düzenleyin. Her sayfa için farklı isim tanımlayabilirsiniz.</p>
          </div>
        </div>
        <div class="ap-grid-2" style="gap:14px;">
          <div class="ap-field">
            <label class="ap-label">Home / Anasayfa</label>
            <input type="text" class="ap-input" id="nav-label-home" placeholder="Home">
          </div>
          <div class="ap-field">
            <label class="ap-label">About / Hakkımızda</label>
            <input type="text" class="ap-input" id="nav-label-about" placeholder="About">
          </div>
          <div class="ap-field">
            <label class="ap-label">Services / Hizmetler</label>
            <input type="text" class="ap-input" id="nav-label-services" placeholder="Services">
          </div>
          <div class="ap-field">
            <label class="ap-label">Projects / Projeler</label>
            <input type="text" class="ap-input" id="nav-label-projects" placeholder="Projects">
          </div>
          <div class="ap-field">
            <label class="ap-label">Indie Sync</label>
            <input type="text" class="ap-input" id="nav-label-indiesync" placeholder="Indie Sync">
          </div>
          <div class="ap-field">
            <label class="ap-label">Team / Ekip</label>
            <input type="text" class="ap-input" id="nav-label-team" placeholder="Team">
          </div>
          <div class="ap-field">
            <label class="ap-label">Blog</label>
            <input type="text" class="ap-input" id="nav-label-blog" placeholder="Blog">
          </div>
          <div class="ap-field">
            <label class="ap-label">Contact / İletişim</label>
            <input type="text" class="ap-input" id="nav-label-contact" placeholder="Contact">
          </div>
        </div>
      </div>

      <!-- Offcanvas -->
      <div class="ap-card">
        <div class="ap-card-head">
          <div class="ap-card-head-info">
            <h3><i class="fa-light fa-panel-ews" style="color:var(--adm-accent);margin-right:7px;"></i>Offcanvas Panel</h3>
            <p>Yan panel açıldığında gösterilen içerik</p>
          </div>
        </div>
        <div class="ap-grid-2" style="gap:14px;">
          <div class="ap-field">
            <label class="ap-label">Karşılama Başlığı</label>
            <input type="text" class="ap-input" id="nav-oc-greeting" placeholder="Hello there!">
          </div>
          <div class="ap-field">
            <label class="ap-label">CTA Butonu Metni</label>
            <input type="text" class="ap-input" id="nav-oc-cta-text" placeholder="Get in touch">
          </div>
          <div class="ap-field ap-span-2">
            <label class="ap-label">Giriş Paragrafı</label>
            <textarea class="ap-textarea" id="nav-oc-lead" rows="2" placeholder="We are 23 Studios..."></textarea>
          </div>
          <div class="ap-field ap-span-2">
            <label class="ap-label">Açıklama Paragrafı</label>
            <textarea class="ap-textarea" id="nav-oc-desc" rows="2" placeholder="Lokalizasyon hizmetleri..."></textarea>
          </div>
          <div class="ap-field ap-span-2">
            <label class="ap-label">Özellik Listesi (her satıra bir madde)</label>
            <textarea class="ap-textarea" id="nav-oc-features" rows="5" placeholder="700+ Games Localized&#10;15+ Years Experience&#10;..."></textarea>
          </div>
        </div>

        <div class="ap-section-label" style="margin-top:16px;">İletişim Bilgileri</div>
        <div class="ap-grid-2" style="gap:14px;">
          <div class="ap-field">
            <label class="ap-label">E-posta</label>
            <input type="email" class="ap-input" id="nav-oc-email" placeholder="info@23studios.org">
          </div>
          <div class="ap-field">
            <label class="ap-label">Telefon</label>
            <input type="text" class="ap-input" id="nav-oc-phone" placeholder="+90 555 123 45 67">
          </div>
        </div>

        <div class="ap-section-label" style="margin-top:16px;">Sosyal Medya</div>
        <div class="ap-grid-2" style="gap:14px;">
          <div class="ap-field">
            <label class="ap-label"><i class="fa-brands fa-instagram" style="margin-right:5px;"></i>Instagram</label>
            <input type="url" class="ap-input" id="nav-oc-instagram" placeholder="https://www.instagram.com/23studiostr/">
          </div>
          <div class="ap-field">
            <label class="ap-label"><i class="fa-brands fa-linkedin" style="margin-right:5px;"></i>LinkedIn</label>
            <input type="url" class="ap-input" id="nav-oc-linkedin" placeholder="https://www.linkedin.com/company/23-studios">
          </div>
          <div class="ap-field">
            <label class="ap-label"><i class="fa-brands fa-x-twitter" style="margin-right:5px;"></i>X (Twitter)</label>
            <input type="url" class="ap-input" id="nav-oc-twitter" placeholder="https://x.com/23StudiosTR">
          </div>
        </div>
      </div>

      <div class="ap-save-bar">
        <button type="button" class="ap-btn ap-btn-primary" id="nav-save-btn">
          <i class="fa-light fa-floppy-disk"></i> Kaydet
        </button>
      </div>
    </section>
  </main>
</div>

<div class="ap-toast" id="nav-toast"><i class="fa-light fa-check"></i> <span>Kaydedildi</span></div>

<script>
(function () {
  var BASE_KEY = 'adm-nav-v1';
  function getKey() { return window.admLang ? window.admLang.langKey(BASE_KEY) : BASE_KEY; }
  var KEY = BASE_KEY;
  function parse(s) { try { return JSON.parse(s); } catch (_) { return null; } }

  function defaultState() {
    return {
      navLabels: {
        home:     'Home',
        about:    'About',
        services: 'Services',
        projects: 'Projects',
        indiesync:'Indie Sync',
        team:     'Team',
        blog:     'Blog',
        contact:  'Contact'
      },
      ocGreeting:   'Hello there!',
      ocCtaText:    'Get in touch',
      ocLead:       'We are 23 Studios — Turkey\'s premier game localization studio.',
      ocDesc:       'From AAA titles to indie gems, we bring your game to Turkish players with quality that exceeds expectations.',
      ocFeatures:   '914+ Games Localized\n16+ Years Experience\nNative Turkish Gamers\nMultilingual Localization\nFull-Service Studio',
      ocEmail:      'info@23studios.org',
      ocPhone:      '+90 555 123 45 67',
      ocInstagram:  'https://www.instagram.com/23studiostr/',
      ocLinkedin:   'https://www.linkedin.com/company/23-studios',
      ocTwitter:    'https://x.com/23StudiosTR'
    };
  }

  function load() {
    var s = parse(localStorage.getItem(getKey()));
    var st = s ? Object.assign(defaultState(), s) : defaultState();
    if (s && s.navLabels && typeof s.navLabels === 'object') {
      st.navLabels = Object.assign({}, defaultState().navLabels, s.navLabels);
    }
    return st;
  }

  var state = load();
  var fieldMap = {
    ocGreeting:   'nav-oc-greeting',
    ocCtaText:    'nav-oc-cta-text',
    ocLead:       'nav-oc-lead',
    ocDesc:       'nav-oc-desc',
    ocFeatures:   'nav-oc-features',
    ocEmail:      'nav-oc-email',
    ocPhone:      'nav-oc-phone',
    ocInstagram:  'nav-oc-instagram',
    ocLinkedin:   'nav-oc-linkedin',
    ocTwitter:    'nav-oc-twitter'
  };
  var navLabelMap = {
    home:     'nav-label-home',
    about:    'nav-label-about',
    services: 'nav-label-services',
    projects: 'nav-label-projects',
    indiesync:'nav-label-indiesync',
    team:     'nav-label-team',
    blog:     'nav-label-blog',
    contact:  'nav-label-contact'
  };

  function persist(onDone) {
    localStorage.setItem(getKey(), JSON.stringify(state));
    if (window.admApi) {
      window.admApi.saveSection(getKey(), state).then(function (ok) {
        if (onDone) onDone(ok !== false);
      });
    } else {
      if (onDone) onDone(true);
    }
  }

  function toast(msg, isErr) {
    var el = document.getElementById('nav-toast');
    el.querySelector('span').textContent = msg || 'Kaydedildi';
    el.style.background = isErr ? '#dc2626' : '';
    el.querySelector('i').className = isErr ? 'fa-light fa-triangle-exclamation' : 'fa-light fa-check';
    el.classList.add('is-visible');
    setTimeout(function () { el.classList.remove('is-visible'); el.style.background = ''; el.querySelector('i').className = 'fa-light fa-check'; }, 2200);
  }

  function render() {
    Object.keys(fieldMap).forEach(function (key) {
      var el = document.getElementById(fieldMap[key]);
      if (el) el.value = state[key] || '';
    });
    if (!state.navLabels) state.navLabels = {};
    Object.keys(navLabelMap).forEach(function (key) {
      var el = document.getElementById(navLabelMap[key]);
      if (el) el.value = (state.navLabels[key] || '');
    });
  }

  function readAll() {
    Object.keys(fieldMap).forEach(function (key) {
      var el = document.getElementById(fieldMap[key]);
      if (el) state[key] = el.value;
    });
    if (!state.navLabels) state.navLabels = {};
    Object.keys(navLabelMap).forEach(function (key) {
      var el = document.getElementById(navLabelMap[key]);
      if (el) state.navLabels[key] = el.value.trim();
    });
  }

  document.getElementById('nav-save-btn').addEventListener('click', function () {
    var btn = this;
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-light fa-spinner fa-spin"></i> Kaydediliyor…';
    readAll();
    persist(function (ok) {
      btn.disabled = false;
      btn.innerHTML = '<i class="fa-light fa-floppy-disk"></i> Kaydet';
      ok ? toast('Kaydedildi ✓') : toast('Kayıt hatası!', true);
    });
  });

  render();
  if (window.admApi) {
    window.admApi.loadSection(getKey()).then(function(d) {
      if (d) {
        state = Object.assign(defaultState(), d);
        if (d.navLabels && typeof d.navLabels === 'object') {
          state.navLabels = Object.assign({}, defaultState().navLabels, d.navLabels);
        }
        render();
      }
    });
  }

  /* Dil değişimi */
  window.addEventListener('adm-lang-beforesave', function () { readAll(); persist(); });
  window.addEventListener('adm-langchange', function () {
    if (window.admApi) {
      window.admApi.loadSection(getKey()).then(function(d) {
        state = d ? Object.assign(defaultState(), d) : defaultState();
        if (d && d.navLabels && typeof d.navLabels === 'object') {
          state.navLabels = Object.assign({}, defaultState().navLabels, d.navLabels);
        }
        render();
      });
    } else { state = load(); render(); }
  });
})();
</script>

</body>
</html>
