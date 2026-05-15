<?php
require_once __DIR__ . '/includes/functions.php';
if (!defined('PAGE_PATH')) define('PAGE_PATH', '/about');
$pageSlug  = 'about';
// $loaderMsg tanımlanmıyor; header.php DB'den dile özel değeri okur

setPublicCache();

$aboutSections = getSections(['about', 'services']);
$about    = $aboutSections['about'] ?? [];
$services = $aboutSections['services'] ?? [];

$breadcrumbs = [['Home', '/'], ['About', '/about']];
require_once __DIR__ . '/includes/header.php';

$currentLang = currentLang();

/* ── About section shortcuts (admin'den gelir, yoksa fallback) ── */
$heroLine1    = $about['heroLine1']    ?? 'About';
$heroLine2    = $about['heroLine2']    ?? '23 Studios';
$subtitle     = $about['subtitle']    ?? 'About us';
$aboutImg     = imgSrc($about['image'] ?? '', $about['imageSrc'] ?? '');
$whatWeDoTitle= $about['whatWeDoTitle']      ?? 'What We Do';
$whatWeDoHL   = $about['whatWeDoHighlight']  ?? 'Turkish-first game localization — built around the culture, not just the language';
$whatWeDoDesc = $about['whatWeDoDesc']       ?? "23 Studios was founded with one conviction: Turkish players deserve games that feel native, not translated. We handle text, voice-over, cultural adaptation, and QA under one roof — so you never have to juggle multiple vendors.\n\n700+ titles shipped. Indie gems, console blockbusters, mobile hits. We know games because we play them — and we know Turkish because we live it.";
$ctaText      = $about['ctaText']     ?? 'More About Us';
$ctaLink      = $about['ctaLink']     ?? navUrl('about', $currentLang);
$quoteMain    = $about['quoteMain']   ?? '"We don\'t just translate games —';
$quoteSub     = $about['quoteSub']    ?? 'we rebuild them for Turkish players"';
$block1Title  = $about['block1Title'] ?? 'About Us';
$block1Desc   = $about['block1Desc']  ?? "We've been localizing games since 2009. Over 700 projects later, we work with studios like EA, Ubisoft, SEGA, CD Projekt RED, and Netflix. We handle everything: translation, voice-over, QA, project management.";
$block2Title  = $about['block2Title'] ?? 'People';
$block2Desc   = $about['block2Desc']  ?? "We have local partners in every region who deeply understand games, languages, and cultures. Our team genuinely loves games — that's not a marketing line, it's why we're good at this.";
$block3Title  = $about['block3Title'] ?? 'Tools';
$block3Desc   = $about['block3Desc']  ?? 'We use the best localization technology on the market — or build our own when needed. We automate everything that can be automated, keeping your project efficient and cost-effective.';
$portfolioTxt = $about['portfolioText'] ?? 'Portfolio';
$portfolioLnk = navUrl($about['portfolioLink'] ?? 'projects', $currentLang);
$solutionsLbl = $about['solutionsLabel'] ?? 'OUR SOLUTIONS';
$srvColLbl    = $about['serviceColLabel'] ?? 'Services';
$infoColLbl   = $about['infoColLabel']    ?? 'Info';

/* Stats */
$aboutStats = $about['stats'] ?? [
    ['end' => 700, 'suffix' => '+', 'label' => 'Localized game projects'],
    ['end' => 15,  'suffix' => '+', 'label' => 'Years of experience'],
    ['end' => 20,  'suffix' => '+', 'label' => 'Languages localized'],
    ['end' => 100, 'suffix' => '+', 'label' => 'Global partners & clients'],
];
$statDelays = ['.3', '.5', '.7', '.8'];

/* Marquee */
$marqueeItems = $about['marqueeItems'] ?? [
    'Making games speak Turkish',
    'Turkish-first localization studio',
];
$marqueeAll = array_merge($marqueeItems, $marqueeItems, $marqueeItems);

