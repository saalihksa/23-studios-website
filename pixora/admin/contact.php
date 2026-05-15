<!doctype html>
<html class="no-js" lang="tr">
<head>
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <title>İletişim | 23 Studios Admin</title>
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

  <!-- ─── Sidebar ────────────────────────────────────────── -->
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
        <li><a href="contact" class="active"><i class="fa-light fa-envelope"></i> İletişim</a></li>
      </ul>
      <h6 class="px-admin-nav-title mt-30">Genel Ayarlar</h6>
      <ul>
        <li><a href="navigation"><i class="fa-light fa-bars"></i> Navbar</a></li>
        <li><a href="footer"><i class="fa-light fa-border-bottom"></i> Footer</a></li>
        <li><a href="seo"><i class="fa-light fa-magnifying-glass-chart"></i> SEO / Meta</a></li>
      </ul>
    </nav>
  </aside>

  <!-- ─── Ana içerik ──────────────────────────────────────── -->
  <main class="px-admin-main">
    <header class="px-admin-topbar">
      <div class="px-admin-topbar-left">
        <h1 class="px-admin-page-title">İletişim</h1>
        <p class="px-admin-page-subtitle">İletişim sayfasının tüm bölümlerini yönet.</p>
      </div>
      <div class="px-admin-topbar-right" style="display:flex;align-items:center;gap:10px;">
        <a href="../contact" target="_blank" class="ap-preview-link">
          <i class="fa-light fa-arrow-up-right-from-square"></i> Sayfayı Aç
        </a>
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

      <!-- Hero Bölümü -->
      <div class="ap-card">
        <div class="ap-card-head">
          <div class="ap-card-head-info">
            <h3><i class="fa-light fa-sparkles" style="color:var(--adm-accent);margin-right:7px;"></i>Hero Bölümü</h3>
            <p>Sayfanın üst kısmındaki büyük başlık alanı</p>
          </div>
        </div>
        <div class="ap-grid-2" style="gap:14px;">
          <div class="ap-field">
            <label class="ap-label">Alt Etiket (küçük)</label>
            <input type="text" class="ap-input" id="ct-hero-label" placeholder="contact us">
            <span class="ap-hint">Başlığın üstündeki küçük etiket metni</span>
          </div>
          <div class="ap-field">
            <label class="ap-label">Scroll Link Metni</label>
            <input type="text" class="ap-input" id="ct-hero-scroll-text" placeholder="Scroll to explore">
          </div>
          <div class="ap-field ap-span-2">
            <label class="ap-label">Ana Başlık</label>
            <input type="text" class="ap-input" id="ct-hero-title" placeholder="Let's Talk About Your Next Project">
          </div>
          <div class="ap-field ap-span-2">
            <label class="ap-label">Açıklama Paragrafı</label>
            <textarea class="ap-textarea" id="ct-hero-desc" rows="3" placeholder="Ready to bring your game to Turkish players? Get in touch with our team..."></textarea>
          </div>
        </div>
      </div>

      <!-- İletişim Bilgileri -->
      <div class="ap-card">
        <div class="ap-card-head">
          <div class="ap-card-head-info">
            <h3><i class="fa-light fa-address-card" style="color:var(--adm-accent);margin-right:7px;"></i>İletişim Bilgileri</h3>
            <p>E-posta, telefon, adres</p>
          </div>
        </div>

        <div class="ap-contact-info-item">
          <div class="ap-contact-info-icon"><i class="fa-light fa-envelope"></i></div>
          <div class="ap-field" style="flex:1;">
            <label class="ap-label">E-posta</label>
            <input type="email" class="ap-input" id="ct-email" placeholder="info@23studios.org">
          </div>
        </div>
        <div class="ap-contact-info-item">
          <div class="ap-contact-info-icon"><i class="fa-light fa-phone"></i></div>
          <div class="ap-field" style="flex:1;">
            <label class="ap-label">Telefon</label>
            <input type="text" class="ap-input" id="ct-phone" placeholder="+90 555 123 45 67">
          </div>
        </div>
        <div class="ap-contact-info-item">
          <div class="ap-contact-info-icon"><i class="fa-light fa-location-dot"></i></div>
          <div class="ap-field" style="flex:1;">
            <label class="ap-label">Adres</label>
            <input type="text" class="ap-input" id="ct-address" placeholder="Istanbul, Turkey">
          </div>
        </div>
        <div class="ap-contact-info-item">
          <div class="ap-contact-info-icon"><i class="fa-brands fa-google"></i></div>
          <div class="ap-field" style="flex:1;">
            <label class="ap-label">Google Maps URL</label>
            <input type="url" class="ap-input" id="ct-maps" placeholder="https://www.google.com/maps/...">
            <span class="ap-hint">Harita iframe için embed URL</span>
          </div>
        </div>

        <div class="ap-divider"></div>
        <div class="ap-section-label">Yanıt Süresi Bilgisi</div>
        <div class="ap-field">
          <label class="ap-label">Destek Metni</label>
          <input type="text" class="ap-input" id="ct-response-text" placeholder="We aim to respond within 24 hours">
        </div>
      </div>

      <!-- Form Etiketleri -->
      <div class="ap-card">
        <div class="ap-card-head">
          <div class="ap-card-head-info">
            <h3><i class="fa-light fa-input-text" style="color:var(--adm-accent);margin-right:7px;"></i>İletişim Formu</h3>
            <p>Form başlığı ve alan etiketleri</p>
          </div>
        </div>
        <div class="ap-grid-2" style="gap:14px;">
          <div class="ap-field ap-span-2">
            <label class="ap-label">Form Başlığı</label>
            <input type="text" class="ap-input" id="ct-form-title" placeholder="Send a Message">
          </div>
          <div class="ap-field">
            <label class="ap-label">Ad Soyad Etiketi</label>
            <input type="text" class="ap-input" id="ct-form-name-label" placeholder="Full name*">
          </div>
          <div class="ap-field">
            <label class="ap-label">E-posta Etiketi</label>
            <input type="text" class="ap-input" id="ct-form-email-label" placeholder="Email address*">
          </div>
          <div class="ap-field">
            <label class="ap-label">Şirket Etiketi</label>
            <input type="text" class="ap-input" id="ct-form-company-label" placeholder="Company / Studio">
          </div>
          <div class="ap-field">
            <label class="ap-label">Mesaj Etiketi</label>
            <input type="text" class="ap-input" id="ct-form-msg-label" placeholder="Project Details / How Can We Help You*">
          </div>
          <div class="ap-field">
            <label class="ap-label">Gönder Butonu</label>
            <input type="text" class="ap-input" id="ct-form-submit-text" placeholder="Send Message">
          </div>
        </div>
      </div>

      <!-- Kaydet çubuğu -->
      <div class="ap-save-bar">
        <button type="button" class="ap-btn ap-btn-primary" id="ct-save-btn">
          <i class="fa-light fa-floppy-disk"></i> Kaydet
        </button>
      </div>
    </section>
  </main>
