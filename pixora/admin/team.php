<!doctype html>
<html class="no-js" lang="tr">
<head>
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <title>Ekip | 23 Studios Admin</title>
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
        <li><a href="team" class="active"><i class="fa-light fa-users"></i> Ekip</a></li>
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
        <h1 class="px-admin-page-title">Ekip</h1>
        <p class="px-admin-page-subtitle">Ekip üyelerini düzenle, sırala ve yönet.</p>
      </div>
      <div class="px-admin-topbar-right" style="display:flex;align-items:center;gap:10px;">
        <a href="../team" target="_blank" class="ap-preview-link">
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
      <div class="ap-card" style="margin-bottom:18px;">
        <div class="ap-card-head">
          <div class="ap-card-head-info">
            <h3><i class="fa-light fa-heading" style="color:var(--adm-accent);margin-right:7px;"></i>Hero Başlık</h3>
            <p>Sayfanın üst kısmındaki başlık alanı</p>
          </div>
          <button type="button" class="ap-btn ap-btn-primary ap-btn-sm" id="team-save-hero-btn">
            <i class="fa-light fa-floppy-disk"></i> Kaydet
          </button>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
          <div class="ap-field">
            <label class="ap-label">Küçük Etiket</label>
            <input type="text" class="ap-input" id="tm-section-label" placeholder="OUR TEAM">
          </div>
          <div class="ap-field">
            <label class="ap-label">Vurgulu Kısım <span class="ap-hint">kırmızı görünür</span></label>
            <input type="text" class="ap-input" id="tm-hero-highlight" placeholder="23 Studios">
          </div>
          <div class="ap-field">
            <label class="ap-label">Başlık — 1. Satır</label>
            <input type="text" class="ap-input" id="tm-hero-line1" placeholder="The">
          </div>
          <div class="ap-field">
            <label class="ap-label">Başlık — 2. Satır</label>
            <input type="text" class="ap-input" id="tm-hero-line2" placeholder="Localization Team">
          </div>
        </div>
      </div>

      <!-- Üyeler: Liste + Editör -->
      <div class="ap-notice" style="display:flex;align-items:center;gap:10px;background:rgba(220,38,38,0.08);border:1px solid rgba(220,38,38,0.25);border-radius:8px;padding:10px 14px;margin-bottom:16px;font-size:13px;color:var(--adm-text-soft,#aaa);">
        <i class="fa-light fa-globe" style="color:#dc2626;font-size:16px;flex-shrink:0;"></i>
        <span><strong style="color:var(--adm-text,#eee);">Üye listesi yapısı tüm dillerde senkronize edilir.</strong> Üye ekle/sil/sırala → TR · EN · AR'da otomatik uygulanır. İsim, Ünvan ve Açıklama ise her dilde ayrı kaydedilir — her dilde kendi çevirinizi yazın.</span>
      </div>
      <div class="ap-cols">

        <!-- Sol: Üye listesi -->
        <div>
          <div class="ap-card">
            <div class="ap-card-head">
              <div class="ap-card-head-info">
                <h3><i class="fa-light fa-users" style="color:var(--adm-accent);margin-right:7px;"></i>Ekip Üyeleri</h3>
                <p>Sürükle ile sırala</p>
              </div>
              <button type="button" class="ap-btn ap-btn-primary ap-btn-sm" id="team-add-btn">
                <i class="fa-light fa-plus"></i> Ekle
              </button>
            </div>
            <input type="search" class="ap-input" id="team-search" placeholder="Üyelerde ara..." style="margin-bottom:10px;">
            <div class="ap-list" id="team-list"></div>
          </div>
        </div>

        <!-- Sağ: Editör -->
        <div>
          <div class="ap-card" id="team-editor-wrap">
            <div class="ap-card-head">
              <div class="ap-card-head-info">
                <h3><i class="fa-light fa-user-pen" style="color:var(--adm-accent);margin-right:7px;"></i>Üye Editörü</h3>
                <p id="team-editor-subtitle">Bir üye seç</p>
              </div>
              <div class="ap-card-actions">
                <button type="button" class="ap-btn ap-btn-danger ap-btn-sm" id="team-delete-btn">
                  <i class="fa-light fa-trash"></i> Sil
                </button>
              </div>
            </div>

            <div id="team-editor-empty" class="ap-editor-empty">
              <i class="fa-light fa-user"></i>
              <span>Sol listeden bir üye seç veya <strong>Ekle</strong> butonuna tıkla.</span>
            </div>

            <div id="team-editor-fields" style="display:none;">
              <div class="ap-field" style="margin-bottom:16px;">
                <label class="ap-label">Profil Görseli <span class="ap-hint">362×420 px</span></label>
                <div class="ap-dz ap-dz-card" id="tm-image-dz" data-dims="362×420px · Dikey · JPG/PNG" style="max-width:200px;"></div>
              </div>
              <div class="ap-field" style="margin-bottom:14px;">
                <label class="ap-label">Sıra No</label>
                <input type="text" class="ap-input" id="tm-badge" placeholder="#01">
              </div>
              <div class="ap-field" style="margin-bottom:14px;">
                <label class="ap-label">Ad Soyad</label>
                <input type="text" class="ap-input" id="tm-name" placeholder="Ali Kaya">
              </div>
              <div class="ap-field" style="margin-bottom:14px;">
                <label class="ap-label">Ünvan / Rol</label>
                <input type="text" class="ap-input" id="tm-role" placeholder="Senior Localization Manager">
              </div>
              <div class="ap-field" style="margin-bottom:14px;">
                <label class="ap-label">Kısa Açıklama</label>
                <textarea class="ap-textarea" id="tm-desc" rows="3" placeholder="15+ years shaping Turkish game localization. Native linguist, gamer at heart."></textarea>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Kaydet çubuğu -->
      <div class="ap-save-bar">
        <button type="button" class="ap-btn ap-btn-primary" id="team-save-all-btn">
          <i class="fa-light fa-floppy-disk"></i> Tümünü Kaydet
        </button>
      </div>
    </section>
  </main>
