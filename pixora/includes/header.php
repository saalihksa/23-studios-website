<?php
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/seo-helpers.php';
$seo  = getSeo($pageSlug ?? 'home');
if (!empty($pageTitleOverride))  $seo['title'] = $pageTitleOverride;
if (!empty($pageDescOverride))   $seo['desc']  = $pageDescOverride;
if (!empty($pageImageOverride))  $seo['ogImage'] = $pageImageOverride;
$nav  = getNav();
$lang = currentLang();

// ── Nav etiketleri: header ve tüm sayfa dosyalarında kullanılabilir ──────────
$navLbl    = $nav['navLabels'] ?? [];
$lHome     = $navLbl['home']     ?? 'Home';
$lAbout    = $navLbl['about']    ?? 'About';
$lServices = $navLbl['services'] ?? 'Services';
$lProjects = $navLbl['projects'] ?? 'Projects';
$lIndie    = $navLbl['indiesync']?? 'Indie Sync';
$lTeam     = $navLbl['team']     ?? 'Team';
$lBlog     = $navLbl['blog']     ?? 'Blog';
$lContact  = $navLbl['contact']  ?? 'Contact';

// ── Breadcrumb etiketlerini navLabels ile yerelleştir (JSON-LD) ───────────────
if (!empty($breadcrumbs)) {
    $breadcrumbs = array_map(function ($crumb) use ($navLbl) {
        $label = is_array($crumb) ? ($crumb[0] ?? '') : $crumb;
        $url   = is_array($crumb) ? ($crumb[1] ?? '') : '';
        $slug  = strtolower(trim($label));
        if (isset($navLbl[$slug])) $label = $navLbl[$slug];
        return [$label, $url];
    }, $breadcrumbs);
}

// ── Loader mesajı: DB (dile özel) > sayfa-tanımlı $loaderMsg (fallback) ──────
$_loaderSection = getSection('loader');
$_loaderMsgs    = $_loaderSection['messages'] ?? [];
$_loaderSlug    = $pageSlug ?? 'home';
if (!array_key_exists($_loaderSlug, $_loaderMsgs)) {
    [$_loaderLine1, $_loaderLine2] = px_loader_message_lines($loaderMsg ?? '');
} else {
    [$_loaderLine1, $_loaderLine2] = px_loader_message_lines($_loaderMsgs[$_loaderSlug]);
}
$_loaderHasMsg = ($_loaderLine1 !== '' || $_loaderLine2 !== '');

// Canonical: EN = temiz URL (lang parametresiz), TR/AR = ?lang=XX
$_canonical = canonicalUrl();

// og:image — sayfa override yoksa globalden al; hep mutlak URL
$_ogImage = !empty($seo['ogImage'])
    ? (strpos($seo['ogImage'], 'http') === 0 ? $seo['ogImage'] : rtrim(SEO_BASE_URL, '/') . '/' . ltrim($seo['ogImage'], '/'))
    : SEO_LOGO_URL;
