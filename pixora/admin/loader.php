<!doctype html>
<html class="no-js" lang="tr">
<head>
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <title>Loader Mesajları | 23 Studios Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="shortcut icon" type="image/x-icon" href="../assets/img/logo/favicon.png">
  <link rel="stylesheet" href="../assets/css/bootstrap.css">
  <link rel="stylesheet" href="../assets/css/main.css">
  <link rel="stylesheet" href="../assets/css/font-awesome-pro.css">
  <link rel="stylesheet" href="../assets/css/spacing.css">
  <link rel="stylesheet" href="../assets/css/admin-panel.css">
  <style>
    .ap-loader-lines .ap-textarea--loader {
      min-height: 52px;
      resize: vertical;
      line-height: 1.45;
    }
    .ap-loader-lines .ap-line-label {
      font-size: 10.5px;
      font-weight: 600;
      color: var(--adm-muted);
      letter-spacing: .04em;
      margin-top: 4px;
    }
    .ap-loader-lines .ap-line-label:first-of-type { margin-top: 0; }
  </style>
  <script src="../assets/js/admin-dropzone.js"></script>
  <script src="../assets/js/admin-lang.js"></script>
  <script src="../assets/js/admin-api.js"></script>
</head>
<body class="px-admin-body">

<div class="px-admin-layout">

  <aside class="px-admin-sidebar">
    <div class="px-admin-brand">
      <a href="index" class="px-admin-brand-link"><img src="../assets/img/logo/logo-orange.png" alt="23 Studios" class="px-admin-logo-img"></a>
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
        <li><a href="loader" class="active"><i class="fa-light fa-spinner"></i> Loader Mesajları</a></li>
        <li><a href="seo"><i class="fa-light fa-magnifying-glass-chart"></i> SEO / Meta</a></li>
      </ul>
    </nav>
  </aside>

  <main class="px-admin-main">
    <header class="px-admin-topbar">
      <div class="px-admin-topbar-left">
        <h1 class="px-admin-page-title">Loader Mesajları</h1>
        <p class="px-admin-page-subtitle">Sayfa geçişlerinde görünen loader mesajlarını düzenle.</p>
      </div>
      <div class="px-admin-topbar-right">
        <button class="px-admin-user-btn" type="button">
          <span class="px-admin-user-avatar">23</span>
          <span class="px-admin-user-name">Admin</span>
        </button>
      </div>
    </header>

    <section class="px-admin-section">

      <!-- Dil Seçici -->
      <div id="adm-lang-bar" class="adm-lang-bar">
        <span class="adm-lang-bar-label"><i class="fa-light fa-language"></i> Dil / Language</span>
        <button type="button" class="adm-lang-btn" data-lang="tr">TR — Türkçe</button>
        <button type="button" class="adm-lang-btn" data-lang="en">EN — English</button>
        <button type="button" class="adm-lang-btn" data-lang="ar">AR — العربية</button>
      </div>

      <!-- Loader Mesajları -->
      <div class="ap-card">
        <div class="ap-card-head">
          <div class="ap-card-head-info">
            <h3><i class="fa-light fa-spinner" style="color:var(--adm-accent);margin-right:7px;"></i>Loader Mesajları</h3>
            <p>Her sayfa için iki satır (üst / alt). Sitede satır kırılımı birebir uygulanır; uzun tek cümle yerine anlamlı iki parça yazın.</p>
          </div>
        </div>
        <div class="ap-grid-2" style="gap:18px;">
          <div class="ap-field ap-loader-lines">
            <label class="ap-label">Home</label>
            <span class="ap-line-label">Satır 1</span>
            <textarea class="ap-textarea ap-textarea--loader" id="ld-home-l1" rows="2" placeholder="Press Start to Localize..."></textarea>
            <span class="ap-line-label">Satır 2</span>
            <textarea class="ap-textarea ap-textarea--loader" id="ld-home-l2" rows="2" placeholder="(isteğe bağlı)"></textarea>
          </div>
          <div class="ap-field ap-loader-lines">
            <label class="ap-label">About</label>
            <span class="ap-line-label">Satır 1</span>
            <textarea class="ap-textarea ap-textarea--loader" id="ld-about-l1" rows="2" placeholder="Loading our story"></textarea>
            <span class="ap-line-label">Satır 2</span>
            <textarea class="ap-textarea ap-textarea--loader" id="ld-about-l2" rows="2" placeholder=""></textarea>
          </div>
          <div class="ap-field ap-loader-lines">
            <label class="ap-label">Services</label>
            <span class="ap-line-label">Satır 1</span>
            <textarea class="ap-textarea ap-textarea--loader" id="ld-services-l1" rows="2" placeholder="Buffing your strings"></textarea>
            <span class="ap-line-label">Satır 2</span>
            <textarea class="ap-textarea ap-textarea--loader" id="ld-services-l2" rows="2" placeholder=""></textarea>
          </div>
          <div class="ap-field ap-loader-lines">
            <label class="ap-label">Projects</label>
            <span class="ap-line-label">Satır 1</span>
            <textarea class="ap-textarea ap-textarea--loader" id="ld-projects-l1" rows="2" placeholder="Loading portfolio"></textarea>
            <span class="ap-line-label">Satır 2</span>
            <textarea class="ap-textarea ap-textarea--loader" id="ld-projects-l2" rows="2" placeholder=""></textarea>
          </div>
          <div class="ap-field ap-loader-lines">
            <label class="ap-label">IndieSync</label>
            <span class="ap-line-label">Satır 1</span>
            <textarea class="ap-textarea ap-textarea--loader" id="ld-indiesync-l1" rows="2" placeholder="Indie spotlight"></textarea>
            <span class="ap-line-label">Satır 2</span>
            <textarea class="ap-textarea ap-textarea--loader" id="ld-indiesync-l2" rows="2" placeholder=""></textarea>
          </div>
          <div class="ap-field ap-loader-lines">
            <label class="ap-label">Team</label>
            <span class="ap-line-label">Satır 1</span>
            <textarea class="ap-textarea ap-textarea--loader" id="ld-team-l1" rows="2" placeholder="Gathering the squad"></textarea>
            <span class="ap-line-label">Satır 2</span>
            <textarea class="ap-textarea ap-textarea--loader" id="ld-team-l2" rows="2" placeholder=""></textarea>
          </div>
          <div class="ap-field ap-loader-lines">
            <label class="ap-label">Blog</label>
            <span class="ap-line-label">Satır 1</span>
            <textarea class="ap-textarea ap-textarea--loader" id="ld-blog-l1" rows="2" placeholder="Fetching the latest lore"></textarea>
            <span class="ap-line-label">Satır 2</span>
            <textarea class="ap-textarea ap-textarea--loader" id="ld-blog-l2" rows="2" placeholder="Reading is OP…"></textarea>
          </div>
          <div class="ap-field ap-loader-lines">
            <label class="ap-label">Contact</label>
            <span class="ap-line-label">Satır 1</span>
            <textarea class="ap-textarea ap-textarea--loader" id="ld-contact-l1" rows="2" placeholder="Sending a ping"></textarea>
            <span class="ap-line-label">Satır 2</span>
            <textarea class="ap-textarea ap-textarea--loader" id="ld-contact-l2" rows="2" placeholder=""></textarea>
          </div>
        </div>
      </div>

      <!-- Kaydet çubuğu -->
      <div class="ap-save-bar">
        <button type="button" class="ap-btn ap-btn-primary" id="ld-save-btn">
          <i class="fa-light fa-floppy-disk"></i> Kaydet
        </button>
      </div>
    </section>
  </main>
