<!doctype html>
<html class="no-js" lang="tr">
<head>
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <title>Anasayfa | 23 Studios Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="shortcut icon" type="image/x-icon" href="../assets/img/logo/favicon.png">
  <link rel="stylesheet" href="../assets/css/bootstrap.css">
  <link rel="stylesheet" href="../assets/css/main.css">
  <link rel="stylesheet" href="../assets/css/font-awesome-pro.css">
  <link rel="stylesheet" href="../assets/css/spacing.css">
  <link rel="stylesheet" href="../assets/css/admin-panel.css">
  <link rel="stylesheet" href="../assets/css/admin-home.css">
  <script src="../assets/js/admin-lang.js"></script>
  <script src="../assets/js/admin-api.js"></script>
</head>
<body class="px-admin-body">

<div class="px-admin-layout">

  <!-- ─── Sidebar ─────────────────────────────────────────────── -->
  <aside class="px-admin-sidebar">
    <div class="px-admin-brand">
      <a href="index" class="px-admin-brand-link">
        <img src="../assets/img/logo/logo-orange.png" alt="23 Studios" class="px-admin-logo-img">
      </a>
    </div>
    <nav class="px-admin-nav" aria-label="Admin menüsü">
      <h6 class="px-admin-nav-title">İçerik Yönetimi</h6>
      <ul>
        <li><a href="index"><i class="fa-light fa-grid-2"></i> Genel Bakış</a></li>
        <li><a href="home" class="active"><i class="fa-light fa-house"></i> Anasayfa</a></li>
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
        <li><a href="seo"><i class="fa-light fa-magnifying-glass-chart"></i> SEO / Meta</a></li>
      </ul>
    </nav>
  </aside>

  <!-- ─── Main ─────────────────────────────────────────────────── -->
  <main class="px-admin-main" style="padding:0 22px 22px;">

    <!-- Topbar -->
    <header class="px-admin-topbar" style="padding:18px 0;">
      <div class="px-admin-topbar-left">
        <h1 class="px-admin-page-title">Anasayfa Yönetimi</h1>
        <p class="px-admin-page-subtitle">Sekmeleri kullanarak istediğin bölümü hızlıca düzenle.</p>
      </div>
      <div class="px-admin-topbar-right">
        <a href="../index" target="_blank" class="px-admin-btn-ghost" style="margin-right:8px;">
          <i class="fa-light fa-eye"></i> Önizle
        </a>
        <button class="px-admin-user-btn" type="button" id="topbar-user-btn" title="Çıkış Yap">
          <span class="px-admin-user-avatar"><i class="fa-light fa-user" style="font-size:13px;"></i></span>
          <span class="px-admin-user-name">Admin</span>
        </button>
      </div>
    </header>

    <!-- ── Dil Seçici ──────────────────────────────────── -->
    <div id="adm-lang-bar" class="adm-lang-bar">
      <span class="adm-lang-bar-label"><i class="fa-light fa-language"></i> Dil / Language</span>
      <button type="button" class="adm-lang-btn" data-lang="tr">TR — Türkçe</button>
      <button type="button" class="adm-lang-btn" data-lang="en">EN — English</button>
      <button type="button" class="adm-lang-btn" data-lang="ar">AR — العربية</button>
    </div>

    <!-- Sticky Sekme Çubuğu -->
    <div class="adm-tabs-bar">
      <div class="adm-tabs" role="tablist">
        <button class="adm-tab is-active" role="tab" data-section="sec-slider"><i class="fa-light fa-sliders"></i> Hero Slider</button>
        <button class="adm-tab" role="tab" data-section="sec-whatwedo"><i class="fa-light fa-plus"></i> What We Do</button>
        <button class="adm-tab" role="tab" data-section="sec-services"><i class="fa-light fa-sparkles"></i> Services</button>
        <button class="adm-tab" role="tab" data-section="sec-projects"><i class="fa-light fa-folder-open"></i> Projects</button>
        <button class="adm-tab" role="tab" data-section="sec-brand"><i class="fa-light fa-building"></i> Brand</button>
        <button class="adm-tab" role="tab" data-section="sec-indiesync"><i class="fa-light fa-gamepad"></i> IndieSync</button>
        <button class="adm-tab" role="tab" data-section="sec-blog"><i class="fa-light fa-newspaper"></i> Blog</button>
        <button class="adm-tab" role="tab" data-section="sec-testimonials"><i class="fa-light fa-quote-left"></i> Testimonials</button>
      </div>
    </div>

    <!-- ── Bölüm Konteyneri ─────────────────────────────────────── -->
    <div class="adm-sections" style="margin-top:22px;">

      <!-- ═══════════════ HERO SLIDER ═══════════════ -->
      <div id="sec-slider" class="adm-section is-active">
        <div class="adm-section-head">
          <div class="adm-section-icon"><i class="fa-light fa-sliders"></i></div>
          <div>
            <h2>Hero Slider</h2>
            <p>Ana ekrandaki büyük hero alanının metin, video ve proje kartlarını yönet.</p>
          </div>
        </div>

        <!-- Metinler -->
        <div class="adm-card">
          <div class="adm-card-title"><i class="fa-light fa-text"></i> Başlık & Açıklamalar</div>
          <div class="adm-grid-2" style="gap:14px;">
            <div class="adm-field adm-col-full">
              <label class="adm-label">Ana Başlık <small style="font-weight:400;color:var(--adm-faint);">— satır sonu için &lt;br&gt;</small> <span class="adm-b-tip" title="<b>kelime</b> yazdığında web sitesinde o kelime kırmızı görünür"><i class="fa-light fa-circle-b"></i> &lt;b&gt; = kırmızı</span></label>
              <input type="text" id="hero-title" class="adm-input" value="Your Game.&lt;br&gt;Their Language.&lt;br&gt;Our Craft." placeholder="Başlık metni">
            </div>
            <div class="adm-field">
              <label class="adm-label">Kısa Açıklama</label>
              <textarea id="hero-lead" class="adm-textarea" rows="2">23 Studios delivers end-to-end game localization — from script translation and culturalization to voice-over production and LQA.</textarea>
            </div>
            <div class="adm-field">
              <label class="adm-label">Alt Açıklama</label>
              <textarea id="hero-lead-small" class="adm-textarea" rows="2">Trusted by studios worldwide for AAA and indie titles. Native linguists, dedicated QA, and a passion for games.</textarea>
            </div>
          </div>
        </div>

        <!-- Video -->
        <div class="adm-card">
          <div class="adm-card-title"><i class="fa-light fa-video"></i> Hero Videosu (mp4)</div>
          <div class="adm-dz adm-dz-wide has-file" id="dz-hero-video" data-type="video">
            <input type="file" accept="video/mp4,video/*" class="adm-dz-input" hidden>
            <div class="adm-dz-placeholder">
              <i class="fa-light fa-video"></i>
              <span>Sürükle bırak ya da tıkla</span>
              <small>MP4, WebM · Önerilen: 1920×1080</small>
            </div>
            <div class="adm-dz-preview has-file" style="position:relative;display:flex;align-items:center;justify-content:center;width:100%;padding:16px;gap:10px;">
              <i class="fa-light fa-film" style="font-size:24px;color:var(--adm-accent);"></i>
              <span class="adm-dz-filename">slider-1 2.mp4</span>
            </div>
            <button type="button" class="adm-dz-remove" title="Kaldır">&times;</button>
          </div>
        </div>

        <!-- Proje Kartları (Deck) -->
        <div class="adm-card">
          <div class="adm-deck-toolbar">
            <div>
              <div class="adm-deck-toolbar-title"><i class="fa-light fa-cards-blank" style="margin-right:6px;color:var(--adm-accent);"></i>Proje Kartları</div>
              <div class="adm-deck-toolbar-hint">Sürükle-bırak ile sırala · Kaldır butonuyla sil · Görsele tıklayarak değiştir</div>
            </div>
            <button type="button" class="adm-deck-add" id="deck-add-btn">
              <i class="fa-light fa-plus"></i> Yeni Kart
            </button>
          </div>
          <div class="adm-deck" id="deck-list">

            <div class="adm-deck-card" draggable="true" data-deck-id="1">
              <div class="adm-deck-card-toolbar">
                <span class="adm-deck-drag-handle"><i class="fa-light fa-grip-dots-vertical"></i></span>
                <button type="button" class="adm-deck-card-del" title="Kaldır"><i class="fa-light fa-trash"></i></button>
              </div>
              <div class="adm-deck-card-img">
                <img src="../assets/img/projects-image/786-s.t.a.l.k.e.r.-2-heart-of-chornobyl.jpeg" alt="">
                <div class="adm-dz" data-type="image" data-preview-img="true">
                  <input type="file" accept="image/*" class="adm-dz-input" hidden>
                  <div class="adm-dz-placeholder"><i class="fa-light fa-image"></i><span>Değiştir</span></div>
                </div>
              </div>
              <div class="adm-deck-card-body">
                <div class="adm-field">
                  <label class="adm-label">Kart başlığı</label>
                  <input type="text" class="adm-input" value="S.T.A.L.K.E.R. 2" placeholder="Başlık">
                </div>
                <div class="adm-field">
                  <label class="adm-label">Sayfa linki</label>
                  <input type="text" class="adm-input" value="projects/s-t-a-l-k-e-r-2-heart-of-chornobyl" placeholder="projects/proje-slug">
                </div>
              </div>
            </div>

            <div class="adm-deck-card" draggable="true" data-deck-id="2">
              <div class="adm-deck-card-toolbar">
                <span class="adm-deck-drag-handle"><i class="fa-light fa-grip-dots-vertical"></i></span>
                <button type="button" class="adm-deck-card-del" title="Kaldır"><i class="fa-light fa-trash"></i></button>
              </div>
              <div class="adm-deck-card-img">
                <img src="../assets/img/projects-image/144-prince-of-persia-the-lost-crown.jpeg" alt="">
                <div class="adm-dz" data-type="image" data-preview-img="true">
                  <input type="file" accept="image/*" class="adm-dz-input" hidden>
                  <div class="adm-dz-placeholder"><i class="fa-light fa-image"></i><span>Değiştir</span></div>
                </div>
              </div>
              <div class="adm-deck-card-body">
                <div class="adm-field">
                  <label class="adm-label">Kart başlığı</label>
                  <input type="text" class="adm-input" value="Prince of Persia" placeholder="Başlık">
                </div>
                <div class="adm-field">
                  <label class="adm-label">Sayfa linki</label>
                  <input type="text" class="adm-input" value="projects/prince-of-persia-the-lost-crown" placeholder="projects/proje-slug">
                </div>
              </div>
            </div>

            <div class="adm-deck-card" draggable="true" data-deck-id="3">
              <div class="adm-deck-card-toolbar">
                <span class="adm-deck-drag-handle"><i class="fa-light fa-grip-dots-vertical"></i></span>
                <button type="button" class="adm-deck-card-del" title="Kaldır"><i class="fa-light fa-trash"></i></button>
              </div>
              <div class="adm-deck-card-img">
                <img src="../assets/img/projects-image/244-endless-legend-2.png" alt="">
                <div class="adm-dz" data-type="image" data-preview-img="true">
                  <input type="file" accept="image/*" class="adm-dz-input" hidden>
                  <div class="adm-dz-placeholder"><i class="fa-light fa-image"></i><span>Değiştir</span></div>
                </div>
              </div>
              <div class="adm-deck-card-body">
                <div class="adm-field">
                  <label class="adm-label">Kart başlığı</label>
                  <input type="text" class="adm-input" value="Endless™ Legend 2" placeholder="Başlık">
                </div>
                <div class="adm-field">
                  <label class="adm-label">Sayfa linki</label>
                  <input type="text" class="adm-input" value="projects/endless-legend-2" placeholder="projects/proje-slug">
                </div>
              </div>
            </div>

            <div class="adm-deck-card" draggable="true" data-deck-id="4">
              <div class="adm-deck-card-toolbar">
                <span class="adm-deck-drag-handle"><i class="fa-light fa-grip-dots-vertical"></i></span>
                <button type="button" class="adm-deck-card-del" title="Kaldır"><i class="fa-light fa-trash"></i></button>
              </div>
              <div class="adm-deck-card-img">
                <img src="../assets/img/projects-image/940-cyberpunk-2077-ultimate-edition.jpeg" alt="">
                <div class="adm-dz" data-type="image" data-preview-img="true">
                  <input type="file" accept="image/*" class="adm-dz-input" hidden>
                  <div class="adm-dz-placeholder"><i class="fa-light fa-image"></i><span>Değiştir</span></div>
                </div>
              </div>
              <div class="adm-deck-card-body">
                <div class="adm-field">
                  <label class="adm-label">Kart başlığı</label>
                  <input type="text" class="adm-input" value="Cyberpunk 2077" placeholder="Başlık">
                </div>
                <div class="adm-field">
                  <label class="adm-label">Sayfa linki</label>
                  <input type="text" class="adm-input" value="projects/cyberpunk-2077-ultimate-edition" placeholder="projects/proje-slug">
                </div>
              </div>
            </div>

            <div class="adm-deck-card" draggable="true" data-deck-id="5">
              <div class="adm-deck-card-toolbar">
                <span class="adm-deck-drag-handle"><i class="fa-light fa-grip-dots-vertical"></i></span>
                <button type="button" class="adm-deck-card-del" title="Kaldır"><i class="fa-light fa-trash"></i></button>
              </div>
              <div class="adm-deck-card-img">
                <img src="../assets/img/projects-image/206-the-witcher-3-wild-hunt---complete-edition.jpeg" alt="">
                <div class="adm-dz" data-type="image" data-preview-img="true">
                  <input type="file" accept="image/*" class="adm-dz-input" hidden>
                  <div class="adm-dz-placeholder"><i class="fa-light fa-image"></i><span>Değiştir</span></div>
                </div>
              </div>
              <div class="adm-deck-card-body">
                <div class="adm-field">
                  <label class="adm-label">Kart başlığı</label>
                  <input type="text" class="adm-input" value="The Witcher 3" placeholder="Başlık">
                </div>
                <div class="adm-field">
                  <label class="adm-label">Sayfa linki</label>
                  <input type="text" class="adm-input" value="projects/the-witcher-3-wild-hunt-complete-edition" placeholder="projects/proje-slug">
                </div>
              </div>
            </div>

            <div class="adm-deck-card" draggable="true" data-deck-id="6">
              <div class="adm-deck-card-toolbar">
                <span class="adm-deck-drag-handle"><i class="fa-light fa-grip-dots-vertical"></i></span>
                <button type="button" class="adm-deck-card-del" title="Kaldır"><i class="fa-light fa-trash"></i></button>
              </div>
              <div class="adm-deck-card-img">
                <img src="../assets/img/projects-image/919-warhammer-40000-rogue-trader.png" alt="">
                <div class="adm-dz" data-type="image" data-preview-img="true">
                  <input type="file" accept="image/*" class="adm-dz-input" hidden>
                  <div class="adm-dz-placeholder"><i class="fa-light fa-image"></i><span>Değiştir</span></div>
                </div>
              </div>
              <div class="adm-deck-card-body">
                <div class="adm-field">
                  <label class="adm-label">Kart başlığı</label>
                  <input type="text" class="adm-input" value="Warhammer 40K" placeholder="Başlık">
                </div>
                <div class="adm-field">
                  <label class="adm-label">Sayfa linki</label>
                  <input type="text" class="adm-input" value="projects/warhammer-40000-rogue-trader" placeholder="projects/proje-slug">
                </div>
              </div>
            </div>

          </div><!-- /deck-list -->
        </div>

        <!-- Hero Alt Bar (Ticker) — kırmızı noktalı yatay şerit -->
        <div class="adm-card">
          <div class="adm-card-title">
            <i class="fa-light fa-bars-staggered"></i> Hero Alt Bar (Ticker)
            <small style="font-weight:400;color:var(--adm-faint);text-transform:none;letter-spacing:0;margin-left:6px;">Hero alanının hemen altındaki kayan metin şeridi</small>
          </div>
          <p class="adm-bar-hint">Bar içinde görünecek metinleri aşağıya ekleyin. Sürükleyerek sıralayabilirsiniz. Öğeler arasında kırmızı nokta (◆) ile ayrılır.</p>
          <div class="adm-ticker-toolbar">
            <label class="adm-label" style="margin:0;">Ayırıcı sembol</label>
            <input type="text" class="adm-input" id="hero-bar-sep" value="◆" maxlength="4" style="width:60px;text-align:center;">
            <button type="button" class="adm-bar-add-btn" id="hero-bar-add-btn">
              <i class="fa-light fa-plus"></i> Öğe Ekle
            </button>
          </div>
          <ul class="adm-bar-list" id="hero-bar-list">
            <li class="adm-bar-item" data-bar-id="1" draggable="true">
              <span class="adm-bar-drag"><i class="fa-light fa-grip-dots-vertical"></i></span>
              <input type="text" class="adm-input adm-bar-input" value="15+ Years Experience" placeholder="Metin">
              <button type="button" class="adm-bar-del" title="Kaldır"><i class="fa-light fa-trash"></i></button>
            </li>
            <li class="adm-bar-item" data-bar-id="2" draggable="true">
              <span class="adm-bar-drag"><i class="fa-light fa-grip-dots-vertical"></i></span>
              <input type="text" class="adm-input adm-bar-input" value="700+ Games Shipped" placeholder="Metin">
              <button type="button" class="adm-bar-del" title="Kaldır"><i class="fa-light fa-trash"></i></button>
            </li>
            <li class="adm-bar-item" data-bar-id="3" draggable="true">
              <span class="adm-bar-drag"><i class="fa-light fa-grip-dots-vertical"></i></span>
              <input type="text" class="adm-input adm-bar-input" value="Game Localization" placeholder="Metin">
              <button type="button" class="adm-bar-del" title="Kaldır"><i class="fa-light fa-trash"></i></button>
            </li>
            <li class="adm-bar-item" data-bar-id="4" draggable="true">
              <span class="adm-bar-drag"><i class="fa-light fa-grip-dots-vertical"></i></span>
              <input type="text" class="adm-input adm-bar-input" value="Voice-Over Production" placeholder="Metin">
              <button type="button" class="adm-bar-del" title="Kaldır"><i class="fa-light fa-trash"></i></button>
            </li>
            <li class="adm-bar-item" data-bar-id="5" draggable="true">
              <span class="adm-bar-drag"><i class="fa-light fa-grip-dots-vertical"></i></span>
              <input type="text" class="adm-input adm-bar-input" value="Localization QA" placeholder="Metin">
              <button type="button" class="adm-bar-del" title="Kaldır"><i class="fa-light fa-trash"></i></button>
            </li>
            <li class="adm-bar-item" data-bar-id="6" draggable="true">
              <span class="adm-bar-drag"><i class="fa-light fa-grip-dots-vertical"></i></span>
              <input type="text" class="adm-input adm-bar-input" value="Project Management" placeholder="Metin">
              <button type="button" class="adm-bar-del" title="Kaldır"><i class="fa-light fa-trash"></i></button>
            </li>
            <li class="adm-bar-item" data-bar-id="7" draggable="true">
              <span class="adm-bar-drag"><i class="fa-light fa-grip-dots-vertical"></i></span>
              <input type="text" class="adm-input adm-bar-input" value="Marketing Localization" placeholder="Metin">
              <button type="button" class="adm-bar-del" title="Kaldır"><i class="fa-light fa-trash"></i></button>
            </li>
            <li class="adm-bar-item" data-bar-id="8" draggable="true">
              <span class="adm-bar-drag"><i class="fa-light fa-grip-dots-vertical"></i></span>
              <input type="text" class="adm-input adm-bar-input" value="Cultural Consultation" placeholder="Metin">
              <button type="button" class="adm-bar-del" title="Kaldır"><i class="fa-light fa-trash"></i></button>
            </li>
          </ul>
        </div>

      </div><!-- /sec-slider -->


      <!-- ═══════════════ WHAT WE DO ═══════════════ -->
      <div id="sec-whatwedo" class="adm-section">
        <div class="adm-section-head">
          <div class="adm-section-icon"><i class="fa-light fa-plus"></i></div>
          <div><h2>What We Do</h2><p>Hakkımızda / tanıtım bölümü metin ve görsel içerikleri.</p></div>
        </div>

        <!-- 1. Başlıklar — sadece metin alanları, sıralı -->
        <div class="adm-card">
          <div class="adm-card-title"><i class="fa-light fa-heading"></i> Başlıklar</div>
          <div class="adm-fields-sequential">
            <div class="adm-field">
              <label class="adm-label">1. Alt Başlık</label>
              <input type="text" id="wwd-subtitle" class="adm-input" value="What We Do">
            </div>
            <div class="adm-field">
              <label class="adm-label">2. Ana Başlık <span class="adm-b-tip" title="<b>kelime</b> yazdığında web sitesinde o kelime kırmızı görünür"><i class="fa-light fa-circle-b"></i> &lt;b&gt; = kırmızı</span></label>
              <input type="text" id="wwd-title" class="adm-input" value="Your game, perfectly Turkish — built by players, delivered by professionals who live the culture">
            </div>
            <div class="adm-field">
              <label class="adm-label">3. Paragraf</label>
              <textarea id="wwd-desc" class="adm-textarea" rows="3">Turkish players deserve more than a translation — they deserve a native experience. We handle text, voice-over, QA, and cultural adaptation from start to finish.</textarea>
            </div>
          </div>
        </div>

        <!-- 2. Discover More — metin girişi (buton üzerindeki yazı) -->
        <div class="adm-card">
          <div class="adm-card-title"><i class="fa-light fa-font"></i> Discover More — Metin</div>
          <p class="adm-card-desc">Buton üzerinde görünecek metin.</p>
          <div class="adm-field" style="max-width:320px;">
            <label class="adm-label">Buton Metni</label>
            <input type="text" id="wwd-cta-text" class="adm-input" value="Discover more">
          </div>
        </div>

        <!-- 3. Discover More — link girişi -->
        <div class="adm-card">
          <div class="adm-card-title"><i class="fa-light fa-link"></i> Discover More — Link</div>
          <p class="adm-card-desc">Butonun yönlendireceği sayfa adresi.</p>
          <div class="adm-field" style="max-width:320px;">
            <label class="adm-label">Sayfa Linki</label>
            <input type="text" id="wwd-cta-link" class="adm-input" value="about" placeholder="about">
          </div>
        </div>

        <div class="adm-card">
          <div class="adm-card-title"><i class="fa-light fa-image"></i> GIF / Karakter Görseli</div>
          <div class="adm-dz adm-dz-md has-file" id="wwd-gif-dz" data-type="image">
            <input type="file" accept="image/*,image/gif" class="adm-dz-input" hidden>
            <div class="adm-dz-placeholder">
              <i class="fa-light fa-image"></i>
              <span>Sürükle bırak ya da tıkla</span>
              <small>GIF, PNG, JPG</small>
            </div>
            <div class="adm-dz-preview has-file">
              <img src="../assets/img/gif/gif.gif" alt="">
            </div>
            <button type="button" class="adm-dz-remove">&times;</button>
          </div>
        </div>

        <div class="adm-card">
          <div class="adm-card-title"><i class="fa-light fa-chart-simple"></i> İstatistikler</div>
          <div class="adm-grid-3" style="gap:14px;">

            <div class="adm-stat-box">
              <div class="adm-stat-num">01</div>
              <div class="adm-field"><label class="adm-label">Sayı</label><input type="text" id="wwd-stat1-num" class="adm-input" value="15+"></div>
              <div class="adm-field"><label class="adm-label">Başlık</label><input type="text" id="wwd-stat1-label" class="adm-input" value="Years in the Game"></div>
              <div class="adm-field"><label class="adm-label">Açıklama</label><textarea id="wwd-stat1-desc" class="adm-textarea" rows="2">We were localizing Turkish games before it was an industry standard</textarea></div>
            </div>

            <div class="adm-stat-box">
              <div class="adm-stat-num">02</div>
              <div class="adm-field"><label class="adm-label">Sayı</label><input type="text" id="wwd-stat2-num" class="adm-input" value="768+"></div>
              <div class="adm-field"><label class="adm-label">Başlık</label><input type="text" id="wwd-stat2-label" class="adm-input" value="Games Shipped"></div>
              <div class="adm-field"><label class="adm-label">Açıklama</label><textarea id="wwd-stat2-desc" class="adm-textarea" rows="2">Mobile hits, console exclusives, PC classics — every format, every genre</textarea></div>
            </div>

            <div class="adm-stat-box">
              <div class="adm-stat-num">03</div>
              <div class="adm-field"><label class="adm-label">Sayı</label><input type="text" id="wwd-stat3-num" class="adm-input" value="108+"></div>
              <div class="adm-field"><label class="adm-label">Başlık</label><input type="text" id="wwd-stat3-label" class="adm-input" value="Service Stack"></div>
              <div class="adm-field"><label class="adm-label">Liste (virgülle)</label><textarea id="wwd-stat3-list" class="adm-textarea" rows="2">Text Localization, Voice-Over Production, Localization QA, Project Management</textarea></div>
            </div>

          </div>
        </div>
      </div><!-- /sec-whatwedo -->


      <!-- ═══════════════ SERVICES ═══════════════ -->
      <div id="sec-services" class="adm-section">
        <div class="adm-section-head">
          <div class="adm-section-icon"><i class="fa-light fa-sparkles"></i></div>
          <div><h2>Services</h2><p>Anasayfadaki hizmetler accordion bölümü.</p></div>
        </div>

        <div class="adm-card">
          <div class="adm-card-title"><i class="fa-light fa-text"></i> Başlık & Butonlar</div>
          <div class="adm-grid-3" style="gap:14px;">
            <div class="adm-field">
              <label class="adm-label">Alt Başlık</label>
              <input type="text" id="srv-subtitle" class="adm-input" value="Our Services">
            </div>
            <div class="adm-field">
              <label class="adm-label">Sağ Başlık</label>
              <input type="text" id="srv-title" class="adm-input" value="Services">
            </div>
            <div class="adm-field">
              <label class="adm-label">CTA Metni</label>
              <input type="text" id="srv-cta-text" class="adm-input" value="Get Started">
            </div>
            <div class="adm-field">
              <label class="adm-label">CTA Link</label>
              <input type="text" id="srv-cta-link" class="adm-input" value="services">
            </div>
          </div>
        </div>

        <div class="adm-card">
          <div class="adm-card-title"><i class="fa-light fa-chart-simple"></i> Sol İstatistikler</div>
          <div class="adm-grid-3" style="gap:14px;">
            <div class="adm-stat-box">
              <div class="adm-field"><label class="adm-label">Değer</label><input type="text" id="srv-stat1-val" class="adm-input" value="15+"></div>
              <div class="adm-field"><label class="adm-label">Etiket</label><input type="text" id="srv-stat1-label" class="adm-input" value="Years XP"></div>
            </div>
            <div class="adm-stat-box">
              <div class="adm-field"><label class="adm-label">Değer</label><input type="text" id="srv-stat2-val" class="adm-input" value="700+"></div>
              <div class="adm-field"><label class="adm-label">Etiket</label><input type="text" id="srv-stat2-label" class="adm-input" value="Titles"></div>
            </div>
            <div class="adm-stat-box">
              <div class="adm-field"><label class="adm-label">Değer</label><input type="text" id="srv-stat3-val" class="adm-input" value="TR"></div>
              <div class="adm-field"><label class="adm-label">Etiket</label><input type="text" id="srv-stat3-label" class="adm-input" value="Native"></div>
            </div>
          </div>
        </div>

        <div class="adm-card">
          <div class="adm-card-title"><i class="fa-light fa-list"></i> Hizmet Kalemleri</div>
          <div class="adm-service-list">

            <div class="adm-service-item is-open">
              <button type="button" class="adm-service-toggle">
                <span class="adm-service-num">01</span>
                <span class="adm-service-toggle-title">Text Localization</span>
                <i class="fa-light fa-chevron-down adm-service-chevron"></i>
              </button>
              <div class="adm-service-body">
                <div class="adm-grid-2" style="gap:12px;">
                  <div class="adm-field">
                    <label class="adm-label">Başlık</label>
                    <input type="text" class="adm-input" value="Text Localization">
                  </div>
                  <div class="adm-field">
                    <label class="adm-label">Kategori Etiketleri (virgülle)</label>
                    <input type="text" class="adm-input" value="UI &amp; dialogue translation, Platform guideline compliance, Terminology management, Multi‑language support">
                  </div>
                  <div class="adm-field adm-col-full">
                    <label class="adm-label">Açıklama</label>
                    <textarea class="adm-textarea" rows="3">Every line of dialogue, every UI element, every subtitle — localized by native Turkish gamers who actually play your game before they translate it.</textarea>
                  </div>
                </div>
              </div>
            </div>

            <div class="adm-service-item">
              <button type="button" class="adm-service-toggle">
                <span class="adm-service-num">02</span>
                <span class="adm-service-toggle-title">Voice-Over Production</span>
                <i class="fa-light fa-chevron-down adm-service-chevron"></i>
              </button>
              <div class="adm-service-body">
                <div class="adm-grid-2" style="gap:12px;">
                  <div class="adm-field">
                    <label class="adm-label">Başlık</label>
                    <input type="text" class="adm-input" value="Voice-Over Production">
                  </div>
                  <div class="adm-field">
                    <label class="adm-label">Kategori Etiketleri (virgülle)</label>
                    <input type="text" class="adm-input" value="AAA-quality recording, Game‑ready VO pipelines, Lip-sync &amp; timing, Studio &amp; remote sessions">
                  </div>
                  <div class="adm-field adm-col-full">
                    <label class="adm-label">Açıklama</label>
                    <textarea class="adm-textarea" rows="3">Casting, directing, recording, editing, and mixing — all handled by a team that lives and breathes Turkish dubbing.</textarea>
                  </div>
                </div>
              </div>
            </div>

            <div class="adm-service-item">
              <button type="button" class="adm-service-toggle">
                <span class="adm-service-num">03</span>
                <span class="adm-service-toggle-title">Localization QA</span>
                <i class="fa-light fa-chevron-down adm-service-chevron"></i>
              </button>
              <div class="adm-service-body">
                <div class="adm-grid-2" style="gap:12px;">
                  <div class="adm-field">
                    <label class="adm-label">Başlık</label>
                    <input type="text" class="adm-input" value="Localization QA">
                  </div>
                  <div class="adm-field">
                    <label class="adm-label">Kategori Etiketleri (virgülle)</label>
                    <input type="text" class="adm-input" value="In‑game LQA passes, Functional &amp; linguistic checks, Screenshot reporting, Platform compliance">
                  </div>
                  <div class="adm-field adm-col-full">
                    <label class="adm-label">Açıklama</label>
                    <textarea class="adm-textarea" rows="3">We test your game in Turkish builds and spot issues that only show up in context — broken strings, overlaps, wrong tone, missing VO.</textarea>
                  </div>
                </div>
              </div>
            </div>

            <div class="adm-service-item">
              <button type="button" class="adm-service-toggle">
                <span class="adm-service-num">04</span>
                <span class="adm-service-toggle-title">Project Management</span>
                <i class="fa-light fa-chevron-down adm-service-chevron"></i>
              </button>
              <div class="adm-service-body">
                <div class="adm-grid-2" style="gap:12px;">
                  <div class="adm-field">
                    <label class="adm-label">Başlık</label>
                    <input type="text" class="adm-input" value="Project Management">
                  </div>
                  <div class="adm-field">
                    <label class="adm-label">Kategori Etiketleri (virgülle)</label>
                    <input type="text" class="adm-input" value="Single point of contact, Milestone planning, Vendor coordination, Build-ready deliveries">
                  </div>
                  <div class="adm-field adm-col-full">
                    <label class="adm-label">Açıklama</label>
                    <textarea class="adm-textarea" rows="3">One dedicated producer for your title, keeping localization, VO, and QA in sync with your builds and milestones.</textarea>
                  </div>
                </div>
              </div>
            </div>

            <div class="adm-service-item">
              <button type="button" class="adm-service-toggle">
                <span class="adm-service-num">05</span>
                <span class="adm-service-toggle-title">Marketing Localization</span>
                <i class="fa-light fa-chevron-down adm-service-chevron"></i>
              </button>
              <div class="adm-service-body">
                <div class="adm-grid-2" style="gap:12px;">
                  <div class="adm-field">
                    <label class="adm-label">Başlık</label>
                    <input type="text" class="adm-input" value="Marketing Localization">
                  </div>
                  <div class="adm-field">
                    <label class="adm-label">Kategori Etiketleri (virgülle)</label>
                    <input type="text" class="adm-input" value="Store page copy, Trailer &amp; teaser text, Social media assets, Brand‑safe adaptation">
                  </div>
                  <div class="adm-field adm-col-full">
                    <label class="adm-label">Açıklama</label>
                    <textarea class="adm-textarea" rows="3">Trailers, store pages, social posts, and key art copy tailored for Turkish players while staying on-brand.</textarea>
                  </div>
                </div>
              </div>
            </div>

            <div class="adm-service-item">
              <button type="button" class="adm-service-toggle">
                <span class="adm-service-num">06</span>
                <span class="adm-service-toggle-title">Cultural Consultation</span>
                <i class="fa-light fa-chevron-down adm-service-chevron"></i>
              </button>
              <div class="adm-service-body">
                <div class="adm-grid-2" style="gap:12px;">
                  <div class="adm-field">
                    <label class="adm-label">Başlık</label>
                    <input type="text" class="adm-input" value="Cultural Consultation">
                  </div>
                  <div class="adm-field">
                    <label class="adm-label">Kategori Etiketleri (virgülle)</label>
                    <input type="text" class="adm-input" value="Cultural reviews, Sensitivity checks, Lore &amp; naming support, Market insights">
                  </div>
                  <div class="adm-field adm-col-full">
                    <label class="adm-label">Açıklama</label>
                    <textarea class="adm-textarea" rows="3">From character names to quest lines, we help you avoid cultural pitfalls and make Turkish players feel truly seen.</textarea>
                  </div>
                </div>
              </div>
            </div>

          </div>
        </div>
      </div><!-- /sec-services -->


      <!-- ═══════════════ PROJECTS ═══════════════ -->
      <div id="sec-projects" class="adm-section">
        <div class="adm-section-head">
          <div class="adm-section-icon"><i class="fa-light fa-folder-open"></i></div>
          <div><h2>Projects</h2><p>Anasayfadaki proje grid'ini yönet. Satırı sürükleyerek sırala, görsele tıklayarak değiştir.</p></div>
        </div>

        <div class="adm-card">
          <div class="adm-card-title"><i class="fa-light fa-heading"></i> Bölüm Başlıkları</div>
          <div class="adm-grid-3" style="gap:14px;">
            <div class="adm-field">
              <label class="adm-label">Alt Başlık</label>
              <input type="text" id="proj-subtitle" class="adm-input" value="Projects">
            </div>
            <div class="adm-field">
              <label class="adm-label">Ana Başlık</label>
              <input type="text" id="proj-title" class="adm-input" value="Recent Work">
            </div>
            <div class="adm-field">
              <label class="adm-label">Açıklama</label>
              <input type="text" id="proj-desc" class="adm-input" value="Some of us started with the original Theme Hospital and the first Dawn of War. Here are some of our 700+ projects">
            </div>
          </div>
        </div>

        <div class="adm-card">
          <div class="adm-card-title"><i class="fa-light fa-grip-lines"></i> Proje Listesi
            <span style="margin-left:auto;font-size:10px;color:var(--adm-faint);text-transform:none;font-weight:400;letter-spacing:0;">Sürükle · Görsel tıkla · Sil</span>
          </div>

          <!-- Tablo başlığı -->
          <div style="display:grid;grid-template-columns:20px 80px 1fr 100px 120px 30px;gap:12px;padding:0 14px 8px;font-size:11px;font-weight:700;color:var(--adm-faint);text-transform:uppercase;letter-spacing:.05em;">
            <span></span><span>Görsel</span><span>Başlık</span><span>Yıl</span><span>Link</span><span></span>
          </div>

          <div class="adm-project-list" id="project-list">
            <div id="proj-list-loading" style="padding:24px;text-align:center;color:var(--adm-faint);font-size:13px;">
              <i class="fa-light fa-spinner fa-spin" style="margin-right:6px;"></i> Proje listesi yükleniyor…
            </div>
          </div><!-- /project-list -->

          <button type="button" class="adm-add-row" id="project-add-btn" style="margin-top:12px;">
            <i class="fa-light fa-plus"></i> Proje Ekle
          </button>
        </div>
      </div><!-- /sec-projects -->


      <!-- ═══════════════ BRAND ═══════════════ -->
      <div id="sec-brand" class="adm-section">
        <div class="adm-section-head">
          <div class="adm-section-icon"><i class="fa-light fa-building"></i></div>
          <div><h2>Brand / Partner</h2><p>Partner logolarını yönet. Şeffaf PNG önerilir (~220×80px).</p></div>
        </div>
        <div class="adm-card">
          <div class="adm-card-title"><i class="fa-light fa-text"></i> Alt Başlık</div>
          <div class="adm-field" style="max-width:400px;">
            <label class="adm-label">Başlık Metni</label>
            <input type="text" id="brand-subtitle" class="adm-input" value="People we're proud to work with">
          </div>
        </div>
        <div class="adm-card">
          <div class="adm-card-title" style="display:flex;align-items:center;justify-content:space-between;">
            <span><i class="fa-light fa-images"></i> Partner Logoları <small style="font-weight:400;color:var(--adm-faint);text-transform:none;letter-spacing:0;margin-left:4px;">PNG şeffaf · ~220×80px · sürükleyerek sıralayabilirsiniz</small></span>
            <label style="display:inline-flex;align-items:center;gap:6px;padding:6px 14px;background:var(--adm-accent-bg);color:var(--adm-accent);border:1.5px dashed var(--adm-accent);border-radius:8px;font-size:11.5px;font-weight:600;cursor:pointer;transition:background .15s;" onmouseover="this.style.background='rgba(220,38,38,.2)'" onmouseout="this.style.background='var(--adm-accent-bg)'">
              <i class="fa-light fa-plus"></i> Logo Ekle
              <input type="file" accept="image/*" multiple hidden id="brand-logo-add-input">
            </label>
          </div>
          <div class="adm-partner-grid" id="brand-partner-grid">
            <div class="adm-partner-item" draggable="true"><div class="adm-partner-img-wrap"><img src="../assets/img/partner-logo/102-.png" alt="Partner"></div><button type="button" class="adm-partner-remove">&times;</button></div>
            <div class="adm-partner-item" draggable="true"><div class="adm-partner-img-wrap"><img src="../assets/img/partner-logo/128-.png" alt="Partner"></div><button type="button" class="adm-partner-remove">&times;</button></div>
            <div class="adm-partner-item" draggable="true"><div class="adm-partner-img-wrap"><img src="../assets/img/partner-logo/163-.png" alt="Partner"></div><button type="button" class="adm-partner-remove">&times;</button></div>
            <div class="adm-partner-item" draggable="true"><div class="adm-partner-img-wrap"><img src="../assets/img/partner-logo/237-.png" alt="Partner"></div><button type="button" class="adm-partner-remove">&times;</button></div>
            <div class="adm-partner-item" draggable="true"><div class="adm-partner-img-wrap"><img src="../assets/img/partner-logo/367-.png" alt="Partner"></div><button type="button" class="adm-partner-remove">&times;</button></div>
            <div class="adm-partner-item" draggable="true"><div class="adm-partner-img-wrap"><img src="../assets/img/partner-logo/386-.png" alt="Partner"></div><button type="button" class="adm-partner-remove">&times;</button></div>
            <div class="adm-partner-item" draggable="true"><div class="adm-partner-img-wrap"><img src="../assets/img/partner-logo/423-.png" alt="Partner"></div><button type="button" class="adm-partner-remove">&times;</button></div>
            <div class="adm-partner-item" draggable="true"><div class="adm-partner-img-wrap"><img src="../assets/img/partner-logo/429-.png" alt="Partner"></div><button type="button" class="adm-partner-remove">&times;</button></div>
            <div class="adm-partner-item" draggable="true"><div class="adm-partner-img-wrap"><img src="../assets/img/partner-logo/431-.png" alt="Partner"></div><button type="button" class="adm-partner-remove">&times;</button></div>
            <div class="adm-partner-item" draggable="true"><div class="adm-partner-img-wrap"><img src="../assets/img/partner-logo/479-.png" alt="Partner"></div><button type="button" class="adm-partner-remove">&times;</button></div>
            <div class="adm-partner-item" draggable="true"><div class="adm-partner-img-wrap"><img src="../assets/img/partner-logo/717-.png" alt="Partner"></div><button type="button" class="adm-partner-remove">&times;</button></div>
            <div class="adm-partner-item" draggable="true"><div class="adm-partner-img-wrap"><img src="../assets/img/partner-logo/729-.png" alt="Partner"></div><button type="button" class="adm-partner-remove">&times;</button></div>
            <div class="adm-partner-item" draggable="true"><div class="adm-partner-img-wrap"><img src="../assets/img/partner-logo/768-.png" alt="Partner"></div><button type="button" class="adm-partner-remove">&times;</button></div>
            <div class="adm-partner-item" draggable="true"><div class="adm-partner-img-wrap"><img src="../assets/img/partner-logo/794-.png" alt="Partner"></div><button type="button" class="adm-partner-remove">&times;</button></div>
            <div class="adm-partner-item" draggable="true"><div class="adm-partner-img-wrap"><img src="../assets/img/partner-logo/988-.png" alt="Partner"></div><button type="button" class="adm-partner-remove">&times;</button></div>
          </div>
        </div>
      </div><!-- /sec-brand -->


      <!-- ═══════════════ INDIESYNC ═══════════════ -->
      <div id="sec-indiesync" class="adm-section">
        <div class="adm-section-head">
          <div class="adm-section-icon"><i class="fa-light fa-gamepad"></i></div>
          <div><h2>IndieSync</h2><p>IndieSync bölümü içerik ve oyun grid'i.</p></div>
        </div>

        <div class="adm-grid-2" style="gap:14px;align-items:start;">
          <div style="display:flex;flex-direction:column;gap:14px;">
            <div class="adm-card">
              <div class="adm-card-title"><i class="fa-light fa-image"></i> Logo</div>
              <div class="adm-dz adm-dz-sm has-file" id="indie-logo-dz" data-type="image">
                <input type="file" accept="image/*" class="adm-dz-input" hidden>
                <div class="adm-dz-placeholder"><i class="fa-light fa-image"></i><span>IndieSync Logo</span><small>~260×80px PNG</small></div>
                <div class="adm-dz-preview has-file"><img src="../assets/img/indie-sync/indie-sync-logo.png" alt=""></div>
                <button type="button" class="adm-dz-remove">&times;</button>
              </div>
            </div>
            <div class="adm-card">
              <div class="adm-card-title"><i class="fa-light fa-text"></i> İçerik</div>
              <div style="display:flex;flex-direction:column;gap:10px;">
                <div class="adm-field">
                  <label class="adm-label">Alt Başlık</label>
                  <input type="text" id="indie-subtitle" class="adm-input" value="Indie Program">
                </div>
                <div class="adm-field">
                  <label class="adm-label">Açıklama</label>
                  <textarea id="indie-desc" class="adm-textarea" rows="4">We know the challenges indie studios face — tight budgets, tiny teams, and big ambitions. IndieSync is our dedicated program built for indie developers who deserve AAA-quality localization without the enterprise price tag.</textarea>
                </div>
                <div class="adm-field">
                  <label class="adm-label">Özellikler (her satıra bir)</label>
                  <textarea id="indie-features" class="adm-textarea" rows="4">Flexible pricing for indie studios