</div>

<div class="ap-toast" id="ct-toast"><i class="fa-light fa-check"></i> <span>Kaydedildi</span></div>

<script>
(function () {
  var BASE_KEY = 'adm-contact-v1';
  function getKey() { return window.admLang ? window.admLang.langKey(BASE_KEY) : BASE_KEY; }
  var KEY = BASE_KEY;
  function parse(s) { try { return JSON.parse(s); } catch (_) { return null; } }

  function defaultState() {
    return {
      heroLabel:        'contact us',
      heroScrollText:   'Scroll to explore',
      heroTitle:        'Looking for an experienced localization partner for your game?',
      heroDesc:         "Got a quest for us or just need some intel on a quote?<br> Reach out to us and let's get your project moving!",
      email:            'info@23studios.org',
      phone:            '+90 555 123 45 67',
      address:          'Istanbul, Turkey',
      maps:             '',
      responseText:     "We'll get back to you as soon as possible!",
      formTitle:        'Send a Message',
      formNameLabel:    'Your Name',
      formEmailLabel:   'Your E-mail',
      formCompanyLabel: 'Company / Studio',
      formMsgLabel:     'Your Message',
      formSubmitText:   'Send Message'
    };
  }

  function load() {
    var s = parse(localStorage.getItem(getKey()));
    if (!s) return defaultState();
    return Object.assign(defaultState(), s);
  }

  var state = load();

  var fields = {
    heroLabel:        'ct-hero-label',
    heroScrollText:   'ct-hero-scroll-text',
    heroTitle:        'ct-hero-title',
    heroDesc:         'ct-hero-desc',
    email:            'ct-email',
    phone:            'ct-phone',
    address:          'ct-address',
    maps:             'ct-maps',
    responseText:     'ct-response-text',
    formTitle:        'ct-form-title',
    formNameLabel:    'ct-form-name-label',
    formEmailLabel:   'ct-form-email-label',
    formCompanyLabel: 'ct-form-company-label',
    formMsgLabel:     'ct-form-msg-label',
    formSubmitText:   'ct-form-submit-text'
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
    var el = document.getElementById('ct-toast');
    el.querySelector('span').textContent = msg || 'Kaydedildi';
    el.style.background = isErr ? '#dc2626' : '';
    el.querySelector('i').className = isErr ? 'fa-light fa-triangle-exclamation' : 'fa-light fa-check';
    el.classList.add('is-visible');
    setTimeout(function () { el.classList.remove('is-visible'); el.style.background = ''; el.querySelector('i').className = 'fa-light fa-check'; }, 2200);
  }

  function render() {
    Object.keys(fields).forEach(function (key) {
      var el = document.getElementById(fields[key]);
      if (el) el.value = state[key] || '';
    });
  }

  function readAll() {
    Object.keys(fields).forEach(function (key) {
      var el = document.getElementById(fields[key]);
      if (el) state[key] = el.value;
    });
  }

  document.getElementById('ct-save-btn').addEventListener('click', function () {
    var btn = this;
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-light fa-spinner fa-spin"></i> Kaydediliyor…';
    readAll();
    persist(function (ok) {
      btn.disabled = false;
      btn.innerHTML = '<i class="fa-light fa-floppy-disk"></i> Kaydet';
      if (ok) { toast('Kaydedildi ✓'); }
      else    { toast('Kayıt hatası!', true); }
    });
  });

  render();
  if (window.admApi) { window.admApi.loadSection(getKey()).then(function(d) { if (d) { state = Object.assign(defaultState(), d); render(); } }); }

  /* Dil değişimi */
  window.addEventListener('adm-lang-beforesave', function () { readAll(); persist(); });
  window.addEventListener('adm-langchange', function () {
    if (window.admApi) { window.admApi.loadSection(getKey()).then(function(d) { state = d ? Object.assign(defaultState(), d) : defaultState(); render(); }); }
    else { state = load(); render(); }
  });
})();
</script>

</body>
</html>