?>
<!doctype html>
<html class="no-js pixora-dark" lang="<?= e($lang) ?>"<?php if ($lang === 'ar'): ?> dir="rtl"<?php endif; ?>>
<head>
   <!-- Google Analytics GA4 — G-X5256RYP1R -->
   <script async src="https://www.googletagmanager.com/gtag/js?id=G-X5256RYP1R"></script>
   <script>
     window.dataLayer = window.dataLayer || [];
     function gtag(){dataLayer.push(arguments);}
     gtag('js', new Date());
     gtag('config', 'G-X5256RYP1R');
   </script>
   <!-- /Google Analytics -->
   <meta charset="utf-8">
   <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5">
   <link rel="preload" href="assets/css/bootstrap.css" as="style">
   <link rel="preload" href="assets/css/main.css" as="style">
   <meta http-equiv="x-ua-compatible" content="ie=edge">
   <base href="<?= e(basePath() . '/') ?>">
   <title><?= e($seo['title']) ?></title>
   <?php /* Admin panel ile aynı dil tercihi: sitede seçilen ?lang= → localStorage */ ?>
   <script>
   (function(){
     try {
       var k='pixora-ui-lang',l=<?= json_encode($lang, JSON_UNESCAPED_UNICODE) ?>;
       if(['tr','en','ar'].indexOf(l)>=0){
         localStorage.setItem(k,l);
         try{localStorage.setItem('adm-ui-lang',l);}catch(e){}
       }
     }catch(e){}
   })();
   </script>
   <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
   <meta name="description" content="<?= e($seo['desc']) ?>">
   <?php if (!empty($seo['keywords'])): ?><meta name="keywords" content="<?= e($seo['keywords']) ?>"><?php endif; ?>
   <!-- Open Graph -->
   <meta property="og:type"        content="<?= (isset($ogType) && $ogType !== '') ? e($ogType) : 'website' ?>">
   <meta property="og:url"         content="<?= e($_canonical) ?>">
   <meta property="og:site_name"   content="<?= e($seo['siteName']) ?>">
   <meta property="og:title"       content="<?= e(!empty($seo['ogTitle']) ? $seo['ogTitle'] : $seo['title']) ?>">
   <meta property="og:description" content="<?= e($seo['desc']) ?>">
   <meta property="og:image"       content="<?= e($_ogImage) ?>">
   <meta property="og:image:width"  content="1200">
   <meta property="og:image:height" content="630">
   <meta property="og:locale"       content="<?= $lang === 'tr' ? 'tr_TR' : ($lang === 'ar' ? 'ar_AR' : 'en_US') ?>">
   <!-- Twitter Card -->
   <meta name="twitter:card"        content="summary_large_image">
   <meta name="twitter:site"        content="@23StudiosTR">
   <meta name="twitter:url"         content="<?= e($_canonical) ?>">
   <meta name="twitter:title"       content="<?= e(!empty($seo['ogTitle']) ? $seo['ogTitle'] : $seo['title']) ?>">
   <meta name="twitter:description" content="<?= e($seo['desc']) ?>">
   <meta name="twitter:image"       content="<?= e($_ogImage) ?>">
   <!-- Canonical + hreflang: EN indexlenir, TR/AR alternatif -->
   <link rel="canonical" href="<?= e($_canonical) ?>">
   <link rel="sitemap" type="application/xml" href="<?= e(rtrim(SEO_BASE_URL, '/') . '/sitemap.xml') ?>">
   <?php renderHreflangTags(); ?>
   <link rel="shortcut icon" type="image/x-icon" href="<?= e(basePath()) ?>/assets/img/logo/favicon.png">
   <?php if (isset($preloadHeroImages) && !empty($preloadHeroImages)): foreach ($preloadHeroImages as $_pu): ?>
   <link rel="preload" href="<?= e($_pu) ?>" as="image">
   <?php endforeach; endif; ?>
   <!-- Google Fonts: render-blocking değil — preload + onload trick -->
   <link rel="preconnect" href="https://fonts.googleapis.com">
   <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
   <link rel="preload" href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,400..800;1,14..32,400..700&display=swap" as="style" onload="this.onload=null;this.rel='stylesheet'">
   <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,400..800;1,14..32,400..700&display=swap"></noscript>
   <link rel="stylesheet" href="assets/css/bootstrap.css">
   <link rel="stylesheet" href="assets/css/main.css">
   <link rel="stylesheet" href="assets/css/mobile.css">
   <link rel="stylesheet" href="assets/css/animate.css" media="print" onload="this.media='all'">
   <link rel="stylesheet" href="assets/css/custom-animation.css" media="print" onload="this.media='all'">
   <link rel="stylesheet" href="assets/css/swiper-bundle.css" media="print" onload="this.media='all'">
   <link rel="stylesheet" href="assets/css/nice-select.css" media="print" onload="this.media='all'">
   <link rel="stylesheet" href="assets/css/magnific-popup.css" media="print" onload="this.media='all'">
   <link rel="stylesheet" href="assets/css/font-awesome-pro.css" media="print" onload="this.media='all'">
   <link rel="stylesheet" href="assets/css/spacing.css" media="print" onload="this.media='all'">
   <link rel="stylesheet" href="assets/css/xp-system.css" media="print" onload="this.media='all'">
   <style>
   /* Critical: beyaz flash önleme — CSS yüklenmeden önce */
   html,body{background:#0a0a0a;color:#fff;margin:0;min-height:100vh}

   /* ── CRITICAL: Loader overlay — main.css yüklenmeden önce sayfayı kapat ── */
   /* Bu kurallar main.css'te de var; burada inline olarak da tanımlanıyor    */
   /* çünkü main.css asenkron network isteğiyle gelir ve kısa FOUC bırakır.  */
   #loader {
      position: fixed;
      inset: 0;
      z-index: 10000;
      display: flex;
      align-items: center;
      justify-content: center;
      background: #06070a;
      pointer-events: none;
   }
   #loader .loader__wrapper {
      position: relative;
      width: 100%; height: 100%;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      overflow: hidden;
      background: #06070a;
   }

   /* ═══════════════════════════════════════════════════════════════
      Pac-Man Preloader
   ═══════════════════════════════════════════════════════════════ */

   /* Override legacy loader elements — JS still needs .count__text in DOM */
   .loader__content, .loader__msg { display: none; }

   /* Full-screen dark overlay (inherits .loader from main.css) */

   /* ── Centered Scene — sadece Pacman satırı, tam orta ── */
   .px-pl-scene {
      position: absolute;
      top: 50%; left: 50%;
      transform: translate(-50%, -50%);
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 0;
      user-select: none;
   }

   /* ── Eating Row ── */
   .px-pl-row {
      position: relative;
      width: clamp(300px, 72vw, 500px);
      height: 72px;
      overflow: hidden;
   }

   /* ── Pac-Man ── */
   .px-pl-pac {
      position: absolute;
      top: 50%;
      left: -80px;
      transform: translateY(-50%);
      width: 64px; height: 64px;
      z-index: 3;
      overflow: visible;           /* trail'in sola uzamasına izin ver */
      animation: px-pl-move 1.4s linear infinite;
   }
   /*
    * Trail: Pac-Man'in solu = "yenilmiş alan".
    * ::before, pac'ın sol kenarından sola doğru sonsuz uzanır.
    * row'un overflow:hidden sayesinde satır dışı kırpılır.
    * Pac-Man hareket ettiğinde trail'in görünür kısmı eş zamanlı büyür.
    */
   .px-pl-pac::before {
      content: '';
      position: absolute;
      top: -120px; bottom: -120px;
      right: 50%;                  /* pac'ın merkezine kadar uzanır — mouth gap'i kapatır */
      left: -9999px;
      background: #06070a;
   }
   .px-pl-pac-body {
      width: 100%; height: 100%;
      border-radius: 50%;
      background: #dc2626;
      animation: px-pl-chomp 0.22s steps(5) infinite alternate;
      position: relative;
      z-index: 1;
   }
   /* Eye */
   .px-pl-pac-body::after {
      content: '';
      position: absolute;
      width: 7px; height: 7px;
      background: #06070a;
      border-radius: 50%;
      top: 10px; right: 13px;
   }

   @keyframes px-pl-chomp {
      0%   { clip-path: polygon(50% 50%, 100% 0,   100% 0,   0 0, 0 100%, 100% 100%, 100% 100%); }
      100% { clip-path: polygon(50% 50%, 100% 62%,  100% 0,   0 0, 0 100%, 100% 100%, 100%  38%); }
   }
   @keyframes px-pl-move {
      from { left: -80px; }
      to   { left: 96%; }
   }

   /* ── Text (sabit; trail geçince doğal olarak örtülür) ── */
   .px-pl-text {
      position: absolute;
      left: 88px !important; top: 50%;
      transform: translateY(-50%);
      z-index: 1;
      font-family: 'Inter', sans-serif;
      font-size: clamp(26px, 6.5vw, 40px);
      font-weight: 700;
      letter-spacing: 5px;
      color: #ffffff;
      text-transform: uppercase;
      white-space: nowrap;
      padding-left: 2px;
      width: max-content;
   }

   /* ── Tagline — gizlendi ── */
   .px-pl-tagline {
      display: none;
   }
   .px-pl-page-msg-wrap {
      position: relative;
      right: 20px; /* + değer → sola kaydırır */
      display: flex;
      align-items: center;
      justify-content: flex-end;
      gap: 12px;
      margin-top: 28px;
      max-width: 480px;
      margin-left: 0;
   }
   .px-pl-page-msg-icon {
      font-size: 14px;
      color: rgba(249,115,22,0.7);
      flex-shrink: 0;
      opacity: 0.9;
   }
   .px-pl-page-msg {
      margin: 0;
      font-size: 19px;
      letter-spacing: 0.5px;
      color: rgba(255,255,255,0.55);
      font-family: 'Inter', sans-serif;
      font-weight: 400;
      text-align: center;
      line-height: 1.45;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 6px;
   }
   .px-pl-page-msg-line {
      display: block;
      max-width: 100%;
   }

   /* ── Mobile adjustments ── */
   @media (max-width: 575px) {
      .px-pl-scene { left: 50%; }
      .px-pl-pac  { width: 50px; height: 50px; }
      .px-pl-text { font-size: clamp(20px, 6vw, 28px); letter-spacing: 3px; }
      .px-pl-page-msg-wrap {
         position: relative;
         right: 12px;
         margin-top: 24px;
         max-width: 300px;
         gap: 10px;
         justify-content: flex-end;
         margin-left: 0;
      }
      .px-pl-page-msg { font-size: 15px; text-align: right; align-items: flex-end; }
      .px-pl-page-msg-line { text-align: right; }
      .px-pl-page-msg-icon { font-size: 12px; }
   }

   /* ═══════════════════════════════════════════════════════════════ */

   .px-lang-switcher {
      display: none;
      align-items: center;
      gap: 2px;
      margin-left: 24px;
      margin-right: 16px;
      background: rgba(255,255,255,.05);
      border: 1px solid rgba(255,255,255,.07);
      border-radius: 6px;
      padding: 3px;
   }
   .px-lang-btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 0 8px;
      height: 22px;
      border-radius: 4px;
      font-size: 10.5px;
      font-weight: 600;
      letter-spacing: 0.6px;
      text-decoration: none;
      color: rgba(255,255,255,.38);
      background: none;
      border: none;
      transition: color .18s ease, background .18s ease;
      line-height: 1;
      white-space: nowrap;
   }
   .px-lang-btn:hover {
      color: rgba(255,255,255,.8);
      background: rgba(255,255,255,.07);
   }
   .px-lang-btn.is-active {
      color: #fff;
      font-weight: 700;
      background: #DC2626;
   }
   .px-lang-btn.is-active:hover { background: #b91c1c; }
   @media (max-width: 575px) {
      .px-lang-switcher { margin-right: 8px; padding: 2px; gap: 1px; }
      html[dir="rtl"] .px-lang-switcher { margin-left: 16px; margin-right: 24px; }
      .px-lang-btn { padding: 0 6px; height: 20px; font-size: 10px; }
   }
   </style>
   <?php
   /* Google Search Console doğrulama meta etiketi */
   if (!empty($seo['gsc'])) {
       $gsc = trim($seo['gsc']);
       if (preg_match('/content=["\']([^"\']+)["\']/', $gsc, $m)) {
           echo '<meta name="google-site-verification" content="' . e($m[1]) . '">' . "\n   ";
       } elseif (preg_match('/google-site-verification=([a-zA-Z0-9_-]+)/', $gsc, $m)) {
           echo '<meta name="google-site-verification" content="' . e($m[1]) . '">' . "\n   ";
       } else {
           echo '<meta name="google-site-verification" content="' . e($gsc) . '">' . "\n   ";
       }
   }
   /* Google Analytics 4 (G-XXXX) veya Universal Analytics (UA-XXXX) */
   if (!empty($seo['gaId'])) {
       $gaId = trim($seo['gaId']);
       if (preg_match('/^(G-[A-Z0-9]+|UA-\d+-\d+)$/i', $gaId)) {
   ?>
   <script async src="https://www.googletagmanager.com/gtag/js?id=<?= e($gaId) ?>"></script>
   <script>
     window.dataLayer = window.dataLayer || [];
     function gtag(){dataLayer.push(arguments);}
     gtag('js', new Date());
     gtag('config', '<?= e($gaId) ?>');
   </script>
   <?php
       }
   }
   /* Google Tag Manager (GTM-XXXXXXX) — head içinde script */
   if (!empty($seo['gtmId'])) {
       $gtmId = trim($seo['gtmId']);
       if (preg_match('/^GTM-[A-Z0-9]+$/i', $gtmId)) {
   ?>
   <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
   new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
   j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
   'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
   })(window,document,'script','dataLayer','<?= e($gtmId) ?>');</script>
   <?php
       }
   }
   ?>
   <?= $seo['headCode'] ?? '' ?>
   <?php renderOrganizationJsonLd(); ?>
   <?php if (($pageSlug ?? '') === 'home') renderWebSiteJsonLd(); ?>
   <?php if (!empty($breadcrumbs)) renderBreadcrumbJsonLd($breadcrumbs, $_canonical); ?>
