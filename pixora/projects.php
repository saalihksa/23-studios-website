<?php
require_once __DIR__ . '/includes/functions.php';
if (!defined('PAGE_PATH')) define('PAGE_PATH', '/projects');
$pageSlug  = 'projects';
// $loaderMsg tanımlanmıyor; header.php DB'den dile özel değeri okur

setPublicCache();

$data       = getSection('projects');
$hero       = $data['hero'] ?? [];
$projects   = $data['projects'] ?? [];
$moreBtnText = $data['moreBtnText'] ?? 'More Projects';
$lang       = currentLang();

$breadcrumbs = [['Home', '/'], ['Projects', '/projects']];
require_once __DIR__ . '/includes/header.php';
?>
<style>
/* ── Projects Hero ────────────────────────────────────────────────── */
.pf-hero-ptb {
  padding-top: 160px;
  padding-bottom: 50px;
  border-bottom: 1px solid rgba(255,255,255,0.07);
}
.pf-hero-content p {
  color: #ffffff;
  font-size: 52px;
  line-height: 1.12;
  margin-bottom: 0;
  letter-spacing: -0.5px;
  font-weight: 600;
}
@media (max-width: 991px) {
  .pf-hero-ptb { padding-top: 120px; }
  .pf-hero-content p { font-size: 36px; margin-bottom: 32px; }
}
@media (max-width: 575px) {
  .pf-hero-content p { font-size: 26px; }
}
/* ── Projects Grid ────────────────────────────────────────────────── */
.px-project-3-area { padding-top: 60px; padding-bottom: 40px; }
</style>

            <!-- hero area start -->
            <div id="top" class="pf-hero-area pf-hero-ptb">
               <div class="container container-1870">
                  <div class="row align-items-end g-4">
                     <div class="col-xl-6 col-lg-6">
                        <div class="pf-hero-content">
                           <p><?= e($hero['text'] ?? '') ?></p>
                        </div>
                     </div>
                     <div class="col-xl-6 col-lg-6 d-flex justify-content-center align-items-end">
                        <div class="pf-hero-stats-wrap d-flex gap-3 align-items-stretch">
                           <?php $stat1 = $hero['stat1'] ?? []; ?>
                           <div class="pf-hero-stats-box">
                              <span class="pf-stats-num"><?= e($stat1['num'] ?? '') ?></span>
                              <span class="pf-stats-label"><?= e($stat1['label'] ?? '') ?></span>
                           </div>
                           <?php $stat2 = $hero['stat2'] ?? []; ?>
                           <div class="pf-hero-stats-box">
                              <span class="pf-stats-num"><?= e($stat2['num'] ?? '') ?></span>
                              <span class="pf-stats-label"><?= e($stat2['label'] ?? '') ?></span>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <!-- hero area end -->

            <!-- project area start -->
            <div class="px-project-3-area px-orange-style">
               <div class="container container-1550">
                  <div class="row gx-20" id="pf-projects-grid">
                     <?php foreach ($projects as $i => $project):
                        $isHidden = $i >= 6;
                        $slug  = projectUrl($project, $lang);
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

         </main>

         <footer data-bg-color="#1C1D20">
<?php require_once __DIR__ . '/includes/footer.php'; ?>