</div>

<div class="ap-toast" id="ld-toast"><i class="fa-light fa-check"></i> <span>Kaydedildi</span></div>

<script>
(function () {
  var BASE_KEY = 'adm-loader-v1';

  /* admLang ile dil bilincine sahip localStorage anahtarı üretir */
  function getLang()   { return (window.admLang && window.admLang.getLang()) ? window.admLang.getLang() : 'tr'; }
  function getKey()    { return BASE_KEY + '::' + getLang(); }

  function parse(s)    { try { return JSON.parse(s); } catch (_) { return null; } }

  var pageKeys = ['home', 'about', 'services', 'projects', 'indiesync', 'team', 'blog', 'contact'];

  /** Eski tek string veya { line1, line2 } → line objesi */
  function normalizeMessage(v) {
    if (v && typeof v === 'object' && !Array.isArray(v)) {
      return {
        line1: String(v.line1 != null ? v.line1 : '').trim(),
        line2: String(v.line2 != null ? v.line2 : '').trim()
      };
    }
    var s = (typeof v === 'string' || typeof v === 'number') ? String(v).trim() : '';
    return { line1: s, line2: '' };
  }

  function defaultState() {
    var o = { messages: {} };
    pageKeys.forEach(function (k) { o.messages[k] = { line1: '', line2: '' }; });
    return o;
  }

  function load() {
    var s = parse(localStorage.getItem(getKey()));
    if (!s || !s.messages) return defaultState();
    var st = defaultState();
    pageKeys.forEach(function (k) { st.messages[k] = normalizeMessage(s.messages[k]); });
    return st;
  }

  var state = load();

  function persist() {
    var data = { messages: {} };
    pageKeys.forEach(function (k) {
      var m = state.messages[k];
      data.messages[k] = normalizeMessage(m);
    });
    localStorage.setItem(getKey(), JSON.stringify(data));
    if (window.admApi) {
      window.admApi.saveSection(getKey(), data)
        .then(function (ok) { toast(ok ? 'Kaydedildi' : 'Kaydedildi (local)'); })
        .catch(function () { toast('Kaydedildi (local)'); });
    } else {
      toast();
    }
  }

  function toast(msg) {
    var el = document.getElementById('ld-toast');
    el.querySelector('span').textContent = msg || 'Kaydedildi';
    el.classList.add('is-visible');
    setTimeout(function () { el.classList.remove('is-visible'); }, 2200);
  }

  function render() {
    pageKeys.forEach(function (k) {
      var m = normalizeMessage(state.messages[k]);
      state.messages[k] = m;
      var el1 = document.getElementById('ld-' + k + '-l1');
      var el2 = document.getElementById('ld-' + k + '-l2');
      if (el1) el1.value = m.line1;
      if (el2) el2.value = m.line2;
    });
  }

  function readAll() {
    pageKeys.forEach(function (k) {
      var el1 = document.getElementById('ld-' + k + '-l1');
      var el2 = document.getElementById('ld-' + k + '-l2');
      state.messages[k] = {
        line1: el1 ? el1.value.trim() : '',
        line2: el2 ? el2.value.trim() : ''
      };
    });
  }

  function fetchAndRender() {
    if (window.admApi) {
      window.admApi.loadSection(getKey()).then(function (d) {
        if (d && d.messages) {
          state = { messages: {} };
          pageKeys.forEach(function (k) { state.messages[k] = normalizeMessage(d.messages[k]); });
        } else {
          state = load();
        }
        render();
      }).catch(function () { state = load(); render(); });
    } else {
      state = load();
      render();
    }
  }

  document.getElementById('ld-save-btn').addEventListener('click', function () {
    readAll();
    persist();
  });

  render();
  fetchAndRender();

  window.addEventListener('adm-lang-beforesave', function () { readAll(); persist(); });
  window.addEventListener('adm-langchange', fetchAndRender);
})();
</script>

</body>
</html>
