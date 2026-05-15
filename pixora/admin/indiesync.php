<!doctype html>
<html class="no-js" lang="tr">

<head>
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <title>IndieSync | 23 Studios Admin</title>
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
  <script src="../assets/js/admin-portfolio.js"></script>
</head>

<body class="px-admin-body">

  <div class="px-admin-layout">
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
          <li><a href="about"><i class="fa-light fa-circle-info"></i> Hakkımızda</a></li>
          <li><a href="projects"><i class="fa-light fa-folder-open"></i> Projeler</a></li>
          <li><a href="indiesync" class="active"><i class="fa-light fa-gamepad"></i> IndieSync</a></li>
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

    <main class="px-admin-main">
      <header class="px-admin-topbar">
        <div class="px-admin-topbar-left">
          <h1 class="px-admin-page-title">IndieSync</h1>
          <p class="px-admin-page-subtitle">Indie proje listesini ve hero kartlarını yönet.</p>
        </div>
        <div class="px-admin-topbar-right">
          <button class="px-admin-user-btn" type="button">
            <span class="px-admin-user-avatar">23</span>
            <span class="px-admin-user-name">Admin</span>
          </button>
        </div>
      </header>

      <section class="px-admin-section px-admin-section-data">

        <!-- ── Dil Seçici ──────────────────────────────────── -->
        <div id="adm-lang-bar" class="adm-lang-bar">
          <span class="adm-lang-bar-label"><i class="fa-light fa-language"></i> Dil / Language</span>
          <button type="button" class="adm-lang-btn" data-lang="tr">TR — Türkçe</button>
          <button type="button" class="adm-lang-btn" data-lang="en">EN — English</button>
          <button type="button" class="adm-lang-btn" data-lang="ar">AR — العربية</button>
        </div>

        <div class="px-admin-section-header">
          <h2>IndieSync</h2>
          <p>Sol menüden proje seç, sağ panelden içeriği düzenle. Sırala, ekle, sil — hepsi tek ekranda.</p>
        </div>

        <div class="px-admin-form-block">
          <div class="px-admin-projects-toolbar">
            <div>
              <h3 class="px-admin-form-title mb-1">IndieSync Sayfası Ayarları</h3>
              <p class="px-admin-form-desc">Hero metni + istatistik kutuları.</p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
              <button type="button" class="px-admin-btn-save" id="px-admin-indiesync-save">
                Kaydet
              </button>
            </div>
          </div>

          <div class="row g-3 mt-1">
            <div class="col-12">
              <label class="form-label">Hero Metni (paragraf)</label>
              <textarea class="form-control px-admin-input px-admin-textarea" rows="3" id="px-indiesync-hero-text"></textarea>
            </div>
          </div>
          <div class="row g-3 mt-2">
            <div class="col-md-3">
              <label class="form-label">İstatistik 1 Sayı</label>
              <input type="text" class="form-control px-admin-input" id="px-indiesync-stat1-num">
            </div>
            <div class="col-md-3">
              <label class="form-label">İstatistik 1 Etiket</label>
              <input type="text" class="form-control px-admin-input" id="px-indiesync-stat1-label">
            </div>
            <div class="col-md-3">
              <label class="form-label">İstatistik 2 Sayı</label>
              <input type="text" class="form-control px-admin-input" id="px-indiesync-stat2-num">
            </div>
            <div class="col-md-3">
              <label class="form-label">İstatistik 2 Etiket</label>
              <input type="text" class="form-control px-admin-input" id="px-indiesync-stat2-label">
            </div>
          </div>
        </div>

        <!-- ── Features Strip ─────────────────────────────── -->
        <div class="px-admin-form-block" style="margin-top:20px;">
          <div class="px-admin-projects-toolbar" style="margin-bottom:16px;">
            <div>
              <h3 class="px-admin-form-title mb-1"><i class="fa-light fa-grid-2" style="color:var(--adm-accent);margin-right:6px;"></i>Features Strip (4 Kart)</h3>
              <p class="px-admin-form-desc">Hero bölümünün altındaki 4 özellik kartı.</p>
            </div>
          </div>
          <div class="row g-3">
            <?php for ($fi = 0; $fi < 4; $fi++): ?>
            <div class="col-md-6">
              <div style="background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);border-radius:10px;padding:14px;">
                <div class="mb-2" style="font-size:11px;font-weight:700;color:rgba(255,255,255,.4);text-transform:uppercase;letter-spacing:.07em;"><?= $fi+1 ?>. Kart</div>
                <div class="mb-2">
                  <label class="form-label" style="font-size:12px;">Başlık</label>
                  <input type="text" class="form-control px-admin-input" id="px-indie-feat-<?= $fi ?>-title">
                </div>
                <div>
                  <label class="form-label" style="font-size:12px;">Açıklama</label>
                  <input type="text" class="form-control px-admin-input" id="px-indie-feat-<?= $fi ?>-desc">
                </div>
              </div>
            </div>
            <?php endfor; ?>
          </div>
        </div>

        <!-- ── About the Program ──────────────────────────── -->
        <div class="px-admin-form-block" style="margin-top:20px;">
          <div class="px-admin-projects-toolbar" style="margin-bottom:16px;">
            <div>
              <h3 class="px-admin-form-title mb-1"><i class="fa-light fa-circle-info" style="color:var(--adm-accent);margin-right:6px;"></i>About the Program</h3>
              <p class="px-admin-form-desc">Sol kolon: etiket, başlık, açıklama, buton metni. Sağ: 4 özellik kutusu.</p>
            </div>
          </div>
          <div class="row g-3 mb-3">
            <div class="col-md-3">
              <label class="form-label">Bölüm Etiketi <span class="text-muted" style="font-size:11px;">(About the Program)</span></label>
              <input type="text" class="form-control px-admin-input" id="px-indie-about-label" placeholder="About the Program">
            </div>
            <div class="col-md-9">
              <label class="form-label">Başlık</label>
              <input type="text" class="form-control px-admin-input" id="px-indie-about-title" placeholder="Built for indie studios. Priced for them too.">
            </div>
            <div class="col-md-9">
              <label class="form-label">Açıklama Paragrafı</label>
              <textarea class="form-control px-admin-input px-admin-textarea" rows="3" id="px-indie-about-desc" placeholder="We started IndieSync because..."></textarea>
            </div>
            <div class="col-md-3">
              <label class="form-label">Buton Metni</label>
              <input type="text" class="form-control px-admin-input" id="px-indie-about-btn" placeholder="Join IndieSync →">
            </div>
          </div>
          <div style="font-size:11px;font-weight:700;color:rgba(255,255,255,.4);text-transform:uppercase;letter-spacing:.07em;margin-bottom:10px;">Sağ Kolon — 4 Özellik Kutusu</div>
          <div class="row g-3">
            <?php for ($ai = 0; $ai < 4; $ai++): ?>
            <div class="col-md-6">
              <div style="background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);border-radius:10px;padding:14px;">
                <div class="mb-2" style="font-size:11px;font-weight:700;color:rgba(255,255,255,.4);text-transform:uppercase;letter-spacing:.07em;"><?= $ai+1 ?>. Kutu</div>
                <div class="mb-2">
                  <label class="form-label" style="font-size:12px;">Başlık</label>
                  <input type="text" class="form-control px-admin-input" id="px-indie-about-item-<?= $ai ?>-title">
                </div>
                <div>
                  <label class="form-label" style="font-size:12px;">Açıklama</label>
                  <input type="text" class="form-control px-admin-input" id="px-indie-about-item-<?= $ai ?>-desc">
                </div>
              </div>
            </div>
            <?php endfor; ?>
          </div>
        </div>

        <!-- ── CTA (Get a Free Quote) ────────────────────── -->
        <div class="px-admin-form-block" style="margin-top:20px;">
          <div class="px-admin-projects-toolbar" style="margin-bottom:12px;">
            <div>
              <h3 class="px-admin-form-title mb-1"><i class="fa-light fa-circle-arrow-right" style="color:var(--adm-accent);margin-right:6px;"></i>Sayfa Sonu CTA</h3>
              <p class="px-admin-form-desc">Sayfanın en altındaki büyük daire CTA butonu metni.</p>
            </div>
          </div>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">CTA Metni</label>
              <input type="text" class="form-control px-admin-input" id="px-indie-cta-text" placeholder="Get a Free Quote">
            </div>
          </div>
        </div>

        <div class="row g-3">
          <!-- Sol: Alt menü -->
          <div class="col-xl-4">
            <div class="px-admin-form-block">
              <div class="px-admin-projects-toolbar">
                <div>
                  <h3 class="px-admin-form-title mb-1">Indie Proje Listesi</h3>
                  <p class="px-admin-form-desc">Sürükle-bırak ile sırala. Seçilen proje sağ panelde açılır.</p>
                </div>
                <button type="button" class="px-admin-btn-save" id="px-admin-indiesync-add">
                  <i class="fa-light fa-plus"></i> Yeni Proje
                </button>
              </div>
              <div class="row g-2 mt-2">
                <div class="col-12">
                  <input type="search" class="form-control px-admin-input" id="px-admin-indiesync-search" placeholder="Indie projelerde ara...">
                </div>
              </div>

              <div class="mt-3" id="px-admin-indiesync-list" aria-label="IndieSync project list"></div>
              <div class="mt-3">
                <label class="form-label">"More Indie Games" Butonu Metni</label>
                <input type="text" class="form-control px-admin-input" id="px-indiesync-more-btn-text">
              </div>
            </div>
          </div>

          <!-- Sağ: Düzenleyici -->
          <div class="col-xl-8">
            <div class="px-admin-form-block">
              <div class="px-admin-projects-toolbar">
                <div>
                  <h3 class="px-admin-form-title mb-1">Proje İçeriği</h3>
                  <p class="px-admin-form-desc mb-0">Kart bilgileri + detay sayfası içerikleri.</p>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                  <a href="#" class="px-admin-btn-ghost" id="px-admin-indiesync-open" target="_blank" rel="noopener noreferrer">
                    <i class="fa-light fa-arrow-up-right-from-square"></i> Detay sayfasını aç
                  </a>
                  <button type="button" class="btn btn-outline-danger btn-sm" id="px-admin-indiesync-delete">
                    <i class="fa-light fa-trash"></i> Sil
                  </button>
                </div>
              </div>
              <!-- Dil Tamamlama Paneli -->
              <div id="px-indie-lang-bar" style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;padding:10px 14px;margin-bottom:8px;background:rgba(255,255,255,.03);border:1px solid rgba(255,255,255,.08);border-radius:10px;">
                <span style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:rgba(255,255,255,.4);margin-right:4px;">Dil Durumu</span>
              </div>

              <div class="mt-3">
                <div class="btn-group" role="tablist" aria-label="IndieSync editor tabs">
                  <button type="button" class="btn btn-sm btn-outline-dark active" data-px-tab="card" id="px-itab-card">Grid Kartı</button>
                  <button type="button" class="btn btn-sm btn-outline-dark" data-px-tab="detail" id="px-itab-detail">Detay Sayfası</button>
                </div>
              </div>

              <!-- Kart sekmesi -->
              <div class="mt-3" id="px-ipane-card">
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label">Kart Başlığı</label>
                    <input type="text" class="form-control px-admin-input" id="px-icard-title">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">SEO URL <small class="text-muted">(İngilizce başlıktan otomatik oluşur — tüm dillerde aynı)</small></label>
                    <input type="text" class="form-control px-admin-input" id="px-icard-slug" readonly style="background:rgba(255,255,255,.05);cursor:default;color:#aaa;" placeholder="/indiesync/game-title">
                  </div>
                  <div class="col-12 mt-2">
                    <label class="form-label fw-semibold">Kapak Görseli</label>
                    <div class="ap-dz ap-dz-card" id="px-icard-cover-dz" data-dims="900×1200px · Dikey · JPG/PNG" style="max-width:220px;"></div>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Kategoriler (virgülle)</label>
                    <input type="text" class="form-control px-admin-input" id="px-icard-categories" placeholder="Text Localization, LQA">
                  </div>
                </div>
              </div>

              <!-- Detay sekmesi -->
              <div class="mt-3" id="px-ipane-detail" style="display:none;">
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label">Detay Başlığı</label>
                    <input type="text" class="form-control px-admin-input" id="px-idetail-title">
                  </div>
                  <div class="col-12 mt-2">
                    <label class="form-label fw-semibold">Banner Görseli</label>
                    <div class="ap-dz ap-dz-banner" id="px-idetail-banner-dz" data-dims="1920×1080px · Yatay · JPG/PNG"></div>
                  </div>

                  <div class="col-md-3">
                    <label class="form-label">Client</label>
                    <input type="text" class="form-control px-admin-input" id="px-idetail-client">
                  </div>
                  <div class="col-md-3">
                    <label class="form-label">Service</label>
                    <input type="text" class="form-control px-admin-input" id="px-idetail-service">
                  </div>
                  <div class="col-md-3">
                    <label class="form-label">Language</label>
                    <input type="text" class="form-control px-admin-input" id="px-idetail-language">
                  </div>
                  <div class="col-md-3">
                    <label class="form-label">Year</label>
                    <input type="text" class="form-control px-admin-input" id="px-idetail-year">
                  </div>

                  <div class="col-12">
                    <label class="form-label">Proje Özeti – Paragraf 1</label>
                    <textarea class="form-control px-admin-input px-admin-textarea" rows="3" id="px-idetail-summary1"></textarea>
                  </div>
                  <div class="col-12">
                    <label class="form-label">Proje Özeti – Paragraf 2</label>
                    <textarea class="form-control px-admin-input px-admin-textarea" rows="3" id="px-idetail-summary2"></textarea>
                  </div>
                  <div class="col-12">
                    <label class="form-label">Proje Özeti – Madde Listesi (her satır bir madde)</label>
                    <textarea class="form-control px-admin-input px-admin-textarea" rows="4" id="px-idetail-bullets"></textarea>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">"Tüm Projeler" Geri Dönüş Linki</label>
                    <input type="text" class="form-control px-admin-input" id="px-idetail-backLink">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">"Tüm Projeler" Buton Metni</label>
                    <input type="text" class="form-control px-admin-input" id="px-idetail-backText">
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </main>
  </div>

