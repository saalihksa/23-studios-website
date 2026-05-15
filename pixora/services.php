<?php
require_once __DIR__ . '/includes/functions.php';
if (!defined('PAGE_PATH')) define('PAGE_PATH', '/services');
$pageSlug  = 'services';
// $loaderMsg tanımlanmıyor; header.php DB'den dile özel değeri okur

setPublicCache();

$srv = getSection('services');
$navItems = nl2items($srv['navbarItems'] ?? '');
$services = $srv['services'] ?? [];

$breadcrumbs = [['Home', '/'], ['Services', '/services']];
require_once __DIR__ . '/includes/header.php';
?>

            <!-- service area start -->
            <div class="px-inner-service-ptb pt-60" data-bg-color="#000">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-12">
                            <div class="px-inner-service-heading">
                                <h4 class="px-inner-service-title"><?= nl2br(e($srv['heroTitle'] ?? '')) ?></h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="px-inner-service-bottom text-center">
                                <h3 class="px-inner-service-big-text">
                                    <?= e($srv['heroSubtitle'] ?? '') ?>
                                </h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="px-inner-service-btn-wrap">
                                <a class="px-btn-slide" href="<?= e($srv['heroCtaLink'] ?? 'projects') ?>"><?= e($srv['heroCtaText'] ?? 'See Our Work') ?> <span><svg xmlns="http://www.w3.org/2000/svg" width="7" height="12" viewBox="0 0 7 12" fill="none">
                                <path d="M1 11L6 6L1 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg></span></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- service area end -->

            <!-- inner service area -->
            <div class="tp-inner-service-area px-inner-service-style pt-120 pb-120">
                <div class="container container-1830">
                    <div class="row">
                        <div class="col-lg-3">
                            <div class="inner-service-1-left">
                                <span><?= e($lServices) ?></span>
                                <ul>
                                    <?php foreach ($navItems as $idx => $item): ?>
                                    <?php
                                        $rawId  = isset($services[$idx]) ? ($services[$idx]['id'] ?? '') : '';
                                        $linkId = $rawId !== '' ? $rawId : ('svc-' . ($idx + 1));
                                    ?>
                                    <li><a href="#service-<?= e($linkId) ?>" class="js-srv-nav"><span><?= e($item) ?></span></a></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                        <div class="col-lg-9">
                            <?php
                                $_svcIconList = svcIcons();
                            ?>
                            <?php foreach ($services as $idx => $svc):
                                $num = str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT);
                                $cats = nl2items($svc['categories'] ?? '');
                                $isLast = ($idx === count($services) - 1);
                                $itemClass = $isLast ? 'tp-inner-service-item' : 'tp-inner-service-item mb-200';
                                $_svcIcon = $_svcIconList[$idx] ?? $_svcIconList[0];
                                $svcId = ($svc['id'] ?? '') !== '' ? $svc['id'] : ('svc-' . ($idx + 1));
                            ?>
                            <div id="service-<?= e($svcId) ?>" class="<?= e($itemClass) ?>">
                                <div class="inner-service-1-right">
                                    <div class="row">
                                        <div class="col-xl-4">
                                            <div class="inner-service-1-number">
                                                <div class="inner-service-1-icon"><?= $_svcIcon ?></div>
                                            </div>
                                        </div>
                                        <div class="col-xl-8">
                                            <div class="inner-service-1-text">
                                                <span><?= e($svc['title'] ?? '') ?></span>
                                                <?php if (!empty($svc['tagline'])): ?>
                                                <p><?= e($svc['tagline']) ?></p>
                                                <?php endif; ?>
                                                <?php if (!empty($svc['p1'])): ?>
                                                <p><?= e($svc['p1']) ?></p>
                                                <?php endif; ?>
                                                <?php if (!empty($svc['p2'])): ?>
                                                <p><?= e($svc['p2']) ?></p>
                                                <?php endif; ?>
                                            </div>
                                            <?php if ($cats): ?>
                                            <div class="inner-service-1-category">
                                                <?php foreach ($cats as $cat): ?>
                                                <div class="inner-service-1-category-item inner-service-1-category-item--static d-flex align-items-center">
                                                    <span><?= e($cat) ?></span>
                                                </div>
                                                <?php endforeach; ?>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="row gx-10">
                                    <div class="inner-service-1-thumb-text">
                                        <span><?= e($srv['recentWorkLabel'] ?? '(Our recent game localization work)') ?></span>
                                    </div>
                                    <div class="col-xl-6">
                                        <div class="inner-service-1-thumb">
                                            <div class="ripple-image ripple-image--no-fx">
                                                <?php $img1 = imgSrc($svc['img1'] ?? '', $svc['img1Src'] ?? ''); ?>
                                                <?php if ($img1): ?>
                                                <img class="w-100" src="<?= e($img1) ?>" alt="<?= e($svc['title'] ?? '') ?>">
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-6">
                                        <div class="inner-service-1-thumb">
                                            <div class="ripple-image ripple-image--no-fx">
                                                <?php $img2 = imgSrc($svc['img2'] ?? '', $svc['img2Src'] ?? ''); ?>
                                                <?php if ($img2): ?>
                                                <img class="w-100" src="<?= e($img2) ?>" alt="<?= e($svc['title'] ?? '') ?>">
                                                <?php endif; ?>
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
            <!-- inner service area -->

         </main>

         <footer data-bg-color="#1C1D20">
<?php require_once __DIR__ . '/includes/footer.php'; ?>
<script>
/* Servis nav linkleri — GSAP'ı atlayarak doğru section'a kaydır */
(function () {
    document.querySelectorAll('.js-srv-nav').forEach(function (link) {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopImmediatePropagation();
            var hash = this.getAttribute('href');
            if (!hash || hash === '#') return;
            var targetId = hash.slice(1); // "#service-svc-1" → "service-svc-1"
            var target = document.getElementById(targetId);
            if (!target) return;
            var headerH = 80;
            var top = target.getBoundingClientRect().top + window.pageYOffset - headerH;
            window.scrollTo({ top: top, behavior: 'smooth' });
        });
    });
})();
</script>
