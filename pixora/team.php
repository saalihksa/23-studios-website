<?php
require_once __DIR__ . '/includes/functions.php';
if (!defined('PAGE_PATH')) define('PAGE_PATH', '/team');
$pageSlug = 'team';
// $loaderMsg tanımlanmıyor; header.php DB'den dile özel değeri okur

setPublicCache();

$breadcrumbs = [['Home', '/'], ['Team', '/team']];
require_once __DIR__ . '/includes/header.php';

$team    = getSection('team');
$members = $team['members'] ?? [];
?>
<style>
/* ── Hero başlık rengi (dark tema) ──────────────────────────────── */
.in-team-hero-title       { color: #ffffff; }
.in-team-hero-title span  { color: #dc2626; }
.px-section-subtitle      { color: rgba(255,255,255,0.45); font-size: 12px; font-weight: 700; letter-spacing: 3px; text-transform: uppercase; display: block; }

/* ── Grid: 2 sütun ──────────────────────────────────────────────── */
.px-team-area .row > [class*="col-"] { margin-bottom: 20px; display: flex; }
.px-team-item--horizontal            { width: 100%; }

/* ── İsim önündeki # işareti ────────────────────────────────────── */
.px-team-content-h .px-team-title::before { content: "# "; }
</style>

            <!-- hero area start -->
            <div class="in-team-hero-area pt-150 pb-80">
               <div class="container container-1550">
                  <div class="col-xl-10">
                     <div class="in-team-hero-content">
                        <span class="px-section-subtitle mb-30"><?= e($team['sectionLabel'] ?? 'OUR TEAM') ?></span>
                        <h2 class="in-team-hero-title"><?= e($team['heroLine1'] ?? 'The') ?> <span><?= e($team['heroHighlight'] ?? '23 Studios') ?></span><br>
                        <?= e($team['heroLine2'] ?? 'Localization Team') ?></h2>
                     </div>
                  </div>
               </div>
            </div>
            <!-- hero area end -->

            <!-- team area start -->
            <div class="px-team-area pb-100">
               <div class="container container-1550">
                  <div class="row g-3">
                     <?php foreach ($members as $i => $member):
                        $imgSrc = imgSrc($member['image'] ?? '', $member['imageSrc'] ?? '');
                        if (!$imgSrc) $imgSrc = 'assets/img/team/team-' . ($i + 1) . '.jpg';
                        $name  = $member['name']  ?? '';
                        $badge = $member['badge']  ?? ('#' . str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT));
                        $role  = $member['role']   ?? '';
                        $desc  = $member['desc']   ?? '';
                     ?>
                     <div class="col-xl-6 col-lg-6 col-md-12">
                        <div class="px-team-item px-team-item--horizontal px-fade-anim" data-delay=".<?= ($i % 2 + 3) ?>">
                           <!-- Fotoğraf -->
                           <div class="px-team-thumb-h">
                              <span class="px-player-id"><?= e($badge) ?></span>
                              <img src="<?= e($imgSrc) ?>" alt="<?= e($name) ?>" loading="lazy" decoding="async" onerror="this.onerror=null;this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%221%22 height=%221%22%3E%3Crect fill=%22%231a1b1e%22 width=%221%22 height=%221%22/%3E%3C/svg%3E';">
                           </div>
                           <!-- İçerik -->
                           <div class="px-team-content-h">
                              <h3 class="px-team-title"><?= e($name) ?></h3>
                              <?php if ($role): ?>
                              <span class="px-team-role"><?= e($role) ?></span>
                              <?php endif; ?>
                              <?php if ($desc): ?>
                              <p class="px-team-desc"><?= e($desc) ?></p>
                              <?php endif; ?>
                           </div>
                        </div>
                     </div>
                     <?php endforeach; ?>
                  </div>
               </div>
            </div>
            <!-- team area end -->

<?php require_once __DIR__ . '/includes/footer.php'; ?>
