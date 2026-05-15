<!doctype html>
<html class="no-js" lang="tr">
<head>
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <title>Hakkımızda | 23 Studios Admin</title>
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

  <!-- Sidebar -->
  <aside class="px-admin-sidebar">
    <div class="px-admin-brand">
      <a href="index" class="px-admin-brand-link">
        <img src="../assets/img/logo/logo-orange.png" alt="23 Studios" class="px-admin-logo-img">
      </a>
    </div>
    <nav class="px-admin-nav">
      <h6 class="px-admin-nav-title">İçerik Yönetimi</h6>
      <ul>
        <li><a href="index"><i class="fa-light fa-grid-2"></i> Genel Bakış</a></li>
        <li><a href="home"><i class="fa-light fa-house"></i> Anasayfa</a></li>
        <li><a href="about" class="active"><i class="fa-light fa-circle-info"></i> Hakkımızda</a></li>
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
        <li><a href="seo"><i class="fa-light fa-magnifying-glass-chart"></i> SEO / Meta</a></li>
      </ul>
    </nav>
  </aside>

  <!-- Ana içerik -->
  <main class="px-admin-main">
    <header class="px-admin-topbar">
      <div class="px-admin-topbar-left">
        <h1 class="px-admin-page-title">Hakkımızda</h1>
        <p class="px-admin-page-subtitle">About sayfasının tüm içeriklerini yönet.</p>
      </div>
      <div class="px-admin-topbar-right" style="display:flex;align-items:center;gap:10px;">
        <a href="../about" target="_blank" class="ap-preview-link">
          <i class="fa-light fa-arrow-up-right-from-square"></i> Sayfayı Aç
        </a>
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

      <!-- Hero Bölümü -->
      <div class="ap-card">
        <div class="ap-card-head">
          <div class="ap-card-head-info">
            <h3><i class="fa-light fa-heading" style="color:var(--adm-accent);margin-right:7px;"></i>Hero Başlık</h3>
            <p>Sayfanın en üstündeki büyük yazı</p>
          </div>
        </div>
        <div class="ap-grid-2" style="gap:14px;">
          <div class="ap-field">
            <label class="ap-label">Başlık — 1. Satır</label>
            <input type="text" class="ap-input" id="ab-hero-line1" placeholder="About">
          </div>
          <div class="ap-field">
            <label class="ap-label">Başlık — 2. Satır (vurgulu)</label>
            <input type="text" class="ap-input" id="ab-hero-line2" placeholder="23 Studios">
          </div>
          <div class="ap-field">
            <label class="ap-label">Sol Kolon Alt Etiket</label>
            <input type="text" class="ap-input" id="ab-subtitle" placeholder="About us">
          </div>
        </div>
        <div class="ap-field" style="margin-top:14px;">
          <label class="ap-label">Sol Görsel <span class="ap-hint">600×750 px önerilir</span></label>
          <div class="ap-dz ap-dz-card" id="ab-image-dz" data-dims="600×750px · JPG/PNG" style="max-width:220px;max-height:120px;"></div>
        </div>
      </div>

      <!-- What We Do -->
      <div class="ap-card">
        <div class="ap-card-head">
          <div class="ap-card-head-info">
            <h3><i class="fa-light fa-pen-line" style="color:var(--adm-accent);margin-right:7px;"></i>What We Do Bölümü</h3>
            <p>Sağ sütundaki açıklama metni</p>
          </div>
        </div>
        <div class="ap-grid-2" style="gap:14px;">
          <div class="ap-field">
            <label class="ap-label">Bölüm Başlığı</label>
            <input type="text" class="ap-input" id="ab-wwd-title" placeholder="What We Do">
          </div>
          <div class="ap-field">
            <label class="ap-label">CTA Butonu Metni</label>
            <input type="text" class="ap-input" id="ab-cta-text" placeholder="More About Us">
          </div>
          <div class="ap-field ap-span-2">
            <label class="ap-label">Vurgulu Alt Başlık <span class="ap-hint">kırmızı / italik</span></label>
            <input type="text" class="ap-input" id="ab-wwd-highlight" placeholder="Turkish-first game localization — built around the culture, not just the language">
          </div>
          <div class="ap-field ap-span-2">
            <label class="ap-label">Açıklama Paragrafı</label>
            <textarea class="ap-textarea" id="ab-wwd-desc" rows="5" placeholder="23 Studios was founded with one conviction..."></textarea>
          </div>
        </div>
      </div>

      <!-- Alıntı + Bloklar -->
      <div class="ap-card">
        <div class="ap-card-head">
          <div class="ap-card-head-info">
            <h3><i class="fa-light fa-quote-left" style="color:var(--adm-accent);margin-right:7px;"></i>Alıntı & İçerik Blokları</h3>
          </div>
        </div>
        <div class="ap-grid-2" style="gap:14px;">
          <div class="ap-field">
            <label class="ap-label">Alıntı — 1. Satır</label>
            <input type="text" class="ap-input" id="ab-quote-main" placeholder='"We don\'t just translate games —'>
          </div>
          <div class="ap-field">
            <label class="ap-label">Alıntı — 2. Satır</label>
            <input type="text" class="ap-input" id="ab-quote-sub" placeholder='we rebuild them for Turkish players"'>
          </div>

          <div class="ap-field">
            <label class="ap-label">Blok 1 Başlık</label>
            <input type="text" class="ap-input" id="ab-block1-title" placeholder="About Us">
          </div>
          <div class="ap-field">
            <label class="ap-label">Blok 1 Metin</label>
            <textarea class="ap-textarea" id="ab-block1-desc" rows="3" placeholder="We've been localizing games since 2009..."></textarea>
          </div>

          <div class="ap-field">
            <label class="ap-label">Blok 2 Başlık</label>
            <input type="text" class="ap-input" id="ab-block2-title" placeholder="People">
          </div>
          <div class="ap-field">
            <label class="ap-label">Blok 2 Metin</label>
            <textarea class="ap-textarea" id="ab-block2-desc" rows="3" placeholder="We have local partners in every region..."></textarea>
          </div>

          <div class="ap-field">
            <label class="ap-label">Blok 3 Başlık</label>
            <input type="text" class="ap-input" id="ab-block3-title" placeholder="Tools">
          </div>
          <div class="ap-field">
            <label class="ap-label">Blok 3 Metin</label>
            <textarea class="ap-textarea" id="ab-block3-desc" rows="3" placeholder="We use the best localization technology..."></textarea>
          </div>

          <div class="ap-field">
            <label class="ap-label">Portfolio Butonu Metni</label>
            <input type="text" class="ap-input" id="ab-portfolio-text" placeholder="Portfolio">
          </div>
          <div class="ap-field">
            <label class="ap-label">Portfolio Butonu Link</label>
            <input type="text" class="ap-input" id="ab-portfolio-link" placeholder="projects">
          </div>
        </div>
      </div>

      <!-- İstatistikler -->
      <div class="ap-card">
        <div class="ap-card-head">
          <div class="ap-card-head-info">
            <h3><i class="fa-light fa-chart-bar" style="color:var(--adm-accent);margin-right:7px;"></i>İstatistikler</h3>
            <p>4 adet sayaç kutusu</p>
          </div>
        </div>
        <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;">
          <?php for ($i = 1; $i <= 4; $i++): ?>
          <div style="background:var(--adm-surface,#1e2025);border:1px solid var(--adm-border,rgba(255,255,255,0.08));border-radius:8px;padding:14px;">
            <div class="ap-field" style="margin-bottom:8px;">
              <label class="ap-label">Sayı <?= $i ?></label>
              <input type="number" class="ap-input stat-end" id="ab-stat<?= $i ?>-end" placeholder="700">
            </div>
            <div class="ap-field" style="margin-bottom:8px;">
              <label class="ap-label">Suffix</label>
              <input type="text" class="ap-input stat-suffix" id="ab-stat<?= $i ?>-suffix" placeholder="+" style="width:60px;">
            </div>
            <div class="ap-field">
              <label class="ap-label">Etiket</label>
              <input type="text" class="ap-input stat-label" id="ab-stat<?= $i ?>-label" placeholder="Localized game projects">
            </div>
          </div>
          <?php endfor; ?>
        </div>
      </div>

      <!-- Marquee -->
      <div class="ap-card">
        <div class="ap-card-head">
          <div class="ap-card-head-info">
            <h3><i class="fa-light fa-text" style="color:var(--adm-accent);margin-right:7px;"></i>Kayan Yazı (Marquee)</h3>
            <p>Her satıra bir metin — tekrar ederek kayar</p>
          </div>
        </div>
        <div class="ap-field">
          <label class="ap-label">Metinler <span class="ap-hint">her satıra bir tane</span></label>
          <textarea class="ap-textarea" id="ab-marquee-items" rows="4" placeholder="Making games speak Turkish&#10;Turkish-first localization studio"></textarea>
        </div>
      </div>

      <!-- Hizmet Listesi -->
      <div class="ap-card">
        <div class="ap-card-head">
          <div class="ap-card-head-info">
            <h3><i class="fa-light fa-list" style="color:var(--adm-accent);margin-right:7px;"></i>Hizmet Listesi</h3>
            <p>Alttaki "Services / Info" tablosundaki satırlar. Boş bırakırsanız Hizmetler sayfasından otomatik alınır.</p>
          </div>
          <button type="button" class="ap-btn ap-btn-ghost ap-btn-sm" id="ab-srv-add">
            <i class="fa-light fa-plus"></i> Satır Ekle
          </button>
        </div>
        <div class="ap-field" style="margin-bottom:10px;">
          <label class="ap-label">Kolon Başlıkları</label>
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
            <input type="text" class="ap-input" id="ab-srv-col-label"  placeholder="Services">
            <input type="text" class="ap-input" id="ab-info-col-label" placeholder="Info">
          </div>
        </div>
        <div class="ap-field">
          <label class="ap-label">Alt Etiket (Solutions)</label>
          <input type="text" class="ap-input" id="ab-solutions-label" placeholder="OUR SOLUTIONS">
        </div>
        <div id="ab-srv-list" style="margin-top:10px;display:flex;flex-direction:column;gap:8px;"></div>
      </div>

      <!-- Kaydet -->
      <div class="ap-save-bar">
        <button type="button" class="ap-btn ap-btn-primary" id="ab-save-btn">
          <i class="fa-light fa-floppy-disk"></i> Tümünü Kaydet
        </button>
      </div>

    </section>
  </main>
