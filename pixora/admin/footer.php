<!doctype html>
<html class="no-js" lang="tr">
<head>
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <title>Footer | 23 Studios Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="shortcut icon" type="image/x-icon" href="../assets/img/logo/favicon.png">
  <link rel="stylesheet" href="../assets/css/bootstrap.css">
  <link rel="stylesheet" href="../assets/css/main.css">
  <link rel="stylesheet" href="../assets/css/font-awesome-pro.css">
  <link rel="stylesheet" href="../assets/css/spacing.css">
  <link rel="stylesheet" href="../assets/css/admin-panel.css">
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
        <li><a href="footer" class="active"><i class="fa-light fa-border-bottom"></i> Footer</a></li>
        <li><a href="seo"><i class="fa-light fa-magnifying-glass-chart"></i> SEO / Meta</a></li>
      </ul>
    </nav>
  </aside>

  <main class="px-admin-main">
    <header class="px-admin-topbar">
      <div class="px-admin-topbar-left">
        <h1 class="px-admin-page-title">Footer</h1>
        <p class="px-admin-page-subtitle">Footer başlığı, hızlı linkler, iletişim ve marquee bandını düzenle.</p>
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

      <div class="ap-grid-2" style="align-items:start;">

        <!-- Sol Kolon -->
        <div class="ap-card">
          <div class="ap-card-head">
            <div class="ap-card-head-info">
              <h3><i class="fa-light fa-align-left" style="color:var(--adm-accent);margin-right:7px;"></i>Sol Alan</h3>
              <p>Slogan ve sosyal medya</p>
            </div>
          </div>
          <div class="ap-field" style="margin-bottom:14px;">
            <label class="ap-label">Footer Sloganı</label>
            <input type="text" class="ap-input" id="ft-slogan" placeholder="Making games speak Turkish">
          </div>
          <div class="ap-section-label">Sosyal Medya Linkleri</div>
          <div style="display:flex;flex-direction:column;gap:10px;">
            <div class="ap-field">
              <label class="ap-label"><i class="fa-brands fa-instagram" style="margin-right:5px;"></i>Instagram</label>
              <input type="url" class="ap-input" id="ft-instagram" placeholder="https://www.instagram.com/23studiostr/">
            </div>
            <div class="ap-field">
              <label class="ap-label"><i class="fa-brands fa-linkedin" style="margin-right:5px;"></i>LinkedIn</label>
              <input type="url" class="ap-input" id="ft-linkedin" placeholder="https://www.linkedin.com/company/23-studios">
            </div>
            <div class="ap-field">
              <label class="ap-label"><i class="fa-brands fa-x-twitter" style="margin-right:5px;"></i>X (Twitter)</label>
              <input type="url" class="ap-input" id="ft-twitter" placeholder="https://x.com/23StudiosTR">
            </div>
          </div>
        </div>

        <!-- Hızlı Linkler -->
        <div class="ap-card">
          <div class="ap-card-head">
            <div class="ap-card-head-info">
              <h3><i class="fa-light fa-link" style="color:var(--adm-accent);margin-right:7px;"></i>Hızlı Linkler</h3>
              <p>Footer orta kolonundaki navigasyon</p>
            </div>
          </div>
          <div class="ap-grid-2" style="gap:10px;">
            <div class="ap-field"><label class="ap-label">Home</label><input type="text" class="ap-input" id="ft-ql-home" value="" placeholder="index"></div>
            <div class="ap-field"><label class="ap-label">About Us</label><input type="text" class="ap-input" id="ft-ql-about" value="about" placeholder="about"></div>
            <div class="ap-field"><label class="ap-label">Services</label><input type="text" class="ap-input" id="ft-ql-services" value="services" placeholder="services"></div>
            <div class="ap-field"><label class="ap-label">Projects</label><input type="text" class="ap-input" id="ft-ql-projects" value="projects" placeholder="projects"></div>
            <div class="ap-field"><label class="ap-label">Team</label><input type="text" class="ap-input" id="ft-ql-team" value="team" placeholder="team"></div>
            <div class="ap-field"><label class="ap-label">Blog</label><input type="text" class="ap-input" id="ft-ql-blog" value="blog" placeholder="blog"></div>
            <div class="ap-field"><label class="ap-label">Contact</label><input type="text" class="ap-input" id="ft-ql-contact" value="contact" placeholder="contact"></div>
          </div>
        </div>

      </div>

      <!-- İletişim Bilgileri -->
      <div class="ap-card">
        <div class="ap-card-head">
          <div class="ap-card-head-info">
            <h3><i class="fa-light fa-address-card" style="color:var(--adm-accent);margin-right:7px;"></i>Footer İletişim Bilgileri</h3>
            <p>Footer sağ kolonundaki iletişim detayları</p>
          </div>
        </div>
        <div class="ap-grid-2" style="gap:14px;">
          <div class="ap-field">
            <label class="ap-label">E-posta</label>
            <input type="email" class="ap-input" id="ft-email" placeholder="info@23studios.org">
          </div>
          <div class="ap-field">
            <label class="ap-label">Telefon</label>
            <input type="text" class="ap-input" id="ft-phone" placeholder="+90 555 123 45 67">
          </div>
          <div class="ap-field ap-span-2">
            <label class="ap-label">Adres</label>
            <input type="text" class="ap-input" id="ft-address" placeholder="Istanbul, Turkey">
          </div>
        </div>
      </div>

      <!-- Alt bant -->
      <div class="ap-card">
        <div class="ap-card-head">
          <div class="ap-card-head-info">
            <h3><i class="fa-light fa-copyright" style="color:var(--adm-accent);margin-right:7px;"></i>Alt Bant</h3>
            <p>Copyright metni ve marquee bandı</p>
          </div>
        </div>
        <div class="ap-grid-2" style="gap:14px;">
          <div class="ap-field">
            <label class="ap-label">Hızlı Linkler Başlığı</label>
            <input type="text" class="ap-input" id="ft-ql-label" placeholder="Quick links">
          </div>
          <div class="ap-field">
            <label class="ap-label">İletişim Sütunu Başlığı</label>
            <input type="text" class="ap-input" id="ft-contact-label" placeholder="Contact">
          </div>
          <div class="ap-field">
            <label class="ap-label">Copyright Metni</label>
            <input type="text" class="ap-input" id="ft-copyright" placeholder="23 Studios">
          </div>
          <div class="ap-field">
            <label class="ap-label">Hukuki Metin (isteğe bağlı)</label>
            <input type="text" class="ap-input" id="ft-legal" placeholder="All rights reserved.">
          </div>
          <div class="ap-field ap-span-2">
            <label class="ap-label">Marquee Kaydırma Metinleri (virgülle ayır)</label>
            <input type="text" class="ap-input" id="ft-marquee" placeholder="Game Localization, Voice-Over Production, ...">
            <span class="ap-hint">Footer üstündeki kayan metin bandında gösterilir.</span>
          </div>
        </div>
      </div>

      <div class="ap-save-bar">
        <button type="button" class="ap-btn ap-btn-primary" id="ft-save-btn">
          <i class="fa-light fa-floppy-disk"></i> Kaydet
        </button>
      </div>
    </section>
  </main>
