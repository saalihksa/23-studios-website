<?php
require_once __DIR__ . '/includes/functions.php';
if (!defined('PAGE_PATH')) define('PAGE_PATH', '/blog');
$pageSlug = 'blog';
// $loaderMsg tanımlanmıyor; header.php DB'den dile özel değeri okur

setPublicCache();

$breadcrumbs = [['Home', '/'], ['Blog', '/blog']];
require_once __DIR__ . '/includes/header.php';
?>
<style>
/* ── Blog kart eşit yükseklik ─────────────────────────────────────── */
.in-blog-list-area .row.gx-30 { align-items: stretch; }
.in-blog-list-area .col-xl-4,
.in-blog-list-area .col-lg-4,
.in-blog-list-area .col-md-6  { display: flex; margin-bottom: 30px; }
.tp-blog-item {
  display: flex !important;
  flex-direction: column;
  width: 100%;
  background: rgba(255,255,255,0.04);
  border-radius: 20px;
  overflow: hidden;
}
.tp-blog-thumb-wrapper { flex-shrink: 0; }
.tp-blog-thumb         { overflow: hidden; border-radius: 0; }
.tp-blog-thumb img {
  width: 100%;
  height: 260px;
  object-fit: cover;
  border-radius: 0;
  transition: transform 0.6s ease;
}
.tp-blog-item:hover .tp-blog-thumb img { transform: scale(1.06); }
.tp-blog-content {
  flex: 1;
  display: flex;
  flex-direction: column;
  padding: 20px 24px 24px;
}
/* ── Blog metin renkleri beyaz ────────────────────────────────────── */
.tp-blog-meta         { display: flex; gap: 12px; flex-wrap: wrap; }
.tp-blog-meta span    { color: rgba(255,255,255,0.55) !important; font-size: 13px; }
.tp-blog-title        { margin-top: 10px; flex: 1; }
.tp-blog-title a      { color: #ffffff !important; font-size: 18px; line-height: 1.45; }
.tp-blog-title a:hover{ color: var(--tp-theme-1, #ff5500) !important; }
/* Sayfalama */
.in-blog-pagination {
  display: none;
  flex-wrap: wrap;
  align-items: center;
  justify-content: center;
  gap: 8px 10px;
  margin-top: 36px;
  padding-top: 28px;
  border-top: 1px solid rgba(255,255,255,0.08);
}
.in-blog-pagination.is-visible { display: flex; }
.in-blog-page-prev,
.in-blog-page-next {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-width: 40px;
  height: 40px;
  padding: 0 12px;
  border-radius: 8px;
  border: 1px solid rgba(255,255,255,0.12);
  color: rgba(255,255,255,0.85);
  font-size: 14px;
  text-decoration: none;
  transition: border-color .2s, background .2s, color .2s;
}
.in-blog-page-prev:hover,
.in-blog-page-next:hover:not(.is-disabled) {
  border-color: rgba(220,38,38,0.5);
  color: #fff;
}
.in-blog-page-prev.is-disabled,
.in-blog-page-next.is-disabled {
  opacity: 0.35;
  pointer-events: none;
  cursor: default;
}
.in-blog-pagination-numbers {
  display: flex;
  flex-wrap: wrap;
  gap: 6px;
  align-items: center;
  justify-content: center;
}
.in-blog-page-num {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-width: 40px;
  height: 40px;
  padding: 0 10px;
  border-radius: 8px;
  border: 1px solid rgba(255,255,255,0.1);
  color: rgba(255,255,255,0.75);
  font-size: 14px;
  font-weight: 600;
  text-decoration: none;
  transition: border-color .2s, background .2s, color .2s;
}
.in-blog-page-num:hover {
  border-color: rgba(220,38,38,0.45);
  color: #fff;
}
.in-blog-page-num.is-active {
  background: rgba(220,38,38,0.2);
  border-color: #dc2626;
  color: #fff;
}
</style>
<?php

$blog        = getSection('blog');
$categories  = $blog['categories'] ?? [];
$currentLang = currentLang();

// Postlar ve kategoriler yalnızca aktif dile ait verilerden çekilir.
$posts = array_values(array_filter($blog['posts'] ?? [], function ($p) {
    return ($p['status'] ?? 'published') !== 'draft';
}));
?>

            <!-- hero area start -->
            <div class="in-blog-hero-area in-blog-hero-ptb">
               <div class="container container-1750">
                  <div class="row">
                     <div class="col-xl-12">
                        <div class="in-blog-hero-content">
                           <h3 class="in-blog-hero-title">
                              <span class="in-blog-hero-title-text"><?= e($blog['heroTitle'] ?? 'Insights & Industry') ?></span>
                              <span class="in-blog-hero-news"><?= e($blog['heroHighlight'] ?? 'News') ?></span>
                           </h3>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <!-- hero area end -->

            <!-- blog list area start -->
            <div class="in-blog-list-area px-orange-style pb-90">
               <div class="container container-1750">
                  <div class="in-blog-list-category-wrap">
                     <div class="row align-items-center">
                        <div class="col-xl-10">
                           <div class="in-blog-list-category" id="in-blog-category-filters">
                              <a href="#" class="in-blog-cat-link" data-category=""><span class="active"><?= e($blog['allLabel'] ?? 'All') ?></span></a>
                              <?php
                              $catList = array_filter($categories, function ($c) { return strtolower(trim($c)) !== 'all'; });
                              foreach ($catList as $cat):
                              ?><a href="#" class="in-blog-cat-link" data-category="<?= e($cat) ?>"><span><?= e($cat) ?></span></a><?php endforeach; ?>
                           </div>
                        </div>
                        <div class="col-xl-2">
                           <div id="in-blog-list-search" class="in-blog-list-search d-flex justify-content-xl-end">
                              <form action="#" id="in-blog-search-form" role="search">
                                 <div class="in-blog-list-search-input p-relative">
                                    <input type="text" id="in-blog-search-input" name="s" placeholder="<?= e($blog['searchPlaceholder'] ?? 'Search...') ?>" autocomplete="off">
                                    <div class="in-blog-list-search-icon">
                                       <span>
                                          <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                             <path d="M9.88888 18.7778C14.7981 18.7778 18.7778 14.7981 18.7778 9.88888C18.7778 4.97969 14.7981 1 9.88888 1C4.97969 1 1 4.97969 1 9.88888C1 14.7981 4.97969 18.7778 9.88888 18.7778Z" stroke="currentcolor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                             <path d="M21 21L16.1666 16.1666" stroke="currentcolor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                          </svg>
                                       </span>
                                    </div>
                                 </div>
                              </form>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="row gx-30" id="in-blog-posts-grid">
                     <?php foreach ($posts as $i => $post):
                        $postId    = $post['id'] ?? $i;
                        $title     = $post['title'] ?? '';
                        $category  = $post['category'] ?? '';
                        $date      = $post['date'] ?? '';
                        $excerpt   = $post['excerpt'] ?? ($post['seoDesc'] ?? '');
                        $author    = $post['author'] ?? '';
                        $tags      = is_array($post['tags'] ?? null) ? implode(' ', $post['tags']) : '';
                        $searchTxt = strtolower($title . ' ' . $category . ' ' . $author . ' ' . $excerpt . ' ' . $tags);
                        $imgPath   = imgSrc($post['image'] ?? '', $post['imageSrc'] ?? '');
                        $slug      = blogUrl($post, $currentLang);
                     ?>
                     <div class="col-xl-4 col-lg-4 col-md-6 in-blog-post-col" data-category="<?= e($category) ?>" data-search="<?= e($searchTxt) ?>">
                        <div class="tp-blog-item">
                           <div class="tp-blog-thumb-wrapper">
                              <div class="tp-blog-thumb p-relative fix">
                                 <a href="<?= e($slug) ?>"><img src="<?= e($imgPath) ?>" alt="<?= e($title) ?>" loading="lazy" decoding="async"></a>
                              </div>
                           </div>
                           <div class="tp-blog-content">
                              <div class="tp-blog-meta mb-5">
                                 <span><?= e($category) ?></span>
                                 <span><?= e($date) ?></span>
                              </div>
                              <h3 class="tp-blog-title"><a href="<?= e($slug) ?>"><?= e($title) ?></a></h3>
                           </div>
                        </div>
                     </div>
                     <?php endforeach; ?>
                  </div>
                  <nav class="in-blog-pagination" id="in-blog-pagination" aria-label="Blog sayfalama">
                     <a href="#" class="in-blog-page-prev" id="in-blog-page-prev" aria-label="Önceki">«</a>
                     <span class="in-blog-pagination-numbers" id="in-blog-pagination-numbers"></span>
                     <a href="#" class="in-blog-page-next" id="in-blog-page-next" aria-label="Sonraki">»</a>
                  </nav>
                  <div id="in-blog-no-results" class="col-12 text-center py-5" style="display:none;">
                     <p class="mb-0" style="color:rgba(255,255,255,0.6);font-size:16px;"><?= e($blog['noResultsText'] ?? 'No posts found.') ?></p>
                  </div>
               </div>
            </div>
            <!-- blog area end -->

<script>
(function() {
  var PER_PAGE = 6;
  var grid = document.getElementById('in-blog-posts-grid');
  var cols = grid ? grid.querySelectorAll('.in-blog-post-col') : [];
  var noResults = document.getElementById('in-blog-no-results');
  var catLinks = document.querySelectorAll('#in-blog-category-filters .in-blog-cat-link');
  var searchInput = document.getElementById('in-blog-search-input');
  var searchForm = document.getElementById('in-blog-search-form');
  var pagNav = document.getElementById('in-blog-pagination');
  var pagNumbers = document.getElementById('in-blog-pagination-numbers');
  var btnPrev = document.getElementById('in-blog-page-prev');
  var btnNext = document.getElementById('in-blog-page-next');

  var params = new URLSearchParams(window.location.search);
  var currentCategory = (params.get('category') || params.get('cat') || '').trim();
  var searchQuery = (params.get('s') || params.get('q') || params.get('search') || '').trim().toLowerCase();
  var currentPage = Math.max(1, parseInt(params.get('page') || '1', 10) || 1);

  function catMatch(a, b) {
    var x = (a || '').trim().toLowerCase();
    var y = (b || '').trim().toLowerCase();
    return x === y;
  }

  if (searchQuery && searchInput) {
    searchInput.value = params.get('s') || params.get('q') || params.get('search') || '';
    var wrap = searchInput.closest('.in-blog-list-search-input');
    if (wrap) wrap.classList.add('active');
  }
  if (catLinks.length) {
    catLinks.forEach(function(a) {
      var cat = (a.getAttribute('data-category') || '').trim();
      a.querySelector('span').classList.toggle('active', catMatch(cat, currentCategory));
    });
  }

  function getMatchingCols() {
    var out = [];
    cols.forEach(function(col) {
      var cat = (col.getAttribute('data-category') || '').trim();
      var txt = (col.getAttribute('data-search') || '').toLowerCase();
      var matchCat = !currentCategory || catMatch(cat, currentCategory);
      var matchSearch = !searchQuery || txt.indexOf(searchQuery) >= 0;
      if (matchCat && matchSearch) out.push(col);
    });
    return out;
  }

  function renderPagination(totalMatching) {
    if (!pagNav || !pagNumbers || !btnPrev || !btnNext) return;
    var totalPages = Math.max(1, Math.ceil(totalMatching / PER_PAGE));
    if (currentPage > totalPages) currentPage = totalPages;
    if (currentPage < 1) currentPage = 1;
    if (totalMatching === 0) {
      pagNav.classList.remove('is-visible');
      return;
    }
    if (totalPages <= 1) {
      pagNav.classList.remove('is-visible');
      return;
    }
    pagNav.classList.add('is-visible');
    pagNumbers.innerHTML = '';
    for (var p = 1; p <= totalPages; p++) {
      (function(pageNum) {
        var a = document.createElement('a');
        a.href = '#';
        a.className = 'in-blog-page-num' + (pageNum === currentPage ? ' is-active' : '');
        a.setAttribute('aria-label', 'Sayfa ' + pageNum);
        if (pageNum === currentPage) a.setAttribute('aria-current', 'page');
        a.textContent = String(pageNum);
        a.addEventListener('click', function(ev) {
          ev.preventDefault();
          currentPage = pageNum;
          applyFilters();
          updateUrl();
          window.scrollTo({ top: grid ? grid.offsetTop - 100 : 0, behavior: 'smooth' });
        });
        pagNumbers.appendChild(a);
      })(p);
    }
    btnPrev.classList.toggle('is-disabled', currentPage <= 1);
    btnNext.classList.toggle('is-disabled', currentPage >= totalPages);
  }

  function applyFilters() {
    var matching = getMatchingCols();
    var total = matching.length;
    var totalPages = Math.max(1, Math.ceil(total / PER_PAGE));
    if (currentPage > totalPages) currentPage = totalPages;
    if (currentPage < 1) currentPage = 1;

    cols.forEach(function(col) { col.style.display = 'none'; });

    if (total === 0) {
      if (noResults) noResults.style.display = 'block';
      if (grid) grid.style.display = 'none';
      renderPagination(0);
      return;
    }
    if (noResults) noResults.style.display = 'none';
    if (grid) grid.style.display = '';

    var start = (currentPage - 1) * PER_PAGE;
    matching.slice(start, start + PER_PAGE).forEach(function(col) {
      col.style.display = '';
    });
    renderPagination(total);
  }

  function updateUrl() {
    var url = new URL(window.location.href);
    if (currentCategory) url.searchParams.set('category', currentCategory);
    else url.searchParams.delete('category');
    if (searchQuery) url.searchParams.set('s', searchQuery);
    else url.searchParams.delete('s');
    if (currentPage > 1) url.searchParams.set('page', String(currentPage));
    else url.searchParams.delete('page');
    window.history.replaceState({}, '', url.toString());
  }

  if (catLinks.length) {
    catLinks.forEach(function(a) {
      a.addEventListener('click', function(e) {
        e.preventDefault();
        currentCategory = (a.getAttribute('data-category') || '').trim();
        currentPage = 1;
        catLinks.forEach(function(l) { l.querySelector('span').classList.remove('active'); });
        a.querySelector('span').classList.add('active');
        applyFilters();
        updateUrl();
      });
    });
  }

  if (btnPrev) {
    btnPrev.addEventListener('click', function(e) {
      e.preventDefault();
      if (currentPage <= 1) return;
      currentPage--;
      applyFilters();
      updateUrl();
      window.scrollTo({ top: grid ? grid.offsetTop - 100 : 0, behavior: 'smooth' });
    });
  }
  if (btnNext) {
    btnNext.addEventListener('click', function(e) {
      e.preventDefault();
      var total = getMatchingCols().length;
      var totalPages = Math.max(1, Math.ceil(total / PER_PAGE));
      if (currentPage >= totalPages) return;
      currentPage++;
      applyFilters();
      updateUrl();
      window.scrollTo({ top: grid ? grid.offsetTop - 100 : 0, behavior: 'smooth' });
    });
  }

  if (searchInput) {
    function syncSearchActive() {
      var wrap = searchInput.closest('.in-blog-list-search-input');
      if (wrap) wrap.classList.toggle('active', searchQuery.length > 0 || document.activeElement === searchInput);
    }
    searchInput.addEventListener('input', function() {
      searchQuery = (searchInput.value || '').trim().toLowerCase();
      currentPage = 1;
      applyFilters();
      updateUrl();
      syncSearchActive();
    });
    searchInput.addEventListener('focus', function() {
      var wrap = searchInput.closest('.in-blog-list-search-input');
      if (wrap) wrap.classList.add('active');
    });
    searchInput.addEventListener('blur', function() {
      setTimeout(syncSearchActive, 150);
    });
    if (searchForm) {
      searchForm.addEventListener('submit', function(e) {
        e.preventDefault();
        searchInput.focus();
      });
    }
  }

  applyFilters();
})();
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