<script>
(function () {
  var STORAGE_KEY = 'px-admin-indiesync-v1';
  var BASE_KEY = STORAGE_KEY;
  var langSwitchGen = 0;
  function getKey() {
    return window.admLang ? window.admLang.langKey(BASE_KEY) : (BASE_KEY + '::en');
  }

  function uid() {
    return 'i_' + Math.random().toString(16).slice(2) + '_' + Date.now().toString(16);
  }

  function safeJsonParse(str) {
    try { return JSON.parse(str); } catch (_) { return null; }
  }

  function deepCloneJson(obj) {
    try { return JSON.parse(JSON.stringify(obj)); } catch (e) { return obj; }
  }

  var PxI = window.PxPortfolioAdmin.idsForPrefix('i');

  function normalizeProjectFromApi(raw) {
    return normalizeProject(deepCloneJson(raw));
  }

  /* ── Çok Dil Altyapısı ─────────────────────────────────────────────────── */
  var ALL_LANGS  = ['tr', 'en', 'ar'];
  var LANG_META  = { tr: { flag: '🇹🇷', label: 'Türkçe' }, en: { flag: '🇬🇧', label: 'English' }, ar: { flag: '🇸🇦', label: 'العربية' } };
  function getCurLang() { return window.admLang ? window.admLang.getLang() : 'en'; }

  var langIndieIds          = { tr: new Set(), en: new Set(), ar: new Set() };
  var langIndieWithContent  = { tr: new Set(), en: new Set(), ar: new Set() };

  function indieHasContent(p) {
    var t = (p.cardTitle || p.name || '').trim();
    var tl = t.toLowerCase();
    return t.length > 0 && tl !== 'new indie project' && tl !== 'new indie projects' && tl !== 'yeni indie proje';
  }

  function loadAllLangIndies() {
    var curLang  = getCurLang();
    var curProjs = state.projects || [];
    langIndieIds[curLang]         = new Set(curProjs.map(function(p) { return p.id; }));
    langIndieWithContent[curLang] = new Set(curProjs.filter(indieHasContent).map(function(p) { return p.id; }));
    if (!window.admApi) return Promise.resolve();
    var promises = ALL_LANGS.filter(function(l) { return l !== curLang; }).map(function(l) {
      return window.admApi.loadSection(BASE_KEY + '::' + l).then(function(d) {
        var projs = (d && d.projects) ? d.projects : [];
        langIndieIds[l]         = new Set(projs.map(function(p) { return p.id; }));
        langIndieWithContent[l] = new Set(projs.filter(indieHasContent).map(function(p) { return p.id; }));
      }).catch(function() { langIndieIds[l] = new Set(); langIndieWithContent[l] = new Set(); });
    });
    return Promise.all(promises).then(function() { renderIndieLangBar(); });
  }

  function renderIndieLangBar() {
    var bar = document.getElementById('px-indie-lang-bar');
    if (!bar) return;
    var p = selectedProject(); var pid = p ? p.id : '__none__'; var curLang = getCurLang();
    var html = '<span style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:rgba(255,255,255,.4);margin-right:4px;flex-shrink:0;">Dil Durumu</span>';
    ALL_LANGS.forEach(function(lang) {
      var meta = LANG_META[lang]; var isCurrent = lang === curLang;
      var hasId = langIndieIds[lang] && langIndieIds[lang].has(pid);
      var hasContent = langIndieWithContent[lang] && langIndieWithContent[lang].has(pid);
      var color = isCurrent ? '#e63946' : hasContent ? '#22c55e' : hasId ? '#f59e0b' : 'rgba(255,255,255,.25)';
      var icon  = isCurrent ? 'fa-pencil' : hasContent ? 'fa-check' : hasId ? 'fa-language' : 'fa-triangle-exclamation';
      var label = isCurrent ? 'Düzenleniyor' : hasContent ? 'Mevcut' : hasId ? 'Çeviri Bekleniyor' : 'Eksik';
      var bg = isCurrent ? 'rgba(230,57,70,.15)' : hasContent ? 'rgba(34,197,94,.12)' : hasId ? 'rgba(245,158,11,.12)' : 'rgba(255,255,255,.05)';
      html += '<span style="display:inline-flex;align-items:center;gap:5px;padding:4px 12px;border-radius:20px;font-size:11px;font-weight:600;background:' + bg + ';border:1px solid ' + color + ';color:' + color + ';">' +
        meta.flag + ' ' + lang.toUpperCase() + ' <i class="fa-light ' + icon + '" style="font-size:10px;"></i>' +
        ' <span style="opacity:.75;font-size:9.5px;">' + label + '</span></span>';
    });
    bar.innerHTML = html;
  }

  function deleteIndieFromOtherLangs(projId) {
    var curLang = getCurLang();
    ALL_LANGS.filter(function(l) { return l !== curLang; }).forEach(function(lang) {
      var key = BASE_KEY + '::' + lang;
      if (!window.admApi) return;
      window.admApi.loadSection(key).then(function(d) {
        if (!d || !Array.isArray(d.projects)) return;
        var before = d.projects.length;
        d.projects = d.projects.filter(function(x) { return !PxI.looselyMatch(x.id, projId); });
        if (d.projects.length === before) return;
        langIndieIds[lang]         = new Set(d.projects.map(function(x) { return x.id; }));
        langIndieWithContent[lang] = new Set(d.projects.filter(indieHasContent).map(function(x) { return x.id; }));
        window.admApi.saveSection(key, d);
      }).catch(function() {});
    });
  }

  /* PHP slugify() ile birebir aynı mantık */
  function jsSlugify(text) {
    if (!text) return '';
    var map = {'ğ':'g','Ğ':'g','ş':'s','Ş':'s','ı':'i','İ':'i','ö':'o','Ö':'o','ü':'u','Ü':'u','ç':'c','Ç':'c','—':'-','–':'-','™':'','®':'','©':'',':':'','\u2019':'','\u2018':'','"':'',"'":''};
    text = text.replace(/./g, function(c){ return map.hasOwnProperty(c) ? map[c] : c; });
    text = text.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    return text;
  }

  /* EN indie proje önbelleği — SEO URL her zaman EN başlığından üretilir */
  var enIndiesyncById = {};

  function loadEnIndiesync() {
    if (!window.admApi) return Promise.resolve();
    var enKey = window.admLang ? window.admLang.langKey(BASE_KEY, 'en') : BASE_KEY + '::en';
    return window.admApi.loadSection(enKey).then(function(d) {
      enIndiesyncById = {};
      if (d && d.projects) {
        d.projects.forEach(function(p) {
          if (p.id != null && String(p.id).trim() !== '') {
            enIndiesyncById[String(p.id)] = deepCloneJson(p);
          }
        });
      }
      renderEditor();
      renderList();
    });
  }

  function getEnIndiesyncTitle(p) {
    var pid = p && p.id != null ? String(p.id) : '';
    var enP = pid ? enIndiesyncById[pid] : null;
    return enP ? (enP.cardTitle || enP.name || p.cardTitle || '') : (p.cardTitle || p.name || '');
  }

  function indiesyncSeoUrl(p) {
    return '/indiesync/' + jsSlugify(getEnIndiesyncTitle(p));
  }

  function isGenericIndieTitle(t) {
    if (!t || !String(t).trim()) return true;
    var x = String(t).trim().toLowerCase();
    return x === 'new indie project' || x === 'new indie projects' || x === 'yeni indie proje' || x === 'untitled' || x === 'untitled project';
  }

  /** name "Untitled Project" kalınca gerçek başlık cardTitle’da; placeholder name kart başlığını ezmesin. */
  function resolveIndieNameAndCardTitle(p) {
    var rawName = String(p.name != null ? p.name : '').trim();
    var rawCard = String(p.cardTitle != null ? p.cardTitle : '').trim();
    var nameOk = rawName && !isGenericIndieTitle(rawName);
    var cardOk = rawCard && !isGenericIndieTitle(rawCard);
    var nameOut, cardOut;
    if (cardOk) {
      cardOut = rawCard;
      nameOut = nameOk ? rawName : rawCard;
    } else if (nameOk) {
      nameOut = rawName;
      cardOut = rawName;
    } else {
      var pick = rawCard || rawName;
      if (!pick) {
        cardOut = 'Untitled Project';
        nameOut = 'Untitled Project';
      } else {
        cardOut = pick;
        nameOut = pick;
      }
    }
    return { nameOut: nameOut, cardOut: cardOut };
  }

  function escapeHtml(s) {
    return String(s == null ? '' : s)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  /** /indiesync/ertugrul-of-ulukayin → "Ertugrul Of Ulukayin" */
  function prettyTitleFromIndiesyncPath(path) {
    if (!path) return '';
    var s = String(path).replace(/^\/indiesync\//i, '').replace(/\.html?$/i, '').replace(/^\//, '').trim();
    if (!s) return '';
    return s.split(/[-_]+/).filter(Boolean).map(function (w) {
      return w.charAt(0).toUpperCase() + w.slice(1).toLowerCase();
    }).join(' ');
  }

  function indieListLabel(p) {
    var ct = (p.cardTitle || '').trim();
    if (ct && !isGenericIndieTitle(ct)) return ct;
    var nm = (p.name || '').trim();
    if (nm && !isGenericIndieTitle(nm)) return nm;
    var dt = (p.detail && p.detail.title) ? String(p.detail.title).trim() : '';
    if (dt && !isGenericIndieTitle(dt)) return dt;
    var enP = p.id ? enIndiesyncById[String(p.id)] : null;
    if (enP) {
      var enTitle = (enP.cardTitle || enP.name || '').trim();
      if (enTitle && !isGenericIndieTitle(enTitle)) return enTitle + ' ★';
    }
    return 'Untitled (#' + (p.id || '?').toString().slice(-4) + ')';
  }

  function normalizeProject(p) {
    var idRaw = p.id;
    var id = (idRaw !== undefined && idRaw !== null && String(idRaw).trim() !== '') ? String(idRaw) : uid();

    var rawName = p.name != null ? String(p.name) : '';
    var rawCard = p.cardTitle != null ? String(p.cardTitle) : '';

    var rawSlug = (p.slug && String(p.slug).trim()) || '';
    var forSeo = Object.assign({}, p, { id: id, cardTitle: rawCard, name: rawName });
    var computed = indiesyncSeoUrl(forSeo);
    var slug = /^\/indiesync\/.+/i.test(rawSlug) ? rawSlug : computed;

    var nameOut = rawName || rawCard || '';
    var cardOut = rawCard || rawName || '';

    var d = (p.detail && typeof p.detail === 'object') ? p.detail : {};

    var detailTitle = d.title != null ? String(d.title) : '';
    if (!detailTitle.trim()) detailTitle = cardOut;

    var cats = Array.isArray(p.categories) ? p.categories.slice()
             : (typeof p.categories === 'string' ? p.categories.split(',').map(function(s){return s.trim();}).filter(Boolean) : []);

    var bl = [];
    if (Array.isArray(d.bullets)) bl = d.bullets.slice();
    else if (typeof d.bullets === 'string') bl = d.bullets.split('\n').map(function(s){return s.trim();}).filter(Boolean);

    var st = [];
    if (Array.isArray(d.steps)) st = d.steps.map(function(step) { return step && typeof step === 'object' ? deepCloneJson(step) : step; });

    return {
      id: id,
      name: nameOut,
      cardTitle: cardOut,
      slug: slug,
      cover: p.cover != null ? String(p.cover) : '',
      categories: cats,
      detail: {
        title:      detailTitle,
        banner:     d.banner  != null ? String(d.banner)  : (p.cover || ''),
        client:     d.client  != null ? String(d.client)  : '',
        service:    d.service != null ? String(d.service) : '',
        language:   d.language!= null ? String(d.language): '',
        year:       d.year    != null ? String(d.year)    : '',
        summary1:   d.summary1!= null ? String(d.summary1): '',
        summary2:   d.summary2!= null ? String(d.summary2): '',
        bullets:    bl,
        stepsTitle: d.stepsTitle != null ? String(d.stepsTitle) : '',
        steps:      st,
        backLink:   d.backLink != null ? String(d.backLink) : '/indiesync',
        backText:   d.backText != null ? String(d.backText) : 'All IndieSync Games'
      }
    };
  }

  function newBlankIndieProject() {
    return normalizeProject(deepCloneJson({
      name: 'New Indie Projects',
      cardTitle: 'New Indie Projects',
      slug: '',
      cover: '',
      categories: [],
      detail: {
        title: '',
        banner: '',
        client: '',
        service: '',
        language: '',
        year: '',
        summary1: '',
        summary2: '',
        bullets: [],
        stepsTitle: '',
        steps: [],
        backLink: '/indiesync',
        backText: 'All IndieSync Games'
      }
    }));
  }

  function defaultFeatures() {
    return [
      { title: 'Flexible Pricing',        desc: 'Indie-friendly rates without compromising on quality or coverage.' },
      { title: 'Dedicated Team',          desc: 'Indie-specialist translators and testers assigned to your project.' },
      { title: 'Turkish & Multi-Language',desc: 'Native Turkish support plus multi-language expansion options.' },
      { title: 'Platform-Ready',          desc: 'Steam, console, and mobile — certified and compliant on every platform.' }
    ];
  }

  function defaultAbout() {
    return {
      label:   'About the Program',
      title:   'Built for indie studios. Priced for them too.',
      desc:    'We started IndieSync because we love indie games — and because we know how brutal the localization market can be for small studios. IndieSync gives you the same quality AAA publishers get, on a budget that actually makes sense for your game.',
      btnText: 'Join IndieSync →',
      items: [
        { title: 'Native Turkish Team', desc: 'Every translator and tester is a native Turkish speaker who actually plays games.' },
        { title: 'Voice-Over Option',   desc: 'Full Turkish voice acting with professional studio recording at indie-friendly rates.' },
        { title: 'Localization QA',     desc: 'Functional and linguistic testing included. We catch the bugs before your players do.' },
        { title: 'Fast Turnaround',     desc: 'Agile workflows so your game ships Turkish on day one. We respect your launch window.' }
      ]
    };
  }

  function emptyIndiesyncState() {
    return {
      hero: { text: '', stat1: { num: '', label: '' }, stat2: { num: '', label: '' } },
      moreBtnText: 'More Indie Games',
      features: [ {title:'',desc:''}, {title:'',desc:''}, {title:'',desc:''}, {title:'',desc:''} ],
      about: { label:'', title:'', desc:'', btnText:'',
               items: [ {title:'',desc:''}, {title:'',desc:''}, {title:'',desc:''}, {title:'',desc:''} ] },
      ctaText: '',
      projects: [],
      selectedId: null,
      ui: { tab: 'card', search: '' }
    };
  }

  function defaultState() {
    return {
      hero: {
        text: "AAA-quality Turkish localization for indie developers — without the enterprise price tag. Flexible deals, a dedicated team, and real passion for indie games.",
        stat1: { num: "50+", label: "Indie Titles" },
        stat2: { num: "2019", label: "Program Start" }
      },
      moreBtnText: "More Indie Games",
      features: defaultFeatures(),
      about:    defaultAbout(),
      ctaText:  'Get a Free Quote',
      projects: [],
      selectedId: null,
      ui: { tab: 'card', search: '' }
    };
  }

  function normalizeFeatures(raw) {
    var def = [ {title:'',desc:''}, {title:'',desc:''}, {title:'',desc:''}, {title:'',desc:''} ];
    if (!Array.isArray(raw)) return def;
    var out = [];
    for (var i = 0; i < 4; i++) {
      var item = raw[i] || {};
      out.push({ title: item.title != null ? String(item.title) : '', desc: item.desc != null ? String(item.desc) : '' });
    }
    return out;
  }

  function normalizeAbout(raw) {
    var r = (raw && typeof raw === 'object') ? raw : {};
    var items = [];
    var rawItems = Array.isArray(r.items) ? r.items : [];
    for (var i = 0; i < 4; i++) {
      var it = rawItems[i] || {};
      items.push({ title: it.title != null ? String(it.title) : '', desc: it.desc != null ? String(it.desc) : '' });
    }
    return {
      label:   r.label   != null ? String(r.label)   : '',
      title:   r.title   != null ? String(r.title)   : '',
      desc:    r.desc    != null ? String(r.desc)    : '',
      btnText: r.btnText != null ? String(r.btnText) : '',
      items:   items
    };
  }

  function loadState() {
    var saved = safeJsonParse(localStorage.getItem(getKey()));
    if (!saved || saved.projects === undefined || saved.projects === null) return emptyIndiesyncState();
    var projs = (saved.projects || []).map(normalizeProjectFromApi);
    var sel = projs.length ? PxI.canonicalizeSelectedId(projs, saved.selectedId) : null;
    var st = {
      hero: saved.hero || defaultState().hero,
      moreBtnText: saved.moreBtnText || "More Indie Games",
      features: normalizeFeatures(saved.features),
      about:    normalizeAbout(saved.about),
      ctaText:  saved.ctaText != null ? String(saved.ctaText) : '',
      projects: projs,
      selectedId: sel,
      ui: saved.ui || { tab: 'card', search: '' }
    };
    return st;
  }

  var state = loadState();
  if (!state.selectedId && state.projects[0]) state.selectedId = state.projects[0].id;

  var serverReady = !window.admApi;
  var indieDeferredPersistTimer = null;
  var INDIE_PERSIST_DEBOUNCE_MS = 500;

  function syncLocalFromState() {
    try {
      localStorage.setItem(getKey(), JSON.stringify({
        hero: state.hero, moreBtnText: state.moreBtnText,
        features: state.features, about: state.about, ctaText: state.ctaText,
        projects: state.projects, selectedId: state.selectedId, ui: state.ui
      }));
    } catch (e) { /* ignore */ }
  }

  var elHeroText = document.getElementById('px-indiesync-hero-text');
  var elStat1Num = document.getElementById('px-indiesync-stat1-num');
  var elStat1Label = document.getElementById('px-indiesync-stat1-label');
  var elStat2Num = document.getElementById('px-indiesync-stat2-num');
  var elStat2Label = document.getElementById('px-indiesync-stat2-label');
  var elMoreBtnText = document.getElementById('px-indiesync-more-btn-text');

  var elList = document.getElementById('px-admin-indiesync-list');
  var elSearch = document.getElementById('px-admin-indiesync-search');
  var sectionDataEl = document.querySelector('.px-admin-section-data');
  var btnAdd = document.getElementById('px-admin-indiesync-add');
  var btnDelete = document.getElementById('px-admin-indiesync-delete');
  var btnSave = document.getElementById('px-admin-indiesync-save');
  var btnOpen = document.getElementById('px-admin-indiesync-open');

  var tabCard = document.getElementById('px-itab-card');
  var tabDetail = document.getElementById('px-itab-detail');
  var paneCard = document.getElementById('px-ipane-card');
  var paneDetail = document.getElementById('px-ipane-detail');

  var coverDz = null;
  var bannerDz = null;

  var f = {
    cardTitle: document.getElementById('px-icard-title'),
    slug: document.getElementById('px-icard-slug'),
    categories: document.getElementById('px-icard-categories'),
    dTitle: document.getElementById('px-idetail-title'),
    dClient: document.getElementById('px-idetail-client'),
    dService: document.getElementById('px-idetail-service'),
    dLanguage: document.getElementById('px-idetail-language'),
    dYear: document.getElementById('px-idetail-year'),
    dSum1: document.getElementById('px-idetail-summary1'),
    dSum2: document.getElementById('px-idetail-summary2'),
    dBullets: document.getElementById('px-idetail-bullets'),
    backLink: document.getElementById('px-idetail-backLink'),
    backText: document.getElementById('px-idetail-backText')
  };

  /**
   * MySQL `sections.data` — hero, moreBtnText, projects (detaylar dahil). Kaydet → POST → DB.
   * selectedId/ui sadece localStorage.
   */
  function readIndieDetailFromDom(fallback) {
    var d = fallback && typeof fallback === 'object' ? fallback : {};
    var bulletEl = document.getElementById('px-idetail-bullets');
    var rawBullets = bulletEl ? bulletEl.value : '';
    var bullets = rawBullets
      ? rawBullets.split('\n').map(function(s){return s.trim();}).filter(Boolean)
      : (Array.isArray(d.bullets) ? d.bullets : []);
    function v(id, fb) { var el = document.getElementById(id); return el ? el.value : fb; }
    return {
      title:      v('px-idetail-title',    d.title    != null ? d.title    : ''),
      banner:     d.banner  != null ? d.banner  : '',
      client:     v('px-idetail-client',   d.client   != null ? d.client   : ''),
      service:    v('px-idetail-service',  d.service  != null ? d.service  : ''),
      language:   v('px-idetail-language', d.language != null ? d.language : ''),
      year:       v('px-idetail-year',     d.year     != null ? d.year     : ''),
      summary1:   v('px-idetail-summary1', d.summary1 != null ? d.summary1 : ''),
      summary2:   v('px-idetail-summary2', d.summary2 != null ? d.summary2 : ''),
      bullets:    bullets,
      stepsTitle: d.stepsTitle != null ? d.stepsTitle : '',
      steps:      Array.isArray(d.steps) ? d.steps : [],
      backLink:   v('px-idetail-backLink', d.backLink != null ? d.backLink : '/indiesync'),
      backText:   v('px-idetail-backText', d.backText != null ? d.backText : 'All IndieSync Games')
    };
  }

  function readFeaturesFromDom() {
    var out = [];
    for (var i = 0; i < 4; i++) {
      var tEl = document.getElementById('px-indie-feat-' + i + '-title');
      var dEl = document.getElementById('px-indie-feat-' + i + '-desc');
      var fb  = (state.features && state.features[i]) ? state.features[i] : {};
      out.push({
        title: tEl ? tEl.value : (fb.title != null ? fb.title : ''),
        desc:  dEl ? dEl.value : (fb.desc  != null ? fb.desc  : '')
      });
    }
    return out;
  }

  function readAboutFromDom() {
    function v(id, fb) { var el = document.getElementById(id); return el ? el.value : fb; }
    var sb = state.about || {};
    var items = [];
    for (var i = 0; i < 4; i++) {
      var tEl = document.getElementById('px-indie-about-item-' + i + '-title');
      var dEl = document.getElementById('px-indie-about-item-' + i + '-desc');
      var ib  = (sb.items && sb.items[i]) ? sb.items[i] : {};
      items.push({
        title: tEl ? tEl.value : (ib.title != null ? ib.title : ''),
        desc:  dEl ? dEl.value : (ib.desc  != null ? ib.desc  : '')
      });
    }
    return {
      label:   v('px-indie-about-label',  sb.label   != null ? sb.label   : ''),
      title:   v('px-indie-about-title',  sb.title   != null ? sb.title   : ''),
      desc:    v('px-indie-about-desc',   sb.desc    != null ? sb.desc    : ''),
      btnText: v('px-indie-about-btn',    sb.btnText != null ? sb.btnText : ''),
      items:   items
    };
  }

  function stateForApi() {
    var heroText  = elHeroText   ? elHeroText.value   : (state.hero && state.hero.text  != null ? state.hero.text  : '');
    var s1num     = elStat1Num   ? elStat1Num.value   : (state.hero && state.hero.stat1 ? state.hero.stat1.num   : '');
    var s1label   = elStat1Label ? elStat1Label.value : (state.hero && state.hero.stat1 ? state.hero.stat1.label : '');
    var s2num     = elStat2Num   ? elStat2Num.value   : (state.hero && state.hero.stat2 ? state.hero.stat2.num   : '');
    var s2label   = elStat2Label ? elStat2Label.value : (state.hero && state.hero.stat2 ? state.hero.stat2.label : '');
    var moreBtn   = elMoreBtnText ? elMoreBtnText.value : (state.moreBtnText != null ? state.moreBtnText : '');

    var selId = state.selectedId != null ? String(state.selectedId) : null;

    var out = {
      hero: {
        text:  heroText,
        stat1: { num: s1num,  label: s1label },
        stat2: { num: s2num,  label: s2label }
      },
      moreBtnText: moreBtn,
      features: readFeaturesFromDom(),
      about:    readAboutFromDom(),
      ctaText:  (function(){ var el = document.getElementById('px-indie-cta-text'); return el ? el.value : (state.ctaText != null ? state.ctaText : ''); })(),
      projects: state.projects.map(function (p) {
        var isSelected = selId !== null && String(p.id) === selId;
        var d = p.detail && typeof p.detail === 'object' ? p.detail : {};
        var detail = isSelected ? readIndieDetailFromDom(d) : {
          title:      d.title      != null ? d.title      : '',
          banner:     d.banner     != null ? d.banner     : '',
          client:     d.client     != null ? d.client     : '',
          service:    d.service    != null ? d.service    : '',
          language:   d.language   != null ? d.language   : '',
          year:       d.year       != null ? d.year       : '',
          summary1:   d.summary1   != null ? d.summary1   : '',
          summary2:   d.summary2   != null ? d.summary2   : '',
          bullets:    Array.isArray(d.bullets) ? d.bullets : [],
          stepsTitle: d.stepsTitle != null ? d.stepsTitle : '',
          steps:      Array.isArray(d.steps)   ? d.steps   : [],
          backLink:   d.backLink   != null ? d.backLink   : '/indiesync',
          backText:   d.backText   != null ? d.backText   : 'All IndieSync Games'
        };
        var cardTitle  = isSelected && document.getElementById('px-icard-title')
                           ? document.getElementById('px-icard-title').value
                           : (p.cardTitle != null ? p.cardTitle : '');
        var categories = isSelected && document.getElementById('px-icard-categories')
                           ? document.getElementById('px-icard-categories').value
                               .split(',').map(function(s){return s.trim();}).filter(Boolean)
                           : (Array.isArray(p.categories) ? p.categories : []);
        if (isSelected && d.banner != null) detail.banner = d.banner;
        return {
          id:         p.id != null ? String(p.id) : '',
          name:       p.name != null ? p.name : '',
          cardTitle:  cardTitle,
          slug:       p.slug != null ? p.slug : '',
          cover:      p.cover != null ? p.cover : '',
          categories: categories,
          detail:     detail
        };
      })
    };
    try {
      return JSON.parse(JSON.stringify(out));
    } catch (e) {
      return out;
    }
  }

  function syncOpenIndieFieldsFromDom() {
    var p = selectedProject();
    if (!p) return;
    if (!p.detail) p.detail = {};
    if (f.cardTitle) p.cardTitle = f.cardTitle.value;
    if (f.categories) {
      p.categories = f.categories.value.split(',').map(function (s) { return s.trim(); }).filter(Boolean);
    }
    if (f.dTitle) p.detail.title = f.dTitle.value;
    if (f.dClient) p.detail.client = f.dClient.value;
    if (f.dService) p.detail.service = f.dService.value;
    if (f.dLanguage) p.detail.language = f.dLanguage.value;
    if (f.dYear) p.detail.year = f.dYear.value;
    if (f.dSum1) p.detail.summary1 = f.dSum1.value;
    if (f.dSum2) p.detail.summary2 = f.dSum2.value;
    if (f.dBullets) {
      p.detail.bullets = f.dBullets.value.split('\n').map(function (s) { return s.trim(); }).filter(Boolean);
    }
    if (f.backLink) p.detail.backLink = f.backLink.value;
    if (f.backText) p.detail.backText = f.backText.value;
    var icTrim = (f.cardTitle && f.cardTitle.value) ? f.cardTitle.value.trim() : String(p.cardTitle || '').trim();
    var inTrim = (p.name || '').trim();
    if (icTrim && (!inTrim || isGenericIndieTitle(inTrim))) {
      p.name = icTrim;
    } else if (!p.name || !String(p.name).trim()) {
      p.name = icTrim || p.name;
    }
    if (window.admLang && window.admLang.getLang() === 'en' && f.cardTitle) {
      p.slug = indiesyncSeoUrl(p);
      if (p.id) {
        enIndiesyncById[String(p.id)] = enIndiesyncById[String(p.id)] || {};
        enIndiesyncById[String(p.id)].cardTitle = p.cardTitle;
        enIndiesyncById[String(p.id)].name = p.name;
      }
      if (!String(p.detail.title || '').trim()) p.detail.title = p.cardTitle;
    }
  }

  function flushEditorToState() {
    syncOpenIndieFieldsFromDom();
    if (!elHeroText) return;
    if (!state.hero.stat1) state.hero.stat1 = { num: '', label: '' };
    if (!state.hero.stat2) state.hero.stat2 = { num: '', label: '' };
    state.hero.text = elHeroText.value;
    if (elStat1Num) state.hero.stat1.num = elStat1Num.value;
    if (elStat1Label) state.hero.stat1.label = elStat1Label.value;
    if (elStat2Num) state.hero.stat2.num = elStat2Num.value;
    if (elStat2Label) state.hero.stat2.label = elStat2Label.value;
    if (elMoreBtnText) state.moreBtnText = elMoreBtnText.value;
    /* CTA */
    var elCtaText = document.getElementById('px-indie-cta-text');
    if (elCtaText) state.ctaText = elCtaText.value;
    /* Features + About DOM → state */
    state.features = readFeaturesFromDom();
    state.about    = readAboutFromDom();
  }

  function persist(onDone) {
    if (!serverReady) {
      if (onDone) onDone(false);
      return Promise.resolve(false);
    }
    if (indieDeferredPersistTimer) {
      clearTimeout(indieDeferredPersistTimer);
      indieDeferredPersistTimer = null;
    }
    flushEditorToState();
    var apiPayload;
    try {
      apiPayload = stateForApi();
    } catch (err) {
      console.error('stateForApi', err);
      if (onDone) onDone(false);
      return Promise.resolve(false);
    }
    var curLang  = getCurLang();
    var curProjs = state.projects || [];
    langIndieIds[curLang]         = new Set(curProjs.map(function(p) { return p.id; }));
    langIndieWithContent[curLang] = new Set(curProjs.filter(indieHasContent).map(function(p) { return p.id; }));
    var localData = {
      hero: state.hero, moreBtnText: state.moreBtnText,
      projects: state.projects, selectedId: state.selectedId, ui: state.ui
    };
    localStorage.setItem(getKey(), JSON.stringify(localData));
    (function () {
      var sel = selectedProject();
      if (!sel) {
        console.warn('[PxIndieSync] persist: seçili proje YOK — state.selectedId:', state.selectedId, 'proje sayısı:', (state.projects || []).length);
        return;
      }
      var d = apiPayload.projects && apiPayload.projects.find(function(p) { return p.id === sel.id; });
      if (d) {
        console.log('[PxIndieSync] persist (' + curLang + ') proje:', sel.id, '| summary1:', JSON.stringify(d.detail && d.detail.summary1), '| client:', JSON.stringify(d.detail && d.detail.client));
      }
    })();
    if (window.admApi) {
      return window.admApi.saveSection(getKey(), apiPayload)
        .then(function (ok) {
          renderIndieLangBar();
          if (onDone) onDone(ok !== false);
          return ok;
        })
        .catch(function () {
          if (onDone) onDone(false);
          return false;
        });
    }
    renderIndieLangBar();
    if (onDone) onDone(true);
    return Promise.resolve(true);
  }

  function selectedProject() {
    return PxI.findById(state.projects || [], state.selectedId);
  }

  function setTab(tab, skipPersist) {
    state.ui.tab = tab;
    if (tab === 'detail') {
      paneDetail.style.display = '';
      paneCard.style.display = 'none';
      tabDetail.classList.add('active');
      tabCard.classList.remove('active');
    } else {
      paneCard.style.display = '';
      paneDetail.style.display = 'none';
      tabCard.classList.add('active');
      tabDetail.classList.remove('active');
    }
    if (!skipPersist) {
      flushEditorToState();
      syncLocalFromState();
    }
  }

  function renderHero() {
    if (!elHeroText) return;
    elHeroText.value = state.hero.text || '';
    if (elStat1Num) elStat1Num.value = (state.hero.stat1 && state.hero.stat1.num) || '';
    if (elStat1Label) elStat1Label.value = (state.hero.stat1 && state.hero.stat1.label) || '';
    if (elStat2Num) elStat2Num.value = (state.hero.stat2 && state.hero.stat2.num) || '';
    if (elStat2Label) elStat2Label.value = (state.hero.stat2 && state.hero.stat2.label) || '';
    if (elMoreBtnText) elMoreBtnText.value = state.moreBtnText || '';
    /* Features */
    var feats = state.features || [];
    for (var fi = 0; fi < 4; fi++) {
      var ft = feats[fi] || {};
      var ftEl = document.getElementById('px-indie-feat-' + fi + '-title');
      var fdEl = document.getElementById('px-indie-feat-' + fi + '-desc');
      if (ftEl) ftEl.value = ft.title || '';
      if (fdEl) fdEl.value = ft.desc  || '';
    }
    /* About */
    var ab = state.about || {};
    function sv(id, val) { var el = document.getElementById(id); if (el) el.value = val || ''; }
    sv('px-indie-about-label',  ab.label);
    sv('px-indie-about-title',  ab.title);
    sv('px-indie-about-desc',   ab.desc);
    sv('px-indie-about-btn',    ab.btnText);
    sv('px-indie-cta-text',     state.ctaText != null ? state.ctaText : '');
    var aItems = ab.items || [];
    for (var ai = 0; ai < 4; ai++) {
      var aItem = aItems[ai] || {};
      sv('px-indie-about-item-' + ai + '-title', aItem.title);
      sv('px-indie-about-item-' + ai + '-desc',  aItem.desc);
    }
  }

  function renderList() {
    var q = (state.ui.search || '').toLowerCase().trim();
    var list = state.projects.filter(function (p) {
      if (!q) return true;
      var label = indieListLabel(p).toLowerCase();
      return (p.name || '').toLowerCase().includes(q) || (p.cardTitle || '').toLowerCase().includes(q) || (p.slug || '').toLowerCase().includes(q) || label.includes(q);
    });

    var html = '<div class="list-group">';
    list.forEach(function (p) {
      var active = PxI.findById([p], state.selectedId) ? ' active' : '';
      var catCount = (p.categories || []).length;
      var right = '<span class="badge bg-light text-dark border">' + catCount + '</span>';
      html +=
        '<button type="button" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center' + active + '" ' +
        'data-id="' + p.id + '" draggable="true">' +
        '<div class="d-flex align-items-center gap-2">' +
        '<i class="fa-light fa-grip-vertical text-muted"></i>' +
        '<div style="text-align:left">' +
        '<div style="font-weight:600">' + escapeHtml(indieListLabel(p)) + '</div>' +
        '<div class="text-muted" style="font-size:12px">' + escapeHtml(p.slug || indiesyncSeoUrl(p) || '—') + '</div>' +
        '</div>' +
        '</div>' +
        right +
        '</button>';
    });
    html += '</div>';
    elList.innerHTML = html;

    elList.querySelectorAll('[data-id]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        /* Bekleyen debounce iptal */
        if (indieDeferredPersistTimer) {
          clearTimeout(indieDeferredPersistTimer);
          indieDeferredPersistTimer = null;
        }
        flushEditorToState();
        state.selectedId = btn.getAttribute('data-id');
        syncLocalFromState();
        renderEditor();
        renderList();
        setTab(state.ui.tab || 'card', true);
      });
    });

    var dragId = null;
    elList.querySelectorAll('[draggable="true"]').forEach(function (item) {
      item.addEventListener('dragstart', function (e) {
        dragId = item.getAttribute('data-id');
        e.dataTransfer.effectAllowed = 'move';
        e.dataTransfer.setData('text/plain', dragId);
        item.classList.add('is-dragging');
      });
      item.addEventListener('dragend', function () {
        item.classList.remove('is-dragging');
        elList.querySelectorAll('.is-drag-over').forEach(function (x) { x.classList.remove('is-drag-over'); });
        dragId = null;
      });
      item.addEventListener('dragover', function (e) {
        if (!dragId || dragId === item.getAttribute('data-id')) return;
        e.preventDefault();
        item.classList.add('is-drag-over');
      });
      item.addEventListener('dragleave', function (e) {
        if (!item.contains(e.relatedTarget)) item.classList.remove('is-drag-over');
      });
      item.addEventListener('drop', function (e) {
        e.preventDefault();
        item.classList.remove('is-drag-over');
        var targetId = item.getAttribute('data-id');
        if (!dragId || dragId === targetId) return;
        var from = PxI.indexById(state.projects, dragId);
        var to = PxI.indexById(state.projects, targetId);
        if (from < 0 || to < 0) return;
        var moved = state.projects.splice(from, 1)[0];
        state.projects.splice(to, 0, moved);
        syncLocalFromState();
        renderList();
      });
    });
  }

  function clearIndieEditorDom() {
    if (!f.cardTitle) return;
    f.cardTitle.value = '';
    f.slug.value = '';
    f.categories.value = '';
    f.dTitle.value = '';
    f.dClient.value = '';
    f.dService.value = '';
    f.dLanguage.value = '';
    f.dYear.value = '';
    f.dSum1.value = '';
    f.dSum2.value = '';
    f.dBullets.value = '';
    f.backLink.value = '/indiesync';
    f.backText.value = 'All IndieSync Games';
    if (coverDz) coverDz.resetPreview();
    if (bannerDz) bannerDz.resetPreview();
    if (btnOpen) btnOpen.href = '#';
  }

  function renderEditor() {
    var p = selectedProject();
    if (!p) {
      clearIndieEditorDom();
      return;
    }

    renderIndieLangBar();

    var autoSeoUrl = indiesyncSeoUrl(p);
    btnOpen.href = autoSeoUrl ? ('..' + autoSeoUrl) : '#';

    f.cardTitle.value = p.cardTitle || '';
    f.slug.value = autoSeoUrl;
    f.categories.value = (p.categories || []).join(', ');

    if (!coverDz) {
      var coverEl = document.getElementById('px-icard-cover-dz');
      if (coverEl) coverDz = makeAdminDz(coverEl, {
        dims: '900×1200px · Dikey · JPG/PNG',
        uploadUrl:    '../api/upload.php',
        uploadFolder: 'indiesync',
        onUploadError: function (msg) { alert('Kapak görseli yüklenemedi: ' + msg); },
        onChange: function (serverPath, base64Preview) {
          var pr = selectedProject(); if (!pr) return;
          if (serverPath) pr.cover = serverPath;
          pr.coverSrc = base64Preview || '';
          if (!pr.detail.banner && serverPath) { pr.detail.banner = serverPath; pr.detail.bannerSrc = base64Preview || ''; }
          persist(); renderList();
        }
      });
    }
    if (coverDz) {
      if (p.coverSrc) { coverDz.setPreview(p.coverSrc, p.cover ? p.cover.split('/').pop() : ''); }
      else if (p.cover) { coverDz.setPreview('../' + p.cover, p.cover.split('/').pop()); }
      else { coverDz.resetPreview(); }
    }

    f.dTitle.value = (p.detail && p.detail.title) || '';

    if (!bannerDz) {
      var bannerEl = document.getElementById('px-idetail-banner-dz');
      if (bannerEl) bannerDz = makeAdminDz(bannerEl, {
        dims: '1920×1080px · Yatay · JPG/PNG',
        uploadUrl:    '../api/upload.php',
        uploadFolder: 'indiesync',
        onUploadError: function (msg) { alert('Banner görseli yüklenemedi: ' + msg); },
        onChange: function (serverPath, base64Preview) {
          var pr = selectedProject(); if (!pr) return;
          if (serverPath) pr.detail.banner = serverPath;
          pr.detail.bannerSrc = base64Preview || '';
          persist();
        }
      });
    }
    if (bannerDz) {
      var bd = p.detail || {};
      if (bd.bannerSrc) { bannerDz.setPreview(bd.bannerSrc, bd.banner ? bd.banner.split('/').pop() : ''); }
      else if (bd.banner) { bannerDz.setPreview('../' + bd.banner, bd.banner.split('/').pop()); }
      else { bannerDz.resetPreview(); }
    }

    f.dClient.value = (p.detail && p.detail.client) || '';
    f.dService.value = (p.detail && p.detail.service) || '';
    f.dLanguage.value = (p.detail && p.detail.language) || '';
    f.dYear.value = (p.detail && p.detail.year) || '';
    f.dSum1.value = (p.detail && p.detail.summary1) || '';
    f.dSum2.value = (p.detail && p.detail.summary2) || '';
    f.dBullets.value = ((p.detail && p.detail.bullets) || []).join('\n');
    f.backLink.value = (p.detail && p.detail.backLink) || '/indiesync';
    f.backText.value = (p.detail && p.detail.backText) || 'All IndieSync Games';
  }

  function bindHero() {
    if (!elHeroText) return;
    if (!state.hero.stat1) state.hero.stat1 = { num: '', label: '' };
    if (!state.hero.stat2) state.hero.stat2 = { num: '', label: '' };
    elHeroText.addEventListener('input', function () { state.hero.text = elHeroText.value; });
    if (elStat1Num) elStat1Num.addEventListener('input', function () { state.hero.stat1.num = elStat1Num.value; });
    if (elStat1Label) elStat1Label.addEventListener('input', function () { state.hero.stat1.label = elStat1Label.value; });
    if (elStat2Num) elStat2Num.addEventListener('input', function () { state.hero.stat2.num = elStat2Num.value; });
    if (elStat2Label) elStat2Label.addEventListener('input', function () { state.hero.stat2.label = elStat2Label.value; });
    if (elMoreBtnText) elMoreBtnText.addEventListener('input', function () { state.moreBtnText = elMoreBtnText.value; });
    var elCtaTxt = document.getElementById('px-indie-cta-text');
    if (elCtaTxt) elCtaTxt.addEventListener('input', function () { state.ctaText = elCtaTxt.value; syncLocalFromState(); });
    /* Features */
    for (var fi = 0; fi < 4; fi++) {
      (function(idx) {
        var tEl = document.getElementById('px-indie-feat-' + idx + '-title');
        var dEl = document.getElementById('px-indie-feat-' + idx + '-desc');
        if (!state.features[idx]) state.features[idx] = {title:'',desc:''};
        if (tEl) tEl.addEventListener('input', function() { state.features[idx].title = tEl.value; syncLocalFromState(); });
        if (dEl) dEl.addEventListener('input', function() { state.features[idx].desc  = dEl.value; syncLocalFromState(); });
      })(fi);
    }
    /* About */
    function bindAbout(id, setter) {
      var el = document.getElementById(id);
      if (el) el.addEventListener('input', function() { setter(el.value); syncLocalFromState(); });
    }
    if (!state.about) state.about = normalizeAbout({});
    bindAbout('px-indie-about-label',  function(v) { state.about.label   = v; });
    bindAbout('px-indie-about-title',  function(v) { state.about.title   = v; });
    bindAbout('px-indie-about-desc',   function(v) { state.about.desc    = v; });
    bindAbout('px-indie-about-btn',    function(v) { state.about.btnText = v; });
    for (var ai = 0; ai < 4; ai++) {
      (function(idx) {
        var tEl = document.getElementById('px-indie-about-item-' + idx + '-title');
        var dEl = document.getElementById('px-indie-about-item-' + idx + '-desc');
        if (!state.about.items[idx]) state.about.items[idx] = {title:'',desc:''};
        if (tEl) tEl.addEventListener('input', function() { state.about.items[idx].title = tEl.value; syncLocalFromState(); });
        if (dEl) dEl.addEventListener('input', function() { state.about.items[idx].desc  = dEl.value; syncLocalFromState(); });
      })(ai);
    }
  }

  function bindEditor() {
    function schedulePersistFromEditor() {
      if (indieDeferredPersistTimer) clearTimeout(indieDeferredPersistTimer);
      indieDeferredPersistTimer = setTimeout(function () {
        indieDeferredPersistTimer = null;
        flushEditorToState();
        syncLocalFromState();
      }, INDIE_PERSIST_DEBOUNCE_MS);
    }
    function update(fn) {
      return function () {
        var p = selectedProject();
        if (!p) return;
        fn(p);
        var cTrim = String(p.cardTitle != null ? p.cardTitle : '').trim();
        var nTrim = String(p.name != null ? p.name : '').trim();
        if (cTrim && (!nTrim || isGenericIndieTitle(nTrim))) {
          p.name = cTrim;
        } else if (!nTrim) {
          p.name = cTrim || p.name;
        }
        renderList();
        schedulePersistFromEditor();
      };
    }

    f.cardTitle.addEventListener('input', update(function (p) {
      p.cardTitle = f.cardTitle.value;
      var isEn = !window.admLang || window.admLang.getLang() === 'en';
      if (isEn) {
        p.slug = indiesyncSeoUrl(p);
        if (p.id != null && String(p.id).trim() !== '') {
          var pid = String(p.id);
          enIndiesyncById[pid] = enIndiesyncById[pid] || {};
          enIndiesyncById[pid].cardTitle = p.cardTitle;
          enIndiesyncById[pid].name = p.name;
        }
      }
      var displayUrl = indiesyncSeoUrl(p);
      f.slug.value = displayUrl;
      btnOpen.href = displayUrl ? ('..' + displayUrl) : '#';
      if (!String(p.name || '').trim() || isGenericIndieTitle(p.name)) p.name = f.cardTitle.value || 'Untitled Project';
      if (isEn && !String(p.detail.title || '').trim()) p.detail.title = f.cardTitle.value;
    }));
    // f.slug readonly — listener yok
    f.categories.addEventListener('input', update(function (p) {
      p.categories = f.categories.value.split(',').map(function (s) { return s.trim(); }).filter(Boolean);
    }));

    f.dTitle.addEventListener('input', update(function (p) { p.detail.title = f.dTitle.value; }));
    f.dClient.addEventListener('input', update(function (p) { p.detail.client = f.dClient.value; }));
    f.dService.addEventListener('input', update(function (p) { p.detail.service = f.dService.value; }));
    f.dLanguage.addEventListener('input', update(function (p) { p.detail.language = f.dLanguage.value; }));
    f.dYear.addEventListener('input', update(function (p) { p.detail.year = f.dYear.value; }));
    f.dSum1.addEventListener('input', update(function (p) { p.detail.summary1 = f.dSum1.value; }));
    f.dSum2.addEventListener('input', update(function (p) { p.detail.summary2 = f.dSum2.value; }));
    f.dBullets.addEventListener('input', update(function (p) { p.detail.bullets = f.dBullets.value.split('\n').map(function (s) { return s.trim(); }).filter(Boolean); }));

    f.backLink.addEventListener('input', update(function (p) { p.detail.backLink = f.backLink.value; }));
    f.backText.addEventListener('input', update(function (p) { p.detail.backText = f.backText.value; }));
  }

  function renderAll(opt) {
    opt = opt || {};
    if (elSearch) elSearch.value = state.ui.search || '';
    renderHero();
    renderList();
    renderEditor();
    setTab(state.ui.tab || 'card', !serverReady || opt.skipTabPersist);
  }

  if (elSearch) {
    elSearch.addEventListener('input', function () {
      state.ui.search = elSearch.value;
      renderList();
      syncLocalFromState();
    });
  }

  if (btnAdd) {
    btnAdd.addEventListener('click', function () {
      flushEditorToState();
      var p = newBlankIndieProject();
      if (window.admLang && window.admLang.getLang() === 'en' && p.id) {
        enIndiesyncById[String(p.id)] = { cardTitle: p.cardTitle, name: p.name };
      }
      state.projects.unshift(p);
      state.selectedId = p.id;
      renderAll();
      f.cardTitle.focus();

      function pushSkeletonToOtherLangs() {
        if (!window.admApi) return;
        var curLang = getCurLang();
        var skeleton = {
          id: p.id, name: '', cardTitle: '', slug: '', cover: p.cover, categories: p.categories,
          detail: { title: '', banner: p.detail.banner || '', client: '', service: '',
            language: '', year: p.detail.year || '', summary1: '', summary2: '',
            bullets: [], stepsTitle: '', steps: [],
            backLink: p.detail.backLink, backText: p.detail.backText }
        };
        var loadRemote = window.admApi.loadSectionFromServer || window.admApi.loadSection;
        ALL_LANGS.filter(function(l) { return l !== curLang; }).forEach(function(lang) {
          var key = BASE_KEY + '::' + lang;
          loadRemote(key).then(function(d) {
            var ts = d || { hero: { text: '', stat1: { num: '', label: '' }, stat2: { num: '', label: '' } }, moreBtnText: '', projects: [] };
            if (!Array.isArray(ts.projects)) ts.projects = [];
            if (ts.projects.find(function(x) { return PxI.looselyMatch(x.id, p.id); })) return;
            ts.projects.unshift(Object.assign({}, skeleton));
            langIndieIds[lang] = new Set(ts.projects.map(function(x) { return x.id; }));
            window.admApi.saveSection(key, ts).then(function() { renderIndieLangBar(); });
          }).catch(function() {});
        });
      }

      if (window.admApi) {
        persist(function (ok) { if (ok) pushSkeletonToOtherLangs(); });
      } else {
        persist();
      }
    });
  }

  if (btnDelete) {
    btnDelete.addEventListener('click', function () {
      if (state.projects.length <= 1) return;
      var p = selectedProject();
      if (!p) return;
      if (!confirm('"' + (p.cardTitle || p.name || 'Proje') + '" tüm dillerden silinsin mi?')) return;
      var delId = p.id;
      var idx = PxI.indexById(state.projects, delId);
      if (idx >= 0) state.projects.splice(idx, 1);
      state.selectedId = (state.projects[0] && state.projects[0].id) || null;
      /* renderAll önce çalışmalı: DOM silinmiş projenin verilerini göstermekte;
         persist() içindeki flushEditorToState, state.selectedId'ye göre DOM'u okur.
         renderAll sonrası DOM yeni seçili projeyi gösterir → persist doğru veriyi kaydeder. */
      renderAll();
      persist();
      deleteIndieFromOtherLangs(delId);
    });
  }

  function reloadIndiesyncFromDbAfterSave() {
    if (!window.admApi) return Promise.resolve();
    var loadInit = window.admApi.loadSectionFromServer || window.admApi.loadSection;
    return loadInit(getKey()).then(function (d) {
      if (d) {
        var projs = (d.projects || []).map(normalizeProjectFromApi);
        var keepSel = state.selectedId;
        state.projects = projs;
        state.hero = d.hero || state.hero;
        state.moreBtnText = d.moreBtnText != null ? d.moreBtnText : state.moreBtnText;
        state.ctaText     = d.ctaText     != null ? String(d.ctaText) : (state.ctaText != null ? state.ctaText : '');
        state.features = normalizeFeatures(d.features);
        state.about    = normalizeAbout(d.about);
        state.selectedId = PxI.canonicalizeSelectedId(projs, keepSel);
        syncLocalFromState();
      }
      return loadEnIndiesync();
    }).then(function () {
      coverDz = null;
      bannerDz = null;
      renderAll({ skipTabPersist: true });
      loadAllLangIndies();
    });
  }

  if (btnSave) {
    btnSave.addEventListener('click', function () {
      btnSave.disabled = true;
      btnSave.textContent = 'Kaydediliyor…';
      persist(function (ok) {
        if (!ok) {
          btnSave.disabled = false;
          btnSave.textContent = 'Hata!';
          btnSave.style.background = '#dc2626';
          var errIndie = (window.admApi && window.admApi.lastSectionSaveError) ? String(window.admApi.lastSectionSaveError) : '';
          if (errIndie) {
            console.error(errIndie);
            alert('Kayıt başarısız:\n' + errIndie);
          }
          setTimeout(function () { btnSave.textContent = 'Kaydet'; btnSave.style.background = ''; }, 2500);
          return;
        }
        if (!window.admApi) {
          btnSave.disabled = false;
          btnSave.textContent = 'Kaydedildi (yalnızca tarayıcı)';
          setTimeout(function () { btnSave.textContent = 'Kaydet'; }, 2000);
          return;
        }
        btnSave.textContent = 'Kaydediliyor…';
        reloadIndiesyncFromDbAfterSave()
          .then(function () {
            btnSave.disabled = false;
            btnSave.textContent = 'Kaydedildi';
            setTimeout(function () { btnSave.textContent = 'Kaydet'; }, 2200);
          })
          .catch(function () {
            btnSave.disabled = false;
            btnSave.textContent = 'Yazıldı (yenileme uyarısı)';
            setTimeout(function () { btnSave.textContent = 'Kaydet'; }, 2500);
          });
      });
    });
  }

  if (tabCard) tabCard.addEventListener('click', function () { setTab('card'); });
  if (tabDetail) tabDetail.addEventListener('click', function () { setTab('detail'); });

  if (window.admApi && sectionDataEl) {
    sectionDataEl.classList.add('px-admin-api-pending');
  }

  bindHero();
  bindEditor();
  if (!window.admApi) {
    renderAll();
  }
  if (window.admApi) {
    var loadInit = window.admApi.loadSectionFromServer || window.admApi.loadSection;
    loadInit(getKey()).then(function(d) {
      var keepSelInit = state.selectedId;
      var keepUiInit = state.ui || { tab: 'card', search: '' };
      if (d) {
        var projs0 = (d.projects || []).map(normalizeProjectFromApi);
        var sel0 = PxI.canonicalizeSelectedId(projs0, keepSelInit);
        state = {
          hero: d.hero || defaultState().hero,
          moreBtnText: d.moreBtnText || 'More Indie Games',
          ctaText:     d.ctaText != null ? String(d.ctaText) : '',
          features: normalizeFeatures(d.features),
          about:    normalizeAbout(d.about),
          projects: projs0,
          selectedId: sel0,
          ui: { tab: keepUiInit.tab || 'card', search: keepUiInit.search || '' }
        };
        syncLocalFromState();
      } else {
        state = emptyIndiesyncState();
        syncLocalFromState();
      }
      coverDz = null; bannerDz = null;
      if (sectionDataEl) sectionDataEl.classList.remove('px-admin-api-pending');
      return loadEnIndiesync();
    }).then(function() {
      serverReady = true;
      renderAll();
      loadAllLangIndies();
    }).catch(function() {
      serverReady = true;
      coverDz = null; bannerDz = null;
      if (sectionDataEl) sectionDataEl.classList.remove('px-admin-api-pending');
      renderAll();
      loadAllLangIndies();
    });
  }

  window.admBeforeLangChangeSave = function () {
    return persist();
  };

  window.addEventListener('adm-langchange', function () {
    if (window.admApi) {
      langSwitchGen += 1;
      var gen = langSwitchGen;
      serverReady = false;
      if (sectionDataEl) sectionDataEl.classList.add('px-admin-api-pending');
      var loadInit = window.admApi.loadSectionFromServer || window.admApi.loadSection;
      loadInit(getKey()).then(function(d) {
        if (gen !== langSwitchGen) {
          serverReady = true;
          if (sectionDataEl) sectionDataEl.classList.remove('px-admin-api-pending');
          return Promise.resolve();
        }
        if (d) {
          var keepSelSw = state.selectedId;
          var keepUiSw = state.ui || { tab: 'card', search: '' };
          var projsL = (d.projects || []).map(normalizeProjectFromApi);
          var selL = PxI.canonicalizeSelectedId(projsL, keepSelSw);
          state = {
            hero: d.hero || defaultState().hero,
            moreBtnText: d.moreBtnText || 'More Indie Games',
            ctaText:     d.ctaText != null ? String(d.ctaText) : '',
            features: normalizeFeatures(d.features),
            about:    normalizeAbout(d.about),
            projects: projsL,
            selectedId: selL,
            ui: { tab: keepUiSw.tab || 'card', search: keepUiSw.search || '' }
          };
          syncLocalFromState();
        } else {
          var blank = emptyIndiesyncState();
          var keepProjs = state.projects && state.projects.length ? state.projects : [];
          var keepUi = state.ui || { tab: 'card', search: '' };
          var keepSel = state.selectedId;
          state.hero = blank.hero;
          state.moreBtnText = blank.moreBtnText;
          state.ctaText     = blank.ctaText;
          state.features = blank.features;
          state.about    = blank.about;
          state.projects = keepProjs.map(function (p) { return normalizeProjectFromApi(p); });
          state.ui = keepUi;
          if (state.projects.length) {
            var fi = PxI.findById(state.projects, keepSel);
            state.selectedId = fi ? String(fi.id) : String(state.projects[0].id);
          } else {
            state.selectedId = null;
          }
          syncLocalFromState();
        }
        if (!state.selectedId && state.projects[0]) state.selectedId = state.projects[0].id;
        coverDz = null; bannerDz = null;
        if (sectionDataEl) sectionDataEl.classList.remove('px-admin-api-pending');
        return loadEnIndiesync().then(function() {
          if (gen !== langSwitchGen) return;
          state.projects = (state.projects || []).map(function (p) { return normalizeProject(deepCloneJson(p)); });
          serverReady = true;
          renderAll({ skipTabPersist: true });
          loadAllLangIndies();
        });
      }).catch(function() {
        if (gen !== langSwitchGen) return;
        serverReady = true;
        coverDz = null; bannerDz = null;
        if (sectionDataEl) sectionDataEl.classList.remove('px-admin-api-pending');
        renderAll({ skipTabPersist: true });
        loadAllLangIndies();
      });
    } else {
      state = loadState();
      if (!state.selectedId && state.projects[0]) state.selectedId = state.projects[0].id;
      coverDz = null; bannerDz = null;
      renderAll();
    }
  });
})();
</script>

</body>

</html>
