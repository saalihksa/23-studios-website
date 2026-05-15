<?php
require_once __DIR__ . '/includes/functions.php';
if (!defined('PAGE_PATH')) define('PAGE_PATH', '/');
$pageSlug  = 'home';
// $loaderMsg tanımlanmıyor; header.php DB'den dile özel değeri okur

setPublicCache();

/* Tek sorguda tüm section'ları çek (9 ayrı sorgu yerine 1) */
$homeSections = getSections([
    'contact', 'services', 'projects', 'indiesync', 'blog',
    'home_testimonials', 'home_blog_featured', 'team', 'home'
]);
$contact      = $homeSections['contact'] ?? [];
$services     = $homeSections['services'] ?? [];
$projects     = $homeSections['projects'] ?? [];
$indiesync    = $homeSections['indiesync'] ?? [];
$blog         = $homeSections['blog'] ?? [];
$testi        = $homeSections['home_testimonials'] ?? [];
$blogFeatured = $homeSections['home_blog_featured'] ?? [];
$team         = $homeSections['team'] ?? [];
$home         = $homeSections['home'] ?? [];

/* Preload: hero poster + ilk 2 deck kartı (LCP hızlandırma) */
$preloadHeroImages = [];
$_hHero = $home['hero'] ?? [];
$_cards = !empty($_hHero['cards']) ? $_hHero['cards'] : [
    ['img' => 'assets/img/projects-image/786-s.t.a.l.k.e.r.-2-heart-of-chornobyl.jpeg'],
    ['img' => 'assets/img/projects-image/144-prince-of-persia-the-lost-crown.jpeg'],
];
$preloadHeroImages[] = 'assets/img/projects-image/786-s.t.a.l.k.e.r.-2-heart-of-chornobyl.jpeg';
foreach (array_slice($_cards, 0, 2) as $_c) {
    $_img = !empty($_c['imgSrc']) ? $_c['imgSrc'] : ($_c['img'] ?? '');
    if ($_img && !in_array($_img, $preloadHeroImages)) $preloadHeroImages[] = $_img;
}

require_once __DIR__ . '/includes/header.php';

$srvList        = $services['services'] ?? [];
$projList       = $projects['projects'] ?? [];
$indieProjects  = $indiesync['projects'] ?? [];
/* Blog postlarını tüm dillerden birleştir — aktif dil öncelikli */
$_blogSeenIds = [];
$_blogMerged  = [];
foreach (($blog['posts'] ?? []) as $_bp) {
    $_blogSeenIds[$_bp['id']] = true;
    $_blogMerged[] = $_bp;
}
foreach (['en', 'tr', 'ar'] as $_bfl) {
    if ($_bfl === ($lang ?? 'en')) continue;
    $_bfd = getSection('blog', $_bfl);
    foreach (($_bfd['posts'] ?? []) as $_bfp) {
        if (!isset($_blogSeenIds[$_bfp['id']])) {
            $_blogSeenIds[$_bfp['id']] = true;
            $_blogMerged[] = $_bfp;
        }
    }
}
$blogPosts = array_values(array_filter($_blogMerged, function ($p) {
    return ($p['status'] ?? 'published') !== 'draft'
        && !empty(trim($p['title'] ?? ''));
}));
/* Admin/DB testimonials anahtarı "testimonials", eski yapı "slides" — ikisini de kabul et */
$testiSlides    = $testi['testimonials'] ?? $testi['slides'] ?? [];
/* Admin {featuredIds:[...]} veya eski plain array formatlarını destekle */
if (isset($blogFeatured['featuredIds']) && is_array($blogFeatured['featuredIds'])) {
    $featuredIds = $blogFeatured['featuredIds'];
} elseif (is_array($blogFeatured) && isset($blogFeatured[0])) {
    $featuredIds = array_values($blogFeatured);
} else {
    $featuredIds = [];
}
$brandLogos     = $home['brand']['logos'] ?? $projects['brandLogos'] ?? [];
$currentLang    = currentLang();

/* Home section shortcuts */
$hHero     = $home['hero']            ?? [];
$hWwd      = $home['whatWeDo']        ?? [];
$hSrv      = $home['servicesSection'] ?? [];
$hProj     = $home['projectsSection'] ?? [];
$hBrand    = $home['brand']           ?? [];
$hIndie    = $home['indiesync']       ?? [];
$hBlog     = $home['blogSection']     ?? [];

/* projectsSection.rows: Admin hangi dilde kaydettiyse orada duruyor.
   Seçili dilde rows boşsa, diğer dillerde (en, tr, ar) dolu olan ilkini kullan. */
$homeProjRows = $hProj['rows'] ?? [];
if (empty($homeProjRows)) {
    foreach (['en', 'tr', 'ar'] as $tryLang) {
        $tryHome = getSection('home', $tryLang);
        $tryRows = $tryHome['projectsSection']['rows'] ?? [];
        if (!empty($tryRows)) {
            $homeProjRows = $tryRows;
            break;
        }
    }
}
$hProj['rows'] = $homeProjRows;

/* Veritabanından gelen bozuk unicode escape'leri düzelt */
$_fixUni = function(string $s): string {
    $emDash = "\xE2\x80\x94";   /* — */
    $enDash = "\xE2\x80\x93";   /* – */
    $rsQuote = "\xE2\x80\x99";  /* ' */
    $lsQuote = "\xE2\x80\x98";  /* ' */
    return str_replace(
        ['\\u2014', 'u2014', '\\u2013', 'u2013', '\\u2019', 'u2019', '\\u2018', 'u2018'],
        [$emDash, $emDash, $enDash, $enDash, $rsQuote, $rsQuote, $lsQuote, $lsQuote],
        $s
    );
};
if (!empty($hHero['lead']))      $hHero['lead']      = $_fixUni($hHero['lead']);
if (!empty($hHero['leadSmall'])) $hHero['leadSmall'] = $_fixUni($hHero['leadSmall']);
if (!empty($hHero['title']))     $hHero['title']     = $_fixUni(trim($hHero['title']));

