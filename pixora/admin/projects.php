<!doctype html>
<html class="no-js" lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <title>Projeler | 23 Studios Admin</title>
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
          <li><a href="projects" class="active"><i class="fa-light fa-folder-open"></i> Projeler</a></li>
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

    <main class="px-admin-main">
      <header class="px-admin-topbar">
        <div class="px-admin-topbar-left">
          <h1 class="px-admin-page-title">Projeler</h1>
          <p class="px-admin-page-subtitle">Proje listesini ve hero kartlarını yönet.</p>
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
          <h2>Projeler</h2>
          <p>Sol menüden proje seç, sağ panelden içeriği düzenle. Sırala, ekle, sil — hepsi tek ekranda.</p>
        </div>

        <div class="px-admin-form-block">
          <div class="px-admin-projects-toolbar">
            <div>
              <h3 class="px-admin-form-title mb-1">Projects Sayfası Ayarları</h3>
              <p class="px-admin-form-desc">Hero metni + istatistik kutuları.</p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
              <button type="button" class="px-admin-btn-save" id="px-admin-projects-save">
                Kaydet
              </button>
            </div>
          </div>

          <div class="row g-3 mt-1">
            <div class="col-12">
              <label class="form-label">Hero Metni (paragraf)</label>
              <textarea class="form-control px-admin-input px-admin-textarea" rows="3" id="px-projects-hero-text"></textarea>
            </div>
          </div>
          <div class="row g-3 mt-2">
            <div class="col-md-3">
              <label class="form-label">İstatistik 1 Sayı</label>
              <input type="text" class="form-control px-admin-input" id="px-projects-hero-stat1-num">
            </div>
            <div class="col-md-3">
              <label class="form-label">İstatistik 1 Etiket</label>
              <input type="text" class="form-control px-admin-input" id="px-projects-hero-stat1-label">
            </div>
            <div class="col-md-3">
              <label class="form-label">İstatistik 2 Sayı</label>
              <input type="text" class="form-control px-admin-input" id="px-projects-hero-stat2-num">
            </div>
            <div class="col-md-3">
              <label class="form-label">İstatistik 2 Etiket</label>
              <input type="text" class="form-control px-admin-input" id="px-projects-hero-stat2-label">
            </div>
          </div>
        </div>

        <div class="row g-3">
          <!-- Left: Submenu -->
          <div class="col-xl-4">
            <div class="px-admin-form-block">
              <div class="px-admin-projects-toolbar">
                <div>
                  <h3 class="px-admin-form-title mb-1">Proje Listesi</h3>
                  <p class="px-admin-form-desc">Sürükle-bırak ile sırala. Seçilen proje sağ panelde açılır.</p>
                </div>
                <button type="button" class="px-admin-btn-save" id="px-admin-project-add">
                  <i class="fa-light fa-plus"></i> Yeni Proje
                </button>
              </div>
              <div class="row g-2 mt-2">
                <div class="col-12">
                  <input type="search" class="form-control px-admin-input" id="px-admin-project-search" placeholder="Projelerde ara...">
                </div>
              </div>

              <div class="mt-3" id="px-admin-project-list" aria-label="Project list"></div>
              <div class="mt-3">
                <label class="form-label">“More Projects” Butonu Metni</label>
                <input type="text" class="form-control px-admin-input" id="px-projects-more-btn-text">
              </div>
            </div>
          </div>

          <!-- Right: Editor -->
          <div class="col-xl-8">
            <div class="px-admin-form-block">
              <div class="px-admin-projects-toolbar">
                <div>
                  <h3 class="px-admin-form-title mb-1">Proje İçeriği</h3>
                  <p class="px-admin-form-desc mb-0">Kart bilgileri + detay sayfası içerikleri.</p>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                  <a href="#" class="px-admin-btn-ghost" id="px-admin-project-open" target="_blank" rel="noopener noreferrer">
                    <i class="fa-light fa-arrow-up-right-from-square"></i> Detay sayfasını aç
                  </a>
                  <button type="button" class="btn btn-outline-danger btn-sm" id="px-admin-project-delete">
                    <i class="fa-light fa-trash"></i> Sil
                  </button>
                </div>
              </div>
              <!-- Dil Tamamlama Paneli -->
              <div id="px-project-lang-bar" style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;padding:10px 14px;margin-bottom:8px;background:rgba(255,255,255,.03);border:1px solid rgba(255,255,255,.08);border-radius:10px;">
                <span style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:rgba(255,255,255,.4);margin-right:4px;">Dil Durumu</span>
              </div>

              <div class="mt-3">
                <div class="btn-group" role="tablist" aria-label="Project editor tabs">
                  <button type="button" class="btn btn-sm btn-outline-dark" data-px-tab="card" id="px-tab-card">Grid Kartı</button>
                  <button type="button" class="btn btn-sm btn-outline-dark" data-px-tab="detail" id="px-tab-detail">Detay Sayfası</button>
                </div>
              </div>

              <!-- Card tab -->
              <div class="mt-3" id="px-pane-card">
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label">Kart Başlığı</label>
                    <input type="text" class="form-control px-admin-input" id="px-card-title">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">SEO URL <small class="text-muted">(İngilizce başlıktan otomatik oluşur — tüm dillerde aynı)</small></label>
                    <input type="text" class="form-control px-admin-input" id="px-card-slug" readonly style="background:rgba(255,255,255,.05);cursor:default;color:#aaa;" placeholder="/projects/game-title">
                  </div>
                  <div class="col-12 mt-2">
                    <label class="form-label fw-semibold">Kapak Görseli</label>
                    <div class="ap-dz ap-dz-card" id="px-card-cover-dz" data-dims="900×1200px · Dikey · JPG/PNG" style="max-width:220px;"></div>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Kategoriler (virgülle)</label>
                    <input type="text" class="form-control px-admin-input" id="px-card-categories" placeholder="Game Localization, Voice-Over, LQA">
                  </div>
                </div>
              </div>

              <!-- Detail tab -->
              <div class="mt-3" id="px-pane-detail" style="display:none;">
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label">Detay Başlığı</label>
                    <input type="text" class="form-control px-admin-input" id="px-detail-title">
                  </div>
                  <div class="col-12 mt-2">
                    <label class="form-label fw-semibold">Banner Görseli</label>
                    <div class="ap-dz ap-dz-banner" id="px-detail-banner-dz" data-dims="1920×1080px · Yatay · JPG/PNG"></div>
                  </div>

                  <div class="col-md-3">
                    <label class="form-label">Client</label>
                    <input type="text" class="form-control px-admin-input" id="px-detail-client">
                  </div>
                  <div class="col-md-3">
                    <label class="form-label">Service</label>
                    <input type="text" class="form-control px-admin-input" id="px-detail-service">
                  </div>
                  <div class="col-md-3">
                    <label class="form-label">Language</label>
                    <input type="text" class="form-control px-admin-input" id="px-detail-language">
                  </div>
                  <div class="col-md-3">
                    <label class="form-label">Year</label>
                    <input type="text" class="form-control px-admin-input" id="px-detail-year">
                  </div>

                  <div class="col-12">
                    <label class="form-label">Proje Özeti – Paragraf 1</label>
                    <textarea class="form-control px-admin-input px-admin-textarea" rows="3" id="px-detail-summary1"></textarea>
                  </div>
                  <div class="col-12">
                    <label class="form-label">Proje Özeti – Paragraf 2</label>
                    <textarea class="form-control px-admin-input px-admin-textarea" rows="3" id="px-detail-summary2"></textarea>
                  </div>
                  <div class="col-12">
                    <label class="form-label">Proje Özeti – Madde Listesi (her satır bir madde)</label>
                    <textarea class="form-control px-admin-input px-admin-textarea" rows="4" id="px-detail-bullets"></textarea>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">“Tüm Projeler” Geri Dönüş Linki</label>
                    <input type="text" class="form-control px-admin-input" id="px-detail-backLink">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">“Tüm Projeler” Buton Metni</label>
                    <input type="text" class="form-control px-admin-input" id="px-detail-backText">
                  </div>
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
  var STORAGE_KEY = 'px-admin-projects-v1';
  var BASE_KEY = STORAGE_KEY;
  /* Hızlı dil tıklanınca eski fetch yanıtı state’i ezmesin */
  var langSwitchGen = 0;
  /* Ekip (team) ile aynı: admLang.langKey → adm-team-v1::tr biçimi */
  function getKey() {
    return window.admLang ? window.admLang.langKey(BASE_KEY) : (BASE_KEY + '::en');
  }

  function uid() {
    return 'p_' + Math.random().toString(16).slice(2) + '_' + Date.now().toString(16);
  }

  function safeJsonParse(str) {
    try { return JSON.parse(str); } catch (_) { return null; }
  }

  function deepCloneJson(obj) {
    try { return JSON.parse(JSON.stringify(obj)); } catch (e) { return obj; }
  }

  var PxP = window.PxPortfolioAdmin.idsForPrefix('p');

  function normalizeProjectFromApi(raw) {
    return normalizeProject(deepCloneJson(raw));
  }

  /* ── Çok Dil Altyapısı ─────────────────────────────────────────────────── */
  var ALL_LANGS  = ['tr', 'en', 'ar'];
  var LANG_META  = {
    tr: { flag: '🇹🇷', label: 'Türkçe' },
    en: { flag: '🇬🇧', label: 'English' },
    ar: { flag: '🇸🇦', label: 'العربية' }
  };
  function getCurLang() { return window.admLang ? window.admLang.getLang() : 'en'; }

  /* id → gerçek içeriği var mı */
  var langProjIds          = { tr: new Set(), en: new Set(), ar: new Set() };
  var langProjWithContent  = { tr: new Set(), en: new Set(), ar: new Set() };

  function projHasContent(p) {
    var t = (p.cardTitle || p.name || '').trim();
    var tl = t.toLowerCase();
    return t.length > 0 && tl !== 'new project' && tl !== 'new projects' && tl !== 'yeni proje';
  }

  /* Diğer dillerdeki proje ID'lerini ve içerik durumunu yükle */
  function loadAllLangProjects() {
    var curLang = getCurLang();
    var curProjs = state.projects || [];
    langProjIds[curLang]         = new Set(curProjs.map(function(p) { return p.id; }));
    langProjWithContent[curLang] = new Set(curProjs.filter(projHasContent).map(function(p) { return p.id; }));
    if (!window.admApi) return Promise.resolve();
    var promises = ALL_LANGS.filter(function(l) { return l !== curLang; }).map(function(l) {
      return window.admApi.loadSection(BASE_KEY + '::' + l).then(function(d) {
        var projs = (d && d.projects) ? d.projects : [];
        langProjIds[l]         = new Set(projs.map(function(p) { return p.id; }));
        langProjWithContent[l] = new Set(projs.filter(projHasContent).map(function(p) { return p.id; }));
      }).catch(function() {
        langProjIds[l]         = new Set();
        langProjWithContent[l] = new Set();
      });
    });
    return Promise.all(promises).then(function() { renderProjLangBar(); });
  }

  /* Dil durumu çubuğunu güncelle */
  function renderProjLangBar() {
    var bar = document.getElementById('px-project-lang-bar');
    if (!bar) return;
    var p       = selectedProject();
    var pid     = p ? p.id : '__none__';
    var curLang = getCurLang();
    var html    = '<span style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:rgba(255,255,255,.4);margin-right:4px;flex-shrink:0;">Dil Durumu</span>';
    ALL_LANGS.forEach(function(lang) {
      var meta       = LANG_META[lang];
      var isCurrent  = lang === curLang;
      var hasId      = langProjIds[lang] && langProjIds[lang].has(pid);
      var hasContent = langProjWithContent[lang] && langProjWithContent[lang].has(pid);
      var color, icon, label;
      if (isCurrent) {
        color = '#e63946'; icon = 'fa-pencil'; label = 'Düzenleniyor';
      } else if (hasContent) {
        color = '#22c55e'; icon = 'fa-check'; label = 'Mevcut';
      } else if (hasId) {
        color = '#f59e0b'; icon = 'fa-language'; label = 'Çeviri Bekleniyor';
      } else {
        color = 'rgba(255,255,255,.25)'; icon = 'fa-triangle-exclamation'; label = 'Eksik';
      }
      html += '<span style="display:inline-flex;align-items:center;gap:5px;padding:4px 12px;border-radius:20px;font-size:11px;font-weight:600;background:' + (isCurrent ? 'rgba(230,57,70,.15)' : hasContent ? 'rgba(34,197,94,.12)' : hasId ? 'rgba(245,158,11,.12)' : 'rgba(255,255,255,.05)') + ';border:1px solid ' + color + ';color:' + color + ';">' +
        meta.flag + ' ' + lang.toUpperCase() +
        ' <i class="fa-light ' + icon + '" style="font-size:10px;"></i>' +
        ' <span style="opacity:.75;font-size:9.5px;">' + label + '</span>' +
        '</span>';
    });
    bar.innerHTML = html;
  }

  /* Proje diğer dillerde sil */
  function deleteProjFromOtherLangs(projId) {
    var curLang = getCurLang();
    var others  = ALL_LANGS.filter(function(l) { return l !== curLang; });
    others.forEach(function(lang) {
      var key = BASE_KEY + '::' + lang;
      if (!window.admApi) return;
      window.admApi.loadSection(key).then(function(d) {
        if (!d || !Array.isArray(d.projects)) return;
        var before = d.projects.length;
        d.projects = d.projects.filter(function(x) { return !PxP.looselyMatch(x.id, projId); });
        if (d.projects.length === before) return;
        langProjIds[lang]         = new Set(d.projects.map(function(x) { return x.id; }));
        langProjWithContent[lang] = new Set(d.projects.filter(projHasContent).map(function(x) { return x.id; }));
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

  /* EN proje önbelleği — SEO URL her zaman EN başlığından üretilir */
  var enProjectsById = {};

  function loadEnProjects() {
    if (!window.admApi) return Promise.resolve();
    var enKey = window.admLang ? window.admLang.langKey(BASE_KEY, 'en') : BASE_KEY + '::en';
    return window.admApi.loadSection(enKey).then(function(d) {
      enProjectsById = {};
      if (d && d.projects) {
        d.projects.forEach(function(p) {
          if (p.id != null && String(p.id).trim() !== '') {
            enProjectsById[String(p.id)] = deepCloneJson(p);
          }
        });
      }
      /* EN önbelleği olmadan SEO URL = TR başlıktan slug → yanlış sayfa; mutlaka yeniden çiz */
      renderEditor();
      renderList();
    });
  }

  function getEnProjectTitle(p) {
    var pid = p && p.id != null ? String(p.id) : '';
    var enP = pid ? enProjectsById[pid] : null;
    return enP ? (enP.cardTitle || enP.name || p.cardTitle || '') : (p.cardTitle || p.name || '');
  }

  function projectSeoUrl(p) {
    return '/projects/' + jsSlugify(getEnProjectTitle(p));
  }

  function isGenericProjectTitle(t) {
    if (!t || !String(t).trim()) return true;
    var x = String(t).trim().toLowerCase();
    return x === 'new project' || x === 'new projects' || x === 'yeni proje' || x === 'untitled' || x === 'untitled project';
  }

  /**
   * name bazen "Untitled Project" kalıyor; gerçek başlık cardTitle’da (TR/AR).
   * Önce anlamlı cardTitle, yoksa anlamlı name — asla placeholder name gerçek kart başlığını ezmesin.
   */
  function resolveProjectNameAndCardTitle(p) {
    var rawName = String(p.name != null ? p.name : '').trim();
    var rawCard = String(p.cardTitle != null ? p.cardTitle : '').trim();
    var nameOk = rawName && !isGenericProjectTitle(rawName);
    var cardOk = rawCard && !isGenericProjectTitle(rawCard);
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

  /** /projects/nova-empire → "Nova Empire" */
  function prettyTitleFromSlugPath(path) {
    if (!path) return '';
    var s = String(path).replace(/^\/projects\//i, '').replace(/\.html?$/i, '').replace(/^\//, '').trim();
    if (!s) return '';
    return s.split(/[-_]+/).filter(Boolean).map(function (w) {
      return w.charAt(0).toUpperCase() + w.slice(1).toLowerCase();
    }).join(' ');
  }

  function escapeHtml(s) {
    return String(s == null ? '' : s)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  /** Sol liste satırında gösterilecek anlamlı başlık */
  function projectListLabel(p) {
    var ct = (p.cardTitle || '').trim();
    if (ct && !isGenericProjectTitle(ct)) return ct;
    var nm = (p.name || '').trim();
    if (nm && !isGenericProjectTitle(nm)) return nm;
    var dt = (p.detail && p.detail.title) ? String(p.detail.title).trim() : '';
    if (dt && !isGenericProjectTitle(dt)) return dt;
    var enP = p.id ? enProjectsById[String(p.id)] : null;
    if (enP) {
      var enTitle = (enP.cardTitle || enP.name || '').trim();
      if (enTitle && !isGenericProjectTitle(enTitle)) return enTitle + ' ★';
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
    var computed = projectSeoUrl(forSeo);
    var slug = /^\/projects\/.+/i.test(rawSlug) ? rawSlug : computed;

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
        backLink:   d.backLink != null ? String(d.backLink) : '/projects',
        backText:   d.backText != null ? String(d.backText) : 'All Projects'
      }
    };
  }

  /** Yeni proje — paylaşılan nesne / önceki form sızıntısı olmasın */
  function newBlankProject() {
    return normalizeProject(deepCloneJson({
      name: 'New Projects',
      cardTitle: 'New Projects',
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
        backLink: '/projects',
        backText: 'All Projects'
      }
    }));
  }

  /** API’de bu dil için satır yokken veya yerel depoda proje listesi yokken — demo proje YOK (Cyberpunk vb. DB’ye yazılıp canlıda görünmesin) */
  function emptyProjectsState() {
    return {
      hero: { text: '', stat1: { num: '', label: '' }, stat2: { num: '', label: '' } },
      moreBtnText: 'More Projects',
      projects: [],
      selectedId: null,
      ui: { tab: 'card', search: '' }
    };
  }

  /** Yalnızca hero yedeği (API’de hero boşsa); projects her zaman boş dizi */
  function defaultState() {
    return {
      hero: {
        text: "Some of us started with the original Theme Hospital and the first Dawn of War — here are some of our 700+ localization projects",
        stat1: { num: "700+", label: "Games Localized" },
        stat2: { num: "15+", label: "Years XP" }
      },
      moreBtnText: "More Projects",
      projects: [],
      selectedId: null,
      ui: { tab: 'card', search: '' }
    };
  }

  function loadState() {
    var saved = safeJsonParse(localStorage.getItem(getKey()));
    if (!saved || saved.projects === undefined || saved.projects === null) return emptyProjectsState();
    var projs = (saved.projects || []).map(normalizeProjectFromApi);
    var sel = projs.length ? PxP.canonicalizeSelectedId(projs, saved.selectedId) : null;
    var st = {
      hero: saved.hero || defaultState().hero,
      moreBtnText: saved.moreBtnText || "More Projects",
      projects: projs,
      selectedId: sel,
      ui: saved.ui || { tab: 'card', search: '' }
    };
    return st;
  }

  var state = loadState();
  if (!state.selectedId && state.projects[0]) state.selectedId = state.projects[0].id;

  /* Sunucu verisi işlenene kadar persist yok: renderAll→setTab eski localStorage ile DB'yi siliyordu */
  var serverReady = !window.admApi;
  /* Her tuşta persist → paralel POST; geç biten eski istek DB’yi ezebiliyordu (TR/AR detay kayboluyor gibi) */
  var projDeferredPersistTimer = null;
  var PROJ_PERSIST_DEBOUNCE_MS = 500;

  function syncLocalFromState() {
    try {
      localStorage.setItem(getKey(), JSON.stringify({
        hero: state.hero, moreBtnText: state.moreBtnText,
        projects: state.projects, selectedId: state.selectedId, ui: state.ui
      }));
    } catch (e) { /* ignore */ }
  }

  // Elements
  var elHeroText = document.getElementById('px-projects-hero-text');
  var elStat1Num = document.getElementById('px-projects-hero-stat1-num');
  var elStat1Label = document.getElementById('px-projects-hero-stat1-label');
  var elStat2Num = document.getElementById('px-projects-hero-stat2-num');
  var elStat2Label = document.getElementById('px-projects-hero-stat2-label');
  var elMoreBtnText = document.getElementById('px-projects-more-btn-text');

  var elList = document.getElementById('px-admin-project-list');
  var elSearch = document.getElementById('px-admin-project-search');
  var sectionDataEl = document.querySelector('.px-admin-section-data');
  var btnAdd = document.getElementById('px-admin-project-add');
  var btnDelete = document.getElementById('px-admin-project-delete');
  var btnSave = document.getElementById('px-admin-projects-save');
  var btnOpen = document.getElementById('px-admin-project-open');

  var tabCard = document.getElementById('px-tab-card');
  var tabDetail = document.getElementById('px-tab-detail');
  var paneCard = document.getElementById('px-pane-card');
  var paneDetail = document.getElementById('px-pane-detail');

  var coverDz  = null;
  var bannerDz = null;

  // Editor fields
  var f = {
    cardTitle: document.getElementById('px-card-title'),
    slug: document.getElementById('px-card-slug'),
    categories: document.getElementById('px-card-categories'),
    dTitle: document.getElementById('px-detail-title'),
    dClient: document.getElementById('px-detail-client'),
    dService: document.getElementById('px-detail-service'),
    dLanguage: document.getElementById('px-detail-language'),
    dYear: document.getElementById('px-detail-year'),
    dSum1: document.getElementById('px-detail-summary1'),
    dSum2: document.getElementById('px-detail-summary2'),
    dBullets: document.getElementById('px-detail-bullets'),
    backLink: document.getElementById('px-detail-backLink'),
    backText: document.getElementById('px-detail-backText')
  };

  /**
   * DOM'dan doğrudan oku — seçili proje için event handler bağlanmamış olsa bile
   * ya da state-DOM senkronizasyonu bozuk olsa bile her zaman güncel formu yakalar.
   */
  function readDetailFromDom(fallback) {
    var d = fallback && typeof fallback === 'object' ? fallback : {};
    function v(id, fb) {
      var el = document.getElementById(id);
      return el ? el.value : (fb !== undefined ? fb : (d[id.replace('px-detail-','').replace(/-([a-z])/g,function(m,c){return c.toUpperCase();})]) || '');
    }
    var bulletEl = document.getElementById('px-detail-bullets');
    var rawBullets = bulletEl ? bulletEl.value : '';
    var bullets = rawBullets
      ? rawBullets.split('\n').map(function(s){return s.trim();}).filter(Boolean)
      : (Array.isArray(d.bullets) ? d.bullets : []);
    return {
      title:      v('px-detail-title',    d.title    != null ? d.title    : ''),
      banner:     d.banner  != null ? d.banner  : '',
      client:     v('px-detail-client',   d.client   != null ? d.client   : ''),
      service:    v('px-detail-service',  d.service  != null ? d.service  : ''),
      language:   v('px-detail-language', d.language != null ? d.language : ''),
      year:       v('px-detail-year',     d.year     != null ? d.year     : ''),
      summary1:   v('px-detail-summary1', d.summary1 != null ? d.summary1 : ''),
      summary2:   v('px-detail-summary2', d.summary2 != null ? d.summary2 : ''),
      bullets:    bullets,
      stepsTitle: d.stepsTitle != null ? d.stepsTitle : '',
      steps:      Array.isArray(d.steps) ? d.steps : [],
      backLink:   v('px-detail-backLink', d.backLink != null ? d.backLink : '/projects'),
      backText:   v('px-detail-backText', d.backText != null ? d.backText : 'All Projects')
    };
  }

  function readCardFromDom(fallback) {
    var p = fallback || {};
    var titleEl = document.getElementById('px-card-title');
    var catsEl  = document.getElementById('px-card-categories');
    return {
      cardTitle:  titleEl ? titleEl.value : (p.cardTitle  != null ? p.cardTitle  : ''),
      categories: catsEl  ? catsEl.value.split(',').map(function(s){return s.trim();}).filter(Boolean)
                          : (Array.isArray(p.categories) ? p.categories : [])
    };
  }

  function stateForApi() {
    /* Hero ve moreBtnText: DOM'dan oku (null-safe) */
    var heroText  = elHeroText  ? elHeroText.value  : (state.hero && state.hero.text  != null ? state.hero.text  : '');
    var s1num     = elStat1Num  ? elStat1Num.value  : (state.hero && state.hero.stat1 ? state.hero.stat1.num   : '');
    var s1label   = elStat1Label? elStat1Label.value: (state.hero && state.hero.stat1 ? state.hero.stat1.label : '');
    var s2num     = elStat2Num  ? elStat2Num.value  : (state.hero && state.hero.stat2 ? state.hero.stat2.num   : '');
    var s2label   = elStat2Label? elStat2Label.value: (state.hero && state.hero.stat2 ? state.hero.stat2.label : '');
    var moreBtn   = elMoreBtnText ? elMoreBtnText.value : (state.moreBtnText != null ? state.moreBtnText : 'More Projects');

    var selId = state.selectedId != null ? String(state.selectedId) : null;

    var out = {
      hero: {
        text:  heroText,
        stat1: { num: s1num,  label: s1label },
        stat2: { num: s2num,  label: s2label }
      },
      moreBtnText: moreBtn,
      projects: state.projects.map(function (p) {
        var isSelected = selId !== null && String(p.id) === selId;
        var d = p.detail && typeof p.detail === 'object' ? p.detail : {};
        /* Seçili proje için doğrudan DOM'dan oku; diğerleri state'ten */
        var detail = isSelected ? readDetailFromDom(d) : {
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
          backLink:   d.backLink   != null ? d.backLink   : '/projects',
          backText:   d.backText   != null ? d.backText   : 'All Projects'
        };
        /* Seçili proje için kart alanlarını da DOM'dan oku */
        var cardTitle  = isSelected && document.getElementById('px-card-title')
                           ? document.getElementById('px-card-title').value
                           : (p.cardTitle != null ? p.cardTitle : '');
        var categories = isSelected && document.getElementById('px-card-categories')
                           ? document.getElementById('px-card-categories').value
                               .split(',').map(function(s){return s.trim();}).filter(Boolean)
                           : (Array.isArray(p.categories) ? p.categories : []);
        /* banner: dropzone değişince state'e yazılır, DOM'da input yoktur */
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

  /**
   * Seçili proje: kart + detay alanlarını DOM → state (Kayıt / dil değişimi).
   * Eski kod `!f.cardTitle` ile tüm detayı atlıyordu; TR/AR özet alanları DB’ye gitmiyordu.
   */
  function syncOpenProjectFieldsFromDom() {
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
    /* name boşsa cardTitle'dan doldur — sadece bu kadar, agresif eşleme yok */
    if (!p.name || !String(p.name).trim()) {
      p.name = (p.cardTitle || '').trim() || p.name;
    }
    if (window.admLang && window.admLang.getLang() === 'en' && f.cardTitle) {
      p.slug = projectSeoUrl(p);
      if (p.id) {
        enProjectsById[String(p.id)] = enProjectsById[String(p.id)] || {};
        enProjectsById[String(p.id)].cardTitle = p.cardTitle;
        enProjectsById[String(p.id)].name = p.name;
      }
    }
  }

  /** Formdaki son değerleri state’e yaz — dil değişimi / Kaydet öncesi DOM ile state aynı olsun */
  function flushEditorToState() {
    /* Önce proje alanları: hero eksikse erken return eski davranışta detay senkronunu da kesiyordu */
    syncOpenProjectFieldsFromDom();
    if (!elHeroText) return;
    if (!state.hero.stat1) state.hero.stat1 = { num: '', label: '' };
    if (!state.hero.stat2) state.hero.stat2 = { num: '', label: '' };
    state.hero.text = elHeroText.value;
    if (elStat1Num) state.hero.stat1.num = elStat1Num.value;
    if (elStat1Label) state.hero.stat1.label = elStat1Label.value;
    if (elStat2Num) state.hero.stat2.num = elStat2Num.value;
    if (elStat2Label) state.hero.stat2.label = elStat2Label.value;
    if (elMoreBtnText) state.moreBtnText = elMoreBtnText.value;
  }

  function persist(onDone) {
    if (!serverReady) {
      if (onDone) onDone(false);
      return Promise.resolve(false);
    }
    if (projDeferredPersistTimer) {
      clearTimeout(projDeferredPersistTimer);
      projDeferredPersistTimer = null;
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
    langProjIds[curLang]         = new Set(curProjs.map(function(p) { return p.id; }));
    langProjWithContent[curLang] = new Set(curProjs.filter(projHasContent).map(function(p) { return p.id; }));
    var localData = {
      hero: state.hero, moreBtnText: state.moreBtnText,
      projects: state.projects, selectedId: state.selectedId, ui: state.ui
    };
    localStorage.setItem(getKey(), JSON.stringify(localData));
    /* Debug: Kaydet öncesi hangi verinin gönderildiğini konsola yaz */
    (function () {
      var sel = selectedProject();
      if (!sel) {
        console.warn('[PxProjects] persist: seçili proje YOK — state.selectedId:', state.selectedId, 'proje sayısı:', (state.projects || []).length);
        return;
      }
      var d = apiPayload.projects && apiPayload.projects.find(function(p) { return p.id === sel.id; });
      if (d) {
        console.log('[PxProjects] persist (' + curLang + ') proje:', sel.id, '| summary1:', JSON.stringify(d.detail && d.detail.summary1), '| client:', JSON.stringify(d.detail && d.detail.client));
      }
    })();
    if (window.admApi) {
      return window.admApi.saveSection(getKey(), apiPayload)
        .then(function (ok) {
          renderProjLangBar();
          if (onDone) onDone(ok !== false);
          return ok;
        })
        .catch(function () {
          if (onDone) onDone(false);
          return false;
        });
    }
    renderProjLangBar();
    if (onDone) onDone(true);
    return Promise.resolve(true);
  }

  function selectedProject() {
    return PxP.findById(state.projects || [], state.selectedId);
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
    /* persist() = tam POST; renderAll her çağrıda setTab ile DB’yi ezebiliyordu (detay metinleri uçuyordu). */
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
  }

  function renderList() {
    var q = (state.ui.search || '').toLowerCase().trim();
    var list = state.projects.filter(function (p) {
      if (!q) return true;
      var label = projectListLabel(p).toLowerCase();
      return (p.name || '').toLowerCase().includes(q) || (p.cardTitle || '').toLowerCase().includes(q) || (p.slug || '').toLowerCase().includes(q) || label.includes(q);
    });

    var html = '<div class="list-group">';
    list.forEach(function (p) {
      var active = PxP.findById([p], state.selectedId) ? ' active' : '';
      var catCount = (p.categories || []).length;
      var right = '<span class="badge bg-light text-dark border">' + catCount + '</span>';
      html +=
        '<button type="button" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center' + active + '" ' +
        'data-id="' + p.id + '" draggable="true">' +
        '<div class="d-flex align-items-center gap-2">' +
        '<i class="fa-light fa-grip-vertical text-muted"></i>' +
        '<div style="text-align:left">' +
        '<div style="font-weight:600">' + escapeHtml(projectListLabel(p)) + '</div>' +
        '<div class="text-muted" style="font-size:12px">' + escapeHtml(p.slug || projectSeoUrl(p) || '—') + '</div>' +
        '</div>' +
        '</div>' +
        right +
        '</button>';
    });
    html += '</div>';
    elList.innerHTML = html;

    // List click
    elList.querySelectorAll('[data-id]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        /* Bekleyen debounce iptal: timer ateşlenirse state.selectedId değişmiş olur,
           DOM yeni projeyi gösterir ve yanlış projeye yazılır */
        if (projDeferredPersistTimer) {
          clearTimeout(projDeferredPersistTimer);
          projDeferredPersistTimer = null;
        }
        flushEditorToState();
        state.selectedId = btn.getAttribute('data-id');
        syncLocalFromState();
        renderEditor();
        renderList();
        setTab(state.ui.tab || 'card', true);
      });
    });

    // DnD reorder in full array order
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
        var from = PxP.indexById(state.projects, dragId);
        var to = PxP.indexById(state.projects, targetId);
        if (from < 0 || to < 0) return;
        var moved = state.projects.splice(from, 1)[0];
        state.projects.splice(to, 0, moved);
        syncLocalFromState();
        renderList();
      });
    });
  }

  /** Seçim yok / geçersiz ID — önceki dilde kalan DOM, persist ile yanlış dile yazılmasın */
  function clearPortfolioEditorDom() {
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
    f.backLink.value = '/projects';
    f.backText.value = 'All Projects';
    if (coverDz) coverDz.resetPreview();
    if (bannerDz) bannerDz.resetPreview();
    if (btnOpen) btnOpen.href = '#';
  }

  function renderEditor() {
    var p = selectedProject();
    if (!p) {
      clearPortfolioEditorDom();
      return;
    }

    renderProjLangBar();

    // Open link — her zaman SEO URL kullan
    var autoSeoUrl = projectSeoUrl(p);
    btnOpen.href = autoSeoUrl ? ('..' + autoSeoUrl) : '#';

    // Card
    f.cardTitle.value = p.cardTitle || '';
    f.slug.value = autoSeoUrl; // Read-only SEO URL göster
    f.categories.value = (p.categories || []).join(', ');

    /* Kapak dropzone */
    if (!coverDz) {
      var coverEl = document.getElementById('px-card-cover-dz');
      if (coverEl) coverDz = makeAdminDz(coverEl, {
        dims: '900×1200px · Dikey · JPG/PNG',
        uploadUrl:    '../api/upload.php',
        uploadFolder: 'projects',
        onUploadError: function (msg) { alert('Kapak görseli yüklenemedi: ' + msg); },
        onChange: function (serverPath, base64Preview) {
          var pr = selectedProject(); if (!pr) return;
          if (serverPath) pr.cover = serverPath; // 'uploads/projects/xxx.jpg'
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

    // Detail
    f.dTitle.value = (p.detail && p.detail.title) || '';

    /* Banner dropzone */
    if (!bannerDz) {
      var bannerEl = document.getElementById('px-detail-banner-dz');
      if (bannerEl) bannerDz = makeAdminDz(bannerEl, {
        dims: '1920×1080px · Yatay · JPG/PNG',
        uploadUrl:    '../api/upload.php',
        uploadFolder: 'projects',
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
    f.backLink.value = (p.detail && p.detail.backLink) || '/projects';
    f.backText.value = (p.detail && p.detail.backText) || 'All Projects';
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
  }

  function bindEditor() {
    function schedulePersistFromEditor() {
      if (projDeferredPersistTimer) clearTimeout(projDeferredPersistTimer);
      projDeferredPersistTimer = setTimeout(function () {
        projDeferredPersistTimer = null;
        flushEditorToState();
        syncLocalFromState();
      }, PROJ_PERSIST_DEBOUNCE_MS);
    }
    function update(fn) {
      return function () {
        var p = selectedProject();
        if (!p) return;
        fn(p);
        if (!p.name || !String(p.name).trim()) {
          p.name = (p.cardTitle || '').trim() || p.name;
        }
        renderList();
        schedulePersistFromEditor();
      };
    }

    f.cardTitle.addEventListener('input', update(function (p) {
      p.cardTitle = f.cardTitle.value;
      /* EN modunda slug güncellenir; TR/AR modunda EN başlığı sabit kalır */
      var isEn = !window.admLang || window.admLang.getLang() === 'en';
      if (isEn) {
        p.slug = projectSeoUrl(p);
        /* EN önbelleği de güncelle ki diğer dil görünümleri doğru göstersin */
        if (p.id) { enProjectsById[String(p.id)] = enProjectsById[String(p.id)] || {}; enProjectsById[String(p.id)].cardTitle = p.cardTitle; enProjectsById[String(p.id)].name = p.name; }
      }
      var displayUrl = projectSeoUrl(p);
      f.slug.value = displayUrl;
      btnOpen.href = displayUrl ? ('..' + displayUrl) : '#';
      if (!String(p.name || '').trim()) p.name = f.cardTitle.value || p.name;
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

  // Events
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
      var p = newBlankProject();
      if (window.admLang && window.admLang.getLang() === 'en' && p.id) {
        enProjectsById[String(p.id)] = { cardTitle: p.cardTitle, name: p.name };
      }
      state.projects.unshift(p);
      state.selectedId = p.id;
      renderAll();
      f.cardTitle.focus();

      /* Önce mevcut dil DB’ye yazılsın; aksi halde TR/AR kaydı EN slug eşlemesini bulamaz / yarış olur */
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
            if (ts.projects.find(function(x) { return PxP.looselyMatch(x.id, p.id); })) return;
            ts.projects.unshift(Object.assign({}, skeleton));
            langProjIds[lang] = new Set(ts.projects.map(function(x) { return x.id; }));
            window.admApi.saveSection(key, ts).then(function() { renderProjLangBar(); });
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
      var idx = PxP.indexById(state.projects, delId);
      if (idx >= 0) state.projects.splice(idx, 1);
      state.selectedId = (state.projects[0] && state.projects[0].id) || null;
      /* renderAll önce çalışmalı: DOM silinmiş projenin verilerini göstermekte;
         persist() içindeki flushEditorToState, state.selectedId'ye göre DOM'u okur.
         renderAll sonrası DOM yeni seçili projeyi gösterir → persist doğru veriyi kaydeder. */
      renderAll();
      persist();
      deleteProjFromOtherLangs(delId);
    });
  }

  function reloadProjectsFromDbAfterSave() {
    if (!window.admApi) return Promise.resolve();
    var loadInit = window.admApi.loadSectionFromServer || window.admApi.loadSection;
    return loadInit(getKey()).then(function (d) {
      if (d) {
        var projs = (d.projects || []).map(normalizeProjectFromApi);
        var keepSel = state.selectedId;
        state.projects = projs;
        state.hero = d.hero || state.hero;
        state.moreBtnText = d.moreBtnText != null ? d.moreBtnText : state.moreBtnText;
        state.selectedId = PxP.canonicalizeSelectedId(projs, keepSel);
        syncLocalFromState();
      }
      return loadEnProjects();
    }).then(function () {
      coverDz = null;
      bannerDz = null;
      renderAll({ skipTabPersist: true });
      loadAllLangProjects();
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
          var errMsg = (window.admApi && window.admApi.lastSectionSaveError) ? String(window.admApi.lastSectionSaveError) : '';
          if (errMsg) {
            console.error(errMsg);
            alert('Kayıt başarısız:\n' + errMsg);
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
        reloadProjectsFromDbAfterSave()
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

  tabCard.addEventListener('click', function () { setTab('card'); });
  tabDetail.addEventListener('click', function () { setTab('detail'); });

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
      /* API artık selectedId/ui göndermiyor; LS’deki seçim + Detay sekmesi korunmazsa her yenilemede 1. proje açılıyordu → “kayıt gitmiş” sanrısı */
      var keepSelInit = state.selectedId;
      var keepUiInit = state.ui || { tab: 'card', search: '' };
      if (d) {
        var projs = (d.projects || []).map(normalizeProjectFromApi);
        var sel = PxP.canonicalizeSelectedId(projs, keepSelInit);
        state = {
          hero: d.hero || defaultState().hero,
          moreBtnText: d.moreBtnText || 'More Projects',
          projects: projs,
          selectedId: sel,
          ui: { tab: keepUiInit.tab || 'card', search: keepUiInit.search || '' }
        };
        syncLocalFromState();
      } else {
        state = emptyProjectsState();
        syncLocalFromState();
      }
      coverDz = null; bannerDz = null;
      if (sectionDataEl) sectionDataEl.classList.remove('px-admin-api-pending');
      /* EN önbelleği dolmadan renderAll → setTab → persist yanlış slug / erken POST üretiyordu */
      return loadEnProjects();
    }).then(function() {
      serverReady = true;
      renderAll();
      loadAllLangProjects();
    }).catch(function() {
      serverReady = true;
      coverDz = null; bannerDz = null;
      if (sectionDataEl) sectionDataEl.classList.remove('px-admin-api-pending');
      renderAll();
      loadAllLangProjects();
    });
  }

  /* Dil geçişinde önce kayıt bitsin (admin-lang.js admBeforeLangChangeSave) */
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
          var selL = PxP.canonicalizeSelectedId(projsL, keepSelSw);
          state = {
            hero: d.hero || defaultState().hero,
            moreBtnText: d.moreBtnText || 'More Projects',
            projects: projsL,
            selectedId: selL,
            ui: { tab: keepUiSw.tab || 'card', search: keepUiSw.search || '' }
          };
          syncLocalFromState();
        } else {
          /* Ekip gibi: bu dilde DB satırı yoksa proje listesini silme — hero/more boşalt, çeviri için aynı ID’lerle devam */
          var blank = emptyProjectsState();
          var keepProjs = state.projects && state.projects.length ? state.projects : [];
          var keepUi = state.ui || { tab: 'card', search: '' };
          var keepSel = state.selectedId;
          state.hero = blank.hero;
          state.moreBtnText = blank.moreBtnText;
          /* Önceki dil nesneleriyle referans paylaşımı kalmasın; aksi halde kayıt yanlış dile/çifte yazar */
          state.projects = keepProjs.map(function (p) { return normalizeProjectFromApi(p); });
          state.ui = keepUi;
          if (state.projects.length) {
            var fp = PxP.findById(state.projects, keepSel);
            state.selectedId = fp ? String(fp.id) : String(state.projects[0].id);
          } else {
            state.selectedId = null;
          }
          syncLocalFromState();
        }
        if (!state.selectedId && state.projects[0]) state.selectedId = state.projects[0].id;
        coverDz = null; bannerDz = null;
        if (sectionDataEl) sectionDataEl.classList.remove('px-admin-api-pending');
        return loadEnProjects().then(function() {
          if (gen !== langSwitchGen) return;
          state.projects = (state.projects || []).map(function (p) { return normalizeProject(deepCloneJson(p)); });
          serverReady = true;
          renderAll({ skipTabPersist: true });
          loadAllLangProjects();
        });
      }).catch(function() {
        if (gen !== langSwitchGen) return;
        serverReady = true;
        coverDz = null; bannerDz = null;
        if (sectionDataEl) sectionDataEl.classList.remove('px-admin-api-pending');
        renderAll({ skipTabPersist: true });
        loadAllLangProjects();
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