</div>

<div class="ap-toast" id="ab-toast"><i class="fa-light fa-check"></i> <span>Kaydedildi</span></div>

<script>
(function () {
  var BASE_KEY = 'adm-about-v1';
  function getKey() { return window.admLang ? window.admLang.langKey(BASE_KEY) : BASE_KEY; }
  function parse(s) { try { return JSON.parse(s); } catch (_) { return null; } }
  function uid() { return 'ab_' + Math.random().toString(16).slice(2); }

  var imageDz = null;

  function defaultState() {
    return {
      heroLine1:         'About',
      heroLine2:         '23 Studios',
      subtitle:          'About us',
      image:             '',
      imageSrc:          '',
      whatWeDoTitle:     'What We Do',
      whatWeDoHighlight: 'Turkish-first game localization — built around the culture, not just the language',
      whatWeDoDesc:      '23 Studios was founded with one conviction: Turkish players deserve games that feel native, not translated. We handle text, voice-over, cultural adaptation, and QA under one roof — so you never have to juggle multiple vendors.\n\n700+ titles shipped. Indie gems, console blockbusters, mobile hits. We know games because we play them — and we know Turkish because we live it.',
      ctaText:           'More About Us',
      quoteMain:         '"We don\'t just translate games —',
      quoteSub:          'we rebuild them for Turkish players"',
      block1Title:       'About Us',
      block1Desc:        "We've been localizing games since 2009. Over 700 projects later, we work with studios like EA, Ubisoft, SEGA, CD Projekt RED, and Netflix. We handle everything: translation, voice-over, QA, project management.",
      block2Title:       'People',
      block2Desc:        "We have local partners in every region who deeply understand games, languages, and cultures. Our team genuinely loves games — that's not a marketing line, it's why we're good at this.",
      block3Title:       'Tools',
      block3Desc:        'We use the best localization technology on the market — or build our own when needed. We automate everything that can be automated, keeping your project efficient and cost-effective.',
      portfolioText:     'Portfolio',
      portfolioLink:     'projects',
      solutionsLabel:    'OUR SOLUTIONS',
      serviceColLabel:   'Services',
      infoColLabel:      'Info',
      stats: [
        { end: 700, suffix: '+', label: 'Localized game projects' },
        { end: 15,  suffix: '+', label: 'Years of experience' },
        { end: 20,  suffix: '+', label: 'Languages localized' },
        { end: 100, suffix: '+', label: 'Global partners & clients' }
      ],
      marqueeItems: ['Making games speak Turkish', 'Turkish-first localization studio'],
      serviceItems: []
    };
  }

  function load() {
    var s = parse(localStorage.getItem(getKey()));
    if (!s || typeof s !== 'object' || Array.isArray(s)) return defaultState();
    return Object.assign(defaultState(), s);
  }

  var state = load();

  /* ── Helpers ── */
  function v(id)  { var el = document.getElementById(id); return el ? el.value.trim() : ''; }
  function tv(id) { var el = document.getElementById(id); return el ? el.value.trim() : ''; }
  function set(id, val) { var el = document.getElementById(id); if (el) el.value = val != null ? val : ''; }

  /* ── Render ── */
  function render(d) {
    if (!d) d = state;
    set('ab-hero-line1',   d.heroLine1   || '');
    set('ab-hero-line2',   d.heroLine2   || '');
    set('ab-subtitle',     d.subtitle    || '');
    set('ab-wwd-title',    d.whatWeDoTitle || '');
    set('ab-wwd-highlight',d.whatWeDoHighlight || '');
    set('ab-wwd-desc',     d.whatWeDoDesc || '');
    set('ab-cta-text',     d.ctaText     || '');
    set('ab-quote-main',   d.quoteMain   || '');
    set('ab-quote-sub',    d.quoteSub    || '');
    set('ab-block1-title', d.block1Title || '');
    set('ab-block1-desc',  d.block1Desc  || '');
    set('ab-block2-title', d.block2Title || '');
    set('ab-block2-desc',  d.block2Desc  || '');
    set('ab-block3-title', d.block3Title || '');
    set('ab-block3-desc',  d.block3Desc  || '');
    set('ab-portfolio-text', d.portfolioText || '');
    set('ab-portfolio-link', d.portfolioLink || '');
    set('ab-solutions-label', d.solutionsLabel || '');
    set('ab-srv-col-label',   d.serviceColLabel || '');
    set('ab-info-col-label',  d.infoColLabel    || '');

    /* Stats */
    var stats = d.stats || [];
    for (var i = 1; i <= 4; i++) {
      var st = stats[i - 1] || {};
      set('ab-stat' + i + '-end',    st.end    != null ? st.end    : '');
      set('ab-stat' + i + '-suffix', st.suffix != null ? st.suffix : '+');
      set('ab-stat' + i + '-label',  st.label  || '');
    }

    /* Marquee */
    var marquee = Array.isArray(d.marqueeItems) ? d.marqueeItems : [];
    set('ab-marquee-items', marquee.join('\n'));

    /* Image — dropzone API ile göster */
    initDz(); // dropzone hazır olsun
    if (imageDz) {
      if (d.imageSrc) { imageDz.setPreview(d.imageSrc, d.image ? d.image.split('/').pop() : ''); }
      else if (d.image) { imageDz.setPreview('../' + d.image, d.image.split('/').pop()); }
      else { imageDz.clear(); }
    }

    /* Service items */
    renderSrvList(d.serviceItems || []);
  }

  /* ── Service list ── */
  function renderSrvList(items) {
    var listEl = document.getElementById('ab-srv-list');
    if (!listEl) return;
    listEl.innerHTML = '';
    items.forEach(function (item, i) {
      var row = document.createElement('div');
      row.style.cssText = 'display:grid;grid-template-columns:1fr 2fr auto;gap:8px;align-items:center;';
      row.innerHTML =
        '<input type="text" class="ap-input ab-srv-title" value="' + (item.title || '').replace(/"/g, '&quot;') + '" placeholder="Hizmet adı">' +
        '<input type="text" class="ap-input ab-srv-info"  value="' + (item.info  || '').replace(/"/g, '&quot;') + '" placeholder="Kısa açıklama">' +
        '<button type="button" class="ap-btn ap-btn-danger ap-btn-sm ab-srv-del" title="Sil"><i class="fa-light fa-trash"></i></button>';
      row.querySelector('.ab-srv-del').addEventListener('click', function () {
        listEl.removeChild(row);
        persist();
      });
      ['.ab-srv-title', '.ab-srv-info'].forEach(function (sel) {
        row.querySelector(sel).addEventListener('input', persist);
      });
      listEl.appendChild(row);
    });
  }

  function collectSrvItems() {
    var items = [];
    document.querySelectorAll('#ab-srv-list > div').forEach(function (row) {
      var title = (row.querySelector('.ab-srv-title') || {}).value || '';
      var info  = (row.querySelector('.ab-srv-info')  || {}).value || '';
      if (title || info) items.push({ title: title.trim(), info: info.trim() });
    });
    return items;
  }

  /* ── Collect & Persist ── */
  function collect() {
    var stats = [];
    for (var i = 1; i <= 4; i++) {
      stats.push({
        end:    parseInt(v('ab-stat' + i + '-end'), 10) || 0,
        suffix: v('ab-stat' + i + '-suffix') || '+',
        label:  v('ab-stat' + i + '-label')
      });
    }
    var marqueeRaw = tv('ab-marquee-items');
    var marqueeItems = marqueeRaw ? marqueeRaw.split('\n').map(function (s) { return s.trim(); }).filter(Boolean) : [];

    return {
      _editedAt:         Date.now(),
      heroLine1:         v('ab-hero-line1'),
      heroLine2:         v('ab-hero-line2'),
      subtitle:          v('ab-subtitle'),
      image:             state.image    || '',
      imageSrc:          state.imageSrc || '',
      whatWeDoTitle:     v('ab-wwd-title'),
      whatWeDoHighlight: v('ab-wwd-highlight'),
      whatWeDoDesc:      tv('ab-wwd-desc'),
      ctaText:           v('ab-cta-text'),
      quoteMain:         v('ab-quote-main'),
      quoteSub:          v('ab-quote-sub'),
      block1Title:       v('ab-block1-title'),
      block1Desc:        tv('ab-block1-desc'),
      block2Title:       v('ab-block2-title'),
      block2Desc:        tv('ab-block2-desc'),
      block3Title:       v('ab-block3-title'),
      block3Desc:        tv('ab-block3-desc'),
      portfolioText:     v('ab-portfolio-text'),
      portfolioLink:     v('ab-portfolio-link'),
      solutionsLabel:    v('ab-solutions-label'),
      serviceColLabel:   v('ab-srv-col-label'),
      infoColLabel:      v('ab-info-col-label'),
      stats:             stats,
      marqueeItems:      marqueeItems,
      serviceItems:      collectSrvItems()
    };
  }

  function persist(onDone) {
    var data = collect();
    state = data;
    localStorage.setItem(getKey(), JSON.stringify(data));
    if (window.admApi) {
      window.admApi.saveSection(getKey(), stateForApi()).then(function (ok) {
        if (onDone) onDone(ok !== false);
      });
    } else {
      if (onDone) onDone(true);
    }
  }

  var persistDebounce = null;
  function debouncedPersist() {
    clearTimeout(persistDebounce);
    persistDebounce = setTimeout(function () { persist(); }, 400);
  }

  /** Sadece tarayıcı deposu — sekme kapanırken API spam’i yok; yenilemede pickState yereli korur */
  function flushLocalOnly() {
    try {
      var data = collect();
      state = data;
      localStorage.setItem(getKey(), JSON.stringify(data));
    } catch (err) { /* ignore */ }
  }

  function toast(msg, isErr) {
    var el = document.getElementById('ab-toast');
    el.querySelector('span').textContent = msg || 'Kaydedildi';
    el.style.background = isErr ? '#dc2626' : '';
    el.querySelector('i').className = isErr ? 'fa-light fa-triangle-exclamation' : 'fa-light fa-check';
    el.classList.add('is-visible');
    setTimeout(function () { el.classList.remove('is-visible'); el.style.background = ''; el.querySelector('i').className = 'fa-light fa-check'; }, 2200);
  }

  /* ── stateForApi: base64'ü sil ── */
  function stateForApi() {
    var d = JSON.parse(JSON.stringify(state));
    delete d.imageSrc;
    return d;
  }

  /* ── Dropzone ── */
  function initDz() {
    var el = document.getElementById('ab-image-dz');
    if (!el || imageDz) return;
    if (typeof makeAdminDz !== 'function') return;
    imageDz = makeAdminDz(el, {
      dims: '600×750px · JPG/PNG',
      uploadUrl:    '../api/upload.php',
      uploadFolder: 'about',
      onUploadError: function (msg) { alert('Görsel yüklenemedi: ' + msg); },
      onChange: function (serverPath, base64Preview) {
        state.image    = serverPath || '';
        state.imageSrc = base64Preview || '';
        persist();
      }
    });
  }

  /* ── Events ── */
  document.getElementById('ab-srv-add').addEventListener('click', function () {
    var listEl = document.getElementById('ab-srv-list');
    var items = collectSrvItems();
    items.push({ title: '', info: '' });
    renderSrvList(items);
  });

  document.getElementById('ab-save-btn').addEventListener('click', function () {
    var btn = this;
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-light fa-spinner fa-spin"></i> Kaydediliyor…';
    persist(function (ok) {
      btn.disabled = false;
      btn.innerHTML = '<i class="fa-light fa-floppy-disk"></i> Tümünü Kaydet';
      if (ok) { toast('Kaydedildi ✓'); }
      else    { toast('Kayıt hatası!', true); }
    });
  });

  /* Otomatik kayıt: change + input (sadece change ile alan terk etmeden F5’te kayıt olmuyordu) */
  var autoIds = ['ab-hero-line1','ab-hero-line2','ab-subtitle','ab-wwd-title','ab-wwd-highlight','ab-wwd-desc',
   'ab-cta-text','ab-quote-main','ab-quote-sub','ab-block1-title','ab-block1-desc',
   'ab-block2-title','ab-block2-desc','ab-block3-title','ab-block3-desc',
   'ab-portfolio-text','ab-portfolio-link','ab-solutions-label','ab-srv-col-label',
   'ab-info-col-label','ab-marquee-items'];
  autoIds.forEach(function (id) {
    var el = document.getElementById(id);
    if (!el) return;
    el.addEventListener('change', persist);
    el.addEventListener('input', debouncedPersist);
  });
  for (var i = 1; i <= 4; i++) {
    ['ab-stat' + i + '-end', 'ab-stat' + i + '-suffix', 'ab-stat' + i + '-label'].forEach(function (id) {
      var el = document.getElementById(id);
      if (!el) return;
      el.addEventListener('change', persist);
      el.addEventListener('input', debouncedPersist);
    });
  }

  function mergeServer(d) {
    if (d && typeof d === 'object' && !Array.isArray(d)) {
      return Object.assign(defaultState(), d);
    }
    return null;
  }

  /**
   * API’den gelen satır her zaman doğru kaynak: DB’de _editedAt olmayan eski kayıtlarda
   * apiT=0 kalır; yerelde flushLocalOnly ile sürekli artan _editedAt (lsT>0) yüzünden
   * pickState yereli seçer ve sunucudaki güncel metni (ör. "aaaaa") eziyordu.
   * Başarılı GET sonrası localStorage’ı da sunucu ile eşitleriz.
   */
  function applyServerPayload(merged) {
    if (!merged) return;
    state = merged;
    try {
      localStorage.setItem(getKey(), JSON.stringify(state));
    } catch (e) { /* ignore */ }
    imageDz = null;
    render(state);
  }

  /* ── Init: önce yerel (hızlı), sonra API doğruluk ── */
  render(state);

  if (window.admApi) {
    window.admApi.loadSection(getKey()).then(function (d) {
      var merged = mergeServer(d);
      if (merged) applyServerPayload(merged);
    });
  }

  window.addEventListener('adm-lang-beforesave', function () { persist(); });
  window.addEventListener('adm-langchange', function () {
    state = load();
    imageDz = null;
    render(state);
    if (window.admApi) {
      window.admApi.loadSection(getKey()).then(function (d) {
        var merged = mergeServer(d);
        if (merged) applyServerPayload(merged);
        else {
          imageDz = null;
          render(state);
        }
      });
    }
  });

  document.addEventListener('visibilitychange', function () {
    if (document.visibilityState === 'hidden') flushLocalOnly();
  });
  window.addEventListener('pagehide', function () { flushLocalOnly(); });
})();
</script>

</body>
</html>
