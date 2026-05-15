<?php
require_once __DIR__ . '/includes/functions.php';

setPublicCache();

$projectId   = $_GET['id']   ?? '';
$projectSlug = $_GET['slug'] ?? '';
$lang        = currentLang();
$data        = getSection('indiesync');
$projects    = $data['projects'] ?? [];

/**
 * IndieSync proje dizisinde slug veya ID ile eşleşme arar.
 */
function _matchIndiesync(array $projects, string $slug, string $id): ?array {
    foreach ($projects as $p) {
        if ($id !== '' && $id !== '0' && projectIdsLooselyMatch($p['id'] ?? '', $id)) {
            return $p;
        }
    }
    if (!$slug) return null;
    // 2) EN cardTitle slug (canonical URL formatı)
    foreach ($projects as $p) {
        $pid = $p['id'] ?? '';
        if ($pid && enTitleSlug($pid, 'indiesync', 'cardTitle') === $slug) return $p;
    }
    // 3) ID-slug (i_1 → i-1) — geriye dönük uyumluluk
    foreach ($projects as $p) {
        $pid = $p['id'] ?? '';
        if ($pid && idSlug($pid) === $slug) return $p;
    }
    // 4) cardTitle/name slug (geriye dönük uyumluluk)
    foreach ($projects as $p) {
        $ct = $p['cardTitle'] ?? $p['name'] ?? '';
        if ($ct && slugify($ct) === $slug) return $p;
    }
    // 5) Depolanan slug (geriye dönük uyumluluk)
    foreach ($projects as $p) {
        $stored = $p['slug'] ?? '';
        if ($stored) {
            $clean = preg_replace('#^/indiesync/#', '', $stored);
            $clean = preg_replace('#\.html$#', '', $clean);
            if ($clean === $slug) return $p;
        }
    }
    // 6) detail title slug (geriye dönük uyumluluk)
    foreach ($projects as $p) {
        $dt = $p['detail']['title'] ?? '';
        if ($dt && slugify($dt) === $slug) return $p;
    }
    return null;
}

$project = _matchIndiesync($projects, $projectSlug, $projectId);

// Slug ile aktif dilde bulunamazsa: EN'de eşleştir → ID ile aktif dildeki projeyi döndür
if (!$project && ($projectSlug || $projectId)) {
    $_enProjects = getSection('indiesync', 'en')['projects'] ?? [];
    $_enMatch    = _matchIndiesync($_enProjects, $projectSlug, $projectId);
    if ($_enMatch) {
        $_foundId = $_enMatch['id'] ?? '';
        if ($_foundId !== '' && $_foundId !== null) {
            foreach ($projects as $_p) {
                if (projectIdsLooselyMatch($_p['id'] ?? '', $_foundId)) {
                    $project = $_p;
                    break;
                }
            }
        }
    }
}

if (!$project) {
    header('Location: ' . navUrl('indiesync', $lang));
    exit;
}

$detail   = $project['detail']     ?? [];
$cats     = $project['categories'] ?? [];
$pageSlug = 'indiesync';
$_indieTitle = $detail['title'] ?? ($project['cardTitle'] ?? ($project['name'] ?? ''));
$pageTitleOverride = $_indieTitle . ' — IndieSync | 23 Studios';
$pageDescOverride  = trim(($detail['summary1'] ?? '') . ' ' . ($detail['summary2'] ?? ''));
$pageImageOverride = $detail['banner'] ?? ($project['cover'] ?? '');
$ogType           = 'article';

// Dil değiştirici doğru URL oluşturabilsin diye PAGE_PATH'i slug'lı path olarak tanımla
if (!defined('PAGE_PATH')) {
    $_iid   = $project['id'] ?? '';
    $_iSlug = $_iid
        ? enTitleSlug($_iid, 'indiesync', 'cardTitle')
        : slugify($project['cardTitle'] ?? ($project['name'] ?? ''));
    define('PAGE_PATH', '/indiesync/' . $_iSlug);
}

// Breadcrumb
$breadcrumbs = [['Home', '/'], ['IndieSync', '/indiesync'], [$_indieTitle, '']];

$bodyClass = 'px-page-indiesync-detail';

require_once __DIR__ . '/includes/header.php';