</div>

<div class="ap-toast" id="team-toast"><i class="fa-light fa-check"></i> <span>Kaydedildi</span></div>

<script>
(function () {
  var BASE_KEY = 'adm-team-v1';
  function getKey() { return window.admLang ? window.admLang.langKey(BASE_KEY) : BASE_KEY; }
  var KEY = BASE_KEY;
  function uid() { return 'm_' + Math.random().toString(16).slice(2); }
  function parse(s) { try { return JSON.parse(s); } catch (_) { return null; } }

  function defaultMember(o) {
    var base = { id: uid(), badge: '#01', name: 'Yeni Üye', role: '', desc: '', image: '', imageSrc: '' };
    if (!o) return base;
    return { id: o.id || base.id, badge: o.badge != null ? o.badge : base.badge, name: o.name != null ? o.name : base.name, role: o.role != null ? o.role : base.role, desc: o.desc != null ? o.desc : base.desc, image: o.image != null ? o.image : base.image, imageSrc: o.imageSrc || '' };
  }

  function defaultState() {
    return {
      sectionLabel:  'OUR TEAM',
      heroLine1:     'The',
      heroHighlight: '23 Studios',
      heroLine2:     'Localization Team',
      members: [
        defaultMember({ badge:'#01', name:'Semih Sancar', role:'Chief Visionary Officer', desc:'The man who basically invented the game localization industry in Turkey. He\'s been in the industry so long that he probably remembers when "translation tools" were just a pencil and a very thick dictionary.', image:'assets/img/team/team-1.jpg' }),
        defaultMember({ badge:'#02', name:'Osman Erkol', role:'Chief Executive Officer', desc:"Possesses a supernatural talent for communication. He could find common ground with a brick wall and have a 30-minute deep dive on the wall's favorite type of mortar before the tea even arrives.", image:'assets/img/team/team-2.jpg' }),
        defaultMember({ badge:'#03', name:'Gökhan Halil Düzgün', role:'Localization Director', desc:'Genuinely believes the world is just one giant Excel sheet. Rumor has it he localizes his own grocery lists in his spare time just to keep his skills sharp.', image:'assets/img/team/team-3.jpg' }),
        defaultMember({ badge:'#04', name:'Arda Can Coşkun', role:'Localization Producer', desc:'Can hear a single misplaced breath in a 10-hour recording from three rooms away. If he asks for "one more take," don\'t argue. He\'s saving your character\'s soul.', image:'assets/img/team/team-4.jpg' }),
        defaultMember({ badge:'#05', name:'Zeynep Küçük', role:'Multilingual Project & Communications Manager', desc:"Fluent in three languages and fifty time zones. Somehow still manages to find time to play games every day (we're convinced she's found a secret 25th hour in the day).", image:'assets/img/team/team-5.jpg' }),
        defaultMember({ badge:'#06', name:'Umut Şimşek', role:'Business Director', desc:'The man, the myth, the meeting invite. Spends 90% of his life in "quick syncs" so the rest of us can stay in our caves and actually work on games.', image:'assets/img/team/team-6.jpg' }),
        defaultMember({ badge:'#07', name:'Okan Şen', role:'Senior Project Manager', desc:"Our technical emergency exit. When a CAT tool breaks, he's the one we stare at until it's fixed. We don't know how he does it, and at this point, we're too afraid to ask.", image:'assets/img/team/team-7.jpg' }),
        defaultMember({ badge:'#08', name:'Erokay Andaç Yurdaer', role:'Project Manager', desc:"He handles our endless LQA tasks with the kind of focus usually reserved for avoiding a crash at Turn 1. One wrong character and he's waving the black flag on your entire project.", image:'assets/img/team/team-8.jpg' }),
        defaultMember({ badge:'#09', name:'Serhat Çavunt', role:'Project Manager', desc:"A total history enthusiast, coin collector, and cartography lover who manages projects with the same precision he uses to write a literal encyclopedia. He's one movie away from being a cinephile and one horror scene away from quitting the genre forever.", image:'assets/img/team/team-9.jpg' }),
        defaultMember({ badge:'#10', name:'Hussam Alkotob', role:'Project Manager', desc:'Essentially playing game localization on "ultra-hard" mode. He\'s the reason our Arabic projects sound legendary, even when the game engine is doing its best to turn his work into a puzzle.', image:'assets/img/team/team-10.jpg' }),
        defaultMember({ badge:'#11', name:'Eylem Naz Demirsoy', role:'Project Manager', desc:"Spends most of her time in files where the tags outnumber the actual words. She's the only one who can navigate a sea of brackets and still spot a typo hiding in between.", image:'assets/img/team/team-11.jpg' }),
        defaultMember({ badge:'#12', name:'Ser Can Çetin', role:'Project Manager', desc:"Fluent in three languages and drums on everything. Manages so many projects at once we suspect hidden limbs. We stopped counting his tasks months ago.", image:'assets/img/team/team-12.jpg' }),
        defaultMember({ badge:'#13', name:'Kutlucan Önal', role:'Social Media Specialist', desc:"Our youngest recruit. His main role is explaining new memes to the team and gently reminding the rest of us that the 90s were actually a very, very long time ago. He's always ready to spring into action and help out whenever someone's in a pinch.", image:'assets/img/team/team-13.jpg' })
      ],
      selectedId: null,
      search: ''
    };
  }

  function load() {
    var s = parse(localStorage.getItem(getKey()));
    var def = defaultState();
    if (!s || !s.members) return def;
    return {
      sectionLabel:  s.sectionLabel  || def.sectionLabel,
      heroLine1:     s.heroLine1     || def.heroLine1,
      heroHighlight: s.heroHighlight || def.heroHighlight,
      heroLine2:     s.heroLine2     || def.heroLine2,
      members:       (s.members || []).map(function (m) { return defaultMember(m); }),
      selectedId:    s.selectedId || null,
      search:        s.search || ''
    };
  }

  var state = load();
  if (!state.selectedId && state.members[0]) state.selectedId = state.members[0].id;

  var elSearch = document.getElementById('team-search');
  var elList   = document.getElementById('team-list');
  var elEmpty  = document.getElementById('team-editor-empty');
  var elFields = document.getElementById('team-editor-fields');
  var elSub    = document.getElementById('team-editor-subtitle');
  var f = {
    badge: document.getElementById('tm-badge'),
    name:  document.getElementById('tm-name'),
    role:  document.getElementById('tm-role'),
    desc:  document.getElementById('tm-desc')
  };
  var memberDz = null;

  function readHeroFields() {
    var sl = document.getElementById('tm-section-label');
    var hl = document.getElementById('tm-hero-line1');
    var hh = document.getElementById('tm-hero-highlight');
    var hl2 = document.getElementById('tm-hero-line2');
    if (sl)  state.sectionLabel  = sl.value.trim();
    if (hl)  state.heroLine1     = hl.value.trim();
    if (hh)  state.heroHighlight = hh.value.trim();
    if (hl2) state.heroLine2     = hl2.value.trim();
  }

  function writeHeroFields() {
    var sl = document.getElementById('tm-section-label');
    var hl = document.getElementById('tm-hero-line1');
    var hh = document.getElementById('tm-hero-highlight');
    var hl2 = document.getElementById('tm-hero-line2');
    if (sl)  sl.value  = state.sectionLabel  || '';
    if (hl)  hl.value  = state.heroLine1     || '';
    if (hh)  hh.value  = state.heroHighlight || '';
    if (hl2) hl2.value = state.heroLine2     || '';
  }

  /**
   * DB'ye gönderilecek state — base64 imageSrc sökülür (büyük payload → kayıt hatası önlenir).
   * localStorage kopyasında base64 korunur (yerel önizleme için).
   */
  function stateForApi() {
    return {
      sectionLabel:  state.sectionLabel,
      heroLine1:     state.heroLine1,
      heroHighlight: state.heroHighlight,
      heroLine2:     state.heroLine2,
      members: state.members.map(function (m) {
        return { id: m.id, badge: m.badge, name: m.name, role: m.role, desc: m.desc, image: m.image };
      }),
      selectedId: state.selectedId,
      search:     state.search
    };
  }

  function persist(onDone) {
    readHeroFields();
    localStorage.setItem(getKey(), JSON.stringify(state)); // base64 dahil → yerel önizleme
    if (window.admApi) {
      window.admApi.saveSection(getKey(), stateForApi())   // base64 SİZ → DB küçük kalır
        .then(function (ok) {
          if (onDone) onDone(ok !== false);
        })
        .catch(function () { if (onDone) onDone(false); });
    } else {
      if (onDone) onDone(true);
    }
  }
  function selected() { return state.members.find(function (m) { return m.id === state.selectedId; }) || null; }

  function toast(msg, isError) {
    var el = document.getElementById('team-toast');
    el.querySelector('span').textContent = msg || 'Kaydedildi';
    el.querySelector('i').className = isError ? 'fa-light fa-triangle-exclamation' : 'fa-light fa-check';
    el.style.background = isError ? 'rgba(220,38,38,0.92)' : '';
    el.classList.add('is-visible');
    setTimeout(function () {
      el.classList.remove('is-visible');
      el.style.background = '';
    }, 2800);
  }

  function initMemberDz() {
    var el = document.getElementById('tm-image-dz');
    if (!el) return;
    var api = makeAdminDz(el, {
      dims: '362×420px · Dikey · JPG/PNG',
      uploadUrl:    '../api/upload.php',   // sunucuya gerçek yükleme
      uploadFolder: 'team',
      onUploadError: function (msg) {
        toast('Görsel yüklenemedi: ' + msg, true);
      },
      onChange: function (serverPathOrName, base64Preview) {
        var m = selected();
        if (!m) return;
        /* serverPathOrName = 'uploads/team/xxx.jpg'  (sunucu yolu)  VEYA
           fileName = 'photo.jpg'                      (upload başarısız fallback) */
        m.image    = serverPathOrName || '';
        m.imageSrc = base64Preview  || ''; // sadece yerel önizleme; DB'ye gitmez
        persist();
        renderList();
      }
    });
    if (api) memberDz = api;
  }

  function renderEditor() {
    var m = selected();
    if (!m) {
      elEmpty.style.display  = '';
      elFields.style.display = 'none';
      elSub.textContent = 'Bir üye seç';
      return;
    }
    elEmpty.style.display  = 'none';
    elFields.style.display = '';
    elSub.textContent = m.name || 'Yeni Üye';

    f.badge.value = m.badge || '';
    f.name.value  = m.name || '';
    f.role.value  = m.role || '';
    f.desc.value  = m.desc || '';

    if (!memberDz) initMemberDz();
    if (memberDz) {
      if (m.imageSrc && m.imageSrc.indexOf('data:') === 0) {
        memberDz.setPreview(m.imageSrc, m.image ? m.image.split('/').pop() : '');
      } else if (m.image) {
        memberDz.setPreview('../' + m.image, m.image.split('/').pop());
      } else {
        memberDz.clear();
      }
    }
  }

  var dragId = null;
  function renderList() {
    var q = (state.search || '').toLowerCase();
    var items = state.members.filter(function (m) {
      if (!q) return true;
      return (m.name || '').toLowerCase().includes(q) || (m.role || '').toLowerCase().includes(q);
    });
    if (!items.length) {
      elList.innerHTML = '<div class="ap-empty"><i class="fa-light fa-search"></i>Üye bulunamadı</div>';
      return;
    }
    elList.innerHTML = '';
    items.forEach(function (m) {
      var item = document.createElement('div');
      item.className = 'ap-list-item' + (m.id === state.selectedId ? ' is-active' : '');
      item.setAttribute('data-id', m.id);
      item.setAttribute('draggable', 'true');
      var thumbSrc = (m.imageSrc && m.imageSrc.indexOf('data:') === 0) ? m.imageSrc : (m.image ? '../' + m.image : '');
      item.innerHTML =
        '<i class="fa-light fa-grip-vertical ap-drag-handle"></i>' +
        (thumbSrc ? '<img src="' + thumbSrc + '" class="ap-list-thumb" alt="" onerror="this.style.display=\'none\'">' : '<div class="ap-list-thumb" style="display:flex;align-items:center;justify-content:center;color:var(--adm-faint);"><i class="fa-light fa-user"></i></div>') +
        '<div class="ap-list-meta">' +
          '<div class="ap-list-meta-title">' + (m.name || 'İsimsiz') + '</div>' +
          '<div class="ap-list-meta-sub">' + (m.role || '') + '</div>' +
        '</div>' +
        '<span class="ap-list-badge">' + (m.badge || '') + '</span>' +
        '<button class="ap-list-del" data-del="' + m.id + '" title="Sil"><i class="fa-light fa-xmark"></i></button>';
      elList.appendChild(item);

      item.addEventListener('click', function (e) {
        if (e.target.closest('[data-del]')) return;
        state.selectedId = m.id;
        persist(); renderList(); renderEditor();
      });
      item.querySelector('[data-del]').addEventListener('click', function (e) {
        e.stopPropagation();
        if (state.members.length <= 1) return;
        var idx = state.members.findIndex(function (x) { return x.id === m.id; });
        if (idx >= 0) state.members.splice(idx, 1);
        if (state.selectedId === m.id) state.selectedId = (state.members[0] && state.members[0].id) || null;
        persist(); renderList(); renderEditor();
      });

      item.addEventListener('dragstart', function (e) {
        dragId = m.id;
        e.dataTransfer.effectAllowed = 'move';
        item.classList.add('is-dragging');
      });
      item.addEventListener('dragend', function () {
        item.classList.remove('is-dragging');
        elList.querySelectorAll('.is-drag-over').forEach(function (x) { x.classList.remove('is-drag-over'); });
        dragId = null;
      });
      item.addEventListener('dragover', function (e) {
        if (!dragId || dragId === m.id) return;
        e.preventDefault();
        item.classList.add('is-drag-over');
      });
      item.addEventListener('dragleave', function (e) {
        if (!item.contains(e.relatedTarget)) item.classList.remove('is-drag-over');
      });
      item.addEventListener('drop', function (e) {
        e.preventDefault();
        item.classList.remove('is-drag-over');
        if (!dragId || dragId === m.id) return;
        var fi = state.members.findIndex(function (x) { return x.id === dragId; });
        var ti = state.members.findIndex(function (x) { return x.id === m.id; });
        if (fi < 0 || ti < 0) return;
        var moved = state.members.splice(fi, 1)[0];
        state.members.splice(ti, 0, moved);
        persist(); renderList();
      });
    });
  }

  function bindEditor() {
    function upd(fn) {
      return function () {
        var m = selected(); if (!m) return;
        fn(m); persist(); renderList();
      };
    }
    if (f.badge) f.badge.addEventListener('input', upd(function (m) { m.badge = f.badge.value; }));
    if (f.name)  f.name.addEventListener('input', upd(function (m) { m.name = f.name.value; }));
    if (f.role)  f.role.addEventListener('input', upd(function (m) { m.role = f.role.value; }));
    if (f.desc)  f.desc.addEventListener('input', upd(function (m) { m.desc = f.desc.value; }));
  }

  /* Butonlar */
  document.getElementById('team-add-btn').addEventListener('click', function () {
    var num = state.members.length + 1;
    var m = defaultMember({ name: 'Yeni Üye ' + num, badge: '#' + (num < 10 ? '0' : '') + num });
    state.members.push(m);
    state.selectedId = m.id;
    persist(); renderList(); renderEditor();
    f.name.focus();
  });

  document.getElementById('team-delete-btn').addEventListener('click', function () {
    var m = selected(); if (!m || state.members.length <= 1) return;
    var idx = state.members.findIndex(function (x) { return x.id === m.id; });
    if (idx >= 0) state.members.splice(idx, 1);
    state.selectedId = (state.members[0] && state.members[0].id) || null;
    persist(); renderList(); renderEditor();
  });

  document.getElementById('team-save-all-btn').addEventListener('click', function () {
    var btn = this;
    btn.disabled = true;
    persist(function (ok) {
      btn.disabled = false;
      if (ok) {
        toast('Tümü kaydedildi ✓');
      } else {
        toast('Kayıt başarısız — sunucu hatası', true);
      }
    });
  });

  var teamSaveHeroBtn = document.getElementById('team-save-hero-btn');
  if (teamSaveHeroBtn) {
    teamSaveHeroBtn.addEventListener('click', function () {
      var btn = this;
      btn.disabled = true;
      persist(function (ok) {
        btn.disabled = false;
        toast(ok ? 'Hero kaydedildi ✓' : 'Kayıt başarısız', !ok);
      });
    });
  }


  elSearch.addEventListener('input', function () {
    state.search = elSearch.value;
    renderList();
  });

  bindEditor();
  renderList();
  renderEditor();
  initMemberDz();
  if (window.admApi) {
    window.admApi.loadSection(getKey()).then(function (d) {
      if (d) {
        var def = defaultState();
        state = {
          sectionLabel:  d.sectionLabel  || def.sectionLabel,
          heroLine1:     d.heroLine1     || def.heroLine1,
          heroHighlight: d.heroHighlight || def.heroHighlight,
          heroLine2:     d.heroLine2     || def.heroLine2,
          members:       (d.members || []).map(function (m) { return defaultMember(m); }),
          selectedId:    d.selectedId || null,
          search:        d.search || ''
        };
        if (!state.selectedId && state.members[0]) state.selectedId = state.members[0].id;
        writeHeroFields(); renderList(); renderEditor(); initMemberDz();
      }
    });
  }
  writeHeroFields();

  /* Dil değişimi
   * Üyeler dil bağımsız → dil değişince sadece hero metinleri güncelle, üye listesi korunur.
   * Yeni dil için DB'de veri yoksa mevcut üyeler aktarılır. */
  window.addEventListener('adm-lang-beforesave', function () { persist(); });
  window.addEventListener('adm-langchange', function () {
    if (window.admApi) {
      window.admApi.loadSection(getKey()).then(function (d) {
        var def = defaultState();
        if (d) {
          /* Yeni dilin hero metinleri + üyeler (varsa) */
          state.sectionLabel  = d.sectionLabel  || def.sectionLabel;
          state.heroLine1     = d.heroLine1     || def.heroLine1;
          state.heroHighlight = d.heroHighlight || def.heroHighlight;
          state.heroLine2     = d.heroLine2     || def.heroLine2;
          /* Üyeler: DB'de varsa kullan, yoksa mevcut listeyi koru (senkronize edilecek) */
          if (d.members && d.members.length > 0) {
            state.members = d.members.map(function (m) { return defaultMember(m); });
            if (!state.selectedId) state.selectedId = state.members[0] ? state.members[0].id : null;
          }
          /* selectedId — DB'dekini kullan, yoksa ilk üye */
          if (!state.selectedId && state.members[0]) state.selectedId = state.members[0].id;
        } else {
          /* Bu dil için henüz DB satırı yok: hero metinleri varsayılana al, üyeler korunur */
          state.sectionLabel  = def.sectionLabel;
          state.heroLine1     = def.heroLine1;
          state.heroHighlight = def.heroHighlight;
          state.heroLine2     = def.heroLine2;
          if (!state.selectedId && state.members[0]) state.selectedId = state.members[0].id;
        }
        writeHeroFields(); renderList(); renderEditor(); initMemberDz();
      });
    } else {
      /* API yok: localStorage'dan sadece hero metinleri al */
      var saved = parse(localStorage.getItem(getKey()));
      if (saved) {
        state.sectionLabel  = saved.sectionLabel  || state.sectionLabel;
        state.heroLine1     = saved.heroLine1     || state.heroLine1;
        state.heroHighlight = saved.heroHighlight || state.heroHighlight;
        state.heroLine2     = saved.heroLine2     || state.heroLine2;
      }
      if (!state.selectedId && state.members[0]) state.selectedId = state.members[0].id;
      writeHeroFields(); renderList(); renderEditor(); initMemberDz();
    }
  });
})();
</script>

</body>
</html>