$featuredPosts = [];
if ($featuredIds && $blogPosts) {
    foreach ($featuredIds as $fid) {
        foreach ($blogPosts as $p) {
            if (($p['id'] ?? '') == $fid) {
                $featuredPosts[] = $p;
                break;
            }
        }
    }
}
if (!$featuredPosts) {
    $featuredPosts = array_slice($blogPosts, 0, 3);
}
?>

            <!-- hero area start -->
            <div class="px-hero-section hero-skew-anim">
            <div class="px-hero-outer">

               <!-- Main Hero Slider -->
               <div class="px-hero-area px-hero-bg z-index-3">
               <div class="swiper-container px-hero-slider-active">
                  <div class="swiper-wrapper">

                     <!-- Slide 1 -->
                     <div class="swiper-slide">
                        <div class="px-hero-bg-img"></div>

                        <div class="px-hero-content-wrap px-fade-anim" data-delay=".5" data-fade-from="left">

                           <!-- Row 1: Text (left) + Video (right) -->
                           <div class="px-hero-bottom-row">
                              <div class="px-hero-title-box">
                                 <h2 class="px-hero-title"><?= !empty($hHero['title']) ? $hHero['title'] : 'Your Game.<br>Their Language.<br>Our Craft.' ?></h2>
                                 <p class="px-hero-lead"><?= e($hHero['lead'] ?? '23 Studios delivers end-to-end game localization — from script translation and culturalization to voice-over production and LQA.') ?></p>
                                 <p class="px-hero-lead px-hero-lead--small"><?= e($hHero['leadSmall'] ?? 'Trusted by studios worldwide for AAA and indie titles. Native linguists, dedicated QA, and a passion for games.') ?></p>
                              </div>
                              <div class="px-hero-video-wrap">
                                 <video class="px-hero-video" autoplay muted loop playsinline preload="metadata" poster="assets/img/projects-image/786-s.t.a.l.k.e.r.-2-heart-of-chornobyl.jpeg" aria-label="<?= e(uiLabel('video')) ?>">
                                    <source src="<?= e($hHero['videoSrc'] ?? 'assets/img/slider-1%202.mp4') ?>" type="video/mp4">
                                 </video>
                              </div>
                           </div>

                           <!-- Row 2: Card deck -->
                           <div class="px-game-deck">
                              <?php
                              $heroCards = !empty($hHero['cards']) ? $hHero['cards'] : [
                                 ['href' => '/projects/stalker-2-heart-of-chornobyl',            'img' => 'assets/img/projects-image/786-s.t.a.l.k.e.r.-2-heart-of-chornobyl.jpeg',           'title' => 'S.T.A.L.K.E.R. 2'],
                                 ['href' => '/projects/prince-of-persia-the-lost-crown',         'img' => 'assets/img/projects-image/144-prince-of-persia-the-lost-crown.jpeg',              'title' => 'Prince of Persia'],
                                 ['href' => '/projects/endless-legend-2',                        'img' => 'assets/img/projects-image/244-endless-legend-2.png',                              'title' => 'Endless Legend 2'],
                                 ['href' => '/projects/cyberpunk-2077-ultimate-edition',         'img' => 'assets/img/projects-image/940-cyberpunk-2077-ultimate-edition.jpeg',              'title' => 'Cyberpunk 2077'],
                                 ['href' => '/projects/the-witcher-3-wild-hunt-complete-edition','img' => 'assets/img/projects-image/206-the-witcher-3-wild-hunt---complete-edition.jpeg',   'title' => 'The Witcher 3'],
                                 ['href' => '/projects/warhammer-40000-rogue-trader',            'img' => 'assets/img/projects-image/919-warhammer-40000-rogue-trader.png',                  'title' => 'Warhammer 40K'],
                              ];
                              // DB'den gelen eski ?id= veya .html formatını SEO URL'ye dönüştür
                              $_pById = [];
                              foreach ($projList as $_p) { $_pById[$_p['id'] ?? ''] = $_p; }
                              foreach ($heroCards as &$_hc) {
                                  $h = $_hc['href'] ?? '';
                                  if (!$h) continue;
                                  if (preg_match('/(?:project-detail|indiesync-detail)\?id=([^&]+)/', $h, $_m)) {
                                      $pid = urldecode($_m[1]);
                                      if (!empty($_pById[$pid])) {
                                          $_hc['href'] = projectUrl($_pById[$pid], $currentLang);
                                      }
                                  } elseif (strpos($h, 'http') !== 0) {
                                      $_hc['href'] = (strpos($h, '/') === 0) ? (basePath() . $h) : resolveLink($h);
                                  }
                              }
                              unset($_hc, $_pById);
                              foreach ($heroCards as $i => $card):
                                 $loading = $i < 2 ? 'fetchpriority="high"' : 'loading="lazy"';
                                 $cHref   = $card['href'] ?? '';
                                 $cImg    = !empty($card['imgSrc']) ? $card['imgSrc'] : ($card['img'] ?? '');
                                 $cBadge  = $card['title'] ?? '';
                              ?>
                              <a href="<?= e($cHref) ?>" class="px-deck-card" title="<?= e($cBadge) ?>">
                                 <img src="<?= e($cImg) ?>" alt="<?= e($cBadge) ?>" <?= $loading ?> decoding="async">
                                 <span class="px-deck-badge"><?= e($cBadge) ?></span>
                              </a>
                              <?php endforeach; ?>
                           </div>

                        </div><!-- /px-hero-content-wrap -->
                     </div><!-- /swiper-slide -->

                  </div><!-- /swiper-wrapper -->

                  <!-- Navigation controls -->
                  <div class="px-hero-slider-controls">
                     <div class="swiper-button-prev"></div>
                     <div class="px-hero-slider-counter">01 / 01</div>
                     <div class="swiper-button-next"></div>
                  </div>
               </div><!-- /swiper-container -->
               </div><!-- /px-hero-area -->

            </div><!-- /px-hero-outer -->

            <!-- Services Ticker -->
            <div class="px-hero-services-ticker">
               <div class="px-ticker-track">
                  <div class="px-ticker-inner">
                     <?php
                     $tickerItems = !empty($hHero['ticker']) ? $hHero['ticker'] : ['15+ Years Experience', '700+ Games Shipped'];
                     $tickerSep   = $hHero['tickerSep'] ?? '•';
                     for ($r = 0; $r < 2; $r++):
                        foreach ($tickerItems as $ti):
                           if (!$ti) continue;
                     ?>
                     <span><?= e($ti) ?></span><span class="px-t-sep" aria-hidden="true"></span>
                     <?php endforeach; endfor; ?>
                  </div>
               </div>
            </div>
            </div><!-- /px-hero-section -->
            <!-- hero area end -->

            <!-- about area start -->
            <div class="px-about-area about-skew-anim pb-75">
               <div class="container container-1550">
                  <div class="row">
                     <div class="col-xl-3">
                        <div class="px-about-subtitle-box">
                           <span class="px-section-subtitle">
                              <i>
                                 <svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M5 1V9M1 5H9" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                 </svg>
                              </i>
                              <?= e($hWwd['subtitle'] ?? 'What We Do') ?>
                           </span>
                        </div>
                     </div>
                     <div class="col-xl-9">
                        <div class="px-about-content-wrap">
                           <h4 class="px-about-title mb-55">
                              <?= wwdTitleHtml($hWwd['title'] ?? 'Your game, perfectly Turkish — built by players, delivered by professionals who live the culture') ?>
                           </h4>
                           <div class="row align-items-center">
                              <div class="col-xxl-4 col-xl-4 col-lg-4">
                                 <div class="px-about-gif-wrap">
                                    <img src="<?= e($hWwd['gif'] ?? 'assets/img/gif/gif.gif') ?>" alt="Game Character" loading="lazy" decoding="async">
                                 </div>
                              </div>
                              <div class="col-xxl-6 col-xl-8 col-lg-8">
                                 <div class="px-about-content mb-70">
                                    <p><?= nl2br(e($hWwd['desc'] ?? "Turkish players deserve more than a translation — they deserve a native experience\nWe handle text, voice-over, QA, and cultural adaptation from start to finish.\nOne studio, zero friction — your game ships Turkish, on time")) ?></p>
                                    <a class="px-about-link px-doubble-effect" href="<?= e(navUrl('about', $currentLang)) ?>">
                                       <span><?= e($hWwd['ctaText'] ?? 'Discover more') ?></span>
                                       <i>
                                          <svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                             <path d="M1 9L9 1M9 1H1M9 1V9" stroke="currentcolor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                          </svg>
                                          <svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                             <path d="M1 9L9 1M9 1H1M9 1V9" stroke="currentcolor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                          </svg>
                                       </i>
                                    </a>
                                 </div>
                              </div>
                           </div>
                           <div class="px-about-info-wrap">
                           <div class="row gx-5">
                              <?php
                              $wwdStats = $hWwd['stats'] ?? [
                                 ['num'=>'15+',  'label'=>'Years in the Game', 'desc'=>'We were localizing Turkish games before it was an industry standard'],
                                 ['num'=>'768+', 'label'=>'Games Shipped',     'desc'=>'Mobile hits, console exclusives, PC classics — every format, every genre, always on schedule'],
                                 ['num'=>'108+', 'label'=>'Service Stack',     'list'=>'Text Localization, Voice-Over Production, Localization QA, Project Management, Marketing Localization, Cultural Consultation'],
                              ];
                              $delays = ['.3', '.5', '.7'];
                              foreach ($wwdStats as $si => $st):
                                 $stNum   = $st['num']   ?? '';
                                 $stLabel = $st['label'] ?? '';
                                 $stDesc  = $st['desc']  ?? '';
                                 $stList  = isset($st['list']) ? array_map('trim', explode(',', $st['list'])) : [];
                              ?>
                              <div class="col-xl-4 col-lg-4 col-md-6">
                                 <div class="px-about-info mb-5 px-fade-anim" data-delay="<?= $delays[$si] ?? '.3' ?>">
                                    <div class="px-about-info-head d-flex justify-content-between">
                                       <h4><?= e($stNum) ?></h4>
                                       <em>0<?= $si+1 ?></em>
                                    </div>
                                    <div class="px-about-info-body d-flex flex-column justify-content-start">
                                       <h4><?= e($stLabel) ?></h4>
                                       <?php if ($stList): ?>
                                       <div class="px-about-features-list"><ul>
                                          <?php foreach ($stList as $li): ?><li><?= e($li) ?></li><?php endforeach; ?>
                                       </ul></div>
                                       <?php else: ?>
                                       <p><?= nl2br(e($stDesc)) ?></p>
                                       <?php endif; ?>
                                    </div>
                                 </div>
                              </div>
                              <?php endforeach; ?>
                           </div>
                        </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <!-- about area end -->

            <!-- service area start -->
            <div class="px-service-area service-skew-anim px-service-bg pt-120 pb-140 z-index-2" data-bg-color="#1C1D20">
               <div class="container container-1550">
                  <div class="px-service-title-wrap mb-60">
                     <div class="row">
                        <div class="col-xl-3">
                           <div class="px-service-subtitle-box pt-40">
                              <span class="px-section-subtitle white-style">
                                 <i>
                                    <svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                       <path d="M5 1V9M1 5H9" stroke="currentcolor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                 </i>
                                 <?= e($hSrv['subtitle'] ?? 'Our Services') ?>
                              </span>
                              <div class="px-service-left-stats">
                                 <?php
                                 $srvStats = $hSrv['stats'] ?? [['val'=>'15+','label'=>'Years XP'],['val'=>'700+','label'=>'Titles'],['val'=>'TR','label'=>'Native']];
                                 foreach ($srvStats as $ss): ?>
                                 <div class="px-service-stat-item">
                                    <span class="px-stat-value"><?= e($ss['val'] ?? '') ?></span>
                                    <span class="px-stat-label"><?= e($ss['label'] ?? '') ?></span>
                                 </div>
                                 <?php endforeach; ?>
                              </div>
                           </div>
                        </div>
                        <div class="col-xl-9">
                           <div class="px-service-title-box d-flex justify-content-between align-items-center">
                              <h3 class="px-section-title white-style mb-0 text-effect"><?= e($hSrv['title'] ?? 'Services') ?></h3>
                              <a class="px-btn-white" href="<?= e(navUrl('services', $currentLang)) ?>"><?= e($hSrv['ctaText'] ?? 'Get Started') ?></a>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="px-service-accordion-wrap">
                     <div class="px-accordion accordion" id="accordionExample">
                        <?php
                        $svcBigIcons = svcIcons();
                        $svcIcons    = $svcBigIcons;
                        $renderSrvList = !empty($hSrv['items']) ? array_map(function($item) {
                           return ['title' => $item['title'] ?? '', 'tagline' => $item['tagline'] ?? '', 'categories' => $item['categories'] ?? ''];
                        }, $hSrv['items']) : $srvList;
                        foreach ($renderSrvList as $idx => $svc):
                           $collapseId   = $idx === 0 ? 'collapseOne' : 'collapseOne-' . $idx;
                           $isFirst      = $idx === 0;
                           $btnClass     = $isFirst ? 'accordion-buttons' : 'accordion-buttons collapsed';
                           $collapseShow = $isFirst ? 'accordion-collapse collapse show' : 'accordion-collapse collapse';
                           $icon         = $svcIcons[$idx] ?? $svcIcons[0];
                           $bigIcon      = $svcBigIcons[$idx] ?? $svcBigIcons[0];
                           $cats         = nl2items($svc['categories'] ?? '');
                        ?>
                        <div class="accordion-items">
                           <div class="accordion-header">
                              <div class="<?= $btnClass ?>" data-bs-toggle="collapse" data-bs-target="#<?= $collapseId ?>">
                                 <div class="px-service-item">
                                    <div class="row align-items-center">
                                       <div class="col-xxl-3 col-xl-2 col-lg-4 col-md-2 col-2">
                                          <div class="px-skill-slot">
                                             <?= $icon ?>
                                          </div>
                                       </div>
                                       <div class="col-xxl-9 col-xl-<?= $isFirst ? '10' : '8' ?> col-lg-8 col-md-10 col-10">
                                          <div class="px-service-top">
                                                <div class="px-service-title">
                                               <h4><?= e($svc['title'] ?? '') ?></h4>
                                             </div>
                                          </div>
                                       </div>
                                    </div>
                                    <span class="accordion-icon"></span>
                                 </div>
                              </div>
                           </div>
                           <div id="<?= $collapseId ?>" class="<?= $collapseShow ?>" data-bs-parent="#accordionExample">
                              <div class="accordion-body">
                                 <div class="row<?= $isFirst ? ' align-items-center' : '' ?>">
                                    <div class="offset-xxl-3 col-xxl-9 offset-xl-2 col-xl-10">
                                       <div class="row align-items-center">
                                          <div class="col-xl-7 col-lg-8">
                                             <div class="px-service-content d-flex align-items-center">
                                                <div class="px-service-game-icon">
                                                   <?= $bigIcon ?>
                                                </div>
                                                <div class="px-service-content">
                                                   <p><?= nl2br(e($svc['tagline'] ?? '')) ?></p>
                                                </div>
                                             </div>
                                          </div>
                                          <div class="col-xl-4 col-lg-4">
                                             <div class="px-service-category">
                                                <?php foreach ($cats as $cat): ?>
                                                <span><?= e($cat) ?></span>
                                                <?php endforeach; ?>
                                             </div>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <?php endforeach; ?>
                     </div>
                  </div>
               </div>
            </div>
            <!-- service area end -->

            <!-- project area start -->
            <div class="px-project-area pt-100 pb-130">
               <div class="container container-1550">
                  <div class="px-project-title-wrap mb-80">
                     <div class="row">
                        <div class="col-xl-3">
                           <div class="px-project-subtitle-box">
                              <span class="px-section-subtitle pt-40">
                                 <i>
                                    <svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                       <path d="M5 1V9M1 5H9" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                 </i>
                                 <?= e($hProj['subtitle'] ?? 'Projects') ?>
                              </span>
                           </div>
                        </div>
                        <div class="col-xl-9">
                           <div class="px-project-title-box">
                              <h3 class="px-section-title mb-25 text-effect"><?= e($hProj['title'] ?? 'Recent Work') ?></h3>
                              <p><?= e($hProj['desc'] ?? 'Some of us started with the original Theme Hospital and the first Dawn of War. Here are some of our 700+ projects') ?></p>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="row gx-20">
                     <?php
                     // Admin home'daki proje listesi varsa onu kullan, yoksa projects section'dan ilk 9'u al
                     $homeProjRows = $hProj['rows'] ?? [];
                     if (!empty($homeProjRows)) {
                        foreach ($homeProjRows as $proj):
                           $pTitle  = $proj['title'] ?? '';
                           $pSlug   = resolveLink($proj['href'] ?? '');
                           $pCover  = !empty($proj['imgSrc']) ? $proj['imgSrc'] : ($proj['img'] ?? '');
                           /* assets/img/projects/ → assets/img/projects-image/ (normalize) */
                           if ($pCover && !str_contains($pCover, 'projects-image/') && str_contains($pCover, 'assets/img/projects/')) {
                               $altPath = str_replace('assets/img/projects/', 'assets/img/projects-image/', $pCover);
                               if (file_exists(__DIR__ . '/' . $altPath)) $pCover = $altPath;
                           }
                           $pYear   = $proj['year'] ?? '2026';
                           if (!$pTitle && !$pCover) continue;
                     ?>
                     <div class="col-lg-4 col-md-6">
                        <div class="px-project-item mb-20">
                           <div class="px-project-content d-flex align-items-center justify-content-between">
                              <h4 class="px-project-title"><a href="<?= e($pSlug) ?>"><?= e($pTitle) ?></a></h4>
                              <span>/ <?= e($pYear) ?></span>
                           </div>
                           <div class="px-project-thumb">
                              <a href="<?= e($pSlug) ?>">
                                 <div class="ripple-image">
                                    <img src="<?= e($pCover) ?>" alt="<?= e($pTitle) ?>" loading="lazy" decoding="async">
                                 </div>
                              </a>
                           </div>
                        </div>
                     </div>
                     <?php endforeach;
                     } else {
                        $homeProjects = array_slice($projList, 0, 9);
                        foreach ($homeProjects as $proj):
                           $pTitle  = $proj['cardTitle'] ?? $proj['name'] ?? '';
                           $pSlug   = projectUrl($proj, $currentLang);
                           $pCover  = $proj['cover'] ?? '';
                           $pYear   = $proj['year'] ?? '2026';
                     ?>
                     <div class="col-lg-4 col-md-6">
                        <div class="px-project-item mb-20">
                           <div class="px-project-content d-flex align-items-center justify-content-between">
                              <h4 class="px-project-title"><a href="<?= e($pSlug) ?>"><?= e($pTitle) ?></a></h4>
                              <span>/ <?= e($pYear) ?></span>
                           </div>
                           <div class="px-project-thumb">
                              <a href="<?= e($pSlug) ?>">
                                 <div class="ripple-image">
                                    <img src="<?= e($pCover) ?>" alt="<?= e($pTitle) ?>" loading="lazy" decoding="async">
                                 </div>
                              </a>
                           </div>
                        </div>
                     </div>
                     <?php endforeach;
                     } ?>
                  </div>
               </div>
            </div>
            <!-- project area end -->

            <!-- brand area start -->
            <div class="px-brand-area brand-skew-anim pb-160">
               <div class="container container-1550">
                  <div class="row">
                     <div class="col-xl-3">
                        <div class="px-brand-subtitle-box mb-40">
                           <span class="px-section-subtitle">
                              <i>
                                 <svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M5 1V9M1 5H9" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                 </svg>
                              </i>
                              <?= e($hBrand['subtitle'] ?? "People we're proud to work with") ?>
                           </span>
                        </div>
                     </div>
                  </div>
                  <div class="row gx-5 px-brand-row-5">
                     <?php if ($brandLogos): ?>
                        <?php foreach ($brandLogos as $i => $logo):
                           $logoSrc = is_array($logo) ? ($logo['src'] ?? '') : $logo;
                           $logoAlt = is_array($logo) ? ($logo['alt'] ?? 'Partner ' . ($i + 1)) : 'Partner ' . ($i + 1);
                        ?>
                     <div class="col-xl-2 col-lg-4 col-md-6 col-sm-6">
                        <div class="px-brand-item">
                           <img src="<?= e($logoSrc) ?>" alt="<?= e($logoAlt) ?>" loading="lazy" decoding="async">
                        </div>
                     </div>
                        <?php endforeach; ?>
                     <?php else: ?>
                     <?php
                     $defaultLogos = [
                        '102-.png','128-.png','163-.png','237-.png','367-.png',
                        '386-.png','423-.png','429-.png','431-.png','479-.png',
                        '717-.png','729-.png','768-.png','794-.png','988-.png',
                     ];
                     foreach ($defaultLogos as $i => $logo):
                     ?>
                     <div class="col-xl-2 col-lg-4 col-md-6 col-sm-6">
                        <div class="px-brand-item">
                           <img src="assets/img/partner-logo/<?= e($logo) ?>" alt="Partner <?= $i + 1 ?>" loading="lazy" decoding="async">
                        </div>
                     </div>
                     <?php endforeach; ?>
                     <?php endif; ?>
                  </div>
               </div>
            </div>
            <!-- brand area end -->

            <!-- indiesync area start -->
            <div id="indiesync" class="px-indiesync-area pt-120 pb-120" data-bg-color="#1C1D20">
               <div class="container container-1550">
                  <div class="row align-items-center g-60">

                     <!-- Left: Text -->
                     <div class="col-xl-5 col-lg-6">
                        <div class="px-indiesync-content">
                           <span class="px-section-subtitle">
                              <i>
                                 <svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M5 1V9M1 5H9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                 </svg>
                              </i>
                              <?= e($hIndie['subtitle'] ?? 'Indie Program') ?>
                           </span>
                           <div class="px-indiesync-logo-wrap">
                              <img src="<?= e($hIndie['logo'] ?? 'assets/img/indie-sync/indie-sync-logo.png') ?>" alt="IndieSync" class="px-indiesync-logo" loading="lazy" decoding="async">
                           </div>
                           <p class="px-indiesync-desc">
                              <?= e($hIndie['desc'] ?? $indiesync['hero']['text'] ?? 'We know the challenges indie studios face — tight budgets, tiny teams, and big ambitions. IndieSync is our dedicated program built for indie developers who deserve AAA-quality localization without the enterprise price tag.') ?>
                           </p>
                           <?php
                           $indieFeatures = !empty($hIndie['features']) ? nl2items($hIndie['features']) : nl2items($indiesync['homeFeatures'] ?? '');
                           if (!$indieFeatures) {
                              $indieFeatures = [
                                 'Flexible pricing for indie studios',
                                 'Dedicated indie-specialist team',
                                 'Turkish & multi-language support',
                                 'Steam & console platform-ready',
                              ];
                           }
                           ?>
                           <ul class="px-indiesync-features">
                              <?php foreach ($indieFeatures as $feat): ?>
                              <li>
                                 <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                                 <?= e($feat) ?>
                              </li>
                              <?php endforeach; ?>
                           </ul>
                           <a href="<?= e(navUrl('indiesync', $currentLang)) ?>" class="px-btn-black px-indiesync-cta"><?= e($hIndie['ctaText'] ?? 'Explore IndieSync') ?></a>
                        </div>
                     </div>

                     <!-- Right: Game Grid -->
                     <div class="col-xl-7 col-lg-6">
                        <div class="px-indiegrid">
                           <?php
                           $indieGames = !empty($hIndie['games']) ? $hIndie['games'] : array_slice($indieProjects, 0, 5);
                           // indiesync id eşlemesi
                           $_iById = [];
                           foreach ($indieProjects as $_ip) { $_iById[$_ip['id'] ?? ''] = $_ip; }
                           foreach ($indieGames as $ig):
                              if (isset($ig['cover'])) {
                                 $igImg  = imgSrc($ig['cover'] ?? '', $ig['imageSrc'] ?? '');
                                 $igHref = indiesyncUrl($ig, $currentLang);
                                 $igAlt  = $ig['cardTitle'] ?? $ig['name'] ?? 'IndieSync Game';
                              } else {
                                 $igImg  = !empty($ig['imgSrc']) ? $ig['imgSrc'] : ($ig['img'] ?? '');
                                 // Eski ?id= veya .html formatını SEO URL'ye dönüştür
                                 $igHref = navUrl('indiesync', $currentLang);
                                 if (!empty($ig['href'])) {
                                     if (preg_match('/indiesync-detail\?id=([^&]+)/', $ig['href'], $_m)) {
                                         $iid = urldecode($_m[1]);
                                         if (!empty($_iById[$iid])) $igHref = indiesyncUrl($_iById[$iid], $currentLang);
                                     } elseif (preg_match('#^indiesync-detail\.html$#', $ig['href'])) {
                                         $igHref = navUrl('indiesync', $currentLang);
                                     } elseif (strpos($ig['href'], 'http') !== 0) {
                                         $igHref = resolveLink($ig['href']);
                                     }
                                 }
                                 $igAlt  = 'IndieSync Game';
                              }
                           ?>
                           <a href="<?= e($igHref) ?>" class="px-indiegrid-card">
                              <img src="<?= e($igImg) ?>" alt="<?= e($igAlt) ?>" loading="lazy" decoding="async">
                              <div class="px-indiegrid-overlay"></div>
                           </a>
                           <?php endforeach; ?>
                           <a href="<?= e(navUrl('indiesync', $currentLang)) ?>" class="px-indiegrid-card px-indiegrid-cta">
                              <span><?= e($hIndie['moreText'] ?? '+More Games') ?></span>
                           </a>
                        </div>
                     </div>

                  </div>
               </div>
            </div>
            <!-- indiesync area end -->

            <!-- blog area start -->
            <?php if (!empty($featuredPosts)): ?>
            <div class="px-blog-area blog-skew-anim pt-120 pb-120">
               <div class="container container-1550">
                  <div class="px-blog-title-wrap mb-60">
                     <div class="row">
                        <div class="col-xl-3">
                           <div class="px-blog-subtitle-box pt-40">
                              <span class="px-section-subtitle">
                                 <i>
                                    <svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                       <path d="M5 1V9M1 5H9" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                 </i>
                                 <?= e($hBlog['subtitle'] ?? 'Sharing our experience') ?>
                              </span>
                           </div>
                        </div>
                        <div class="col-xl-9">
                           <div class="px-blog-title-box d-flex justify-content-between align-items-center">
                              <h3 class="px-section-title mb-0 text-effect"><?= e($hBlog['title'] ?? 'Blog') ?></h3>
                              <a class="px-btn-black" href="<?= e(navUrl('blog', $currentLang)) ?>"><?= e($hBlog['viewAllText'] ?? 'View All') ?></a>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="px-blog-slider-wrap">
                     <div class="swiper-button-prev px-blog-prev" aria-label="<?= e(uiLabel('prev')) ?>"><i class="fa-light fa-chevron-left"></i></div>
                     <div class="swiper swiper-container px-blog-slider">
                        <div class="swiper-wrapper">
                     <?php foreach ($featuredPosts as $bp):
                        $bpId    = $bp['id'] ?? '';
                        $bpTitle = trim($bp['title'] ?? '');
                        if ($bpTitle === '') continue;
                        $bpCat   = $bp['category'] ?? '';
                        $bpDate  = $bp['date'] ?? '';
                        $bpImg   = imgSrc($bp['image'] ?? '', $bp['imageSrc'] ?? '');
                        $bpSlug  = blogUrl($bp, $currentLang);
                     ?>
                           <div class="swiper-slide">
                              <div class="px-blog-item px-blog-item--slide">
                                 <a href="<?= e($bpSlug) ?>">
                                    <div class="px-blog-thumb ripple-image">
                                       <img src="<?= e($bpImg) ?>" alt="<?= e($bpTitle) ?>" loading="lazy" decoding="async">
                                    </div>
                                 </a>
                                 <div class="px-blog-content">
                                    <span class="px-blog-category"><?= e($bpCat) ?></span>
                                    <h4 class="px-blog-title"><a href="<?= e($bpSlug) ?>"><?= e($bpTitle) ?></a></h4>
                                    <span class="px-blog-meta"><?= e($bpDate) ?></span>
                                 </div>
                              </div>
                           </div>
                     <?php endforeach; ?>
                        </div>
                        <div class="swiper-pagination px-blog-pagination"></div>
                     </div>
                     <div class="swiper-button-next px-blog-next" aria-label="<?= e(uiLabel('next')) ?>"><i class="fa-light fa-chevron-right"></i></div>
                  </div>
               </div>
            </div>
            <!-- blog area end -->
            <?php endif; ?>

            <!-- testimonials area start -->
            <div class="px-testimonials-area pt-120 pb-60">
               <div class="container container-1550">

                  <!-- Header -->
                  <div class="px-testimonials-header mb-80">
                     <h3 class="px-section-title mb-0 text-effect"><?= e($testi['sectionTitle'] ?? 'Testimonials') ?></h3>
                  </div>

                  <!-- Testimonials slider -->
                  <div class="px-testi-slider-wrap">
                     <div class="swiper-button-prev px-testi-prev"></div>
                     <div class="swiper-container px-testi-slider mb-60">
                     <div class="swiper-wrapper">

                        <?php if ($testiSlides): ?>
                        <?php foreach ($testiSlides as $slide):
                           $quoteText  = $slide['quote'] ?? '';
                           $quoteLink  = $slide['quoteLink'] ?? '#';
                           $company    = $slide['source'] ?? $slide['company'] ?? '';
                           $gameTag    = $slide['gameTag'] ?? '';
                           $slideImg   = imgSrc($slide['image'] ?? '', $slide['imageSrc'] ?? '');
                           $slideHref  = resolveTestimonialLink($slide['imageLink'] ?? $slide['projectLink'] ?? '#', $projList, $currentLang);
                        ?>
                        <div class="swiper-slide">
                           <div class="px-testi-featured">
                              <div class="px-testi-featured-quote">
                                 <svg class="px-testi-quote-icon" width="64" height="48" viewBox="0 0 64 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M0 48V29.3333C0 13.3333 9.06667 4.26667 27.2 0L30.4 5.86667C22.4 7.46667 16.5333 11.4667 12.8 17.8667C11.2 20.5333 10.4 23.2 10.4 25.8667H22.4V48H0ZM34 48V29.3333C34 13.3333 43.0667 4.26667 61.2 0L64 5.86667C56 7.46667 50.1333 11.4667 46.4 17.8667C44.8 20.5333 44 23.2 44 25.8667H56V48H34Z" fill="#dc2626" opacity="0.25"/>
                                 </svg>
                                 <blockquote class="px-testi-featured-text"><a href="<?= e($quoteLink) ?>" target="_blank" rel="noopener noreferrer" class="px-testi-quote-link">"<?= e($quoteText) ?>"</a></blockquote>
                                 <div class="px-testi-featured-author">
                                    <div class="px-testi-author-info">
                                       <span class="px-testi-company"><?= e($company) ?></span>
                                       <div class="px-testi-game-tag"><?= e($gameTag) ?></div>
                                    </div>
                                 </div>
                                 <svg class="px-testi-quote-icon px-testi-quote-icon--bottom" width="64" height="48" viewBox="0 0 64 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M0 48V29.3333C0 13.3333 9.06667 4.26667 27.2 0L30.4 5.86667C22.4 7.46667 16.5333 11.4667 12.8 17.8667C11.2 20.5333 10.4 23.2 10.4 25.8667H22.4V48H0ZM34 48V29.3333C34 13.3333 43.0667 4.26667 61.2 0L64 5.86667C56 7.46667 50.1333 11.4667 46.4 17.8667C44.8 20.5333 44 23.2 44 25.8667H56V48H34Z" fill="#dc2626" opacity="0.25"/>
                                 </svg>
                              </div>
                              <a href="<?= e($slideHref) ?>" class="px-testi-featured-img">
                                 <img src="<?= e($slideImg) ?>" alt="<?= e($gameTag) ?>" loading="lazy" decoding="async">
                                 <div class="px-testi-featured-img-overlay"></div>
                              </a>
                           </div>
                        </div>
                        <?php endforeach; ?>
                        <?php else: ?>
                        <!-- Fallback: static testimonials -->
                        <div class="swiper-slide">
                           <div class="px-testi-featured">
                              <div class="px-testi-featured-quote">
                                 <svg class="px-testi-quote-icon" width="64" height="48" viewBox="0 0 64 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M0 48V29.3333C0 13.3333 9.06667 4.26667 27.2 0L30.4 5.86667C22.4 7.46667 16.5333 11.4667 12.8 17.8667C11.2 20.5333 10.4 23.2 10.4 25.8667H22.4V48H0ZM34 48V29.3333C34 13.3333 43.0667 4.26667 61.2 0L64 5.86667C56 7.46667 50.1333 11.4667 46.4 17.8667C44.8 20.5333 44 23.2 44 25.8667H56V48H34Z" fill="#dc2626" opacity="0.25"/>
                                 </svg>
                                 <blockquote class="px-testi-featured-text"><a href="https://tr.ign.com/stalker-2-heart-of-chernobyl/126560/review/stalker-2-heart-of-chornobyl-inceleme" target="_blank" rel="noopener noreferrer" class="px-testi-quote-link">"As if the Turkish subtitle support was not enough, the fact that these subtitles were written in an exceptionally enjoyable tone has been a massive plus for Stalker 2. Throughout the game, I've played both in English and Turkish, but I didn't get that much of a kick out of the English subtitles compared to the Turkish."</a></blockquote>
                                 <div class="px-testi-featured-author">
                                    <div class="px-testi-author-info">
                                       <span class="px-testi-company">IGN Türkiye</span>
                                       <div class="px-testi-game-tag">S.T.A.L.K.E.R. 2: Heart of Chornobyl</div>
                                    </div>
                                 </div>
                                 <svg class="px-testi-quote-icon px-testi-quote-icon--bottom" width="64" height="48" viewBox="0 0 64 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M0 48V29.3333C0 13.3333 9.06667 4.26667 27.2 0L30.4 5.86667C22.4 7.46667 16.5333 11.4667 12.8 17.8667C11.2 20.5333 10.4 23.2 10.4 25.8667H22.4V48H0ZM34 48V29.3333C34 13.3333 43.0667 4.26667 61.2 0L64 5.86667C56 7.46667 50.1333 11.4667 46.4 17.8667C44.8 20.5333 44 23.2 44 25.8667H56V48H34Z" fill="#dc2626" opacity="0.25"/>
                                 </svg>
                              </div>
                              <a href="<?= e(resolveLink('projects/s-t-a-l-k-e-r-2-heart-of-chornobyl')) ?>" class="px-testi-featured-img">
                                 <img src="assets/img/projects-image/786-s.t.a.l.k.e.r.-2-heart-of-chornobyl.jpeg" alt="S.T.A.L.K.E.R. 2" loading="lazy" decoding="async">
                                 <div class="px-testi-featured-img-overlay"></div>
                              </a>
                           </div>
                        </div>

                        <div class="swiper-slide">
                           <div class="px-testi-featured">
                              <div class="px-testi-featured-quote">
                                 <svg class="px-testi-quote-icon" width="64" height="48" viewBox="0 0 64 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M0 48V29.3333C0 13.3333 9.06667 4.26667 27.2 0L30.4 5.86667C22.4 7.46667 16.5333 11.4667 12.8 17.8667C11.2 20.5333 10.4 23.2 10.4 25.8667H22.4V48H0ZM34 48V29.3333C34 13.3333 43.0667 4.26667 61.2 0L64 5.86667C56 7.46667 50.1333 11.4667 46.4 17.8667C44.8 20.5333 44 23.2 44 25.8667H56V48H34Z" fill="#dc2626" opacity="0.25"/>
                                 </svg>
                                 <blockquote class="px-testi-featured-text"><a href="https://www.merlininkazani.com/cyberpunk-2077-pc-inceleme-114778-inceleme" target="_blank" rel="noopener noreferrer" class="px-testi-quote-link">"I also want to talk about the Turkish Localization. Playing a game in this scale in Turkish really amplifies the fun and localizations are really good, it looks like they thought of every detail."</a></blockquote>
                                 <div class="px-testi-featured-author">
                                    <div class="px-testi-author-info">
                                       <span class="px-testi-company">Merlin'in Kazanı</span>
                                       <div class="px-testi-game-tag">Cyberpunk 2077</div>
                                    </div>
                                 </div>
                                 <svg class="px-testi-quote-icon px-testi-quote-icon--bottom" width="64" height="48" viewBox="0 0 64 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M0 48V29.3333C0 13.3333 9.06667 4.26667 27.2 0L30.4 5.86667C22.4 7.46667 16.5333 11.4667 12.8 17.8667C11.2 20.5333 10.4 23.2 10.4 25.8667H22.4V48H0ZM34 48V29.3333C34 13.3333 43.0667 4.26667 61.2 0L64 5.86667C56 7.46667 50.1333 11.4667 46.4 17.8667C44.8 20.5333 44 23.2 44 25.8667H56V48H34Z" fill="#dc2626" opacity="0.25"/>
                                 </svg>
                              </div>
                              <a href="<?= e(resolveLink('projects/cyberpunk-2077-ultimate-edition')) ?>" class="px-testi-featured-img">
                                 <img src="assets/img/projects/940-cyberpunk-2077-ultimate-edition.jpeg" alt="Cyberpunk 2077" loading="lazy" decoding="async">
                                 <div class="px-testi-featured-img-overlay"></div>
                              </a>
                           </div>
                        </div>

                        <div class="swiper-slide">
                           <div class="px-testi-featured">
                              <div class="px-testi-featured-quote">
                                 <svg class="px-testi-quote-icon" width="64" height="48" viewBox="0 0 64 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M0 48V29.3333C0 13.3333 9.06667 4.26667 27.2 0L30.4 5.86667C22.4 7.46667 16.5333 11.4667 12.8 17.8667C11.2 20.5333 10.4 23.2 10.4 25.8667H22.4V48H0ZM34 48V29.3333C34 13.3333 43.0667 4.26667 61.2 0L64 5.86667C56 7.46667 50.1333 11.4667 46.4 17.8667C44.8 20.5333 44 23.2 44 25.8667H56V48H34Z" fill="#dc2626" opacity="0.25"/>
                                 </svg>
                                 <blockquote class="px-testi-featured-text"><a href="https://arabhardware.net/reviews/stalker-2-heart-of-chornobyl-game-review" target="_blank" rel="noopener noreferrer" class="px-testi-quote-link">"A tip: Try the game using the Ukrainian language instead of English because the voice acting is better and is the original, also don't worry, the game is fully translated into Arabic for texts and menus and the translation here is flawless and will make you understand the story without any trouble. Pros: The game supports Arabic translation of text and menus and the translation itself is excellent."</a></blockquote>
                                 <div class="px-testi-featured-author">
                                    <div class="px-testi-author-info">
                                       <span class="px-testi-company">Arab Hardware</span>
                                       <div class="px-testi-game-tag">S.T.A.L.K.E.R. 2: Heart of Chornobyl</div>
                                    </div>
                                 </div>
                                 <svg class="px-testi-quote-icon px-testi-quote-icon--bottom" width="64" height="48" viewBox="0 0 64 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M0 48V29.3333C0 13.3333 9.06667 4.26667 27.2 0L30.4 5.86667C22.4 7.46667 16.5333 11.4667 12.8 17.8667C11.2 20.5333 10.4 23.2 10.4 25.8667H22.4V48H0ZM34 48V29.3333C34 13.3333 43.0667 4.26667 61.2 0L64 5.86667C56 7.46667 50.1333 11.4667 46.4 17.8667C44.8 20.5333 44 23.2 44 25.8667H56V48H34Z" fill="#dc2626" opacity="0.25"/>
                                 </svg>
                              </div>
                              <a href="<?= e(resolveLink('projects/s-t-a-l-k-e-r-2-heart-of-chornobyl')) ?>" class="px-testi-featured-img">
                                 <img src="assets/img/projects-image/786-s.t.a.l.k.e.r.-2-heart-of-chornobyl.jpeg" alt="S.T.A.L.K.E.R. 2" loading="lazy" decoding="async">
                                 <div class="px-testi-featured-img-overlay"></div>
                              </a>
                           </div>
                        </div>

                        <div class="swiper-slide">
                           <div class="px-testi-featured">
                              <div class="px-testi-featured-quote">
                                 <svg class="px-testi-quote-icon" width="64" height="48" viewBox="0 0 64 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M0 48V29.3333C0 13.3333 9.06667 4.26667 27.2 0L30.4 5.86667C22.4 7.46667 16.5333 11.4667 12.8 17.8667C11.2 20.5333 10.4 23.2 10.4 25.8667H22.4V48H0ZM34 48V29.3333C34 13.3333 43.0667 4.26667 61.2 0L64 5.86667C56 7.46667 50.1333 11.4667 46.4 17.8667C44.8 20.5333 44 23.2 44 25.8667H56V48H34Z" fill="#dc2626" opacity="0.25"/>
                                 </svg>
                                 <blockquote class="px-testi-featured-text"><a href="https://www.true-gaming.net/home/555576/prince-of-persoa-the-lost-crown/" target="_blank" rel="noopener noreferrer" class="px-testi-quote-link">"The localization has provided an excellent level, similar to most Ubisoft games in recent years. The use of eloquent Arabic language was on point and it was easy to understand the story and events accurately using translation. It bothers me when games fail to successfully convey the game experience in Arabic, which fortunately did not happen here."</a></blockquote>
                                 <div class="px-testi-featured-author">
                                    <div class="px-testi-author-info">
                                       <span class="px-testi-company">True Gaming</span>
                                       <div class="px-testi-game-tag">Prince of Persia: The Lost Crown</div>
                                    </div>
                                 </div>
                                 <svg class="px-testi-quote-icon px-testi-quote-icon--bottom" width="64" height="48" viewBox="0 0 64 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M0 48V29.3333C0 13.3333 9.06667 4.26667 27.2 0L30.4 5.86667C22.4 7.46667 16.5333 11.4667 12.8 17.8667C11.2 20.5333 10.4 23.2 10.4 25.8667H22.4V48H0ZM34 48V29.3333C34 13.3333 43.0667 4.26667 61.2 0L64 5.86667C56 7.46667 50.1333 11.4667 46.4 17.8667C44.8 20.5333 44 23.2 44 25.8667H56V48H34Z" fill="#dc2626" opacity="0.25"/>
                                 </svg>
                              </div>
                              <a href="<?= e(resolveLink('projects/prince-of-persia-the-lost-crown')) ?>" class="px-testi-featured-img">
                                 <img src="assets/img/projects-image/144-prince-of-persia-the-lost-crown.jpeg" alt="Prince of Persia: The Lost Crown" loading="lazy" decoding="async">
                                 <div class="px-testi-featured-img-overlay"></div>
                              </a>
                           </div>
                        </div>
                        <?php endif; ?>

                     </div>
                     <div class="swiper-pagination px-testi-pagination"></div>
                  </div>
                     <div class="swiper-button-next px-testi-next"></div>
                  </div>

               </div>
            </div>
            <!-- testimonials area end -->

         </main>

         <footer data-bg-color="#1C1D20">
