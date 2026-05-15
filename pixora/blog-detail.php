<?php
require_once __DIR__ . '/includes/functions.php';

setPublicCache();

$postId      = $_GET['id']    ?? '';
$postSlug    = $_GET['bslug'] ?? ($_GET['slug'] ?? '');
$currentLang = currentLang();
$blog        = getSection('blog');
$allPosts    = $blog['posts'] ?? [];
$posts       = array_values(array_filter($allPosts, function ($p) {
    return ($p['status'] ?? 'published') !== 'draft';
}));
$categories  = $blog['categories'] ?? [];

/**
 * Post dizisinde slug veya ID ile eşleşme arar.
 * Arama sırası: doğrudan ID → ID-slug → EN title slug → aktif dil başlık slug → depolanan slug
 */
function _matchBlogPost(array $posts, string $slug, string $id): ?array {
    // 1) Doğrudan ID eşleşmesi ($_GET['id'] ile gelen)
    foreach ($posts as $p) {
        if ($id && ($p['id'] ?? '') === $id) return $p;
    }
    if (!$slug) return null;
    // 2) ID-slug (b_1 → b-1) — geriye dönük uyumluluk
    foreach ($posts as $p) {
        $pid = $p['id'] ?? '';
        if ($pid && idSlug($pid) === $slug) return $p;
    }
    // 3) EN başlık slug'ı (canonical URL formatı) — ID üzerinden EN başlık alınır
    foreach ($posts as $p) {
        $pid = $p['id'] ?? '';
        if ($pid && enTitleSlug($pid, 'blog', 'title') === $slug) return $p;
    }
    // 4) Aktif dil başlık slug (geriye dönük uyumluluk)
    foreach ($posts as $p) {
        $t = $p['title'] ?? '';
        if ($t && slugify($t) === $slug) return $p;
    }
    // 5) Depolanan slug (geriye dönük uyumluluk)
    foreach ($posts as $p) {
        $stored = $p['slug'] ?? '';
        if ($stored) {
            $clean = preg_replace('#^/blog/#', '', $stored);
            $clean = preg_replace('#\.html$#', '', $clean);
            if ($clean === $slug) return $p;
        }
    }
    return null;
}

$post = _matchBlogPost($posts, $postSlug, $postId);

// Slug ile aktif dilde bulunamazsa: EN'de eşleştir → ID ile aktif dildeki postu döndür
if (!$post && ($postSlug || $postId)) {
    $_enPosts = array_values(array_filter(
        getSection('blog', 'en')['posts'] ?? [],
        function ($p) { return ($p['status'] ?? 'published') !== 'draft'; }
    ));
    $_enMatch = _matchBlogPost($_enPosts, $postSlug, $postId);
    if ($_enMatch) {
        $_foundId = $_enMatch['id'] ?? '';
        // Aynı ID'li aktif dil postunu bul
        if ($_foundId) {
            foreach ($posts as $_p) {
                if (($_p['id'] ?? '') === $_foundId) { $post = $_p; break; }
            }
        }
        // Aktif dilde çeviri yoksa EN içeriği göster
        if (!$post) $post = $_enMatch;
    }
}

// Hâlâ bulunamazsa diğer dillerde ara (ID eşleşmesi ile aktif dile dön)
if (!$post) {
    foreach (['tr', 'ar'] as $_fallLang) {
        if ($_fallLang === $currentLang) continue;
        $_fb  = getSection('blog', $_fallLang);
        $_fps = array_values(array_filter($_fb['posts'] ?? [], function ($p) {
            return ($p['status'] ?? 'published') !== 'draft';
        }));
        $_fm = _matchBlogPost($_fps, $postSlug, $postId);
        if ($_fm) {
            $_fid = $_fm['id'] ?? '';
            if ($_fid) {
                foreach ($posts as $_p) {
                    if (($_p['id'] ?? '') === $_fid) { $post = $_p; break 2; }
                }
            }
            $post = $_fm;
            break;
        }
    }
}

if (!$post) {
    header('Location: ' . navUrl('blog', $currentLang));
    exit;
}

$pageSlug  = 'blog';
$loaderMsg = $post['title'] ?? 'Blog';

// Dil değiştirici doğru URL oluşturabilsin diye PAGE_PATH'i slug'lı path olarak tanımla
if (!defined('PAGE_PATH')) {
    define('PAGE_PATH', '/' . blogSeoPath($post));
}