renderProjectJsonLd($project, canonicalUrl());
?>

            <!-- project detail top -->
            <div class="px-pd-2-ptb px-pd-style pt-200 pb-80 px-indiesync-detail-top">
               <div class="container container-1230">
                  <div class="row justify-content-center">
                     <div class="col-lg-10">
                        <div class="px-pd-2-top pb-70 text-center">
                           <!-- IndieSync badge -->
                           <div class="mb-25">
                              <img src="assets/img/indie-sync/indie-sync-logo.png" alt="IndieSync" class="px-pd-indiesync-badge">
                           </div>
                           <div class="px-pd-2-categories mb-30 tp_fade_anim" data-delay=".3">
                              <?php foreach ($cats as $cat): ?>
                              <span><?= e($cat) ?></span>
                              <?php endforeach; ?>
                           </div>
                           <h3 class="px-pd-2-title tp_fade_anim" data-delay=".5"><?= e($detail['title'] ?? $project['name'] ?? '') ?></h3>
                        </div>
                        <div class="px-pd-2-bottom d-flex justify-content-between tp_fade_anim" data-delay=".7">
                           <?php if (!empty($detail['studio']) || !empty($detail['client'])): ?>
                           <div class="px-pd-2-bottom-item text-center"><span>Studio</span><h6><?= e($detail['studio'] ?? $detail['client'] ?? '') ?></h6></div>
                           <?php endif; ?>
                           <?php if (!empty($detail['service'])): ?>
                           <div class="px-pd-2-bottom-item text-center"><span>Service</span><h6><?= e($detail['service']) ?></h6></div>
                           <?php endif; ?>
                           <?php if (!empty($detail['language'])): ?>
                           <div class="px-pd-2-bottom-item text-center"><span>Language</span><h6><?= e($detail['language']) ?></h6></div>
                           <?php endif; ?>
                           <?php if (!empty($detail['platform'])): ?>
                           <div class="px-pd-2-bottom-item text-center"><span>Platform</span><h6><?= e($detail['platform']) ?></h6></div>
                           <?php endif; ?>
                           <?php if (!empty($detail['year'])): ?>
                           <div class="px-pd-2-bottom-item text-center"><span>Year</span><h6><?= e($detail['year']) ?></h6></div>
                           <?php endif; ?>
                        </div>
                     </div>
                  </div>
               </div>
            </div>

            <!-- banner -->
            <?php if (!empty($detail['banner'])): ?>
            <div class="px-pd-2-area pb-140">
               <div class="container-fluid p-0">
                  <div class="row">
                     <div class="col-lg-12">
                        <div class="px-pd-2-banner">
                           <img data-speed=".8" style="max-width:1920px;max-height:1439px;width:100%;height:auto;margin:0 auto;display:block;" src="<?= e($detail['banner']) ?>" alt="<?= e($detail['title'] ?? '') ?>">
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <?php endif; ?>

            <!-- overview -->
            <div class="px-pd-2-overview-ptb px-pd-style pb-70">
               <div class="container container-1230">
                  <div class="row">
                     <div class="col-lg-6">
                        <div class="px-pd-2-overview-heading tp_fade_anim" data-delay=".3">
                           <h3 class="px-pd-2-overview-title">Project Overview</h3>
                        </div>
                     </div>
                     <div class="col-lg-6">
                        <div class="px-pd-2-overview-wrap">
                           <?php if (!empty($detail['summary1'])): ?>
                           <p><?= e($detail['summary1']) ?></p>
                           <?php endif; ?>
                           <?php if (!empty($detail['summary2'])): ?>
                           <p><?= e($detail['summary2']) ?></p>
                           <?php endif; ?>
                           <?php $bullets = $detail['bullets'] ?? []; if ($bullets): ?>
                           <ul>
                              <?php foreach ($bullets as $bullet): ?>
                              <li><?= e($bullet) ?></li>
                              <?php endforeach; ?>
                           </ul>
                           <?php endif; ?>
                        </div>
                     </div>
                  </div>
               </div>
            </div>

            <!-- back link -->
            <div class="px-pd-2-np-ptb px-pd-style pb-120">
               <div class="container container-1230">
                  <div class="row">
                     <div class="col-lg-12">
                        <div class="px-pd-2-np-content d-flex justify-content-center align-items-center flex-wrap">
                           <div class="tp_fade_anim" data-delay=".3" data-fade-from="top" data-ease="bounce">
                              <a href="<?= e(navUrl('indiesync', $lang)) ?>"><span><svg xmlns="http://www.w3.org/2000/svg" width="13" height="14" viewBox="0 0 13 14" fill="none"><path d="M0.250745 12.3137C0.250745 12.7279 0.586531 13.0637 1.00074 13.0637H7.75074C8.16496 13.0637 8.50074 12.7279 8.50074 12.3137C8.50074 11.8995 8.16496 11.5637 7.75074 11.5637L1.75074 11.5637L1.75074 5.56371C1.75074 5.14949 1.41496 4.81371 1.00074 4.81371C0.586531 4.81371 0.250745 5.14949 0.250745 5.56371V12.3137ZM12.3145 1L11.7841 0.46967L0.470415 11.7834L1.00074 12.3137L1.53107 12.844L12.8448 1.53033L12.3145 1Z" fill="currentColor"/></svg></span> <?= e($detail['backText'] ?? 'All IndieSync Games') ?></a>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>

         </main>

         <footer data-bg-color="#1C1D20">
<?php require_once __DIR__ . '/includes/footer.php'; ?>
