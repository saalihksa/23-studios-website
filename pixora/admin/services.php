<!doctype html>
<html class="no-js" lang="tr">
<head>
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <title>Hizmetler | 23 Studios Admin</title>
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
          <li><a href="services" class="active"><i class="fa-light fa-sparkles"></i> Hizmetler</a></li>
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

  <!-- ─── Ana içerik ──────────────────────────────────────── -->
    <main class="px-admin-main">
      <header class="px-admin-topbar">
        <div class="px-admin-topbar-left">
          <h1 class="px-admin-page-title">Hizmetler</h1>
        <p class="px-admin-page-subtitle">Hizmet sayfası içerikleri ve detaylarını yönet.</p>
        </div>
      <div class="px-admin-topbar-right" style="display:flex;align-items:center;gap:10px;">
        <a href="../services" target="_blank" class="ap-preview-link">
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
            <h3><i class="fa-light fa-star" style="color:var(--adm-accent);margin-right:7px;"></i>Hero Bölümü</h3>
            <p>Hizmetler sayfasının üst başlık alanı</p>
          </div>
          <button type="button" class="ap-btn ap-btn-primary ap-btn-sm" id="srv-save-hero-btn">
            <i class="fa-light fa-floppy-disk"></i> Kaydet
          </button>
        </div>
        <div class="ap-grid-2" style="gap:14px;">
          <div class="ap-field">
            <label class="ap-label">Ana Başlık</label>
            <input type="text" class="ap-input" id="srv-hero-title" placeholder="Making Your Game Feel Native">
          </div>
          <div class="ap-field">
            <label class="ap-label">Büyük Alt Yazı (arka plan)</label>
            <input type="text" class="ap-input" id="srv-hero-subtitle" placeholder="Our Services">
          </div>
          <div class="ap-field">
            <label class="ap-label">CTA Butonu Metni</label>
            <input type="text" class="ap-input" id="srv-hero-cta-text" placeholder="See Our Work">
                  </div>
          <div class="ap-field">
            <label class="ap-label">CTA Butonu Linki</label>
            <input type="text" class="ap-input" id="srv-hero-cta-link" placeholder="projects">
                  </div>
                </div>
      </div>

      <!-- Navbar alt menüsü -->
      <div class="ap-card">
        <div class="ap-card-head">
          <div class="ap-card-head-info">
            <h3><i class="fa-light fa-bars" style="color:var(--adm-accent);margin-right:7px;"></i>Navbar Hizmet Alt Menüsü</h3>
            <p>Navigasyon çubuğundaki Services dropdown öğeleri</p>
          </div>
          <button type="button" class="ap-btn ap-btn-primary ap-btn-sm" id="srv-save-navbar-btn">
            <i class="fa-light fa-floppy-disk"></i> Kaydet
          </button>
        </div>
        <div class="ap-field">
          <label class="ap-label">Alt Menü Öğeleri (her satıra bir tane)</label>
          <textarea class="ap-textarea" id="srv-navbar-items" rows="7" placeholder="Text Localization&#10;Voice-Over Production&#10;..."></textarea>
          <span class="ap-hint">Her satır bir menü öğesi. Sıralama siteye yansıyacak.</span>
              </div>
            </div>

      <!-- Hizmet listesi + Editör -->
      <div class="ap-cols">

        <!-- Sol: Hizmet listesi -->
        <div>
          <div class="ap-card">
            <div class="ap-card-head">
              <div class="ap-card-head-info">
                <h3><i class="fa-light fa-sparkles" style="color:var(--adm-accent);margin-right:7px;"></i>Hizmetler</h3>
                <p>Sürükle ile sırala</p>
              </div>
              <button type="button" class="ap-btn ap-btn-primary ap-btn-sm" id="srv-add-btn">
                <i class="fa-light fa-plus"></i> Yeni
              </button>
            </div>
            <div class="ap-list" id="srv-list"></div>
          </div>
        </div>

        <!-- Sağ: Editör -->
          <div>
          <div class="ap-card">
            <div class="ap-card-head">
              <div class="ap-card-head-info">
                <h3><i class="fa-light fa-pen-nib" style="color:var(--adm-accent);margin-right:7px;"></i>Hizmet Editörü</h3>
                <p id="srv-editor-subtitle">Bir hizmet seç</p>
              </div>
              <button type="button" class="ap-btn ap-btn-danger ap-btn-sm" id="srv-delete-btn">
                <i class="fa-light fa-trash"></i> Sil
              </button>
            </div>

            <div id="srv-editor-empty" class="ap-editor-empty">
              <i class="fa-light fa-sparkles"></i>
              <span>Sol listeden bir hizmet seç veya <strong>Yeni</strong> butonuna tıkla.</span>
          </div>

            <div id="srv-editor-fields" style="display:none;">
              <!-- Sekmeler -->
              <div class="ap-tabs">
                <button type="button" class="ap-tab is-active" data-srv-tab="summary">Özet</button>
                <button type="button" class="ap-tab" data-srv-tab="cats">Kategoriler & Görseller</button>
              </div>

              <!-- Özet -->
              <div class="ap-pane is-active" id="srv-pane-summary">
                <div class="ap-grid-2" style="gap:14px;">
                  <div class="ap-field">
                    <label class="ap-label">Başlık</label>
                    <input type="text" class="ap-input" id="sf-title" placeholder="Text Localization">
                  </div>
                  <div class="ap-field">
                    <label class="ap-label">Kısa Etiket (tagline)</label>
                    <input type="text" class="ap-input" id="sf-tagline" placeholder="Every line, every menu...">
                  </div>
                  <div class="ap-field ap-span-2">
                    <label class="ap-label">Açıklama – Paragraf 1</label>
                    <textarea class="ap-textarea" id="sf-p1" rows="3"></textarea>
                  </div>
                  <div class="ap-field ap-span-2">
                    <label class="ap-label">Açıklama – Paragraf 2</label>
                    <textarea class="ap-textarea" id="sf-p2" rows="3"></textarea>
                  </div>
                </div>
              </div>

              <!-- Kategoriler & Görseller -->
              <div class="ap-pane" id="srv-pane-cats">
                <div class="ap-grid-2" style="gap:14px;">
                  <div class="ap-field ap-span-2">
                    <label class="ap-label">Alt Kategori Etiketleri (her satıra bir tane)</label>
                    <textarea class="ap-textarea" id="sf-categories" rows="7" placeholder="UI & dialogue translation&#10;Platform guideline compliance&#10;..."></textarea>
                    <span class="ap-hint">Hizmet detayındaki etiket butonlarına yansır.</span>
                  </div>
                  <div class="ap-field">
                    <label class="ap-label">Görsel 1</label>
                    <div class="ap-dz ap-dz-landscape" id="sf-img1-dz" data-dims="1200×800px · JPG/PNG"></div>
                  </div>
                  <div class="ap-field">
                    <label class="ap-label">Görsel 2</label>
                    <div class="ap-dz ap-dz-landscape" id="sf-img2-dz" data-dims="1200×800px · JPG/PNG"></div>
                  </div>
                </div>
              </div>
            </div>
            </div>
          </div>
        </div>

      <!-- Kaydet çubuğu -->
      <div class="ap-save-bar">
        <button type="button" class="ap-btn ap-btn-primary" id="srv-save-all-btn">
          <i class="fa-light fa-floppy-disk"></i> Tümünü Kaydet
        </button>
      </div>
      </section>
    </main>
  </div>