<?php require_once __DIR__ . '/includes/footer.php'; ?>
<script>
/* Accordion açılınca/kapanınca sayfa zıplamasını önle */
(function(){
    var acc = document.getElementById('accordionExample');
    if (!acc) return;

    /* Kapanırken: kapanan öğenin üzerindeki içerik yükseklik kaybı → scroll'u telafi et */
    acc.addEventListener('hide.bs.collapse', function(e) {
        var btn = acc.querySelector('[data-bs-target="#' + e.target.id + '"]');
        if (!btn) return;
        var y0 = window.pageYOffset;
        var r0 = btn.getBoundingClientRect().top;
        e.target.addEventListener('hidden.bs.collapse', function h(){
            var diff = btn.getBoundingClientRect().top - r0;
            if (diff !== 0) window.scrollTo({top: y0 + diff, behavior: 'instant'});
            e.target.removeEventListener('hidden.bs.collapse', h);
        });
    });

    /* Açılırken: viewport'u koru — içerik altına uzansa da yukarı zıplamasın */
    acc.addEventListener('show.bs.collapse', function(e) {
        var btn = acc.querySelector('[data-bs-target="#' + e.target.id + '"]');
        if (!btn) return;
        var y0 = window.pageYOffset;
        var r0 = btn.getBoundingClientRect().top;
        e.target.addEventListener('shown.bs.collapse', function h(){
            var diff = btn.getBoundingClientRect().top - r0;
            if (diff !== 0) window.scrollTo({top: y0 + diff, behavior: 'instant'});
            e.target.removeEventListener('shown.bs.collapse', h);
        });
    });
})();
</script>