Dedicated indie-specialist team
Turkish &amp; multi-language support
Steam &amp; console platform-ready</textarea>
                </div>
                <div class="adm-grid-2" style="gap:10px;">
                  <div class="adm-field">
                    <label class="adm-label">CTA Metni</label>
                    <input type="text" id="indie-cta-text" class="adm-input" value="Explore IndieSync">
                  </div>
                  <div class="adm-field">
                    <label class="adm-label">CTA Link</label>
                    <input type="text" id="indie-cta-link" class="adm-input" value="indiesync">
                  </div>
                  <div class="adm-field">
                    <label class="adm-label">"+More" Metni</label>
                    <input type="text" id="indie-more-text" class="adm-input" value="+More Games">
                  </div>
                  <div class="adm-field">
                    <label class="adm-label">"+More" Link</label>
                    <input type="text" id="indie-more-link" class="adm-input" value="indiesync">
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="adm-card adm-indiesync-grid-card">
            <div class="adm-card-title">
              <i class="fa-light fa-images"></i> Oyun Grid Görselleri
              <small style="font-weight:400;color:var(--adm-faint);text-transform:none;letter-spacing:0;margin-left:6px;">Kare 1:1 · min 600×600 · her görsele link atanabilir</small>
            </div>
            <p class="adm-card-desc">Her kartta görsel ve tıklanınca gideceği linki girin. Sürükleyerek sıralayabilirsiniz.</p>
            <label class="adm-indiesync-add-dz" id="indiesync-add-dz-label">
              <input type="file" accept="image/*" multiple hidden id="indiesync-grid-input">
              <i class="fa-light fa-plus"></i>
              <span>Görsel ekle</span>
              <small>Kare 1:1 · 600×600 önerilir</small>
            </label>
            <div class="adm-indiesync-game-grid" id="indiesync-game-grid">
              <div class="adm-indiesync-game-item" draggable="true">
                <span class="adm-indiesync-drag-handle"><i class="fa-light fa-grip-dots-vertical"></i></span>
                <div class="adm-indiesync-game-img"><img src="../assets/img/indie-sync/3596-indiesync.png" alt="" draggable="false"></div>
                <div class="adm-indiesync-game-body">
                  <label class="adm-label">Link</label>
                  <input type="text" class="adm-input" placeholder="projects/slug veya https://..." value="">
                </div>
                <button type="button" class="adm-indiesync-game-remove" title="Kaldır">&times;</button>
              </div>
              <div class="adm-indiesync-game-item" draggable="true">
                <span class="adm-indiesync-drag-handle"><i class="fa-light fa-grip-dots-vertical"></i></span>
                <div class="adm-indiesync-game-img"><img src="../assets/img/indie-sync/13717-indiesync.png" alt="" draggable="false"></div>
                <div class="adm-indiesync-game-body">
                  <label class="adm-label">Link</label>
                  <input type="text" class="adm-input" placeholder="projects/slug veya https://..." value="">
                </div>
                <button type="button" class="adm-indiesync-game-remove" title="Kaldır">&times;</button>
              </div>
              <div class="adm-indiesync-game-item" draggable="true">
                <span class="adm-indiesync-drag-handle"><i class="fa-light fa-grip-dots-vertical"></i></span>
                <div class="adm-indiesync-game-img"><img src="../assets/img/indie-sync/31136-indiesync.png" alt="" draggable="false"></div>
                <div class="adm-indiesync-game-body">
                  <label class="adm-label">Link</label>
                  <input type="text" class="adm-input" placeholder="projects/slug veya https://..." value="">
                </div>
                <button type="button" class="adm-indiesync-game-remove" title="Kaldır">&times;</button>
              </div>
              <div class="adm-indiesync-game-item" draggable="true">
                <span class="adm-indiesync-drag-handle"><i class="fa-light fa-grip-dots-vertical"></i></span>
                <div class="adm-indiesync-game-img"><img src="../assets/img/indie-sync/50208-indiesync.png" alt="" draggable="false"></div>
                <div class="adm-indiesync-game-body">
                  <label class="adm-label">Link</label>
                  <input type="text" class="adm-input" placeholder="projects/slug veya https://..." value="">
                </div>
                <button type="button" class="adm-indiesync-game-remove" title="Kaldır">&times;</button>
              </div>
              <div class="adm-indiesync-game-item" draggable="true">
                <span class="adm-indiesync-drag-handle"><i class="fa-light fa-grip-dots-vertical"></i></span>
                <div class="adm-indiesync-game-img"><img src="../assets/img/indie-sync/60011-indiesync.png" alt="" draggable="false"></div>
                <div class="adm-indiesync-game-body">
                  <label class="adm-label">Link</label>
                  <input type="text" class="adm-input" placeholder="projects/slug veya https://..." value="">
                </div>
                <button type="button" class="adm-indiesync-game-remove" title="Kaldır">&times;</button>
              </div>
            </div>
          </div>
        </div>
      </div><!-- /sec-indiesync -->


      <!-- ═══════════════ BLOG ═══════════════ -->
      <div id="sec-blog" class="adm-section">
        <div class="adm-section-head">
          <div class="adm-section-icon"><i class="fa-light fa-newspaper"></i></div>
          <div><h2>Blog</h2><p>Anasayfada öne çıkan blog kartları. Mevcut blog yazılarından seçim yapın.</p></div>
        </div>

        <div class="adm-card">
          <div class="adm-card-title"><i class="fa-light fa-heading"></i> Bölüm Başlıkları</div>
          <div class="adm-grid-3" style="gap:14px;">
            <div class="adm-field">
              <label class="adm-label">Alt Başlık</label>
              <input type="text" id="blog-subtitle" class="adm-input" value="Sharing our experience">
            </div>
            <div class="adm-field">
              <label class="adm-label">Ana Başlık</label>
              <input type="text" id="blog-title" class="adm-input" value="Blog">
            </div>
            <div class="adm-field">
              <label class="adm-label">View All Metni</label>
              <input type="text" id="blog-viewall-text" class="adm-input" value="View All">
            </div>
            <div class="adm-field">
              <label class="adm-label">View All Link</label>
              <input type="text" id="blog-viewall-link" class="adm-input" value="blog">
            </div>
          </div>
        </div>

        <p class="adm-card-desc" style="margin-bottom:14px;">Anasayfada öne çıkarılacak blog kartları. Aşağıdaki slotlara <strong>Blog</strong> sayfasında eklediğiniz mevcut yazılardan seçim yapın; görsel ve metinler otomatik dolar.</p>
        <div class="adm-blog-grid" id="blog-home-grid">
          <!-- Slot 1–6: her biri dropdown ile mevcut bloglardan seçilir -->
          <div class="adm-blog-card adm-blog-card--select" data-slot="1">
            <div class="adm-blog-card-head">
              <span class="adm-blog-card-num-badge">Blog 1</span>
              <select class="adm-select adm-blog-select" data-slot="1" aria-label="Blog 1 seçin">
                <option value="">— Mevcut bloglardan seçin —</option>
              </select>
            </div>
            <div class="adm-blog-card-preview">
              <div class="adm-blog-card-img"><img src="" alt="" class="adm-blog-preview-img"></div>
              <div class="adm-blog-card-body">
                <span class="adm-blog-card-cat adm-blog-preview-cat"></span>
                <p class="adm-blog-card-title-preview adm-blog-preview-title">Seçim yapılmadı</p>
                <div class="adm-blog-card-meta adm-blog-preview-date"><i class="fa-light fa-calendar"></i> —</div>
              </div>
            </div>
            <input type="hidden" class="adm-blog-slot-id" name="blog_slot_1" value="">
          </div>
          <div class="adm-blog-card adm-blog-card--select" data-slot="2">
            <div class="adm-blog-card-head">
              <span class="adm-blog-card-num-badge">Blog 2</span>
              <select class="adm-select adm-blog-select" data-slot="2" aria-label="Blog 2 seçin">
                <option value="">— Mevcut bloglardan seçin —</option>
              </select>
            </div>
            <div class="adm-blog-card-preview">
              <div class="adm-blog-card-img"><img src="" alt="" class="adm-blog-preview-img"></div>
              <div class="adm-blog-card-body">
                <span class="adm-blog-card-cat adm-blog-preview-cat"></span>
                <p class="adm-blog-card-title-preview adm-blog-preview-title">Seçim yapılmadı</p>
                <div class="adm-blog-card-meta adm-blog-preview-date"><i class="fa-light fa-calendar"></i> —</div>
              </div>
            </div>
            <input type="hidden" class="adm-blog-slot-id" name="blog_slot_2" value="">
          </div>
          <div class="adm-blog-card adm-blog-card--select" data-slot="3">
            <div class="adm-blog-card-head">
              <span class="adm-blog-card-num-badge">Blog 3</span>
              <select class="adm-select adm-blog-select" data-slot="3" aria-label="Blog 3 seçin">
                <option value="">— Mevcut bloglardan seçin —</option>
              </select>
            </div>
            <div class="adm-blog-card-preview">
              <div class="adm-blog-card-img"><img src="" alt="" class="adm-blog-preview-img"></div>
              <div class="adm-blog-card-body">
                <span class="adm-blog-card-cat adm-blog-preview-cat"></span>
                <p class="adm-blog-card-title-preview adm-blog-preview-title">Seçim yapılmadı</p>
                <div class="adm-blog-card-meta adm-blog-preview-date"><i class="fa-light fa-calendar"></i> —</div>
              </div>
            </div>
            <input type="hidden" class="adm-blog-slot-id" name="blog_slot_3" value="">
          </div>
          <div class="adm-blog-card adm-blog-card--select" data-slot="4">
            <div class="adm-blog-card-head">
              <span class="adm-blog-card-num-badge">Blog 4</span>
              <select class="adm-select adm-blog-select" data-slot="4" aria-label="Blog 4 seçin">
                <option value="">— Mevcut bloglardan seçin —</option>
              </select>
            </div>
            <div class="adm-blog-card-preview">
              <div class="adm-blog-card-img"><img src="" alt="" class="adm-blog-preview-img"></div>
              <div class="adm-blog-card-body">
                <span class="adm-blog-card-cat adm-blog-preview-cat"></span>
                <p class="adm-blog-card-title-preview adm-blog-preview-title">Seçim yapılmadı</p>
                <div class="adm-blog-card-meta adm-blog-preview-date"><i class="fa-light fa-calendar"></i> —</div>
              </div>
            </div>
            <input type="hidden" class="adm-blog-slot-id" name="blog_slot_4" value="">
          </div>
          <div class="adm-blog-card adm-blog-card--select" data-slot="5">
            <div class="adm-blog-card-head">
              <span class="adm-blog-card-num-badge">Blog 5</span>
              <select class="adm-select adm-blog-select" data-slot="5" aria-label="Blog 5 seçin">
                <option value="">— Mevcut bloglardan seçin —</option>
              </select>
            </div>
            <div class="adm-blog-card-preview">
              <div class="adm-blog-card-img"><img src="" alt="" class="adm-blog-preview-img"></div>
              <div class="adm-blog-card-body">
                <span class="adm-blog-card-cat adm-blog-preview-cat"></span>
                <p class="adm-blog-card-title-preview adm-blog-preview-title">Seçim yapılmadı</p>
                <div class="adm-blog-card-meta adm-blog-preview-date"><i class="fa-light fa-calendar"></i> —</div>
              </div>
            </div>
            <input type="hidden" class="adm-blog-slot-id" name="blog_slot_5" value="">
          </div>
          <div class="adm-blog-card adm-blog-card--select" data-slot="6">
            <div class="adm-blog-card-head">
              <span class="adm-blog-card-num-badge">Blog 6</span>
              <select class="adm-select adm-blog-select" data-slot="6" aria-label="Blog 6 seçin">
                <option value="">— Mevcut bloglardan seçin —</option>
              </select>
            </div>
            <div class="adm-blog-card-preview">
              <div class="adm-blog-card-img"><img src="" alt="" class="adm-blog-preview-img"></div>
              <div class="adm-blog-card-body">
                <span class="adm-blog-card-cat adm-blog-preview-cat"></span>
                <p class="adm-blog-card-title-preview adm-blog-preview-title">Seçim yapılmadı</p>
                <div class="adm-blog-card-meta adm-blog-preview-date"><i class="fa-light fa-calendar"></i> —</div>
              </div>
            </div>
            <input type="hidden" class="adm-blog-slot-id" name="blog_slot_6" value="">
          </div>
        </div>
      </div><!-- /sec-blog -->


      <!-- ═══════════════ TESTIMONIALS ═══════════════ -->
      <div id="sec-testimonials" class="adm-section">
        <div class="adm-section-head">
          <div class="adm-section-icon"><i class="fa-light fa-quote-left"></i></div>
          <div><h2>Testimonials</h2><p>Basın yorumları slider bölümü. Yeni yorum ekle, mevcut yorumu sil veya sırala.</p></div>
        </div>

        <div class="adm-testi-layout">
          <!-- Sol: Yorum listesi -->
          <div class="adm-testi-col-list">
            <div class="adm-card">
              <div class="adm-card-title" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;">
                <span><i class="fa-light fa-list"></i> Yorum Listesi</span>
                <button type="button" class="adm-btn-sm adm-btn-add" id="adm-testi-add-btn"><i class="fa-light fa-plus"></i> Yeni Yorum</button>
              </div>
              <div class="adm-testi-list" id="adm-testi-list"></div>
            </div>
          </div>
          <!-- Sağ: Başlık + tek editör -->
          <div class="adm-testi-col-editor">
            <div class="adm-card" style="margin-bottom:14px;">
              <div class="adm-card-title"><i class="fa-light fa-heading"></i> Bölüm Başlığı</div>
              <div class="adm-field" style="max-width:300px;">
                <label class="adm-label">Başlık</label>
                <input type="text" class="adm-input" id="adm-testi-section-title" value="Testimonials">
              </div>
            </div>
            <div class="adm-card" id="adm-testi-editor-card">
              <div id="adm-testi-editor-empty" class="adm-testi-empty">
                <i class="fa-light fa-quote-left"></i>
                <p>Sol listeden bir yorum seç veya <strong>Yeni Yorum</strong> ekle.</p>
              </div>
              <div id="adm-testi-editor-fields" style="display:none;">
                <div class="adm-testi-editor-head">
                  <span class="adm-testi-editor-num" id="adm-testi-editor-num">#1</span>
                  <button type="button" class="adm-btn-sm adm-btn-danger" id="adm-testi-delete-btn"><i class="fa-light fa-trash"></i> Bu yorumu sil</button>
                </div>
                <div class="adm-testi-card adm-testi-card--edit">
                  <div class="adm-testi-card-left">
                    <div class="adm-field">
                      <label class="adm-label">Alıntı Metni</label>
                      <textarea class="adm-textarea" id="adm-testi-quote" rows="3"></textarea>
                    </div>
                    <div class="adm-grid-2" style="gap:10px;">
                      <div class="adm-field"><label class="adm-label">Kaynak / Yayın</label><input type="text" class="adm-input" id="adm-testi-source"></div>
                      <div class="adm-field"><label class="adm-label">Oyun Etiketi</label><input type="text" class="adm-input" id="adm-testi-game"></div>
                      <div class="adm-field"><label class="adm-label">Alıntı Linki</label><input type="text" class="adm-input" id="adm-testi-quote-link"></div>
                      <div class="adm-field"><label class="adm-label">Görsel Linki</label><input type="text" class="adm-input" id="adm-testi-image-link"></div>
                    </div>
                  </div>
                  <div class="adm-testi-card-right" id="adm-testi-image-wrap">
                    <img id="adm-testi-image-preview" src="" alt="">
                    <div class="adm-dz" data-type="image" data-preview-img="true" id="adm-testi-dz">
                      <input type="file" accept="image/*" class="adm-dz-input" hidden>
                      <div class="adm-dz-placeholder"><i class="fa-light fa-camera" style="font-size:22px;color:#fff;"></i><span style="color:#fff;font-size:11px;">Değiştir</span></div>
                    </div>
                    <button type="button" class="adm-dz-remove" id="adm-testi-image-remove" style="position:absolute;top:8px;right:8px;z-index:3;">&times;</button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div><!-- /sec-testimonials -->

    </div><!-- /adm-sections -->

    <!-- ─── Alt kaydet çubuğu ──────────────────────────────────── -->
    <div class="adm-save-bar">
      <span class="adm-save-bar-hint"><i class="fa-light fa-info-circle" style="margin-right:5px;"></i>Değişiklikler canlıya otomatik uygulanmaz; kaydettikten sonra HTML dosyasını güncellemeyi unutma.</span>
      <button type="button" class="adm-save-btn" id="adm-save-btn">
        <i class="fa-light fa-floppy-disk"></i> Kaydet
      </button>
    </div>

    <!-- Toast -->
    <div class="adm-toast" id="adm-toast" role="status" aria-live="polite">
      <i class="fa-light fa-circle-check"></i> Değişiklikler kaydedildi!
    </div>

  </main>