<div class="ap-toast" id="srv-toast"><i class="fa-light fa-check"></i> <span>Kaydedildi</span></div>

<script>
(function () {
  var BASE_KEY = 'adm-services-v1';
  function getKey() { return window.admLang ? window.admLang.langKey(BASE_KEY) : BASE_KEY; }
  var KEY = BASE_KEY;
  function uid() { return 's_' + Math.random().toString(16).slice(2); }
  function parse(s) { try { return JSON.parse(s); } catch (_) { return null; } }

  function defSrv(o) {
    return Object.assign({
      id: uid(),
      title: 'Yeni Hizmet',
      tagline: '',
      p1: '',
      p2: '',
      categories: '',
      img1: '',
      img2: ''
    }, o || {});
  }

  function defaultState() {
    return {
      heroTitle:    'Making Your Game Feel Native',
      heroSubtitle: 'Our Services',
      heroCtaText:  'See Our Work',
      heroCtaLink:  'projects',
      navbarItems:  'Text Localization\nVoice-Over Production\nLocalization QA\nProject Management\nMarketing Localization\nCultural Consultation',
      services: [
        defSrv({ title:'Text Localization', tagline:'Every word, every menu. Purely native.',
          p1:'Every line of dialogue, every UI element, and every subtitle is handled by native experts who are gamers first. We actually play your game before we translate a single word.',
          p2:'We work closely with your narrative and design teams to keep tone, lore, and humor intact while making them feel truly local.',
          categories:'UI & dialogue translation\nPlatform guideline compliance\nTerminology management\nMulti-language support\nConsole & PC builds',
          img1:'assets/img/service/service-text-localization.png', img2:'assets/img/service/service-voice-over.png' }),
        defSrv({ title:'Voice-Over Production', tagline:'AAA-quality voice acting for your worlds.',
          p1:'Casting, directing, recording, mixing. Our team lives and breathes the art of dubbing.',
          p2:'We make sure every character sounds like they belong in your universe, while keeping performance and timing in sync with the original.',
          categories:'Cast & voice direction\nStudio recording & editing\nLip-sync & timing\nTrailer & marketing VO\nMulti-studio collaboration',
          img1:'assets/img/service/service-voice-over.png', img2:'assets/img/service/service-qa.png' }),
        defSrv({ title:'Localization QA', tagline:'We play, we break, we polish.',
          p1:'We catch every issue by actually playing through your game. From text overflow to context errors, nothing gets past us.',
          p2:'Our QA team handles linguistic, functional, and compliance testing with the expertise to know exactly where bugs love to hide.',
          categories:'Linguistic Testing\nFunctional QA\nCompliance Testing\nText Overflow Detection\nContext Verification\nBug Reporting & Tracking',
          img1:'assets/img/service/service-qa.png', img2:'assets/img/service/service-project-management.png' }),
        defSrv({ title:'Project Management', tagline:'One point of contact for everything.',
          p1:'Our project managers keep everything on track from kickoff to final delivery. Expect clear timelines, proactive updates, and zero surprises.',
          p2:'',
          categories:'Timeline Planning\nTeam Coordination\nClient Communication\nDelivery & Handoff\nVendor Management',
          img1:'assets/img/service/service-project-management.png', img2:'assets/img/service/service-text-localization.png' }),
        defSrv({ title:'Marketing Localization', tagline:'Make your launch land with impact in every market.',
          p1:'Your marketing should hit just as hard in every territory. We adapt trailers, store pages, ad copy, and social content.',
          p2:'From Steam descriptions to influencer briefs, we make sure your launch lands with impact in every market.',
          categories:'Store Page Localization\nTrailer & Video Subtitling\nSocial Media Content\nPress Kit Localization\nCampaign Messaging',
          img1:'assets/img/service/service-marketing.png', img2:'assets/img/service/service-cultural.png' }),
        defSrv({ title:'Cultural Consultation', tagline:'Avoid pitfalls, earn trust.',
          p1:'From character names to quest lines, we help you avoid cultural pitfalls and make players feel truly seen.',
          p2:'',
          categories:'Cultural risk review\nThematic & content checks\nMarket expectations insight\nOn-call consultancy\nNaming & lore support',
          img1:'assets/img/service/service-cultural.png', img2:'assets/img/service/service-marketing.png' })
      ],
      selectedId: null
    };
  }

  function load() {
    var s = parse(localStorage.getItem(getKey()));
    if (!s || !s.services) return defaultState();
    return Object.assign(defaultState(), s, {
      services: (s.services || []).map(function (x) { return defSrv(x); })
    });
  }

  var state = load();
  if (!state.selectedId && state.services[0]) state.selectedId = state.services[0].id;

  /* Elements */
  var elHeroTitle    = document.getElementById('srv-hero-title');
  var elHeroSub      = document.getElementById('srv-hero-subtitle');
  var elHeroCtaText  = document.getElementById('srv-hero-cta-text');
  var elHeroCtaLink  = document.getElementById('srv-hero-cta-link');
  var elNavbarItems  = document.getElementById('srv-navbar-items');
  var elList         = document.getElementById('srv-list');
  var elEditorEmpty  = document.getElementById('srv-editor-empty');
  var elEditorFields = document.getElementById('srv-editor-fields');
  var elEditorSub    = document.getElementById('srv-editor-subtitle');
  var f = {
    title:      document.getElementById('sf-title'),
    tagline:    document.getElementById('sf-tagline'),
    p1:         document.getElementById('sf-p1'),
    p2:         document.getElementById('sf-p2'),
    categories: document.getElementById('sf-categories')
  };
  var srvDz1 = null, srvDz2 = null;

  /* stateForApi: img1Src / img2Src (base64) sil */
  function stateForApi() {
    var d = JSON.parse(JSON.stringify(state));
    (d.services || []).forEach(function (s) { delete s.img1Src; delete s.img2Src; });
    return d;
  }

  function persist(onDone) {
    localStorage.setItem(getKey(), JSON.stringify(state));
    if (window.admApi) {
      window.admApi.saveSection(getKey(), stateForApi()).then(function (ok) {
        if (onDone) onDone(ok !== false);
      });
    } else {
      if (onDone) onDone(true);
    }
  }
  function selected() { return state.services.find(function (s) { return s.id === state.selectedId; }) || null; }

  function toast(msg, isErr) {
    var el = document.getElementById('srv-toast');
    el.querySelector('span').textContent = msg || 'Kaydedildi';
    el.style.background = isErr ? '#dc2626' : '';
    el.querySelector('i').className = isErr ? 'fa-light fa-triangle-exclamation' : 'fa-light fa-check';
    el.classList.add('is-visible');
    setTimeout(function () { el.classList.remove('is-visible'); el.style.background = ''; el.querySelector('i').className = 'fa-light fa-check'; }, 2200);
  }

  function initSrvDropzones() {
    var el1 = document.getElementById('sf-img1-dz');
    var el2 = document.getElementById('sf-img2-dz');
    if (el1 && !srvDz1) {
      srvDz1 = makeAdminDz(el1, {
        dims: '1200×800px · JPG/PNG',
        uploadUrl:    '../api/upload.php',
        uploadFolder: 'services',
        onUploadError: function (msg) { alert('Görsel 1 yüklenemedi: ' + msg); },
        onChange: function (serverPath, base64Preview) {
          var s = selected(); if (!s) return;
          s.img1    = serverPath || '';
          s.img1Src = base64Preview || '';
          persist(); renderList();
        }
      });
    }
    if (el2 && !srvDz2) {
      srvDz2 = makeAdminDz(el2, {
        dims: '1200×800px · JPG/PNG',
        uploadUrl:    '../api/upload.php',
        uploadFolder: 'services',
        onUploadError: function (msg) { alert('Görsel 2 yüklenemedi: ' + msg); },
        onChange: function (serverPath, base64Preview) {
          var s = selected(); if (!s) return;
          s.img2    = serverPath || '';
          s.img2Src = base64Preview || '';
          persist(); renderList();
        }
      });
    }
  }

  function renderPage() {
    elHeroTitle.value   = state.heroTitle || '';
    elHeroSub.value     = state.heroSubtitle || '';
    elHeroCtaText.value = state.heroCtaText || '';
    elHeroCtaLink.value = state.heroCtaLink || '';
    elNavbarItems.value = state.navbarItems || '';
  }

  function renderEditor() {
    var s = selected();
    if (!s) {
      elEditorEmpty.style.display  = '';
      elEditorFields.style.display = 'none';
      elEditorSub.textContent = 'Bir hizmet seç';
      return;
    }
    elEditorEmpty.style.display  = 'none';
    elEditorFields.style.display = '';
    elEditorSub.textContent = s.title || 'Hizmet';
    f.title.value      = s.title || '';
    f.tagline.value    = s.tagline || '';
    f.p1.value         = s.p1 || '';
    f.p2.value         = s.p2 || '';
    f.categories.value = s.categories || '';

    /* Dropzone önizlemeleri */
    initSrvDropzones();
    if (srvDz1) {
      if (s.img1Src)       { srvDz1.setPreview(s.img1Src, s.img1 ? s.img1.split('/').pop() : ''); }
      else if (s.img1)     { srvDz1.setPreview('../' + s.img1, s.img1.split('/').pop()); }
      else                 { srvDz1.clear(); }
    }
    if (srvDz2) {
      if (s.img2Src)       { srvDz2.setPreview(s.img2Src, s.img2 ? s.img2.split('/').pop() : ''); }
      else if (s.img2)     { srvDz2.setPreview('../' + s.img2, s.img2.split('/').pop()); }
      else                 { srvDz2.clear(); }
    }
  }

  var dragId = null;
  function renderList() {
    elList.innerHTML = '';
    if (!state.services.length) {
      elList.innerHTML = '<div class="ap-empty"><i class="fa-light fa-sparkles"></i>Henüz hizmet yok</div>';
      return;
    }
    state.services.forEach(function (s) {
      var item = document.createElement('div');
      item.className = 'ap-list-item' + (s.id === state.selectedId ? ' is-active' : '');
      item.setAttribute('data-id', s.id);
      item.setAttribute('draggable', 'true');
      item.innerHTML =
        '<i class="fa-light fa-grip-vertical ap-drag-handle"></i>' +
        '<div class="ap-list-meta">' +
          '<div class="ap-list-meta-title">' + (s.title || 'Başlıksız') + '</div>' +
          '<div class="ap-list-meta-sub">' + (s.tagline || '') + '</div>' +
        '</div>' +
        '<button class="ap-list-del" data-del="' + s.id + '" title="Sil"><i class="fa-light fa-xmark"></i></button>';
      elList.appendChild(item);

      item.addEventListener('click', function (e) {
        if (e.target.closest('[data-del]')) return;
        state.selectedId = s.id;
        persist(); renderList(); renderEditor();
      });
      item.querySelector('[data-del]').addEventListener('click', function (e) {
        e.stopPropagation();
        if (state.services.length <= 1) return;
        var idx = state.services.findIndex(function (x) { return x.id === s.id; });
        if (idx >= 0) state.services.splice(idx, 1);
        if (state.selectedId === s.id) state.selectedId = (state.services[0] && state.services[0].id) || null;
        persist(); renderList(); renderEditor();
      });

      item.addEventListener('dragstart', function (e) {
        dragId = s.id; e.dataTransfer.effectAllowed = 'move';
        item.classList.add('is-dragging');
      });
      item.addEventListener('dragend', function () {
        item.classList.remove('is-dragging');
        elList.querySelectorAll('.is-drag-over').forEach(function (x) { x.classList.remove('is-drag-over'); });
        dragId = null;
      });
      item.addEventListener('dragover', function (e) {
        if (!dragId || dragId === s.id) return; e.preventDefault();
        item.classList.add('is-drag-over');
      });
      item.addEventListener('dragleave', function (e) {
        if (!item.contains(e.relatedTarget)) item.classList.remove('is-drag-over');
      });
      item.addEventListener('drop', function (e) {
        e.preventDefault(); item.classList.remove('is-drag-over');
        if (!dragId || dragId === s.id) return;
        var fi = state.services.findIndex(function (x) { return x.id === dragId; });
        var ti = state.services.findIndex(function (x) { return x.id === s.id; });
        if (fi < 0 || ti < 0) return;
        var moved = state.services.splice(fi, 1)[0];
        state.services.splice(ti, 0, moved);
        persist(); renderList();
      });
    });
  }

  function bindEditor() {
    function upd(fn) {
      return function () {
        var s = selected(); if (!s) return;
        fn(s); persist(); renderList();
      };
    }
    f.title.addEventListener('input', upd(function (s) { s.title = f.title.value; }));
    f.tagline.addEventListener('input', upd(function (s) { s.tagline = f.tagline.value; }));
    f.p1.addEventListener('input', upd(function (s) { s.p1 = f.p1.value; }));
    f.p2.addEventListener('input', upd(function (s) { s.p2 = f.p2.value; }));
    f.categories.addEventListener('input', upd(function (s) { s.categories = f.categories.value; }));
  }

  /* Sekmeler */
  document.querySelectorAll('[data-srv-tab]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var target = btn.getAttribute('data-srv-tab');
      document.querySelectorAll('[data-srv-tab]').forEach(function (b) { b.classList.remove('is-active'); });
      document.querySelectorAll('.ap-pane[id^="srv-pane-"]').forEach(function (p) { p.classList.remove('is-active'); });
      btn.classList.add('is-active');
      var pane = document.getElementById('srv-pane-' + target);
      if (pane) pane.classList.add('is-active');
    });
  });

  /* Butonlar */
  document.getElementById('srv-add-btn').addEventListener('click', function () {
    var s = defSrv({ title: 'Yeni Hizmet ' + (state.services.length + 1) });
    state.services.push(s);
    state.selectedId = s.id;
    persist(); renderList(); renderEditor();
    f.title.focus();
  });

  document.getElementById('srv-delete-btn').addEventListener('click', function () {
    var s = selected(); if (!s || state.services.length <= 1) return;
    var idx = state.services.findIndex(function (x) { return x.id === s.id; });
    if (idx >= 0) state.services.splice(idx, 1);
    state.selectedId = (state.services[0] && state.services[0].id) || null;
    persist(); renderList(); renderEditor();
  });

  document.getElementById('srv-save-hero-btn').addEventListener('click', function () {
    state.heroTitle    = elHeroTitle.value;
    state.heroSubtitle = elHeroSub.value;
    state.heroCtaText  = elHeroCtaText.value;
    state.heroCtaLink  = elHeroCtaLink.value;
    persist(function (ok) { ok ? toast('Hero kaydedildi ✓') : toast('Kayıt hatası!', true); });
  });

  document.getElementById('srv-save-navbar-btn').addEventListener('click', function () {
    state.navbarItems = elNavbarItems.value;
    persist(function (ok) { ok ? toast('Navbar kaydedildi ✓') : toast('Kayıt hatası!', true); });
  });

  document.getElementById('srv-save-all-btn').addEventListener('click', function () {
    var btn = this;
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-light fa-spinner fa-spin"></i> Kaydediliyor…';
    state.heroTitle    = elHeroTitle.value;
    state.heroSubtitle = elHeroSub.value;
    state.heroCtaText  = elHeroCtaText.value;
    state.heroCtaLink  = elHeroCtaLink.value;
    state.navbarItems  = elNavbarItems.value;
    persist(function (ok) {
      btn.disabled = false;
      btn.innerHTML = '<i class="fa-light fa-floppy-disk"></i> Tümünü Kaydet';
      if (ok) { toast('Kaydedildi ✓'); }
      else    { toast('Kayıt hatası!', true); }
    });
  });


  bindEditor();
  renderPage();
  renderList();
  renderEditor();
  initSrvDropzones();
  if (window.admApi) { window.admApi.loadSection(getKey()).then(function(d) { if (d) { state = Object.assign(defaultState(), d, { services: (d.services || []).map(function(x) { return defSrv(x); }) }); if (!state.selectedId && state.services[0]) state.selectedId = state.services[0].id; srvDz1 = null; srvDz2 = null; renderPage(); renderList(); renderEditor(); } }); }

  /* Dil değişimi */
  window.addEventListener('adm-lang-beforesave', function () { persist(); });
  window.addEventListener('adm-langchange', function () {
    if (window.admApi) {
      window.admApi.loadSection(getKey()).then(function(d) {
        if (d) { state = Object.assign(defaultState(), d, { services: (d.services || []).map(function(x) { return defSrv(x); }) }); }
        else { state = defaultState(); }
        if (!state.selectedId && state.services[0]) state.selectedId = state.services[0].id;
        srvDz1 = null; srvDz2 = null;
        renderPage(); renderList(); renderEditor();
      });
    } else {
      state = load();
      if (!state.selectedId && state.services[0]) state.selectedId = state.services[0].id;
      srvDz1 = null; srvDz2 = null;
      renderPage(); renderList(); renderEditor();
    }
  });
})();
</script>

</body>
</html>
