<?php
require_once __DIR__ . '/includes/functions.php';
if (!defined('PAGE_PATH')) define('PAGE_PATH', '/indiesync');
$pageSlug  = 'indiesync';
// $loaderMsg tanımlanmıyor; header.php DB'den dile özel değeri okur

setPublicCache();

$data        = getSection('indiesync');
$hero        = $data['hero'] ?? [];
$projects    = $data['projects'] ?? [];
$moreBtnText = $data['moreBtnText'] ?? 'More Indie Games';
$ctaText     = (isset($data['ctaText']) && $data['ctaText'] !== '') ? $data['ctaText'] : 'Get a Free Quote';
$lang        = currentLang();

/* Features Strip — 4 item */
$defaultFeatures = [
    ['title' => 'Flexible Pricing',         'desc' => 'Indie-friendly rates without compromising on quality or coverage.'],
    ['title' => 'Dedicated Team',           'desc' => 'Indie-specialist translators and testers assigned to your project.'],
    ['title' => 'Turkish & Multi-Language', 'desc' => 'Native Turkish support plus multi-language expansion options.'],
    ['title' => 'Platform-Ready',           'desc' => 'Steam, console, and mobile — certified and compliant on every platform.'],
];
$rawFeatures = isset($data['features']) && is_array($data['features']) ? $data['features'] : [];
$features = [];
for ($fi = 0; $fi < 4; $fi++) {
    $rf = $rawFeatures[$fi] ?? [];
    $features[] = [
        'title' => ($rf['title'] ?? '') !== '' ? $rf['title'] : $defaultFeatures[$fi]['title'],
        'desc'  => ($rf['desc']  ?? '') !== '' ? $rf['desc']  : $defaultFeatures[$fi]['desc'],
    ];
}

/* About the Program */
$defaultAboutItems = [
    ['title' => 'Native Turkish Team', 'desc' => 'Every translator and tester is a native Turkish speaker who actually plays games.'],
    ['title' => 'Voice-Over Option',   'desc' => 'Full Turkish voice acting with professional studio recording at indie-friendly rates.'],
    ['title' => 'Localization QA',     'desc' => 'Functional and linguistic testing included. We catch the bugs before your players do.'],
    ['title' => 'Fast Turnaround',     'desc' => 'Agile workflows so your game ships Turkish on day one. We respect your launch window.'],
];
$ab = isset($data['about']) && is_array($data['about']) ? $data['about'] : [];
$aboutLabel   = ($ab['label']   ?? '') !== '' ? $ab['label']   : 'About the Program';
$aboutTitle   = ($ab['title']   ?? '') !== '' ? $ab['title']   : 'Built for indie studios. Priced for them too.';
$aboutDesc    = ($ab['desc']    ?? '') !== '' ? $ab['desc']    : 'We started IndieSync because we love indie games — and because we know how brutal the localization market can be for small studios. IndieSync gives you the same quality AAA publishers get, on a budget that actually makes sense for your game.';
$aboutBtn     = ($ab['btnText'] ?? '') !== '' ? $ab['btnText'] : 'Join IndieSync →';
$rawAboutItems = isset($ab['items']) && is_array($ab['items']) ? $ab['items'] : [];
$aboutItems = [];
for ($ai = 0; $ai < 4; $ai++) {
    $ri = $rawAboutItems[$ai] ?? [];
    $aboutItems[] = [
        'title' => ($ri['title'] ?? '') !== '' ? $ri['title'] : $defaultAboutItems[$ai]['title'],
        'desc'  => ($ri['desc']  ?? '') !== '' ? $ri['desc']  : $defaultAboutItems[$ai]['desc'],
    ];
}