</div><!-- /px-admin-layout -->

<style>
/* <b> ipucu badge */
.adm-b-tip {
  display: inline-flex;
  align-items: center;
  gap: 3px;
  font-size: 10px;
  font-weight: 600;
  background: rgba(220,38,38,.12);
  color: #f87171;
  border: 1px solid rgba(220,38,38,.25);
  border-radius: 5px;
  padding: 1px 7px;
  cursor: help;
  letter-spacing: .03em;
  text-transform: none;
  vertical-align: middle;
  margin-left: 6px;
}
</style>

<script>
/* Auth kontrolü */
if (localStorage.getItem('adm-auth-v1') !== '1') {
  window.location.replace('login');
}

(function () {
  'use strict';

  /* ─────────────────────────────────────────────────────────────
     0. Logout
  ───────────────────────────────────────────────────────────── */
  var userBtn = document.getElementById('topbar-user-btn');
  if (userBtn) {
    userBtn.addEventListener('click', function () {
      if (confirm('Oturumu kapatmak istiyor musunuz?')) {
        localStorage.removeItem('adm-auth-v1');
        window.location.replace('login');
      }
    });
  }

  /* ─────────────────────────────────────────────────────────────
     1. Tab geçişi
  ───────────────────────────────────────────────────────────── */
  var tabs     = document.querySelectorAll('.adm-tab');
  var sections = document.querySelectorAll('.adm-section');

  function switchTab(sectionId) {
    tabs.forEach(function (t) {
      var active = t.getAttribute('data-section') === sectionId;
      t.classList.toggle('is-active', active);
      t.setAttribute('aria-selected', active ? 'true' : 'false');
    });
    sections.forEach(function (s) {
      s.classList.toggle('is-active', s.id === sectionId);
    });
    // Sayfayı tabs çubuğuna scroll et
    var bar = document.querySelector('.adm-tabs-bar');
    if (bar) window.scrollTo({ top: bar.offsetTop - 10, behavior: 'smooth' });
  }

  tabs.forEach(function (tab) {
    tab.addEventListener('click', function () {
      var id = tab.getAttribute('data-section');
      if (id) switchTab(id);
    });
  });

  /* ─────────────────────────────────────────────────────────────
     1b. Testimonials — liste + editör (ekle / sil / sırala)
  ───────────────────────────────────────────────────────────── */
  (function() {
    var TESTI_BASE_KEY = 'adm-home-testimonials-v1';
    function getTestiKey() { return window.admLang ? window.admLang.langKey(TESTI_BASE_KEY) : TESTI_BASE_KEY; }
    var TESTI_KEY = TESTI_BASE_KEY;
    function uid() { return 't_' + Math.random().toString(16).slice(2) + '_' + Date.now().toString(36); }
    function parse(s) { try { return JSON.parse(s); } catch (_) { return null; } }
    function defaultItem(o) {
      return {
        id: o && o.id || uid(),
        quote: (o && o.quote) || '',
        source: (o && o.source) || '',
        gameTag: (o && o.gameTag) || '',
        quoteLink: (o && o.quoteLink) || '',
        imageLink: (o && o.imageLink) || '',
        imageSrc: (o && o.imageSrc) || '',
        image: (o && o.image) || ''
      };
    }
    var defaultList = [
      { quote: '"As if the Turkish subtitle support was not enough, the fact that these subtitles were written in an exceptionally enjoyable tone has been a massive plus for Stalker 2."', source: 'IGN Türkiye', gameTag: 'S.T.A.L.K.E.R. 2: Heart of Chornobyl', quoteLink: 'https://tr.ign.com/stalker-2-heart-of-chernobyl/126560/review/stalker-2-heart-of-chornobyl-inceleme', imageLink: 'projects/s-t-a-l-k-e-r-2-heart-of-chornobyl', image: '../assets/img/projects-image/786-s.t.a.l.k.e.r.-2-heart-of-chornobyl.jpeg' },
      { quote: '"I also want to talk about the Turkish Localization. Playing a game in this scale in Turkish really amplifies the fun and localizations are really good."', source: "Merlin'in Kazanı", gameTag: 'Cyberpunk 2077', quoteLink: 'https://www.merlininkazani.com/cyberpunk-2077-pc-inceleme-114778-inceleme', imageLink: 'projects/cyberpunk-2077-ultimate-edition', image: '../assets/img/projects/940-cyberpunk-2077-ultimate-edition.jpeg' },
      { quote: '"The game is fully translated into Arabic for texts and menus and the translation itself is excellent."', source: 'Arab Hardware', gameTag: 'S.T.A.L.K.E.R. 2: Heart of Chornobyl', quoteLink: 'https://arabhardware.net/reviews/stalker-2-heart-of-chornobyl-game-review', imageLink: 'projects/s-t-a-l-k-e-r-2-heart-of-chornobyl', image: '../assets/img/projects-image/786-s.t.a.l.k.e.r.-2-heart-of-chornobyl.jpeg' },
      { quote: '"The localization has provided an excellent level. The use of eloquent Arabic language was on point and it was easy to understand the story and events accurately using translation."', source: 'True Gaming', gameTag: 'Prince of Persia: The Lost Crown', quoteLink: 'https://www.true-gaming.net/home/555576/prince-of-persoa-the-lost-crown/', imageLink: 'projects/prince-of-persia-the-lost-crown', image: '../assets/img/projects-image/144-prince-of-persia-the-lost-crown.jpeg' }
    ];
    function loadState() {
      var s = parse(localStorage.getItem(getTestiKey()));
      if (!s || !Array.isArray(s.testimonials)) {
        return { sectionTitle: 'Testimonials', testimonials: defaultList.map(function(o, i) { return defaultItem(Object.assign({ id: 't_' + (i+1) }, o)); }), selectedId: null };
      }
      var list = (s.testimonials || []).map(defaultItem);
      var sel = s.selectedId && list.some(function(t) { return t.id === s.selectedId; }) ? s.selectedId : (list[0] && list[0].id);
      return { sectionTitle: s.sectionTitle || 'Testimonials', testimonials: list, selectedId: sel };
    }
    var state = loadState();
    if (!state.selectedId && state.testimonials.length) state.selectedId = state.testimonials[0].id;

    var listEl = document.getElementById('adm-testi-list');
    var emptyEl = document.getElementById('adm-testi-editor-empty');
    var fieldsEl = document.getElementById('adm-testi-editor-fields');
    var sectionTitleEl = document.getElementById('adm-testi-section-title');
    var numEl = document.getElementById('adm-testi-editor-num');
    var quoteEl = document.getElementById('adm-testi-quote');
    var sourceEl = document.getElementById('adm-testi-source');
    var gameEl = document.getElementById('adm-testi-game');
    var quoteLinkEl = document.getElementById('adm-testi-quote-link');
    var imageLinkEl = document.getElementById('adm-testi-image-link');
    var imagePreview = document.getElementById('adm-testi-image-preview');
    var imageWrap = document.getElementById('adm-testi-image-wrap');
    var dzEl = document.getElementById('adm-testi-dz');
    var dzInput = dzEl && dzEl.querySelector('.adm-dz-input');
    var dzRemove = document.getElementById('adm-testi-image-remove');

    function persist() {
      var data = { sectionTitle: state.sectionTitle, testimonials: state.testimonials, selectedId: state.selectedId };
      /* API'ya gönderilecek temiz kopya: base64 yok, ../ yok */
      var apiData = {
        sectionTitle: state.sectionTitle,
        selectedId:   state.selectedId,
        testimonials: state.testimonials.map(function (t) {
          var c = JSON.parse(JSON.stringify(t));
          delete c.imageSrc; /* base64 DB'ye gitmesin */
          if (c.image) c.image = c.image.replace(/^\.\.\//, ''); /* ../ temizle */
          return c;
        })
      };
      localStorage.setItem(getTestiKey(), JSON.stringify(data));
      if (window.admApi) window.admApi.saveSection(getTestiKey(), apiData);
    }
    function selected() {
      return state.testimonials.find(function(t) { return t.id === state.selectedId; }) || null;
    }

    function renderList() {
      if (!listEl) return;
      listEl.innerHTML = '';
      state.testimonials.forEach(function(t, idx) {
        var item = document.createElement('div');
        item.className = 'adm-testi-list-item' + (t.id === state.selectedId ? ' is-active' : '');
        item.setAttribute('data-id', t.id);
        item.setAttribute('draggable', 'true');
        var label = (t.source || 'Yorum') + (t.gameTag ? ' · ' + t.gameTag : '');
        if (label.length > 45) label = label.slice(0, 42) + '…';
        item.innerHTML = '<i class="fa-light fa-grip-vertical adm-testi-drag"></i><span class="adm-testi-list-label">' + (label || ('Yorum ' + (idx + 1))) + '</span><button type="button" class="adm-testi-list-del" title="Sil"><i class="fa-light fa-xmark"></i></button>';
        listEl.appendChild(item);
        item.addEventListener('click', function(e) {
          if (e.target.closest('.adm-testi-list-del')) return;
          state.selectedId = t.id;
          persist();
          renderList();
          renderEditor();
        });
        item.querySelector('.adm-testi-list-del').addEventListener('click', function(e) {
          e.stopPropagation();
          if (state.testimonials.length <= 1) return;
          var i = state.testimonials.findIndex(function(x) { return x.id === t.id; });
          if (i >= 0) state.testimonials.splice(i, 1);
          state.selectedId = state.testimonials[0] ? state.testimonials[0].id : null;
          persist();
          renderList();
          renderEditor();
        });
        var dragId = null;
        item.addEventListener('dragstart', function(e) {
          dragId = t.id;
          item.classList.add('is-dragging');
          e.dataTransfer.effectAllowed = 'move';
          e.dataTransfer.setData('text/plain', t.id);
        });
        item.addEventListener('dragend', function() {
          item.classList.remove('is-dragging');
          listEl.querySelectorAll('.is-drag-over').forEach(function(x) { x.classList.remove('is-drag-over'); });
        });
        item.addEventListener('dragover', function(e) {
          if (!dragId || dragId === t.id) return;
          e.preventDefault();
          item.classList.add('is-drag-over');
        });
        item.addEventListener('dragleave', function(e) {
          if (!item.contains(e.relatedTarget)) item.classList.remove('is-drag-over');
        });
        item.addEventListener('drop', function(e) {
          e.preventDefault();
          item.classList.remove('is-drag-over');
          if (!dragId || dragId === t.id) return;
          var from = state.testimonials.findIndex(function(x) { return x.id === dragId; });
          var to = state.testimonials.findIndex(function(x) { return x.id === t.id; });
          if (from < 0 || to < 0) return;
          var moved = state.testimonials.splice(from, 1)[0];
          state.testimonials.splice(to, 0, moved);
          persist();
          renderList();
        });
      });
    }

    function renderEditor() {
      var t = selected();
      if (!t) {
        if (emptyEl) emptyEl.style.display = '';
        if (fieldsEl) fieldsEl.style.display = 'none';
        return;
      }
      if (emptyEl) emptyEl.style.display = 'none';
      if (fieldsEl) fieldsEl.style.display = '';
      var idx = state.testimonials.findIndex(function(x) { return x.id === t.id; });
      if (numEl) numEl.textContent = 'Yorum ' + (idx + 1);
      if (quoteEl) quoteEl.value = t.quote || '';
      if (sourceEl) sourceEl.value = t.source || '';
      if (gameEl) gameEl.value = t.gameTag || '';
      if (quoteLinkEl) quoteLinkEl.value = t.quoteLink || '';
      if (imageLinkEl) imageLinkEl.value = t.imageLink || '';
      if (imagePreview) {
        var src = t.imageSrc || t.image;
        imagePreview.src = src || '';
        imagePreview.style.display = src ? 'block' : 'none';
      }
    }

    function bindEditor() {
      function upd(field) {
        return function() {
          var t = selected();
          if (!t) return;
          if (field === 'quote') t.quote = quoteEl.value;
          else if (field === 'source') t.source = sourceEl.value;
          else if (field === 'gameTag') t.gameTag = gameEl.value;
          else if (field === 'quoteLink') t.quoteLink = quoteLinkEl.value;
          else if (field === 'imageLink') t.imageLink = imageLinkEl.value;
          persist();
          renderList();
        };
      }
      if (quoteEl) quoteEl.addEventListener('input', upd('quote'));
      if (sourceEl) sourceEl.addEventListener('input', upd('source'));
      if (gameEl) gameEl.addEventListener('input', upd('gameTag'));
      if (quoteLinkEl) quoteLinkEl.addEventListener('input', upd('quoteLink'));
      if (imageLinkEl) imageLinkEl.addEventListener('input', upd('imageLink'));
      if (sectionTitleEl) {
        sectionTitleEl.value = state.sectionTitle || 'Testimonials';
        sectionTitleEl.addEventListener('input', function() { state.sectionTitle = sectionTitleEl.value; persist(); });
      }
    }

    if (document.getElementById('adm-testi-add-btn')) {
      document.getElementById('adm-testi-add-btn').addEventListener('click', function() {
        var newT = defaultItem({ quote: '', source: '', gameTag: '' });
        state.testimonials.push(newT);
        state.selectedId = newT.id;
        persist();
        renderList();
        renderEditor();
        if (quoteEl) quoteEl.focus();
      });
    }
    if (document.getElementById('adm-testi-delete-btn')) {
      document.getElementById('adm-testi-delete-btn').addEventListener('click', function() {
        var t = selected();
        if (!t || state.testimonials.length <= 1) return;
        var i = state.testimonials.findIndex(function(x) { return x.id === t.id; });
        if (i >= 0) state.testimonials.splice(i, 1);
        state.selectedId = state.testimonials[i] ? state.testimonials[i].id : (state.testimonials[i - 1] ? state.testimonials[i - 1].id : null);
        persist();
        renderList();
        renderEditor();
      });
    }

    if (imageWrap && dzInput && imagePreview) {
      function loadTestiImg(file) {
        if (!file || !file.type.match(/^image\//)) return;
        var t = selected();
        if (!t) return;
        var r = new FileReader();
        r.onload = function(e) {
          /* Anlık base64 önizleme */
          imagePreview.src = e.target.result;
          imagePreview.style.display = 'block';
          /* Sunucuya yükle */
          var fd = new FormData(); fd.append('file', file); fd.append('folder', 'home');
          fetch('../api/upload.php', { method: 'POST', body: fd })
            .then(function (res) { return res.json(); })
            .then(function (j) {
              if (j.ok && j.path) {
                t.image = j.path;
                t.imageSrc = '';  /* base64 DB'ye gitmesin */
              } else {
                t.image = ''; t.imageSrc = '';
                alert('Görsel yüklenemedi: ' + (j.error || ''));
              }
              persist(); renderList();
            })
            .catch(function () {
              t.image = ''; t.imageSrc = '';
              alert('Görsel yüklenemedi'); persist(); renderList();
            });
        };
        r.readAsDataURL(file);
      }
      imageWrap.addEventListener('click', function(e) {
        if (e.target.closest('.adm-dz-remove')) return;
        dzInput.click();
      });
      dzEl.addEventListener('dragover', function(e) { e.preventDefault(); dzEl.style.opacity = '1'; });
      dzEl.addEventListener('dragleave', function() { dzEl.style.opacity = ''; });
      dzEl.addEventListener('drop', function(e) {
        e.preventDefault();
        dzEl.style.opacity = '';
        if (e.dataTransfer.files.length) loadTestiImg(e.dataTransfer.files[0]);
      });
      dzInput.addEventListener('change', function() {
        if (dzInput.files && dzInput.files[0]) loadTestiImg(dzInput.files[0]);
      });
      if (dzRemove) dzRemove.addEventListener('click', function(e) {
        e.stopPropagation();
        var t = selected();
        if (t) {
          t.imageSrc = '';
          t.image = '';
          imagePreview.src = '';
          imagePreview.style.display = 'none';
          dzInput.value = '';
          persist();
          renderList();
        }
      });
    }

    bindEditor();
    renderList();
    renderEditor();
    if (window.admApi) { window.admApi.loadSection(getTestiKey()).then(function(d) { if (d) { state.sectionTitle = d.sectionTitle || state.sectionTitle; state.testimonials = (d.testimonials || []).map(function(t) { return defaultItem(t); }); state.selectedId = d.selectedId || null; if (!state.selectedId && state.testimonials[0]) state.selectedId = state.testimonials[0].id; renderList(); renderEditor(); } }); }

    /* Dil değişimi */
    window.addEventListener('adm-lang-beforesave', function () { persist(); });
    window.addEventListener('adm-langchange', function () {
      if (window.admApi) {
        window.admApi.loadSection(getTestiKey()).then(function (d) {
          if (d && Array.isArray(d.testimonials) && d.testimonials.length) {
            state.sectionTitle = d.sectionTitle || 'Testimonials';
            state.testimonials = d.testimonials.map(defaultItem);
            state.selectedId   = d.selectedId || null;
            if (!state.selectedId && state.testimonials[0]) state.selectedId = state.testimonials[0].id;
          } else {
            var s = loadState();
            state.sectionTitle = s.sectionTitle;
            state.testimonials = s.testimonials;
            state.selectedId   = s.selectedId;
          }
          renderList(); renderEditor();
        });
      } else {
        var s = loadState();
        state.sectionTitle = s.sectionTitle;
        state.testimonials = s.testimonials;
        state.selectedId   = s.selectedId;
        renderList(); renderEditor();
      }
    });
  })();

  /* ─────────────────────────────────────────────────────────────
     2. Kaydet / Toast
  ───────────────────────────────────────────────────────────── */
  var saveBtn = document.getElementById('adm-save-btn');
  var toast   = document.getElementById('adm-toast');

  /* Kaydet butonu yalnızca loading durumunu gösterir;
     asıl kaydetme ve feedback persistHome IIFE'sindeki handler'da yapılır. */
  if (saveBtn) {
    saveBtn.addEventListener('click', function () {
      saveBtn.classList.add('is-saving');
      saveBtn.innerHTML = '<i class="fa-light fa-spinner fa-spin"></i> Kaydediliyor…';
    });
  }

  /* ─────────────────────────────────────────────────────────────
     3. Service accordion (hizmet kalemleri)
  ───────────────────────────────────────────────────────────── */
  document.querySelectorAll('.adm-service-toggle').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var item = btn.closest('.adm-service-item');
      if (!item) return;
      item.classList.toggle('is-open');
    });
  });

  /* ─────────────────────────────────────────────────────────────
     4. Dropzone — tekil (image veya video)
  ───────────────────────────────────────────────────────────── */
  function initSingleDz(dz) {
    if (!dz || dz.getAttribute('data-type') === 'multi') return;
    var input       = dz.querySelector('.adm-dz-input');
    var preview     = dz.querySelector('.adm-dz-preview');
    var placeholder = dz.querySelector('.adm-dz-placeholder');
    var removeBtn   = dz.querySelector('.adm-dz-remove');
    var isVideo     = dz.getAttribute('data-type') === 'video';
    var isImgSwap   = dz.getAttribute('data-preview-img') === 'true'; // görsel üzerinde hover ile değiştir

    if (!input) return;

    function setFile(file) {
      if (!file) return;
      var isImg = file.type.match(/^image\//);
      var isVid = file.type.match(/^video\//);
      if (!isImg && !isVid) return;
      /* Hero video: sunucuya yükle (FileReader kullanma) */
      if (isVid && dz.id === 'dz-hero-video' && preview) {
        var formData = new FormData();
        formData.append('file', file);
        formData.append('folder', 'video');
        var fnSpan = preview.querySelector('.adm-dz-filename');
        if (fnSpan) fnSpan.textContent = 'Yükleniyor...';
        fetch('../api/upload.php', { method: 'POST', body: formData })
          .then(function (r) { return r.json(); })
          .then(function (j) {
            if (j.ok && j.path) {
              dz.setAttribute('data-video-src', j.path);
              preview.innerHTML = '<i class="fa-light fa-film" style="font-size:24px;color:var(--adm-accent);margin-right:10px;"></i><span class="adm-dz-filename">' + file.name + '</span>';
              preview.classList.add('has-file');
              dz.classList.add('has-file');
              if (placeholder) placeholder.style.display = 'none';
            } else {
              alert(j.error || 'Video yüklenemedi');
              if (fnSpan) fnSpan.textContent = '';
            }
          })
          .catch(function () {
            alert('Video yüklenemedi');
            if (fnSpan) fnSpan.textContent = '';
          });
        return;
      }
      /* Görseli sunucuya yükle, server path'i data-server-src olarak sakla */
      function uploadImgToServer(file, targetImg) {
        var fd = new FormData();
        fd.append('file', file);
        fd.append('folder', 'home');
        fetch('../api/upload.php', { method: 'POST', body: fd })
          .then(function (r) { return r.json(); })
          .then(function (j) {
            if (j.ok && j.path && targetImg) { targetImg.setAttribute('data-server-src', j.path); }
            else { alert('Görsel yüklenemedi: ' + (j.error || '')); }
          })
          .catch(function () { alert('Görsel yüklenemedi'); });
      }

      var reader = new FileReader();
      reader.onload = function (e) {
        if (isImg) {
          var base64 = e.target.result;
          if (isImgSwap) {
            var imgContainer = dz.closest('.adm-deck-card-img, .adm-project-thumb');
            var parentImg = imgContainer && imgContainer.querySelector('img');
            if (!parentImg && imgContainer) {
              parentImg = document.createElement('img');
              parentImg.alt = '';
              imgContainer.insertBefore(parentImg, dz);
            }
            if (parentImg) {
              parentImg.src = base64;
              parentImg.style.display = '';
              uploadImgToServer(file, parentImg);
            }
          } else if (preview) {
            var img = preview.querySelector('img');
            if (img) { img.src = base64; }
            else { preview.innerHTML = '<img src="' + base64 + '" alt="">'; img = preview.querySelector('img'); }
            preview.classList.add('has-file');
            dz.classList.add('has-file');
            if (placeholder) placeholder.style.display = 'none';
            if (img) uploadImgToServer(file, img); /* sunucuya yükle */
          }
        } else if (isVid && preview) {
          preview.innerHTML = '<i class="fa-light fa-film" style="font-size:24px;color:var(--adm-accent);margin-right:10px;"></i><span class="adm-dz-filename">' + file.name + '</span>';
          preview.classList.add('has-file');
          dz.classList.add('has-file');
          if (placeholder) placeholder.style.display = 'none';
        }
      };
      reader.readAsDataURL(file);
    }

    dz.addEventListener('click', function (e) {
      if (e.target.closest('.adm-dz-remove')) return;
      input.click();
    });
    dz.addEventListener('dragover',  function (e) { e.preventDefault(); dz.classList.add('is-dragover'); });
    dz.addEventListener('dragleave', function ()  { dz.classList.remove('is-dragover'); });
    dz.addEventListener('drop', function (e) {
      e.preventDefault();
      dz.classList.remove('is-dragover');
      if (e.dataTransfer.files.length) setFile(e.dataTransfer.files[0]);
    });
    input.addEventListener('change', function () {
      if (input.files && input.files[0]) setFile(input.files[0]);
    });

    if (removeBtn) {
      removeBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        if (preview) {
          var img = preview.querySelector('img');
          if (img) img.src = '';
          var fnSpan = preview.querySelector('.adm-dz-filename');
          if (fnSpan) fnSpan.textContent = '';
          preview.classList.remove('has-file');
        }
        dz.classList.remove('has-file');
        if (dz.id === 'dz-hero-video') dz.removeAttribute('data-video-src');
        if (placeholder) placeholder.style.display = '';
        input.value = '';
      });
    }
  }

  /* ─────────────────────────────────────────────────────────────
     5. Dropzone — çoklu (multi logo, indiesync grid)
  ───────────────────────────────────────────────────────────── */
  function initMultiDz(dz) {
    if (!dz || dz.getAttribute('data-type') !== 'multi') return;
    var input    = dz.querySelector('.adm-dz-input');
    var previewC = dz.querySelector('.adm-dz-multi-previews');
    if (!input || !previewC) return;

    function addFiles(files) {
      for (var i = 0; i < files.length; i++) {
        (function (f) {
          if (!f.type.match(/^image\//)) return;
          var r = new FileReader();
          r.onload = function (e) {
            var item = document.createElement('div');
            item.className = 'adm-dz-multi-item';
            item.innerHTML = '<img src="' + e.target.result + '" alt=""><button type="button" class="adm-dz-remove">&times;</button>';
            item.querySelector('.adm-dz-remove').addEventListener('click', function (ev) {
              ev.stopPropagation();
              item.remove();
              if (!previewC.querySelector('.adm-dz-multi-item')) {
                dz.querySelector('.adm-dz-placeholder').style.display = '';
              }
            });
            previewC.appendChild(item);
            dz.querySelector('.adm-dz-placeholder').style.display = 'none';
          };
          r.readAsDataURL(f);
        })(files[i]);
      }
    }

    dz.addEventListener('click', function (e) {
      if (!e.target.closest('.adm-dz-remove')) input.click();
    });
    dz.addEventListener('dragover',  function (e) { e.preventDefault(); dz.classList.add('is-dragover'); });
    dz.addEventListener('dragleave', function ()  { dz.classList.remove('is-dragover'); });
    dz.addEventListener('drop', function (e) {
      e.preventDefault();
      dz.classList.remove('is-dragover');
      addFiles(e.dataTransfer.files);
    });
    input.addEventListener('change', function () {
      if (input.files) addFiles(input.files);
    });

    // Mevcut "kaldır" butonları
    previewC.querySelectorAll('.adm-dz-remove').forEach(function (btn) {
      btn.addEventListener('click', function (e) {
        e.stopPropagation();
        btn.closest('.adm-dz-multi-item').remove();
      });
    });
  }

  // Tüm dropzone'ları başlat
  document.querySelectorAll('.adm-dz').forEach(function (dz) {
    if (dz.getAttribute('data-type') === 'multi') {
      initMultiDz(dz);
    } else {
      initSingleDz(dz);
    }
  });

  /* ─────────────────────────────────────────────────────────────
     6. Deck kartları — ekle / sil / sürükle
  ───────────────────────────────────────────────────────────── */
  var deckList   = document.getElementById('deck-list');
  var deckAddBtn = document.getElementById('deck-add-btn');
  var deckIdCounter = 100;

  function makeDeckCard(id) {
    var card = document.createElement('div');
    card.className = 'adm-deck-card';
    card.draggable = true;
    card.setAttribute('data-deck-id', id);
    card.innerHTML = [
      '<div class="adm-deck-card-toolbar">',
        '<span class="adm-deck-drag-handle"><i class="fa-light fa-grip-dots-vertical"></i></span>',
        '<button type="button" class="adm-deck-card-del" title="Kaldır"><i class="fa-light fa-trash"></i></button>',
      '</div>',
      '<div class="adm-deck-card-img">',
        '<img src="" alt="" style="display:none;">',
        '<div class="adm-dz" data-type="image" data-preview-img="true">',
          '<input type="file" accept="image/*" class="adm-dz-input" hidden>',
          '<div class="adm-dz-placeholder"><i class="fa-light fa-image"></i><span>Görsel seç</span></div>',
        '</div>',
      '</div>',
      '<div class="adm-deck-card-body">',
        '<div class="adm-field"><label class="adm-label">Kart başlığı</label><input type="text" class="adm-input" placeholder="Başlık"></div>',
        '<div class="adm-field"><label class="adm-label">Sayfa linki</label><input type="text" class="adm-input" placeholder="projects/proje-slug"></div>',
      '</div>'
    ].join('');
    initDeckCard(card);
    initSingleDz(card.querySelector('.adm-dz'));
    return card;
  }

  function initDeckCard(card) {
    card.querySelector('.adm-deck-card-del').addEventListener('click', function () {
      if (deckList.querySelectorAll('.adm-deck-card').length <= 1) return;
      card.remove();
    });
    card.addEventListener('dragstart', function (e) {
      deckDragSrc = card;
      e.dataTransfer.effectAllowed = 'move';
      e.dataTransfer.setData('text/plain', '');
      setTimeout(function () { card.classList.add('is-dragging'); }, 0);
    });
    card.addEventListener('dragend', function () {
      card.classList.remove('is-dragging');
      deckList.querySelectorAll('.adm-deck-card').forEach(function (c) { c.classList.remove('is-drag-over'); });
      deckDragSrc = null;
    });
    card.addEventListener('dragover', function (e) {
      e.preventDefault();
      e.dataTransfer.dropEffect = 'move';
      if (deckDragSrc && card !== deckDragSrc) card.classList.add('is-drag-over');
    });
    card.addEventListener('dragleave', function (e) {
      if (!card.contains(e.relatedTarget)) card.classList.remove('is-drag-over');
    });
    card.addEventListener('drop', function (e) {
      e.preventDefault();
      card.classList.remove('is-drag-over');
      if (deckDragSrc && card !== deckDragSrc) deckList.insertBefore(deckDragSrc, card);
    });
  }

  var deckDragSrc = null;
  deckList.querySelectorAll('.adm-deck-card').forEach(initDeckCard);
  window._admInitDeckCard = function (card) {
    if (!card || !card.classList || !card.classList.contains('adm-deck-card')) return;
    initDeckCard(card);
    var dz = card.querySelector('.adm-dz');
    if (dz) initSingleDz(dz);
  };
  deckAddBtn.addEventListener('click', function () {
    deckList.appendChild(makeDeckCard(++deckIdCounter));
  });

  /* ─────────────────────────────────────────────────────────────
     7. Proje listesi — ekle / sil / sürükle
  ───────────────────────────────────────────────────────────── */
  var projList   = document.getElementById('project-list');
  var projAddBtn = document.getElementById('project-add-btn');
  var projIdCtr  = 200;
  var projDragSrc = null;

  function makeProjectRow(id) {
    var row = document.createElement('div');
    row.className = 'adm-project-row';
    row.draggable = true;
    row.setAttribute('data-proj-id', id);
    row.innerHTML = [
      '<span class="adm-project-drag"><i class="fa-light fa-grip-dots-vertical"></i></span>',
      '<div class="adm-project-thumb">',
        '<img src="" alt="" style="display:none;">',
        '<div class="adm-dz" data-type="image" data-preview-img="true">',
          '<input type="file" accept="image/*" class="adm-dz-input" hidden>',
          '<div class="adm-dz-placeholder"><i class="fa-light fa-camera"></i><span>Ekle</span></div>',
        '</div>',
      '</div>',
      '<div class="adm-field"><input type="text" class="adm-input" placeholder="Proje adı"></div>',
      '<div class="adm-field"><input type="text" class="adm-input" placeholder="Yıl" style="width:90px;"></div>',
      '<div class="adm-field"><input type="text" class="adm-input" placeholder="projects/proje-slug"></div>',
      '<button type="button" class="adm-project-row-del"><i class="fa-light fa-trash"></i></button>'
    ].join('');
    initProjectRow(row);
    initSingleDz(row.querySelector('.adm-dz'));
    return row;
  }

  function initProjectRow(row) {
    row.querySelector('.adm-project-row-del').addEventListener('click', function () {
      if (projList.querySelectorAll('.adm-project-row').length <= 1) return;
      row.remove();
    });
    row.addEventListener('dragstart', function (e) {
      projDragSrc = row;
      e.dataTransfer.effectAllowed = 'move';
      e.dataTransfer.setData('text/plain', '');
      setTimeout(function () { row.classList.add('is-dragging'); }, 0);
    });
    row.addEventListener('dragend', function () {
      row.classList.remove('is-dragging');
      projList.querySelectorAll('.adm-project-row').forEach(function (r) { r.classList.remove('is-drag-over'); });
      projDragSrc = null;
    });
    row.addEventListener('dragover', function (e) {
      e.preventDefault();
      if (projDragSrc && row !== projDragSrc) row.classList.add('is-drag-over');
    });
    row.addEventListener('dragleave', function (e) {
      if (!row.contains(e.relatedTarget)) row.classList.remove('is-drag-over');
    });
    row.addEventListener('drop', function (e) {
      e.preventDefault();
      row.classList.remove('is-drag-over');
      if (projDragSrc && row !== projDragSrc) projList.insertBefore(projDragSrc, row);
    });
  }

  projList.querySelectorAll('.adm-project-row').forEach(function (row) {
    initProjectRow(row);
    var dz = row.querySelector('.adm-dz');
    if (dz) initSingleDz(dz);
  });
  /* writeHome veri yüklediğinde oluşturulan satırlar için — silme/sürükle/görsel değiştir */
  window._admInitProjectRow = function (row) {
    if (!row || !row.classList || !row.classList.contains('adm-project-row')) return;
    initProjectRow(row);
    var dz = row.querySelector('.adm-dz');
    if (dz) initSingleDz(dz);
  };
  if (projAddBtn) {
    projAddBtn.addEventListener('click', function () {
      projList.appendChild(makeProjectRow(++projIdCtr));
    });
  }

  /* ─────────────────────────────────────────────────────────────
     8. Hero Alt Bar (Ticker) — ekle / sil / sürükle
  ───────────────────────────────────────────────────────────── */
  var heroBarList   = document.getElementById('hero-bar-list');
  var heroBarAddBtn = document.getElementById('hero-bar-add-btn');
  var heroBarIdCtr  = 20;
  var heroBarDragSrc = null;

  function makeBarItem(id) {
    var li = document.createElement('li');
    li.className = 'adm-bar-item';
    li.draggable = true;
    li.setAttribute('data-bar-id', id);
    li.innerHTML = '<span class="adm-bar-drag"><i class="fa-light fa-grip-dots-vertical"></i></span>' +
      '<input type="text" class="adm-input adm-bar-input" placeholder="Metin">' +
      '<button type="button" class="adm-bar-del" title="Kaldır"><i class="fa-light fa-trash"></i></button>';
    li.querySelector('.adm-bar-del').addEventListener('click', function(e) {
      e.stopPropagation();
      if (heroBarList.querySelectorAll('.adm-bar-item').length <= 1) return;
      li.remove();
    });
    initBarItemDrag(li);
    return li;
  }

  function initBarItemDrag(li) {
    li.addEventListener('dragstart', function(e) {
      heroBarDragSrc = li;
      e.dataTransfer.effectAllowed = 'move';
      e.dataTransfer.setData('text/plain', '');
      setTimeout(function() { li.classList.add('is-dragging'); }, 0);
    });
    li.addEventListener('dragend', function() {
      li.classList.remove('is-dragging');
      heroBarList.querySelectorAll('.adm-bar-item').forEach(function(el) { el.classList.remove('is-drag-over'); });
      heroBarDragSrc = null;
    });
    li.addEventListener('dragover', function(e) {
      e.preventDefault();
      if (heroBarDragSrc && li !== heroBarDragSrc) li.classList.add('is-drag-over');
    });
    li.addEventListener('dragleave', function(e) {
      if (!li.contains(e.relatedTarget)) li.classList.remove('is-drag-over');
    });
    li.addEventListener('drop', function(e) {
      e.preventDefault();
      li.classList.remove('is-drag-over');
      if (heroBarDragSrc && li !== heroBarDragSrc) heroBarList.insertBefore(heroBarDragSrc, li);
    });
  }

  heroBarList.querySelectorAll('.adm-bar-item').forEach(initBarItemDrag);
  heroBarList.querySelectorAll('.adm-bar-del').forEach(function(btn) {
    btn.addEventListener('click', function(e) {
      e.stopPropagation();
      var item = btn.closest('.adm-bar-item');
      if (heroBarList.querySelectorAll('.adm-bar-item').length <= 1) return;
      item.remove();
    });
  });
  window._admInitBarItem = function (li) {
    if (!li || !li.classList || !li.classList.contains('adm-bar-item')) return;
    var delBtn = li.querySelector('.adm-bar-del');
    if (delBtn) {
      delBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        if (heroBarList.querySelectorAll('.adm-bar-item').length <= 1) return;
        li.remove();
      });
    }
    initBarItemDrag(li);
  };
  if (heroBarAddBtn) {
    heroBarAddBtn.addEventListener('click', function() {
      var li = makeBarItem(++heroBarIdCtr);
      heroBarList.appendChild(li);
    });
  }

  /* ─────────────────────────────────────────────────────────────
     9. Partner logo — ekleme + sürükle-bırak ile sıralama
  ───────────────────────────────────────────────────────────── */
  var brandInput = document.getElementById('brand-logo-add-input');
  var brandGrid  = document.getElementById('brand-partner-grid');
  var partnerDragSrc = null;

  function initPartnerDrag(item) {
    item.addEventListener('dragstart', function(e) {
      if (e.target.closest('.adm-partner-remove')) { e.preventDefault(); return; }
      partnerDragSrc = item;
      e.dataTransfer.effectAllowed = 'move';
      e.dataTransfer.setData('text/plain', '');
      e.dataTransfer.setDragImage(item, 0, 0);
      setTimeout(function() { item.classList.add('is-dragging'); }, 0);
    });
    item.addEventListener('dragend', function() {
      item.classList.remove('is-dragging');
      brandGrid.querySelectorAll('.adm-partner-item').forEach(function(el) { el.classList.remove('is-drag-over'); });
      partnerDragSrc = null;
    });
    item.addEventListener('dragover', function(e) {
      e.preventDefault();
      e.dataTransfer.dropEffect = 'move';
      if (partnerDragSrc && item !== partnerDragSrc) item.classList.add('is-drag-over');
    });
    item.addEventListener('dragleave', function(e) {
      if (!item.contains(e.relatedTarget)) item.classList.remove('is-drag-over');
    });
    item.addEventListener('drop', function(e) {
      e.preventDefault();
      item.classList.remove('is-drag-over');
      if (partnerDragSrc && item !== partnerDragSrc) brandGrid.insertBefore(partnerDragSrc, item);
    });
  }

  function makePartnerItem(src) {
    var item = document.createElement('div');
    item.className = 'adm-partner-item';
    item.draggable = true;
    item.innerHTML = '<div class="adm-partner-img-wrap"><img src="' + src + '" alt="Partner"></div>' +
                     '<button type="button" class="adm-partner-remove">&times;</button>';
    item.querySelector('.adm-partner-remove').addEventListener('click', function(e){
      e.stopPropagation(); item.remove();
    });
    initPartnerDrag(item);
    return item;
  }
  window._admMakePartnerItem = makePartnerItem;
  window._admInitPartnerItem = function (item) {
    if (!item || !item.classList || !item.classList.contains('adm-partner-item')) return;
    var btn = item.querySelector('.adm-partner-remove');
    if (btn) btn.addEventListener('click', function(e){ e.stopPropagation(); item.remove(); });
    initPartnerDrag(item);
  };

  if (brandGrid) {
    brandGrid.querySelectorAll('.adm-partner-item').forEach(initPartnerDrag);
    brandGrid.querySelectorAll('.adm-partner-remove').forEach(function(btn) {
      btn.addEventListener('click', function(e) { e.stopPropagation(); btn.closest('.adm-partner-item').remove(); });
    });
  }
  if (brandInput && brandGrid) {
    brandInput.addEventListener('change', function() {
      Array.from(brandInput.files).forEach(function(f) {
        if (!f.type.match(/^image\//)) return;
        var r = new FileReader();
        r.onload = function(e) {
          var item = brandGrid.appendChild(makePartnerItem(e.target.result));
          /* Sunucuya yükle, server path ile img.src güncelle */
          var fd = new FormData(); fd.append('file', f); fd.append('folder', 'home');
          fetch('../api/upload.php', { method: 'POST', body: fd })
            .then(function (res) { return res.json(); })
            .then(function (j) {
              if (j.ok && j.path) {
                var img = item && item.querySelector ? item.querySelector('img') : null;
                if (img) { img.src = '../' + j.path; img.setAttribute('data-server-src', j.path); }
              } else { alert('Logo yüklenemedi: ' + (j.error || '')); }
            })
            .catch(function () { alert('Logo yüklenemedi'); });
        };
        r.readAsDataURL(f);
      });
      brandInput.value = '';
    });
  }

  /* ─────────────────────────────────────────────────────────────
     9a. IndieSync oyun grid — ekleme, link, silme, sürükle
  ───────────────────────────────────────────────────────────── */
  var indiesyncGrid   = document.getElementById('indiesync-game-grid');
  var indiesyncInput  = document.getElementById('indiesync-grid-input');
  var indiesyncAddLabel = document.getElementById('indiesync-add-dz-label');
  var indiesyncDragSrc = null;

  function makeIndiesyncGameItem(imgSrc, hrefVal) {
    var item = document.createElement('div');
    item.className = 'adm-indiesync-game-item';
    item.draggable = true;
    item.innerHTML = '<span class="adm-indiesync-drag-handle"><i class="fa-light fa-grip-dots-vertical"></i></span>' +
      '<div class="adm-indiesync-game-img"><img src="' + (imgSrc || '') + '" alt="" draggable="false"></div>' +
      '<div class="adm-indiesync-game-body"><label class="adm-label">Link</label><input type="text" class="adm-input" placeholder="projects/slug veya https://..." value="' + (hrefVal || '').replace(/"/g,'&quot;') + '"></div>' +
      '<button type="button" class="adm-indiesync-game-remove" title="Kaldır">&times;</button>';
    item.querySelector('.adm-indiesync-game-remove').addEventListener('click', function(e) {
      e.stopPropagation();
      var grid = item.parentNode;
      if (grid && grid.querySelectorAll('.adm-indiesync-game-item').length <= 1) return;
      item.remove();
    });
    initIndiesyncGameDrag(item);
    return item;
  }
  window._admMakeIndiesyncGameItem = makeIndiesyncGameItem;
  window._admInitIndiesyncGameItem = function (item) {
    if (!item || !item.classList || !item.classList.contains('adm-indiesync-game-item')) return;
    var btn = item.querySelector('.adm-indiesync-game-remove');
    if (btn) btn.addEventListener('click', function(e) {
      e.stopPropagation();
      var grid = item.parentNode;
      if (grid && grid.querySelectorAll('.adm-indiesync-game-item').length <= 1) return;
      item.remove();
    });
    initIndiesyncGameDrag(item);
  };

  function initIndiesyncGameDrag(item) {
    item.addEventListener('dragstart', function(e) {
      if (e.target.closest('.adm-indiesync-game-remove')) { e.preventDefault(); return; }
      indiesyncDragSrc = item;
      e.dataTransfer.effectAllowed = 'move';
      e.dataTransfer.setData('text/plain', '');
      setTimeout(function() { item.classList.add('is-dragging'); }, 0);
    });
    item.addEventListener('dragend', function() {
      item.classList.remove('is-dragging');
      indiesyncGrid.querySelectorAll('.adm-indiesync-game-item').forEach(function(el) { el.classList.remove('is-drag-over'); });
      indiesyncDragSrc = null;
    });
    item.addEventListener('dragover', function(e) {
      e.preventDefault();
      e.dataTransfer.dropEffect = 'move';
      if (indiesyncDragSrc && item !== indiesyncDragSrc) item.classList.add('is-drag-over');
    });
    item.addEventListener('dragleave', function(e) {
      if (!item.contains(e.relatedTarget)) item.classList.remove('is-drag-over');
    });
    item.addEventListener('drop', function(e) {
      e.preventDefault();
      item.classList.remove('is-drag-over');
      if (indiesyncDragSrc && item !== indiesyncDragSrc) indiesyncGrid.insertBefore(indiesyncDragSrc, item);
    });
  }

  if (indiesyncGrid) {
    indiesyncGrid.querySelectorAll('.adm-indiesync-game-item').forEach(initIndiesyncGameDrag);
    indiesyncGrid.querySelectorAll('.adm-indiesync-game-remove').forEach(function(btn) {
      btn.addEventListener('click', function(e) {
        e.stopPropagation();
        var item = btn.closest('.adm-indiesync-game-item');
        if (indiesyncGrid.querySelectorAll('.adm-indiesync-game-item').length <= 1) return;
        item.remove();
      });
    });
  }
  if (indiesyncAddLabel && indiesyncInput && indiesyncGrid) {
    /* Label zaten input'u sarmaladığı için ek .click() çağrısı çift dialog açıyor — kaldırıldı */
    indiesyncAddLabel.addEventListener('dragover', function(e) { e.preventDefault(); indiesyncAddLabel.classList.add('is-dragover'); });
    indiesyncAddLabel.addEventListener('dragleave', function() { indiesyncAddLabel.classList.remove('is-dragover'); });
    function addIndiesyncFile(f) {
      if (!f.type.match(/^image\//)) return;
      var r = new FileReader();
      r.onload = function(e) {
        var item = indiesyncGrid.appendChild(makeIndiesyncGameItem(e.target.result, ''));
        var fd = new FormData(); fd.append('file', f); fd.append('folder', 'home');
        fetch('../api/upload.php', { method: 'POST', body: fd })
          .then(function (res) { return res.json(); })
          .then(function (j) {
            if (j.ok && j.path) {
              var img = item && item.querySelector ? item.querySelector('img') : null;
              /* admin/ klasöründen erişim için ../ öneki gerekir */
              if (img) { img.src = '../' + j.path; img.setAttribute('data-server-src', j.path); }
            } else { alert('Görsel yüklenemedi: ' + (j.error || '')); }
          })
          .catch(function () { alert('Görsel yüklenemedi'); });
      };
      r.readAsDataURL(f);
    }
    indiesyncAddLabel.addEventListener('drop', function(e) {
      e.preventDefault();
      indiesyncAddLabel.classList.remove('is-dragover');
      if (e.dataTransfer.files) Array.from(e.dataTransfer.files).forEach(addIndiesyncFile);
    });
    indiesyncInput.addEventListener('change', function() {
      Array.from(indiesyncInput.files || []).forEach(addIndiesyncFile);
      indiesyncInput.value = '';
    });
  }

  /* ─────────────────────────────────────────────────────────────
     9. Anasayfa blog slotları — mevcut bloglardan seçim
  ───────────────────────────────────────────────────────────── */
  var BLOG_BASE_KEY = 'adm-blog-v2';
  var BLOG_FEATURED_BASE_KEY = 'adm-home-blog-featured';
  function getBlogKey() { return window.admLang ? window.admLang.langKey(BLOG_BASE_KEY) : BLOG_BASE_KEY; }
  function getBlogFeaturedKey() { return window.admLang ? window.admLang.langKey(BLOG_FEATURED_BASE_KEY) : BLOG_FEATURED_BASE_KEY; }
  var BLOG_KEY = BLOG_BASE_KEY;
  var BLOG_FEATURED_KEY = BLOG_FEATURED_BASE_KEY;

  function getBlogPosts() {
    try {
      var s = JSON.parse(localStorage.getItem(getBlogKey()) || '{}');
      return Array.isArray(s.posts) ? s.posts : [];
    } catch (e) { return []; }
  }

  function getFeaturedIds() {
    try {
      var s = JSON.parse(localStorage.getItem(getBlogFeaturedKey()) || '{}');
      if (Array.isArray(s)) return s;
      if (s && Array.isArray(s.featuredIds)) return s.featuredIds;
      return [];
    } catch (e) { return []; }
  }

  function setFeaturedIds(ids) {
    var payload = { featuredIds: ids };
    localStorage.setItem(getBlogFeaturedKey(), JSON.stringify(payload));
    if (window.admApi) window.admApi.saveSection(getBlogFeaturedKey(), payload);
  }

  function postImageSrc(post) {
    if (post.imageSrc && post.imageSrc.indexOf('data:') === 0) return post.imageSrc;
    if (post.image) return '../' + (post.image.indexOf('assets/') === 0 ? post.image : 'assets/img/blog/' + post.image);
    return '';
  }

  function renderBlogSlot(card, post) {
    if (!card) return;
    var img = card.querySelector('.adm-blog-preview-img');
    var cat = card.querySelector('.adm-blog-preview-cat');
    var title = card.querySelector('.adm-blog-preview-title');
    var date = card.querySelector('.adm-blog-preview-date');
    var hid = card.querySelector('.adm-blog-slot-id');
    if (!post) {
      if (img) { img.src = ''; img.style.display = 'none'; }
      if (cat) { cat.textContent = ''; cat.style.display = 'none'; }
      if (title) title.textContent = 'Seçim yapılmadı';
      if (date) date.innerHTML = '<i class="fa-light fa-calendar"></i> —';
      if (hid) hid.value = '';
      return;
    }
    var src = postImageSrc(post);
    if (img) { img.src = src; img.alt = post.title || ''; img.style.display = src ? '' : 'none'; }
    if (cat) { cat.textContent = post.category || ''; cat.style.display = post.category ? '' : 'none'; }
    if (title) title.textContent = post.title || '—';
    if (date) date.innerHTML = '<i class="fa-light fa-calendar"></i> ' + (post.date || '—');
    if (hid) hid.value = post.id || '';
  }

  function refreshBlogSlots() {
    var posts    = getBlogPosts();
    var featured = getFeaturedIds();
    var grid     = document.getElementById('blog-home-grid');
    if (!grid) return;
    grid.querySelectorAll('.adm-blog-select').forEach(function (sel) {
      var slot = parseInt(sel.getAttribute('data-slot'), 10) || 0;
      sel.innerHTML = '<option value="">— Mevcut bloglardan seçin —</option>';
      posts.forEach(function (p) {
        var opt = document.createElement('option');
        opt.value = p.id || '';
        opt.textContent = (p.title || 'Yazı').substring(0, 50) + (p.title && p.title.length > 50 ? '…' : '');
        sel.appendChild(opt);
      });
      var selectedId = featured[slot - 1];
      if (selectedId) sel.value = selectedId;
      var card = sel.closest('.adm-blog-card--select');
      var post = selectedId ? posts.find(function (p) { return p.id === selectedId; }) : null;
      renderBlogSlot(card, post || null);
    });
  }

  (function initBlogSlots() {
    var grid = document.getElementById('blog-home-grid');
    if (!grid) return;
    /* İlk render */
    refreshBlogSlots();
    if (window.admApi) { window.admApi.loadSection(getBlogFeaturedKey()).then(function(d) {
      if (d) {
        var ids = Array.isArray(d) ? d : (d.featuredIds && Array.isArray(d.featuredIds) ? d.featuredIds : null);
        if (ids) {
          localStorage.setItem(getBlogFeaturedKey(), JSON.stringify({ featuredIds: ids }));
          refreshBlogSlots();
        } else if (d && typeof d === 'object' && !Array.isArray(d)) {
          localStorage.setItem(getBlogFeaturedKey(), JSON.stringify(d));
          refreshBlogSlots();
        }
      }
    }); }
    /* Dropdown değişince */
    grid.addEventListener('change', function (e) {
      var sel = e.target.closest('.adm-blog-select');
      if (!sel) return;
      var id    = sel.value;
      var posts = getBlogPosts();
      var post  = id ? posts.find(function (p) { return p.id === id; }) : null;
      var card  = sel.closest('.adm-blog-card--select');
      renderBlogSlot(card, post || null);
      var ids = [];
      grid.querySelectorAll('.adm-blog-select').forEach(function (s, i) { ids[i] = s.value || ''; });
      setFeaturedIds(ids);
    });
  })();

  /* Dil değişiminde blog slotlarını yenile */
  window.addEventListener('adm-langchange', function () { refreshBlogSlots(); });

  /* ─────────────────────────────────────────────────────────────
     10. Ctrl+S / Cmd+S kaydetme kısayolu
  ───────────────────────────────────────────────────────────── */
  document.addEventListener('keydown', function (e) {
    if ((e.ctrlKey || e.metaKey) && e.key === 's') {
      e.preventDefault();
      var btn = document.getElementById('adm-save-btn');
      if (btn) btn.click();
    }
  });

})();

/* ─────────────────────────────────────────────────────────────
   HOME SECTION — readHome / writeHome / persistHome / loadHome
   Section key: adm-home-v1 → DB: home
───────────────────────────────────────────────────────────── */
(function () {
  'use strict';
  var HOME_BASE_KEY = 'adm-home-v1';
  function getHomeKey() { return window.admLang ? window.admLang.langKey(HOME_BASE_KEY) : HOME_BASE_KEY; }
  function v(id) { var el = document.getElementById(id); return el ? el.value.trim() : ''; }
  function tv(id) { var el = document.getElementById(id); return el ? el.value : ''; }

  /* DB'de assets/img/... veya uploads/... şeklinde saklanan yolu admin panel için ../... yapar */
  function adminImgSrc(src) {
    if (!src) return '';
    if (src.indexOf('data:') === 0 || src.indexOf('http') === 0 || src.indexOf('//') === 0) return src;
    if (src.indexOf('../') === 0) return src;
    if (src.indexOf('/') === 0) return src;
    /* Göreceli yollar (assets/, uploads/, vb.) → admin'den erişmek için ../ öneki gerekir */
    return '../' + src;
  }

  function readHome() {
    /* ── Hero ── */
    function cleanImgSrc(img) {
      if (!img) return '';
      var serverSrc = img.getAttribute('data-server-src');
      if (serverSrc) return serverSrc;
      var src = img.getAttribute('src') || '';
      if (src.indexOf('data:') === 0) return ''; /* base64 DB'ye gitmesin */
      return src.replace(/^\.\.\//, '');
    }
    var deckCards = [];
    document.querySelectorAll('#deck-list .adm-deck-card').forEach(function (card) {
      var inputs = card.querySelectorAll('.adm-deck-card-body .adm-input');
      var img = card.querySelector('.adm-deck-card-img img');
      deckCards.push({
        title:  inputs[0] ? inputs[0].value.trim() : '',
        href:   inputs[1] ? inputs[1].value.trim() : '',
        img:    cleanImgSrc(img),
        imgSrc: '' /* base64 hiçbir zaman DB'ye gitmesin */
      });
    });
    var tickerItems = [];
    document.querySelectorAll('#hero-bar-list .adm-bar-item').forEach(function (li) {
      var inp = li.querySelector('.adm-bar-input');
      if (inp && inp.value.trim()) tickerItems.push(inp.value.trim());
    });
    var heroVideoDz = document.getElementById('dz-hero-video');
    var videoSrc = heroVideoDz ? (heroVideoDz.getAttribute('data-video-src') || (heroVideoDz.querySelector('.adm-dz-filename') || {}).textContent.trim() || '') : '';

    /* ── Services items ── */
    var srvItems = [];
    document.querySelectorAll('#sec-services .adm-service-item').forEach(function (item) {
      var inputs = item.querySelectorAll('.adm-input');
      var ta = item.querySelector('.adm-textarea');
      srvItems.push({
        title:      inputs[0] ? inputs[0].value.trim() : '',
        categories: inputs[1] ? inputs[1].value.trim() : '',
        tagline:    ta ? ta.value.trim() : ''
      });
    });

    /* ── Projects rows ── */
    var projRows = [];
    document.querySelectorAll('#project-list .adm-project-row').forEach(function (row) {
      var inputs = row.querySelectorAll('.adm-field .adm-input');
      var img = row.querySelector('.adm-project-thumb img');
      projRows.push({
        title:  inputs[0] ? inputs[0].value.trim() : '',
        year:   inputs[1] ? inputs[1].value.trim() : '',
        href:   inputs[2] ? inputs[2].value.trim() : '',
        img:    cleanImgSrc(img),
        imgSrc: '' /* base64 hiçbir zaman DB'ye gitmesin */
      });
    });

    /* ── Brand logos ── */
    var logos = [];
    document.querySelectorAll('#brand-partner-grid .adm-partner-item').forEach(function (item) {
      var img = item.querySelector('img');
      var logoSrc = cleanImgSrc(img);
      if (logoSrc) logos.push({ src: logoSrc, alt: img ? (img.getAttribute('alt') || 'Partner') : 'Partner' });
    });

    /* ── IndieSync games ── */
    var indiGames = [];
    document.querySelectorAll('#indiesync-game-grid .adm-indiesync-game-item').forEach(function (item) {
      var img = item.querySelector('img');
      var inp = item.querySelector('.adm-input');
      indiGames.push({
        img:    cleanImgSrc(img),
        imgSrc: '', /* base64 DB'ye gitmesin */
        href:   inp ? inp.value.trim() : ''
      });
    });

    var indiLogoDz = document.querySelector('#indie-logo-dz .adm-dz-preview img');

    return {
      hero: {
        title:       v('hero-title'),
        lead:        tv('hero-lead'),
        leadSmall:   tv('hero-lead-small'),
        videoSrc:    videoSrc,
        ticker:      tickerItems,
        tickerSep:   v('hero-bar-sep'),
        cards:       deckCards
      },
      whatWeDo: {
        subtitle: v('wwd-subtitle'),
        title:    v('wwd-title'),
        desc:     tv('wwd-desc'),
        ctaText:  v('wwd-cta-text'),
        ctaLink:  v('wwd-cta-link'),
        gif:      cleanImgSrc(document.querySelector('#wwd-gif-dz .adm-dz-preview img')),
        stats: [
          { num: v('wwd-stat1-num'), label: v('wwd-stat1-label'), desc: tv('wwd-stat1-desc') },
          { num: v('wwd-stat2-num'), label: v('wwd-stat2-label'), desc: tv('wwd-stat2-desc') },
          { num: v('wwd-stat3-num'), label: v('wwd-stat3-label'), list: tv('wwd-stat3-list') }
        ]
      },
      servicesSection: {
        subtitle: v('srv-subtitle'),
        title:    v('srv-title'),
        ctaText:  v('srv-cta-text'),
        ctaLink:  v('srv-cta-link'),
        stats: [
          { val: v('srv-stat1-val'), label: v('srv-stat1-label') },
          { val: v('srv-stat2-val'), label: v('srv-stat2-label') },
          { val: v('srv-stat3-val'), label: v('srv-stat3-label') }
        ],
        items: srvItems
      },
      projectsSection: {
        subtitle: v('proj-subtitle'),
        title:    v('proj-title'),
        desc:     v('proj-desc'),
        rows:     projRows
      },
      brand: {
        subtitle: v('brand-subtitle'),
        logos:    logos
      },
      indiesync: {
        logo:     cleanImgSrc(indiLogoDz),
        subtitle: v('indie-subtitle'),
        desc:     tv('indie-desc'),
        features: tv('indie-features'),
        ctaText:  v('indie-cta-text'),
        ctaLink:  v('indie-cta-link'),
        moreText: v('indie-more-text'),
        moreLink: v('indie-more-link'),
        games:    indiGames
      },
      blogSection: {
        subtitle:    v('blog-subtitle'),
        title:       v('blog-title'),
        viewAllText: v('blog-viewall-text'),
        viewAllLink: v('blog-viewall-link')
      }
    };
  }

  function writeHome(d) {
    if (!d) return;
    function set(id, val) { var el = document.getElementById(id); if (el) el.value = val !== undefined && val !== null ? val : ''; }

    /* Hero */
    var h = d.hero || {};
    set('hero-title', h.title || '');
    set('hero-lead', h.lead || '');
    set('hero-lead-small', h.leadSmall || '');
    set('hero-bar-sep', h.tickerSep || '◆');
    /* Hero video */
    var heroVideoDz = document.getElementById('dz-hero-video');
    if (heroVideoDz && h.videoSrc) {
      heroVideoDz.setAttribute('data-video-src', h.videoSrc);
      var pv = heroVideoDz.querySelector('.adm-dz-preview');
      var fn = heroVideoDz.querySelector('.adm-dz-filename');
      var ph = heroVideoDz.querySelector('.adm-dz-placeholder');
      if (pv && fn) {
        fn.textContent = h.videoSrc.split('/').pop().replace(/%20/g, ' ') || h.videoSrc;
        pv.classList.add('has-file');
        heroVideoDz.classList.add('has-file');
        if (ph) ph.style.display = 'none';
      }
    } else if (heroVideoDz) {
      heroVideoDz.removeAttribute('data-video-src');
      var pv2 = heroVideoDz.querySelector('.adm-dz-preview');
      var ph2 = heroVideoDz.querySelector('.adm-dz-placeholder');
      if (pv2) pv2.classList.remove('has-file');
      heroVideoDz.classList.remove('has-file');
      if (ph2) ph2.style.display = '';
    }

    /* Ticker items */
    if (Array.isArray(h.ticker) && h.ticker.length) {
      var barList = document.getElementById('hero-bar-list');
      if (barList) {
        barList.innerHTML = '';
        h.ticker.forEach(function (txt, i) {
          var li = document.createElement('li');
          li.className = 'adm-bar-item';
          li.draggable = true;
          li.setAttribute('data-bar-id', i + 1);
          li.innerHTML = '<span class="adm-bar-drag"><i class="fa-light fa-grip-dots-vertical"></i></span>' +
            '<input type="text" class="adm-input adm-bar-input" value="' + txt.replace(/"/g, '&quot;') + '" placeholder="Metin">' +
            '<button type="button" class="adm-bar-del" title="Kaldır"><i class="fa-light fa-trash"></i></button>';
          barList.appendChild(li);
          if (window._admInitBarItem) window._admInitBarItem(li);
        });
      }
    }

    /* Deck cards */
    if (Array.isArray(h.cards) && h.cards.length) {
      var deckList = document.getElementById('deck-list');
      if (deckList) {
        deckList.innerHTML = '';
        h.cards.forEach(function (card, i) {
          var div = document.createElement('div');
          div.className = 'adm-deck-card';
          div.draggable = true;
          div.setAttribute('data-deck-id', i + 1);
          div.innerHTML =
            '<div class="adm-deck-card-toolbar">' +
              '<span class="adm-deck-drag-handle"><i class="fa-light fa-grip-dots-vertical"></i></span>' +
              '<button type="button" class="adm-deck-card-del" title="Kaldır"><i class="fa-light fa-trash"></i></button>' +
            '</div>' +
            '<div class="adm-deck-card-img">' +
              '<img src="' + adminImgSrc(card.img || '') + '" alt="">' +
              '<div class="adm-dz" data-type="image" data-preview-img="true">' +
                '<input type="file" accept="image/*" class="adm-dz-input" hidden>' +
                '<div class="adm-dz-placeholder"><i class="fa-light fa-image"></i><span>Değiştir</span></div>' +
              '</div>' +
            '</div>' +
            '<div class="adm-deck-card-body">' +
              '<div class="adm-field"><label class="adm-label">Kart başlığı</label>' +
                '<input type="text" class="adm-input" value="' + (card.title || '').replace(/"/g, '&quot;') + '" placeholder="Başlık"></div>' +
              '<div class="adm-field"><label class="adm-label">Sayfa linki</label>' +
                '<input type="text" class="adm-input" value="' + (card.href || '').replace(/"/g, '&quot;') + '" placeholder="proje-slug"></div>' +
            '</div>';
          deckList.appendChild(div);
          if (window._admInitDeckCard) window._admInitDeckCard(div);
        });
      }
    }

    /* What We Do */
    var w = d.whatWeDo || {};
    set('wwd-subtitle', w.subtitle || '');
    set('wwd-title', w.title || '');
    set('wwd-desc', w.desc || '');
    set('wwd-cta-text', w.ctaText || '');
    set('wwd-cta-link', w.ctaLink || '');
    if (w.gif) {
      var gifImg = document.querySelector('#wwd-gif-dz .adm-dz-preview img');
      if (gifImg) gifImg.setAttribute('src', adminImgSrc(w.gif));
    }
    var stats = w.stats || [];
    [[1,'num','label','desc'],[2,'num','label','desc'],[3,'num','label','list']].forEach(function (row, i) {
      var st = stats[i] || {};
      set('wwd-stat' + (i+1) + '-num',   st.num   || '');
      set('wwd-stat' + (i+1) + '-label', st.label || '');
      set('wwd-stat' + (i+1) + (i === 2 ? '-list' : '-desc'), st[i === 2 ? 'list' : 'desc'] || '');
    });

    /* Services section */
    var ss = d.servicesSection || {};
    set('srv-subtitle',  ss.subtitle || '');
    set('srv-title',     ss.title    || '');
    set('srv-cta-text',  ss.ctaText  || '');
    set('srv-cta-link',  ss.ctaLink  || '');
    var sstats = ss.stats || [];
    [[1,'val','label'],[2,'val','label'],[3,'val','label']].forEach(function(row, i) {
      var st = sstats[i] || {};
      set('srv-stat' + (i+1) + '-val',   st.val   || '');
      set('srv-stat' + (i+1) + '-label', st.label || '');
    });
    if (Array.isArray(ss.items) && ss.items.length) {
      var srvEls = document.querySelectorAll('#sec-services .adm-service-item');
      ss.items.forEach(function (srv, i) {
        var el = srvEls[i];
        if (!el) return;
        var inputs = el.querySelectorAll('.adm-input');
        var ta = el.querySelector('.adm-textarea');
        if (inputs[0]) inputs[0].value = srv.title || '';
        if (inputs[1]) inputs[1].value = srv.categories || '';
        if (ta) ta.value = srv.tagline || '';
        var toggleTitle = el.querySelector('.adm-service-toggle-title');
        if (toggleTitle) toggleTitle.textContent = srv.title || '';
      });
    }

    /* Projects section */
    var ps = d.projectsSection || {};
    set('proj-subtitle', ps.subtitle || '');
    set('proj-title',    ps.title    || '');
    set('proj-desc',     ps.desc     || '');

    /* DB'den gelen proje listesi yoksa JS default değerleri kullan */
    var DEFAULT_PROJ_ROWS = [
      { title: 'S.T.A.L.K.E.R. 2',        year: '2026', href: 'projects/s-t-a-l-k-e-r-2-heart-of-chornobyl',        img: 'assets/img/projects-image/786-s.t.a.l.k.e.r.-2-heart-of-chornobyl.jpeg' },
      { title: 'Shin Megami Tensei V',      year: '2026', href: 'projects/shin-megami-tensei-v-vengeance',             img: 'assets/img/projects-image/620-shin-megami-tensei-v-vengeance.png' },
      { title: 'Warhammer 40,000',          year: '2026', href: 'projects/warhammer-40000-rogue-trader',               img: 'assets/img/projects-image/919-warhammer-40000-rogue-trader.png' },
      { title: 'Prince of Persia',          year: '2026', href: 'projects/prince-of-persia-the-lost-crown',            img: 'assets/img/projects-image/144-prince-of-persia-the-lost-crown.jpeg' },
      { title: 'Endless Legend 2',          year: '2026', href: 'projects/endless-legend-2',                           img: 'assets/img/projects-image/244-endless-legend-2.png' },
      { title: 'Two Point Museum',          year: '2026', href: 'projects/two-point-museum',                           img: 'assets/img/projects-image/578-two-point-museum.jpg' },
      { title: 'The Witcher 3: Wild Hunt',  year: '2026', href: 'projects/the-witcher-3-wild-hunt-complete-edition',   img: 'assets/img/projects-image/206-the-witcher-3-wild-hunt---complete-edition.jpeg' },
      { title: 'Cyberpunk 2077',            year: '2024', href: 'projects/cyberpunk-2077-ultimate-edition',            img: 'assets/img/projects-image/940-cyberpunk-2077-ultimate-edition.jpeg' }
    ];
    var projRowsToRender = (Array.isArray(ps.rows) && ps.rows.length) ? ps.rows : DEFAULT_PROJ_ROWS;
    var pl = document.getElementById('project-list');
    if (pl) {
      pl.innerHTML = '';
      projRowsToRender.forEach(function (row, i) {
        var imgSrc = adminImgSrc(row.imgSrc || row.img || '');
        var div = document.createElement('div');
        div.className = 'adm-project-row';
        div.draggable = true;
        div.setAttribute('data-proj-id', i + 1);
        div.innerHTML =
          '<span class="adm-project-drag"><i class="fa-light fa-grip-dots-vertical"></i></span>' +
          '<div class="adm-project-thumb"><img src="' + (imgSrc || '').replace(/"/g, '&quot;') + '" alt="">' +
            '<div class="adm-dz" data-type="image" data-preview-img="true">' +
              '<input type="file" accept="image/*" class="adm-dz-input" hidden>' +
              '<div class="adm-dz-placeholder"><i class="fa-light fa-camera"></i><span>Değiştir</span></div>' +
            '</div></div>' +
          '<div class="adm-field"><input type="text" class="adm-input" value="' + (row.title || '').replace(/"/g, '&quot;') + '" placeholder="Proje adı"></div>' +
          '<div class="adm-field"><input type="text" class="adm-input" value="' + (row.year || '').replace(/"/g, '&quot;') + '" placeholder="Yıl" style="width:90px;"></div>' +
          '<div class="adm-field"><input type="text" class="adm-input" value="' + (row.href || '').replace(/"/g, '&quot;') + '" placeholder="proje-slug"></div>' +
          '<button type="button" class="adm-project-row-del"><i class="fa-light fa-trash"></i></button>';
        pl.appendChild(div);
        if (window._admInitProjectRow) window._admInitProjectRow(div);
      });
    }

    /* Brand */
    var br = d.brand || {};
    set('brand-subtitle', br.subtitle || '');
    if (Array.isArray(br.logos) && br.logos.length) {
      var bg = document.getElementById('brand-partner-grid');
      if (bg) {
        bg.innerHTML = '';
        br.logos.forEach(function (logo) {
          var src = adminImgSrc(typeof logo === 'string' ? logo : (logo.src || ''));
          if (window._admMakePartnerItem) {
            bg.appendChild(window._admMakePartnerItem(src));
          } else {
            var item = document.createElement('div');
            item.className = 'adm-partner-item';
            item.draggable = true;
            item.innerHTML = '<div class="adm-partner-img-wrap"><img src="' + src + '" alt="' + (logo.alt || 'Partner') + '"></div>' +
              '<button type="button" class="adm-partner-remove">&times;</button>';
            bg.appendChild(item);
            if (window._admInitPartnerItem) window._admInitPartnerItem(item);
          }
        });
      }
    }

    /* IndieSync */
    var ind = d.indiesync || {};
    set('indie-subtitle',  ind.subtitle  || '');
    set('indie-desc',      ind.desc      || '');
    set('indie-features',  ind.features  || '');
    set('indie-cta-text',  ind.ctaText   || '');
    set('indie-cta-link',  ind.ctaLink   || '');
    set('indie-more-text', ind.moreText  || '');
    set('indie-more-link', ind.moreLink  || '');
    if (ind.logo) {
      var indiLogoImg = document.querySelector('#indie-logo-dz .adm-dz-preview img');
      if (indiLogoImg) indiLogoImg.setAttribute('src', adminImgSrc(ind.logo));
    }
    if (Array.isArray(ind.games) && ind.games.length) {
      var ig = document.getElementById('indiesync-game-grid');
      if (ig) {
        ig.innerHTML = '';
        ind.games.forEach(function (game) {
          if (window._admMakeIndiesyncGameItem) {
            ig.appendChild(window._admMakeIndiesyncGameItem(adminImgSrc(game.img || ''), game.href || ''));
          } else {
            var item = document.createElement('div');
            item.className = 'adm-indiesync-game-item';
            item.draggable = true;
            item.innerHTML = '<span class="adm-indiesync-drag-handle"><i class="fa-light fa-grip-dots-vertical"></i></span>' +
              '<div class="adm-indiesync-game-img"><img src="' + adminImgSrc(game.img || '') + '" alt="" draggable="false"></div>' +
              '<div class="adm-indiesync-game-body"><label class="adm-label">Link</label>' +
                '<input type="text" class="adm-input" placeholder="projects/slug veya https://..." value="' + (game.href || '').replace(/"/g, '&quot;') + '"></div>' +
              '<button type="button" class="adm-indiesync-game-remove" title="Kaldır">&times;</button>';
            ig.appendChild(item);
            if (window._admInitIndiesyncGameItem) window._admInitIndiesyncGameItem(item);
          }
        });
      }
    }

    /* Blog section */
    var bl = d.blogSection || {};
    set('blog-subtitle',    bl.subtitle    || '');
    set('blog-title',       bl.title       || '');
    set('blog-viewall-text', bl.viewAllText || '');
    set('blog-viewall-link', bl.viewAllLink || '');
  }

  function persistHome() {
    var data    = readHome();
    var key     = getHomeKey();
    localStorage.setItem(key, JSON.stringify(data));

    if (!window.admApi) return Promise.resolve(true);

    var savePromise = window.admApi.saveSection(key, data);

    /* ── Diğer dillere yapısal öğe senkronizasyonu ────────────────────────
     * Hero kartları, Projeler, IndieSync oyunları yeni eklendiğinde
     * diğer dillere boş iskelet olarak yansıtılır.
     * (İçerik/başlık alanları dile özel; href/img paylaşılan alanlardır)
     * ─────────────────────────────────────────────────────────────────── */
    var curLang  = window.admLang ? window.admLang.getLang() : 'en';
    var ALL_LANGS = ['tr', 'en', 'ar'];
    ALL_LANGS.filter(function(l) { return l !== curLang; }).forEach(function(lang) {
      var otherKey = HOME_BASE_KEY + '::' + lang;
      window.admApi.loadSection(otherKey).then(function(d) {
        if (!d || typeof d !== 'object') d = {};
        var changed = false;

        /* Hero kartları */
        var curCards   = (data.hero && data.hero.cards)        ? data.hero.cards        : [];
        var otherCards = (d.hero    && d.hero.cards)           ? d.hero.cards           : [];
        if (curCards.length > otherCards.length) {
          curCards.slice(otherCards.length).forEach(function(c) {
            otherCards.push({ title: '', href: c.href || '', img: c.img || '' });
          });
          if (!d.hero) d.hero = {};
          d.hero.cards = otherCards;
          changed = true;
        }

        /* Proje satırları */
        var curProjs   = (data.projects && data.projects.rows) ? data.projects.rows     : [];
        var otherProjs = (d.projects    && d.projects.rows)    ? d.projects.rows        : [];
        if (curProjs.length > otherProjs.length) {
          curProjs.slice(otherProjs.length).forEach(function(p) {
            otherProjs.push({ title: '', year: p.year || '', href: p.href || '', img: p.img || '' });
          });
          if (!d.projects) d.projects = {};
          d.projects.rows = otherProjs;
          changed = true;
        }

        /* IndieSync oyunları — dile özel alan yok; tamamen senkronize et */
        var curGames   = (data.indiesync && data.indiesync.games) ? data.indiesync.games : [];
        var otherGames = (d.indiesync    && d.indiesync.games)    ? d.indiesync.games   : [];
        if (curGames.length > otherGames.length) {
          curGames.slice(otherGames.length).forEach(function(g) {
            otherGames.push({ img: g.img || '', href: g.href || '' });
          });
          if (!d.indiesync) d.indiesync = {};
          d.indiesync.games = otherGames;
          changed = true;
        }

        if (changed) window.admApi.saveSection(otherKey, d);
      }).catch(function() {});
    });

    return savePromise;
  }

  function loadHome() {
    var key = getHomeKey();
    var saveBtn = document.getElementById('adm-save-btn');
    /* Yüklenirken kaydet butonunu devre dışı bırak */
    if (saveBtn) { saveBtn.disabled = true; saveBtn.style.opacity = '0.5'; saveBtn.style.pointerEvents = 'none'; }
    if (window.admApi) {
      window.admApi.loadSection(key).then(function (d) {
        if (d && typeof d === 'object') { writeHome(d); }
        else { writeHome({}); } /* DB boş → JS defaults göster */
      }).catch(function () {
        writeHome({}); /* Hata durumunda da JS defaults göster */
      }).finally(function () {
        /* Yükleme tamamlandı → kaydet butonunu aktif et */
        if (saveBtn) { saveBtn.disabled = false; saveBtn.style.opacity = ''; saveBtn.style.pointerEvents = ''; }
      });
    } else {
      writeHome({});
      if (saveBtn) { saveBtn.disabled = false; saveBtn.style.opacity = ''; saveBtn.style.pointerEvents = ''; }
    }
  }

  /* Wire save button — kaydet + hata/başarı geri bildirimi */
  var saveBtn = document.getElementById('adm-save-btn');
  var toast   = document.getElementById('adm-toast');
  if (saveBtn) {
    saveBtn.addEventListener('click', function () {
      persistHome().then(function (ok) {
        saveBtn.classList.remove('is-saving');
        saveBtn.innerHTML = '<i class="fa-light fa-floppy-disk"></i> Kaydet';
        if (toast) {
          var toastSpan = toast.querySelector('span');
          if (ok !== false) {
            toast.style.background = '';
            if (toastSpan) toastSpan.textContent = 'Kaydedildi ✓';
          } else {
            toast.style.background = '#dc2626';
            if (toastSpan) toastSpan.textContent = 'Kayıt hatası!';
          }
          toast.classList.add('is-visible');
          clearTimeout(window._admToastT);
          window._admToastT = setTimeout(function () {
            toast.classList.remove('is-visible');
            toast.style.background = '';
          }, 2800);
        }
      });
    });
  }

  /* Load on init */
  loadHome();

  /* Reload on language change */
  window.addEventListener('adm-langchange', loadHome);
  window.addEventListener('adm-lang-beforesave', persistHome);

})();
</script>

</body>
</html>