</div>

<div class="ap-toast" id="ft-toast"><i class="fa-light fa-check"></i> <span>Kaydedildi</span></div>

<script>
(function () {
  var BASE_KEY = 'adm-footer-v1';
  function getKey() { return window.admLang ? window.admLang.langKey(BASE_KEY) : BASE_KEY; }
  var KEY = BASE_KEY;
  function parse(s) { try { return JSON.parse(s); } catch (_) { return null; } }

  function defaultState() {
    return {
      slogan:        'Bridging games and cultures worldwide',
      instagram:     'https://www.instagram.com/23studiostr/',
      linkedin:      'https://www.linkedin.com/company/23-studios',
      twitter:       'https://x.com/23StudiosTR',
      qlLabel:       'Quick links',
      contactLabel:  'Contact',
      qlHome:        '',
      qlAbout:       'about',
      qlServices:    'services',
      qlProjects:    'projects',
      qlTeam:        'team',
      qlBlog:        'blog',
      qlContact:     'contact',
      email:         'info@23studios.org',
      phone:         '+90 555 123 45 67',
      address:       'Istanbul, Turkey',
      copyright:     '23 Studios',
      legal:         'All rights reserved.',
      marquee:       'Game Localization, Voice-Over Production, Localization QA, Cultural Adaptation, Marketing Localization, Audio Production, Turkish Localization, 16+ Years Experience, 900+ Games Localized, Multilingual Localization'
    };
  }

  function load() {
    var s = parse(localStorage.getItem(getKey()));
    return s ? Object.assign(defaultState(), s) : defaultState();
  }

  var state = load();
  var fieldMap = {
    slogan:        'ft-slogan',
    instagram:     'ft-instagram',
    linkedin:      'ft-linkedin',
    twitter:       'ft-twitter',
    qlLabel:       'ft-ql-label',
    contactLabel:  'ft-contact-label',
    qlHome:        'ft-ql-home',
    qlAbout:       'ft-ql-about',
    qlServices:    'ft-ql-services',
    qlProjects:    'ft-ql-projects',
    qlTeam:        'ft-ql-team',
    qlBlog:        'ft-ql-blog',
    qlContact:     'ft-ql-contact',
    email:         'ft-email',
    phone:         'ft-phone',
    address:       'ft-address',
    copyright:     'ft-copyright',
    legal:         'ft-legal',
    marquee:       'ft-marquee'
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
    var el = document.getElementById('ft-toast');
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
  }

  function readAll() {
    Object.keys(fieldMap).forEach(function (key) {
      var el = document.getElementById(fieldMap[key]);
      if (el) state[key] = el.value;
    });
  }

  document.getElementById('ft-save-btn').addEventListener('click', function () {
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

  /* Dil değişimi */
  window.addEventListener('adm-lang-beforesave', function () { readAll(); persist(); });
  window.addEventListener('adm-langchange', function () {
    if (window.admApi) { window.admApi.loadSection(getKey()).then(function(d) { state = d ? Object.assign(defaultState(), d) : defaultState(); render(); }); }
    else { state = load(); render(); }
  });

  render();
  if (window.admApi) { window.admApi.loadSection(getKey()).then(function(d) { if (d) { state = Object.assign(defaultState(), d); render(); } }); }
})();
</script>

</body>
</html>