/* Service list on about page */
$aboutSrvList = $about['serviceItems'] ?? [];
if (!$aboutSrvList) {
    $aboutSrvList = array_map(function($s) {
        return ['title' => $s['title'] ?? '', 'info' => $s['tagline'] ?? ($s['p1'] ?? '')];
    }, $services['services'] ?? []);
}
if (!$aboutSrvList) {
    $aboutSrvList = [
        ['title' => 'Text Localization',      'info' => "We work in all language pairs — just send us the files, we'll handle the rest"],
        ['title' => 'Voice-Over Production',  'info' => 'Professional studio, talented actors, lipsync and sound design included'],
        ['title' => 'Localization QA',        'info' => 'We make translation, fonts, and layout work in harmony'],
        ['title' => 'Content Creation',       'info' => 'Store pages, trailers, social media — we make players care'],
        ['title' => 'Project Management',     'info' => 'Clear timelines, one point of contact, zero surprises from kickoff to delivery'],
        ['title' => 'Marketing Localization', 'info' => 'Trailers, store pages, ad copy — adapted so your launch lands in Turkish'],
        ['title' => 'Cultural Consultation',  'info' => 'Humour, idioms, and cultural nuance — so Turkish players feel every line'],
    ];
}
?>

            <!-- about hero start -->
            <div class="px-about-3-area px-inner-about-style pt-120 pb-150">
               <div class="container container-1750">
                  <div class="row">
                     <div class="col-xl-12">
                        <div class="px-about-3-text text-center">
                           <h2 class="px-about-3-bigtext px-about-3-bigtext--split">
                              <span class="px-about-top-line"><?= e($heroLine1) ?></span>
                              <span class="px-about-bottom-line"><?= e($heroLine2) ?></span>
                           </h2>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="container container-1550">
                  <?php $hasAboutImg = !empty($aboutImg); ?>
                  <div class="row align-items-stretch gx-40">
                     <?php if ($hasAboutImg): ?>
                     <div class="col-xl-5 d-flex flex-column">
                        <div class="px-about-3-subtitle-box mb-20">
                           <span class="px-section-subtitle"><?= e($subtitle) ?></span>
                        </div>
                        <div class="px-about-img-wrap">
                           <img src="<?= e($aboutImg) ?>" alt="<?= e($heroLine1 . ' ' . $heroLine2) ?>" class="w-100" style="border-radius:12px;object-fit:cover;max-height:480px;" loading="lazy" decoding="async">
                        </div>
                     </div>
                     <div class="col-xl-7">
                     <?php else: ?>
                     <div class="col-xl-12">
                     <?php endif; ?>
                        <div class="px-about-3-content">
                           <?php if (!$hasAboutImg): ?>
                           <div class="px-about-3-subtitle-box mb-20">
                              <span class="px-section-subtitle"><?= e($subtitle) ?></span>
                           </div>
                           <?php endif; ?>
                           <p>
                              <strong><?= e($whatWeDoTitle) ?></strong><br><br>
                              <span><?= e($whatWeDoHL) ?></span><br><br>
                              <?= nl2br(e($whatWeDoDesc)) ?>
                           </p>
                           <a class="px-btn-black" href="<?= e($ctaLink) ?>"><?= e($ctaText) ?></a>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <!-- about hero end -->

            <!-- about content start -->
            <div class="px-inner-about-1-style pt-120 pb-80">
               <div class="container container-1550">
                  <div class="row justify-content-center">
                     <div class="col-xl-10">
                        <div class="px-inner-about-1-top mb-55 px-fade-anim">
                           <p>
                              <span><?= e($quoteMain) ?><br><?= e($quoteSub) ?></span>
                           </p>
                        </div>
                        <div class="px-inner-about-1-content">
                           <div class="px-fade-anim">
                              <p class="mb-20">
                                 <strong><?= e($block1Title) ?></strong><br>
                                 <?= nl2br(e($block1Desc)) ?>
                              </p>
                           </div>
                           <div class="px-fade-anim">
                              <p class="fw-400 mb-40">
                                 <strong><?= e($block2Title) ?></strong><br>
                                 <?= nl2br(e($block2Desc)) ?><br><br>
                                 <strong><?= e($block3Title) ?></strong><br>
                                 <?= nl2br(e($block3Desc)) ?>
                              </p>
                           </div>
                           <div class="px-fade-anim px-inner-about-1-portfolio-wrap">
                              <a class="px-btn-black" href="<?= e($portfolioLnk) ?>"><?= e($portfolioTxt) ?></a>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <!-- about content end -->

            <!-- funfact area start -->
            <div class="ar-funfact-area px-funfact-inner-style pb-100 px-fade-anim">
               <div class="container">
                  <div class="row">
                     <?php foreach ($aboutStats as $si => $st): ?>
                     <div class="col-xl-3 col-lg-4 col-sm-6">
                        <div class="ar-funfact-item mb-45 tp_fade_anim" data-delay="<?= $statDelays[$si] ?? '.3' ?>">
                           <h4><i data-purecounter-duration="1" data-purecounter-end="<?= (int)($st['end'] ?? 0) ?>" class="purecounter">0</i><?= e($st['suffix'] ?? '+') ?></h4>
                           <span><?= e($st['label'] ?? '') ?></span>
                        </div>
                     </div>
                     <?php endforeach; ?>
                  </div>
               </div>
            </div>
            <!-- funfact area end -->

            <!-- marquee start -->
            <div class="px-text-inner-slider px-fade-anim">
               <div class="swiper-container px-text-7-active">
                  <div class="swiper-wrapper slide-transtion">
                     <?php foreach ($marqueeAll as $mTxt): ?>
                     <div class="swiper-slide">
                        <div class="px-hero-6-text">
                           <span><?= e($mTxt) ?></span>
                        </div>
                     </div>
                     <?php endforeach; ?>
                  </div>
               </div>
            </div>
            <!-- marquee end -->

            <!-- service list start -->
            <div class="aus-service-area pt-80 px-fade-anim">
               <div class="container container-1550">
                  <div class="row">
                     <div class="col-lg-4">
                        <div class="aus-service-subtitle-box">
                           <span class="px-section-subtitle"><?= e($solutionsLbl) ?></span>
                        </div>
                        <div class="aus-service-logo-collage">
                           <div class="aus-collage-card"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg><span>Text</span></div>
                           <div class="aus-collage-card"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><line x1="12" y1="19" x2="12" y2="23"/><line x1="8" y1="23" x2="16" y2="23"/></svg><span>Voice-Over</span></div>
                           <div class="aus-collage-card"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg><span>QA</span></div>
                           <div class="aus-collage-card"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg><span>Content</span></div>
                           <div class="aus-collage-card"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg><span>Marketing</span></div>
                           <div class="aus-collage-card"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg><span>Culture</span></div>
                        </div>
                     </div>
                     <div class="col-lg-8">
                        <div class="aus-service-content-wrap">
                           <div class="row">
                              <div class="col-sm-6"><div class="aus-service-content"><label class="pl-20"><?= e($srvColLbl) ?></label></div></div>
                              <div class="col-sm-6"><div class="aus-service-content"><label><?= e($infoColLbl) ?></label></div></div>
                           </div>
                           <?php foreach ($aboutSrvList as $svc): ?>
                           <div class="aus-service-item">
                              <div class="row">
                                 <div class="col-md-6">
                                    <div class="aus-service-content d-flex align-items-center">
                                       <h4><?= e($svc['title'] ?? '') ?></h4>
                                    </div>
                                 </div>
                                 <div class="col-md-6">
                                    <div class="aus-service-content">
                                       <p><?= nl2br(e($svc['info'] ?? '')) ?></p>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <?php endforeach; ?>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <!-- service list end -->

         </main>

         <footer data-bg-color="#1C1D20">
<?php require_once __DIR__ . '/includes/footer.php'; ?>