</head>
<body<?php if (!empty($bodyClass)) echo ' class="' . e($bodyClass) . '"'; ?>>
   <?php
   /* Google Tag Manager noscript (GTM-XXXXXXX) — body açılışında */
   if (!empty($seo['gtmId'])) {
       $gtmId = trim($seo['gtmId']);
       if (preg_match('/^GTM-[A-Z0-9]+$/i', $gtmId)) {
           echo '<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=' . e($gtmId) . '" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>' . "\n   ";
       }
   }
   ?>
   <!-- Loader Start -->
   <div id="loader" class="loader">
      <div class="loader__wrapper">

         <!-- ── Pac-Man Scene + Alt Yazı (hepsi tam orta) ──────────── -->
         <div class="px-pl-scene">
            <!-- Pac-Man eating row -->
            <div class="px-pl-row">
               <div class="px-pl-pac" aria-hidden="true">
                  <div class="px-pl-pac-body"></div>
               </div>
               <div class="px-pl-text" aria-label="23 Studios">23 STUDIOS</div>
            </div>
            <!-- Tagline -->
            <p class="px-pl-tagline">Game Localization Studio</p>
            <?php if ($_loaderHasMsg): ?>
            <div class="px-pl-page-msg-wrap">
               <span class="px-pl-page-msg-icon" aria-hidden="true">★</span>
               <p class="px-pl-page-msg" role="status">
                  <?php if ($_loaderLine1 !== ''): ?><span class="px-pl-page-msg-line"><?= e($_loaderLine1) ?></span><?php endif; ?>
                  <?php if ($_loaderLine2 !== ''): ?><span class="px-pl-page-msg-line"><?= e($_loaderLine2) ?></span><?php endif; ?>
               </p>
               <span class="px-pl-page-msg-icon" aria-hidden="true">★</span>
            </div>
            <?php endif; ?>
         </div>

         <!-- Hidden: kept for JS compatibility (main.js checks .count__text) -->
         <div class="loader__count" aria-hidden="true" style="visibility:hidden;position:absolute;pointer-events:none">
            <span class="count__text">0</span>
         </div>
         <span class="count__bdr" aria-hidden="true" style="visibility:hidden;position:absolute;pointer-events:none"></span>

      </div>
   </div>
   <!-- Loader End -->

   <div class="back-to-top-wrapper">
      <button id="back_to_top" type="button" class="back-to-top-btn">
         <svg width="12" height="7" viewBox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M11 6L6 1L1 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
         </svg>
      </button>
   </div>

   <div id="xp-pill" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
      <div class="xp-pill-icon">⚔</div>
      <div id="xp-pill-track"><div id="xp-pill-fill"></div></div>
      <span id="xp-pill-text">0%</span>
   </div>
   <div id="xp-toast">
      <div class="xp-toast" role="alert" aria-live="assertive">
         <div class="xp-toast-left"><span id="xp-toast-icon">🎮</span></div>
         <div class="xp-toast-body">
            <span class="xp-toast-tag">Achievement Unlocked</span>
            <div id="xp-toast-title"></div>
            <div id="xp-toast-text"></div>
            <div class="xp-toast-xp-bar">
               <div class="xp-toast-xp-track"><div class="xp-toast-xp-fill"></div></div>
               <span class="xp-toast-xp-label">+0 XP</span>
            </div>
         </div>
      </div>
   </div>

   <div class="px-blur-bottom"></div>

   <!-- Offcanvas -->
   <?php
   $ocFeatures = nl2items($nav['ocFeatures'] ?? '');
   ?>
   <div class="tp-offcanvas-area">
      <div class="tp-offcanvas-wrapper offcanvas-black-bg">
         <div class="tp-offcanvas-top d-flex align-items-center justify-content-between">
            <div class="tp-offcanvas-logo">
               <a href="<?= e(navUrl('', $lang)) ?>">
                  <img class="logo-1" src="<?= e(basePath()) ?>/assets/img/logo/logo.png" alt="<?= e($seo['siteName']) ?>" style="width:auto;height:48px;object-fit:contain;" loading="lazy">
                  <img class="logo-2" src="<?= e(basePath()) ?>/assets/img/logo/logo.png" alt="<?= e($seo['siteName']) ?>" style="width:auto;height:48px;object-fit:contain;" loading="lazy">
               </a>
            </div>
            <div class="tp-offcanvas-close">
               <button class="tp-offcanvas-close-btn">
                  <svg width="37" height="38" viewBox="0 0 37 38" fill="none" xmlns="http://www.w3.org/2000/svg">
                     <path d="M9.19141 9.80762L27.5762 28.1924" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                     <path d="M9.19141 28.1924L27.5762 9.80761" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                  </svg>
               </button>
            </div>
         </div>
         <div class="tp-offcanvas-main">
            <div class="tp-offcanvas-content d-none d-xl-block">
               <h3 class="tp-offcanvas-title"><?= e($nav['ocGreeting'] ?? 'Hello there!') ?></h3>
               <p class="tp-offcanvas-lead"><?= e($nav['ocLead'] ?? '') ?></p>
               <p class="tp-offcanvas-desc"><?= e($nav['ocDesc'] ?? '') ?></p>
               <?php if ($ocFeatures): ?>
               <ul class="tp-offcanvas-features">
                  <?php foreach ($ocFeatures as $feat): ?>
                  <li><?= e($feat) ?></li>
                  <?php endforeach; ?>
               </ul>
               <?php endif; ?>
               <a href="<?= e(navUrl('contact', $lang)) ?>" class="tp-offcanvas-cta"><?= e($nav['ocCtaText'] ?? 'Get in touch') ?></a>
            </div>
            <div class="tp-offcanvas-menu d-xl-none">
               <nav></nav>
            </div>
            <div class="tp-offcanvas-contact">
               <h3 class="tp-offcanvas-title sm">Information</h3>
               <ul>
                  <li><a href="tel:<?= e(preg_replace('/\s+/', '', $nav['ocPhone'] ?? '')) ?>"><?= e($nav['ocPhone'] ?? '') ?></a></li>
                  <li><a href="mailto:<?= e($nav['ocEmail'] ?? '') ?>"><?= e($nav['ocEmail'] ?? '') ?></a></li>
                  <li><a href="#">Istanbul, Turkey</a></li>
               </ul>
            </div>
            <div class="tp-offcanvas-social">
               <h3 class="tp-offcanvas-title sm">Follow Us</h3>
               <ul>
                  <?php if (!empty($nav['ocInstagram'])): ?>
                  <li><a href="<?= e($nav['ocInstagram']) ?>" target="_blank"><svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M11.25 1.5H4.75C2.95507 1.5 1.5 2.95507 1.5 4.75V11.25C1.5 13.0449 2.95507 14.5 4.75 14.5H11.25C13.0449 14.5 14.5 13.0449 14.5 11.25V4.75C14.5 2.95507 13.0449 1.5 11.25 1.5Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M10.6016 7.5907C10.6818 8.13166 10.5894 8.68414 10.3375 9.16955C10.0856 9.65497 9.68711 10.0486 9.19862 10.2945C8.71014 10.5404 8.15656 10.6259 7.61663 10.5391C7.0767 10.4522 6.57791 10.1972 6.19121 9.81055C5.80451 9.42385 5.54959 8.92506 5.46271 8.38513C5.37583 7.8452 5.46141 7.29163 5.70728 6.80314C5.95315 6.31465 6.34679 5.91613 6.83221 5.66425C7.31763 5.41238 7.87011 5.31998 8.41107 5.4002C8.96287 5.48202 9.47372 5.73915 9.86817 6.1336C10.2626 6.52804 10.5197 7.0389 10.6016 7.5907Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M11.5742 4.42578H11.5842" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a></li>
                  <?php endif; ?>
                  <?php if (!empty($nav['ocLinkedin'])): ?>
                  <li><a href="<?= e($nav['ocLinkedin']) ?>" target="_blank"><svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3.5 5.5H0.5V15.5H3.5V5.5Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="M2 3.5C2.82843 3.5 3.5 2.82843 3.5 2C3.5 1.17157 2.82843 0.5 2 0.5C1.17157 0.5 0.5 1.17157 0.5 2C0.5 2.82843 1.17157 3.5 2 3.5Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="M15.5 15.5H12.5V10.5C12.5 9.5 12 8.5 10.5 8.5C9 8.5 8.5 9.5 8.5 10.5V15.5H5.5V5.5H8.5V7C8.5 7 9.5 5.5 11.5 5.5C13.5 5.5 15.5 6.5 15.5 9.5V15.5Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg></a></li>
                  <?php endif; ?>
                  <?php if (!empty($nav['ocTwitter'])): ?>
                  <li><a href="<?= e($nav['ocTwitter']) ?>" target="_blank"><svg width="14" height="13" viewBox="0 0 14 13" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M4.41177 0H0L5.23083 6.87316L0.334618 12.6389H2.59681L6.29998 8.27809L9.58823 12.5988H14L8.6172 5.52593L8.62673 5.53813L13.2614 0.0802914H10.9992L7.55741 4.13336L4.41177 0ZM2.43522 1.20371H3.80866L11.5648 11.395H10.1913L2.43522 1.20371Z" fill="currentColor"/></svg></a></li>
                  <?php endif; ?>
               </ul>
            </div>
         </div>
      </div>
   </div>
   <div class="body-overlay"></div>

   <header>
      <div class="px-header-area px-header-style-black header-transparent header-fixed px-header-ptb">
         <div class="container container-1550">
            <div class="row align-items-center">
               <div class="col-lg-4 col-md-3 col-6">
                  <div class="px-header-logo">
                     <a href="<?= e(navUrl('', $lang)) ?>">
                        <img data-width="90" src="<?= e(basePath()) ?>/assets/img/logo/logo.png" alt="<?= e($seo['siteName']) ?>" width="90" height="40" fetchpriority="high">
                     </a>
                  </div>
               </div>
               <div class="col-lg-8 col-md-9 col-6">
                  <div class="px-header-box d-flex justify-content-end align-items-center">
                     <div class="px-header-menu tp-header-dropdown dropdown-black-bg px-megamenu-style d-none d-xl-block">
                        <?php // navLabels ($lHome, $lAbout vb.) dosyanın başında tanımlandı ?>
                        <nav class="tp-mobile-menu-active">
                           <ul>
                              <li><a href="<?= e(navUrl('', $lang)) ?>"><?= e($lHome) ?></a></li>
                              <li><a href="<?= e(navUrl('about', $lang)) ?>"><?= e($lAbout) ?></a></li>
                              <li class="has-dropdown">
                                 <a href="<?= e(navUrl('services', $lang)) ?>"><?= e($lServices) ?></a>
                                 <ul class="tp-submenu submenu">
                                    <?php
                                    $srvData = getSection('services');
                                    $srvNavItems = nl2items($srvData['navbarItems'] ?? '');
                                    foreach ($srvNavItems as $item):
                                    ?>
                                    <li><a href="<?= e(navUrl('services', $lang)) ?>"><?= e($item) ?></a></li>
                                    <?php endforeach; ?>
                                 </ul>
                              </li>
                              <li><a href="<?= e(navUrl('projects', $lang)) ?>"><?= e($lProjects) ?></a></li>
                              <li><a href="<?= e(navUrl('indiesync', $lang)) ?>"><?= e($lIndie) ?></a></li>
                              <li><a href="<?= e(navUrl('team', $lang)) ?>"><?= e($lTeam) ?></a></li>
                              <li><a href="<?= e(navUrl('blog', $lang)) ?>"><?= e($lBlog) ?></a></li>
                              <li><a href="<?= e(navUrl('contact', $lang)) ?>"><?= e($lContact) ?></a></li>
                           </ul>
                        </nav>
                     </div>
                     <div class="px-lang-switcher">
                        <?php
                        $currentLang = $lang; // dosyanın başında zaten currentLang() çağrıldı
                        $langLabels  = ['tr' => 'TR', 'en' => 'EN', 'ar' => 'AR'];
                        $_path = cleanPagePath();
                        $_bp   = basePath();
                        foreach ($langLabels as $code => $label):
                            $activeClass = ($code === $currentLang) ? ' is-active' : '';
                            $url = $_bp . $_path . ($code !== 'en' ? (strpos($_path, '?') !== false ? '&' : '?') . 'lang=' . $code : '');
                        ?>
                        <a href="<?= e($url) ?>" class="px-lang-btn<?= $activeClass ?>" data-lang="<?= $code ?>"><?= $label ?></a>
                        <?php endforeach; ?>
                     </div>
                     <div class="px-header-action">
                        <button class="px-header-bar tp-offcanvas-open-btn">
                           <span></span>
                           <span></span>
                        </button>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </header>

   <div id="smooth-wrapper">
      <div id="smooth-content">
         <main>