$title    = $post['title']    ?? '';
$category = $post['category'] ?? '';
$date     = $post['date']     ?? '';
$author   = $post['author']   ?? '23 Studios';
$readTime = $post['readTime'] ?? '';
$imgPath  = imgSrc($post['image'] ?? '', $post['imageSrc'] ?? '');
$content  = $post['content']  ?? '';
$tags     = $post['tags']     ?? [];
$excerpt  = $post['excerpt']  ?? ($post['seoDesc'] ?? '');

// SEO overrides — her blog yazısı kendi başlık/açıklamasıyla indexlenir
$pageTitleOverride = $title . ' — 23 Studios';
$pageDescOverride  = $excerpt ?: ($post['seoDesc'] ?? '');
$pageImageOverride = $imgPath ?: '';
$ogType           = 'article';

// Breadcrumb
$breadcrumbs = [['Home', '/'], ['Blog', '/blog'], [$title, '']];

require_once __DIR__ . '/includes/header.php';

// Article JSON-LD (canonical URL router ile PAGE_PATH üzerinden doğru gelir)
renderArticleJsonLd($post, canonicalUrl());
?>

            <!-- postbox area start -->
            <div class="tp-blog-details-without-ptb px-blog-details">
               <div class="container container-1230">
                  <div class="row">
                     <div class="col-lg-12">
                        <div class="tp-blog-details-without-heading text-center">
                           <article class="postbox-details-item">
                              <div class="postbox-details-info-wrap">
                                 <div class="postbox-tag postbox-details-tag justify-content-center">
                                    <span>
                                       <i>
                                          <svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                             <path d="M4.39101 4.39135H4.39936M13.6089 8.73899L8.74578 13.6021C8.61979 13.7283 8.47018 13.8283 8.3055 13.8966C8.14082 13.9649 7.9643 14 7.78603 14C7.60777 14 7.43124 13.9649 7.26656 13.8966C7.10188 13.8283 6.95228 13.7283 6.82629 13.6021L1 7.78264V1H7.78264L13.6089 6.82629C13.8616 7.08045 14.0034 7.42427 14.0034 7.78264C14.0034 8.14102 13.8616 8.48483 13.6089 8.73899Z" stroke="currentColor" stroke-opacity="0.6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                          </svg>
                                       </i>
                                       <?= e($category) ?>
                                    </span>
                                    <?php if ($readTime): ?>
                                    <span><?= e($readTime) ?></span>
                                    <?php endif; ?>
                                 </div>
                                 <h4 class="postbox-title fs-80"><?= e($title) ?></h4>
                                 <div class="postbox-details-meta d-flex align-items-center justify-content-center">
                                    <div class="postbox-author-box d-flex align-items-center">
                                       <div class="postbox-author-info">
                                          <h4 class="postbox-author-name"><?= e($author) ?></h4>
                                       </div>
                                    </div>
                                    <div class="postbox-meta">
                                       <i><svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9 4.19997V8.99997L12.2 10.6M17 9C17 13.4183 13.4183 17 9 17C4.58172 17 1 13.4183 1 9C1 4.58172 4.58172 1 9 1C13.4183 1 17 4.58172 17 9Z" stroke="currentColor" stroke-opacity="0.6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg></i>
                                       <span><?= e($date) ?></span>
                                    </div>
                                 </div>
                              </div>
                           </article>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <!-- postbox area end -->

            <!-- postbox content area start -->
            <section id="postbox" class="postbox-area tp-blog-details-ptb pt-80 pb-120">
               <?php if ($imgPath): ?>
               <div class="tp-blog-details-banner fix mb-100">
                  <img data-speed=".8" src="<?= e($imgPath) ?>" alt="<?= e($title) ?>" style="width:100%; max-height:400px; object-fit:cover;">
               </div>
               <?php endif; ?>
               <div class="container container-1230">
                  <div class="row justify-content-center">
                     <div class="col-xxl-8 col-xl-8 col-lg-8">
                        <div class="postbox-wrapper">
                           <div class="postbox-details-text mb-45">
                              <?= $content ?>
                           </div>
                           <?php if ($tags): ?>
                           <div class="postbox-details-tag-wrap postbox-details-tag-wrap--bar">
                              <div class="postbox-details-tag postbox-details-tag--bar">
                                 <span class="postbox-details-tag-label"><?= e($blog['tagsTitle'] ?? 'Tags') ?> :</span>
                                 <div class="tagcloud tagcloud--post-footer">
                                    <?php foreach ($tags as $tag): ?>
                                    <a href="<?= e('/blog?lang=' . urlencode($currentLang)) ?>"><?= e($tag) ?></a>
                                    <?php endforeach; ?>
                                 </div>
                              </div>
                              <div class="postbox-details-social postbox-details-social--bar">
                                 <?php $nav = getNav(); ?>
                                 <?php if (!empty($nav['ocInstagram'])): ?>
                                 <a href="<?= e($nav['ocInstagram']) ?>" target="_blank" aria-label="Instagram"><span><svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M11.25 1.5H4.75C2.95507 1.5 1.5 2.95507 1.5 4.75V11.25C1.5 13.0449 2.95507 14.5 4.75 14.5H11.25C13.0449 14.5 14.5 13.0449 14.5 11.25V4.75C14.5 2.95507 13.0449 1.5 11.25 1.5Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M10.6016 7.5907C10.6818 8.13166 10.5894 8.68414 10.3375 9.16955C10.0856 9.65497 9.68711 10.0486 9.19862 10.2945C8.71014 10.5404 8.15656 10.6259 7.61663 10.5391C7.0767 10.4522 6.57791 10.1972 6.19121 9.81055C5.80451 9.42385 5.54959 8.92506 5.46271 8.38513C5.37583 7.8452 5.46141 7.29163 5.70728 6.80314C5.95315 6.31465 6.34679 5.91613 6.83221 5.66425C7.31763 5.41238 7.87011 5.31998 8.41107 5.4002C8.96287 5.48202 9.47372 5.73915 9.86817 6.1336C10.2626 6.52804 10.5197 7.0389 10.6016 7.5907Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M11.5742 4.42578H11.5842" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                                 <?php endif; ?>
                                 <?php if (!empty($nav['ocLinkedin'])): ?>
                                 <a href="<?= e($nav['ocLinkedin']) ?>" target="_blank" aria-label="LinkedIn"><span><svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3.5 5.5H0.5V15.5H3.5V5.5Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="M2 3.5C2.82843 3.5 3.5 2.82843 3.5 2C3.5 1.17157 2.82843 0.5 2 0.5C1.17157 0.5 0.5 1.17157 0.5 2C0.5 2.82843 1.17157 3.5 2 3.5Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="M15.5 15.5H12.5V10.5C12.5 9.5 12 8.5 10.5 8.5C9 8.5 8.5 9.5 8.5 10.5V15.5H5.5V5.5H8.5V7C8.5 7 9.5 5.5 11.5 5.5C13.5 5.5 15.5 6.5 15.5 9.5V15.5Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg></span></a>
                                 <?php endif; ?>
                                 <?php if (!empty($nav['ocTwitter'])): ?>
                                 <a href="<?= e($nav['ocTwitter']) ?>" target="_blank" aria-label="X"><span><svg width="14" height="13" viewBox="0 0 14 13" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M4.41177 0H0L5.23083 6.87316L0.334618 12.6389H2.59681L6.29998 8.27809L9.58823 12.5988H14L8.6172 5.52593L8.62673 5.53813L13.2614 0.0802914H10.9992L7.55741 4.13336L4.41177 0ZM2.43522 1.20371H3.80866L11.5648 11.395H10.1913L2.43522 1.20371Z" fill="currentColor"/></svg></span></a>
                                 <?php endif; ?>
                              </div>
                           </div>
                           <?php endif; ?>
                        </div>
                     </div>
                     <div class="col-lg-4">
                        <div class="sidebar-wrapper">
                           <!-- Search -->
                           <div class="sidebar-widget mb-30">
                              <div class="sidebar-search">
                                 <form action="blog" method="get">
                                    <input type="hidden" name="lang" value="<?= e($currentLang) ?>">
                                    <div class="sidebar-search-input">
                                       <input type="text" name="s" placeholder="<?= e($blog['searchPlaceholder'] ?? 'Search...') ?>">
                                       <button type="submit">
                                          <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                             <path d="M18.9999 19L14.6499 14.65M17 9C17 13.4183 13.4183 17 9 17C4.58172 17 1 13.4183 1 9C1 4.58172 4.58172 1 9 1C13.4183 1 17 4.58172 17 9Z" stroke="currentcolor" stroke-opacity="0.8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                          </svg>
                                       </button>
                                    </div>
                                 </form>
                              </div>
                           </div>

                           <!-- Author Widget -->
                           <div class="sidebar-widget mb-55">
                              <div class="sidebar-widget-author text-center">
                                 <div class="sidebar-widget-author-content">
                                    <h4 class="sidebar-widget-author-name"><?= e($blog['sidebarAuthorName'] ?? '23 Studios') ?></h4>
                                    <span><?= e($blog['sidebarAuthorRole'] ?? 'Game localization studio') ?></span>
                                    <p><?= e($blog['sidebarAuthorBio'] ?? 'Making games speak Turkish') ?></p>
                                 </div>
                                 <div class="sidebar-widget-author-social mb-30">
                                    <?php $navData = getNav(); ?>
                                    <?php if (!empty($navData['ocTwitter'])): ?>
                                    <a href="<?= e($navData['ocTwitter']) ?>" target="_blank"><span><svg width="18" height="17" viewBox="0 0 18 17" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M5.67227 0H0L6.72535 8.79151L0.430223 16.1665H3.33876L8.09997 10.5886L12.3277 16.1153H18L11.0793 7.06826L11.0915 7.08386L17.0504 0.102701H14.1418L9.71667 5.28701L5.67227 0ZM3.131 1.53968H4.89685L14.869 14.5755H13.1032L3.131 1.53968Z" fill="currentcolor"/></svg></span></a>
                                    <?php endif; ?>
                                    <?php if (!empty($navData['ocLinkedin'])): ?>
                                    <a href="<?= e($navData['ocLinkedin']) ?>" target="_blank" aria-label="LinkedIn"><span><svg width="18" height="18" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3.5 5.5H0.5V15.5H3.5V5.5Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="M2 3.5C2.82843 3.5 3.5 2.82843 3.5 2C3.5 1.17157 2.82843 0.5 2 0.5C1.17157 0.5 0.5 1.17157 0.5 2C0.5 2.82843 1.17157 3.5 2 3.5Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="M15.5 15.5H12.5V10.5C12.5 9.5 12 8.5 10.5 8.5C9 8.5 8.5 9.5 8.5 10.5V15.5H5.5V5.5H8.5V7C8.5 7 9.5 5.5 11.5 5.5C13.5 5.5 15.5 6.5 15.5 9.5V15.5Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg></span></a>
                                    <?php endif; ?>
                                    <?php if (!empty($navData['ocInstagram'])): ?>
                                    <a href="<?= e($navData['ocInstagram']) ?>" target="_blank"><span><svg width="20" height="19" viewBox="0 0 20 19" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14.2426 4.82562H14.2496M5.27195 1H13.8159C16.1752 1 18.0878 2.90279 18.0878 5.25V13.75C18.0878 16.0972 16.1752 18 13.8159 18H5.27195C2.91262 18 1 16.0972 1 13.75V5.25C1 2.90279 2.91262 1 5.27195 1ZM12.9615 8.96482C13.0669 9.67223 12.9455 10.3947 12.6144 11.0295C12.2833 11.6643 11.7595 12.179 11.1174 12.5005C10.4753 12.8221 9.74767 12.934 9.03796 12.8204C8.32825 12.7067 7.67263 12.3734 7.16433 11.8677C6.65603 11.362 6.32096 10.7098 6.20675 10.0037C6.09255 9.29764 6.20504 8.57373 6.52823 7.93494C6.85141 7.29615 7.36883 6.775 8.00688 6.44563C8.64494 6.11625 9.37115 5.99542 10.0822 6.10032C10.8075 6.20732 11.479 6.54356 11.9975 7.05938C12.516 7.5752 12.854 8.24324 12.9615 8.96482Z" stroke="currentcolor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                                    <?php endif; ?>
                                 </div>
                                 <div class="sidebar-widget-author-btn">
                                    <a class="tp-btn-px sidebar-btn w-100" href="<?= e('/blog?lang=' . urlencode($currentLang)) ?>">
                                       <span><span class="text-1"><?= e($blog['allPostsLabel'] ?? 'All Posts') ?></span><span class="text-2"><?= e($blog['allPostsLabel'] ?? 'All Posts') ?></span></span>
                                    </a>
                                 </div>
                              </div>
                           </div>

                           <!-- Categories -->
                           <div class="sidebar-widget mb-55">
                              <h3 class="sidebar-widget-title"><?= e($blog['categoryTitle'] ?? 'Category') ?></h3>
                              <div class="sidebar-widget-category">
                                 <ul>
                                    <?php
                                    $catCounts = [];
                                    foreach ($posts as $p) {
                                        $c = $p['category'] ?? '';
                                        if ($c) $catCounts[$c] = ($catCounts[$c] ?? 0) + 1;
                                    }
                                    foreach ($catCounts as $catName => $catCount):
                                    ?>
                                    <li><a class="d-flex align-items-center justify-content-between" href="<?= e('/blog?lang=' . urlencode($currentLang)) ?>"><?= e($catName) ?> <span><?= e(str_pad((string)$catCount, 2, '0', STR_PAD_LEFT)) ?></span></a></li>
                                    <?php endforeach; ?>
                                 </ul>
                              </div>
                           </div>

                           <!-- Latest Posts -->
                           <div class="sidebar-widget mb-55">
                              <h3 class="sidebar-widget-title"><?= e($blog['latestPostsTitle'] ?? 'Latest Posts') ?></h3>
                              <div class="rc-post-wrap">
                                 <?php
                                 $recentPosts = array_slice($posts, 0, 3);
                                 foreach ($recentPosts as $rp):
                                    $rpId = $rp['id'] ?? '';
                                    $rpImg = imgSrc($rp['image'] ?? '', $rp['imageSrc'] ?? '');
                                    $rpSlug = blogUrl($rp, $currentLang);
                                 ?>
                                 <div class="rc-post d-flex align-items-center">
                                    <div class="rc-post-thumb"><a href="<?= e($rpSlug) ?>"><img src="<?= e($rpImg) ?>" alt="<?= e($rp['title'] ?? '') ?>"></a></div>
                                    <div class="rc-post-content">
                                       <div class="rc-post-category"><a href="<?= e('/blog?lang=' . urlencode($currentLang)) ?>"><?= e($rp['category'] ?? '') ?></a></div>
                                       <h3 class="rc-post-title"><a href="<?= e($rpSlug) ?>"><?= e($rp['title'] ?? '') ?></a></h3>
                                       <div class="rc-post-meta"><span><?= e($rp['date'] ?? '') ?></span></div>
                                    </div>
                                 </div>
                                 <?php endforeach; ?>
                              </div>
                           </div>

                           <!-- Tags -->
                           <?php
                           $postTags = [];
                           foreach (($post['tags'] ?? []) as $t) {
                               $t = trim((string)$t);
                               if ($t !== '') $postTags[$t] = true;
                           }
                           if ($postTags):
                           ?>
                           <div class="sidebar-widget">
                              <h3 class="sidebar-widget-title"><?= e($blog['tagsTitle'] ?? 'Tags') ?></h3>
                              <div class="sidebar-widget-content">
                                 <div class="tagcloud">
                                    <?php foreach (array_keys($postTags) as $tag): ?>
                                    <a href="<?= e('/blog?lang=' . urlencode($currentLang)) ?>"><?= e($tag) ?></a>
                                    <?php endforeach; ?>
                                 </div>
                              </div>
                           </div>
                           <?php endif; ?>
                        </div>
                     </div>
                  </div>
               </div>
            </section>
            <!-- postbox content area end -->

            <!-- related blog area start -->
            <?php
            $relatedPosts = array_filter($posts, function($rp) use ($postId, $category) {
                return ($rp['id'] ?? '') != $postId && ($rp['category'] ?? '') === $category;
            });
            if (count($relatedPosts) < 3) {
                $relatedPosts = array_filter($posts, function($rp) use ($postId) {
                    return ($rp['id'] ?? '') != $postId;
                });
            }
            $relatedPosts = array_slice(array_values($relatedPosts), 0, 3);
            ?>
            <?php if ($relatedPosts): ?>
            <div class="tp-blog-details-related-ptb pt-100 pb-80">
               <div class="container">
                  <div class="row">
                     <div class="col-lg-12">
                        <h4 class="postbox-title fs-80 ff-thandar"><?= e($blog['relatedTitle'] ?? 'Related Posts') ?></h4>
                     </div>
                  </div>
                  <div class="row align-items-stretch px-blog-related-row">
                     <?php foreach ($relatedPosts as $rp):
                        $rpId = $rp['id'] ?? '';
                        $rpImg = imgSrc($rp['image'] ?? '', $rp['imageSrc'] ?? '');
                        $rpSlug = blogUrl($rp, $currentLang);
                     ?>
                     <div class="col-xl-4 col-lg-6 d-flex align-items-stretch mb-40">
                        <div class="px-blog-item px-orange-style px-blog-item--related w-100 mb-0">
                           <a href="<?= e($rpSlug) ?>">
                              <div class="px-blog-thumb ripple-image">
                                 <img src="<?= e($rpImg) ?>" alt="<?= e($rp['title'] ?? '') ?>">
                              </div>
                           </a>
                           <div class="px-blog-content">
                              <span class="px-blog-category"><?= e($rp['category'] ?? '') ?></span>
                              <h4 class="px-blog-title"><a href="<?= e($rpSlug) ?>"><?= e($rp['title'] ?? '') ?></a></h4>
                              <span class="px-blog-meta"><?= e($rp['date'] ?? '') ?></span>
                           </div>
                        </div>
                     </div>
                     <?php endforeach; ?>
                  </div>
               </div>
            </div>
            <?php endif; ?>
            <!-- related blog area end -->

<?php require_once __DIR__ . '/includes/footer.php'; ?>