$breadcrumbs = [['Home', '/'], ['IndieSync', '/indiesync']];
require_once __DIR__ . '/includes/header.php';
?>

            <!-- hero area start -->
            <div id="top" class="pf-hero-area pf-hero-ptb pf-hero-indiesync">
               <div class="container container-1870">
                  <div class="row align-items-end g-4">
                     <div class="col-xl-6 col-lg-6">
                        <div class="pf-hero-content">
                           <div class="mb-25">
                              <img src="assets/img/indie-sync/indie-sync-logo.png" alt="IndieSync" class="pf-hero-indiesync-logo">
                           </div>
                           <p><?= e($hero['text'] ?? 'AAA-quality Turkish localization for indie developers — without the enterprise price tag. Flexible deals, a dedicated team, and real passion for indie games.') ?></p>
                        </div>
                     </div>
                     <div class="col-xl-6 col-lg-6 d-flex justify-content-center align-items-end">
                        <div class="pf-hero-stats-wrap d-flex gap-3 align-items-stretch">
                           <?php $stat1 = $hero['stat1'] ?? ['num' => '50+', 'label' => 'Indie Titles']; ?>
                           <div class="pf-hero-stats-box">
                              <span class="pf-stats-num"><?= e($stat1['num'] ?? '') ?></span>
                              <span class="pf-stats-label"><?= e($stat1['label'] ?? '') ?></span>
                           </div>
                           <?php $stat2 = $hero['stat2'] ?? ['num' => '2019', 'label' => 'Program Start']; ?>
                           <div class="pf-hero-stats-box">
                              <span class="pf-stats-num"><?= e($stat2['num'] ?? '') ?></span>
                              <span class="pf-stats-label"><?= e($stat2['label'] ?? '') ?></span>
                           </div>
                           <?php $stat3 = $hero['stat3'] ?? ['num' => 'TR', 'label' => 'Native Team']; ?>
                           <div class="pf-hero-stats-box">
                              <span class="pf-stats-num"><?= e($stat3['num'] ?? '') ?></span>
                              <span class="pf-stats-label"><?= e($stat3['label'] ?? '') ?></span>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <!-- hero area end -->

            <!-- features strip -->
            <div class="px-pd-2-step-ptb px-pd-style pb-60 pt-60" data-bg-color="#141518">
               <div class="container container-1870">
                  <div class="row gx-5">
                     <?php foreach ($features as $feat): ?>
                     <div class="col-lg-3 col-md-6 mb-20">
                        <div class="px-pd-2-step-item">
                           <h4 class="px-pd-2-step-item-title"><?= e($feat['title']) ?></h4>
                           <span><?= e($feat['desc']) ?></span>
                        </div>
                     </div>
                     <?php endforeach; ?>
                  </div>
               </div>
            </div>
            <!-- features strip end -->

            <!-- project area start -->
            <div class="px-project-3-area px-orange-style pt-60 pb-20">
               <div class="container container-1550">
                  <div class="row gx-20" id="indiesync-grid">
                     <?php foreach ($projects as $i => $project):
                        $isHidden = $i >= 6;
                        $slug  = indiesyncUrl($project, $lang);
                        $cats  = $project['categories'] ?? [];
                        $title = $project['cardTitle'] ?? $project['name'] ?? '';
                        $cover = projectCoverUrl($project);
                        $year  = $project['detail']['year'] ?? ($project['year'] ?? '');
                        $label = $year ? '/ ' . $year : (count($cats) ? $cats[0] : '');
                     ?>
                     <div class="col-lg-4 col-md-6<?php if ($isHidden): ?> pf-project-hidden<?php endif; ?>"<?php if ($isHidden): ?> style="display:none;"<?php endif; ?>>
                        <div class="px-project-item">
                           <div class="px-project-content d-flex align-items-center justify-content-between">
                              <h4 class="px-project-title"><a href="<?= e($slug) ?>"><?= e($title) ?></a></h4>
                              <span><?= e($label) ?></span>
                           </div>
                           <div class="px-project-thumb">
                              <a href="<?= e($slug) ?>">
                                 <div class="ripple-image ripple-image--no-fx">
                                    <img src="<?= e($cover) ?>" alt="<?= e($title) ?>" loading="lazy" decoding="async">
                                 </div>
                              </a>
                           </div>
                        </div>
                     </div>
                     <?php endforeach; ?>
                  </div>
               </div>
            </div>
            <?php if (count($projects) > 6): ?>
            <!-- MORE button -->
            <div class="pf-load-more-wrap" id="pf-load-more-wrap">
               <button class="pf-load-more-btn" id="pf-load-more-btn">
                  <?= e($moreBtnText) ?>
                  <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                     <path d="M6 1V11M1 6H11" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                  </svg>
               </button>
            </div>
            <?php endif; ?>
            <!-- project area end -->

            <script>
            (function() {
               var btn = document.getElementById('pf-load-more-btn');
               var wrap = document.getElementById('pf-load-more-wrap');
               if (!btn) return;
               btn.addEventListener('click', function() {
                  var hidden = document.querySelectorAll('.pf-project-hidden');
                  var shown = 0;
                  for (var i = 0; i < hidden.length && shown < 6; i++) {
                     hidden[i].style.display = '';
                     hidden[i].classList.remove('pf-project-hidden');
                     shown++;
                  }
                  if (document.querySelectorAll('.pf-project-hidden').length === 0) {
                     wrap.style.display = 'none';
                  }
               });
            })();
            </script>

            <!-- about the program -->
            <div class="px-pd-2-step-ptb px-pd-style pt-100 pb-100" data-bg-color="#141518">
               <div class="container container-1230">
                  <div class="row align-items-center g-5">
                     <div class="col-lg-5">
                        <span class="px-section-subtitle white-style mb-20 d-block">
                           <i>
                              <svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <path d="M5 1V9M1 5H9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                              </svg>
                           </i>
                           <?= e($aboutLabel) ?>
                        </span>
                        <h3 class="px-pd-2-step-title mb-30"><?= e($aboutTitle) ?></h3>
                        <p class="px-pd-2-overview-wrap mb-40"><?= e($aboutDesc) ?></p>
                        <a href="<?= e(navUrl('contact', $lang)) ?>" class="px-btn-black"><?= e($aboutBtn) ?></a>
                     </div>
                     <div class="col-lg-7">
                        <div class="row g-3">
                           <?php foreach ($aboutItems as $aItem): ?>
                           <div class="col-6">
                              <div class="px-pd-2-step-item mb-0">
                                 <h4 class="px-pd-2-step-item-title"><?= e($aItem['title']) ?></h4>
                                 <span><?= e($aItem['desc']) ?></span>
                              </div>
                           </div>
                           <?php endforeach; ?>
                        </div>
                     </div>
                  </div>
               </div>
            </div>

            <!-- CTA -->
            <div class="px-pd-2-np-ptb px-pd-style pb-120">
               <div class="container container-1230">
                  <div class="row">
                     <div class="col-lg-12">
                        <div class="px-pd-2-np-content d-flex justify-content-center align-items-center flex-wrap">
                           <div class="tp_fade_anim" data-delay=".3" data-fade-from="top" data-ease="bounce">
                              <a href="<?= e(navUrl('contact', $lang)) ?>">
                                 <span>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="14" viewBox="0 0 13 14" fill="none">
                                       <path d="M0.250745 12.3137C0.250745 12.7279 0.586531 13.0637 1.00074 13.0637H7.75074C8.16496 13.0637 8.50074 12.7279 8.50074 12.3137C8.50074 11.8995 8.16496 11.5637 7.75074 11.5637L1.75074 11.5637L1.75074 5.56371C1.75074 5.14949 1.41496 4.81371 1.00074 4.81371C0.586531 4.81371 0.250745 5.14949 0.250745 5.56371V12.3137ZM12.3145 1L11.7841 0.46967L0.470415 11.7834L1.00074 12.3137L1.53107 12.844L12.8448 1.53033L12.3145 1Z" fill="currentColor"/>
                                    </svg>
                                 </span> <?= htmlspecialchars($ctaText) ?>
                              </a>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>

         </main>

         <footer data-bg-color="#1C1D20">
<?php require_once __DIR__ . '/includes/footer.php'; ?>
