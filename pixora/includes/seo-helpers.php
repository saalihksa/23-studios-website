<?php
/**
 * SEO yardımcı fonksiyonlar — 23 Studios
 *
 * Kural: İngilizce (varsayılan dil) = temiz URL, lang parametresi YOK
 *        Türkçe                      = URL + ?lang=tr
 *        Arapça                      = URL + ?lang=ar
 * Bu şekilde Google, temiz İngilizce URL'leri indexler.
 */

if (!defined('SEO_BASE_URL'))   define('SEO_BASE_URL',  'https://23studios.org');
if (!defined('SEO_LOGO_URL'))   define('SEO_LOGO_URL',  'https://23studios.org/assets/img/logo/logo-orange.png');
if (!defined('SEO_SITE_NAME'))  define('SEO_SITE_NAME', '23 Studios');

/**
 * Mevcut sayfanın temiz (lang parametresiz) canonical URL yolunu döndürür.
 * Router kullanıldığında PAGE_PATH sabiti ile /projects/slug, /blog/slug vb.
 * Doğrudan PHP çağrısında: about.php → /about
 */
function cleanPagePath(?string $scriptName = null): string {
    $pagePath = defined('PAGE_PATH') ? PAGE_PATH : '';

    if ($pagePath !== '') {
        $path = $pagePath;
        // PAGE_PATH set ise slug zaten path içinde; router iç param'larını QS'den temizle
        $routerParams = ['bslug', 'slug', '_url', 'id'];
    } else {
        $script = $scriptName ?? basename($_SERVER['SCRIPT_NAME'] ?? '');
        $path = preg_replace('/\.php$/', '', $script);
        if ($path === 'index' || $path === '') $path = '/';
        else $path = '/' . ltrim($path, '/');
        $routerParams = [];
    }

    $qs = $_SERVER['QUERY_STRING'] ?? '';
    // 'lang=' parametresini daima çıkar (switcher yeniden ekler)
    $qs = preg_replace('/(?:^|&)lang=[^&]*/u', '', $qs);
    // PAGE_PATH varsa router iç parametrelerini de çıkar
    foreach ($routerParams as $_rp) {
        $qs = preg_replace('/(?:^|&)' . preg_quote($_rp, '/') . '=[^&]*/u', '', $qs);
    }
    $qs = ltrim($qs, '&');
    return $path . ($qs !== '' ? '?' . $qs : '');
}

/**
 * Verilen sayfa yolu ve dil için tam URL oluşturur.
 * EN: temiz URL (lang parametresi yok)
 * TR/AR: URL + ?lang=XX veya &lang=XX
 */
function pageUrl(string $cleanPath, string $lang = 'en'): string {
    $base = rtrim(SEO_BASE_URL, '/');
    $path = '/' . ltrim($cleanPath, '/');

    if ($lang === 'en') {
        return $base . $path;
    }
    $sep = (strpos($path, '?') !== false) ? '&' : '?';
    return $base . $path . $sep . 'lang=' . $lang;
}

/**
 * Mevcut sayfa için canonical URL'yi döndürür.
 * EN: temiz URL | TR/AR: URL + ?lang=XX
 */
function canonicalUrl(?string $scriptName = null): string {
    $path  = cleanPagePath($scriptName);
    $lang  = function_exists('currentLang') ? currentLang() : 'en';
    return pageUrl($path, $lang);
}

/**
 * hreflang link etiketlerini çıktılar.
 * en + x-default = temiz URL (lang parametresi YOK)
 * tr             = URL?lang=tr
 * ar             = URL?lang=ar
 */
function renderHreflangTags(?string $scriptName = null): void {
    $path = cleanPagePath($scriptName);

    echo '<link rel="alternate" hreflang="en"        href="' . htmlspecialchars(pageUrl($path, 'en')) . '">' . "\n   ";
    echo '<link rel="alternate" hreflang="tr"        href="' . htmlspecialchars(pageUrl($path, 'tr')) . '">' . "\n   ";
    echo '<link rel="alternate" hreflang="ar"        href="' . htmlspecialchars(pageUrl($path, 'ar')) . '">' . "\n   ";
    echo '<link rel="alternate" hreflang="x-default" href="' . htmlspecialchars(pageUrl($path, 'en')) . '">' . "\n";
}

/**
 * JSON-LD script etiketi çıktılar.
 */
function renderJsonLd(string $type, array $data): void {
    $jsonLd = ['@context' => 'https://schema.org', '@type' => $type] + $data;
    echo '<script type="application/ld+json">' . "\n";
    echo json_encode($jsonLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    echo "\n</script>\n";
}

/**
 * BreadcrumbList JSON-LD çıktılar.
 * $items = [['name'=>'...','url'=>'...'], ...] — boş url = mevcut sayfa (canonical kullanılır)
 */
function renderBreadcrumbJsonLd(array $items, ?string $currentUrl = null): void {
    $currentUrl = $currentUrl ?? (function_exists('canonicalUrl') ? canonicalUrl() : '');
    $list = [];
    $pos  = 1;
    foreach ($items as $item) {
        $name = is_array($item) ? ($item['name'] ?? $item[0] ?? '') : $item;
        $url  = is_array($item) ? ($item['url']  ?? $item[1] ?? '') : '';
        if (!$url) $url = $currentUrl;
        if ($url && strpos($url, 'http') !== 0) {
            $url = rtrim(SEO_BASE_URL, '/') . '/' . ltrim($url, '/');
        }
        $list[] = ['@type' => 'ListItem', 'position' => $pos++, 'name' => $name, 'item' => $url];
    }
    renderJsonLd('BreadcrumbList', ['itemListElement' => $list]);
}

/**
 * Organization JSON-LD çıktılar.
 */
function renderOrganizationJsonLd(array $overrides = []): void {
    $data = array_merge([
        'name'        => SEO_SITE_NAME,
        'url'         => SEO_BASE_URL,
        'logo'        => ['@type' => 'ImageObject', 'url' => SEO_LOGO_URL],
        'description' => 'Professional game localization, voice-over production and LQA services for AAA and indie game studios.',
        'foundingDate'=> '2009',
        'areaServed'  => 'Worldwide',
        'sameAs'      => [
            'https://www.instagram.com/23studiostr/',
            'https://www.linkedin.com/company/23-studios',
            'https://x.com/23StudiosTR',
        ],
    ], $overrides);
    renderJsonLd('Organization', $data);
}

/**
 * WebSite JSON-LD (sitelinks search box için) — sadece ana sayfada çağır.
 */
function renderWebSiteJsonLd(): void {
    renderJsonLd('WebSite', [
        'name'            => SEO_SITE_NAME,
        'url'             => SEO_BASE_URL,
        'potentialAction' => [
            '@type'       => 'SearchAction',
            'target'      => SEO_BASE_URL . '/blog?q={search_term_string}',
            'query-input' => 'required name=search_term_string',
        ],
    ]);
}

/**
 * Article JSON-LD — blog detay sayfaları için.
 */
function renderArticleJsonLd(array $post, string $pageUrl): void {
    $img = imgSrc($post['image'] ?? '', $post['imageSrc'] ?? '');
    $imgUrl = $img ? (strpos($img, 'http') === 0 ? $img : rtrim(SEO_BASE_URL, '/') . '/' . ltrim($img, '/')) : SEO_LOGO_URL;
    renderJsonLd('Article', [
        'headline'        => $post['title'] ?? '',
        'description'     => $post['excerpt'] ?? ($post['seoDesc'] ?? ''),
        'image'           => $imgUrl,
        'author'          => ['@type' => 'Person', 'name' => $post['author'] ?? SEO_SITE_NAME],
        'publisher'       => ['@type' => 'Organization', 'name' => SEO_SITE_NAME, 'logo' => ['@type' => 'ImageObject', 'url' => SEO_LOGO_URL]],
        'datePublished'   => $post['date'] ?? '',
        'dateModified'    => $post['date'] ?? '',
        'mainEntityOfPage'=> ['@type' => 'WebPage', '@id' => $pageUrl],
        'url'             => $pageUrl,
    ]);
}

/**
 * Proje / portföy öğesi için JSON-LD.
 */
function renderProjectJsonLd(array $project, string $pageUrl): void {
    $detail = $project['detail'] ?? [];
    $imgRaw = $detail['banner'] ?? ($project['cover'] ?? ($project['coverSrc'] ?? ''));
    $imgUrl = $imgRaw
        ? (strpos($imgRaw, 'http') === 0 ? $imgRaw : rtrim(SEO_BASE_URL, '/') . '/' . ltrim($imgRaw, '/'))
        : SEO_LOGO_URL;
    $desc = trim(($detail['summary1'] ?? '') . ' ' . ($detail['summary2'] ?? ''));
    renderJsonLd('CreativeWork', [
        'name'        => $detail['title'] ?? ($project['cardTitle'] ?? ($project['name'] ?? '')),
        'description' => $desc,
        'image'       => $imgUrl,
        'creator'     => ['@type' => 'Organization', 'name' => SEO_SITE_NAME],
        'url'         => $pageUrl,
        'keywords'    => implode(', ', (array)($project['categories'] ?? [])),
    ]);
}

/**
 * Sitemap ping — Google ve Bing'e bildirim gönderir.
 * API endpoint kaydettikten sonra çağrılır.
 */
function pingSitemapGoogle(): void {
    $sitemapUrl = urlencode(SEO_BASE_URL . '/sitemap.xml');
    @file_get_contents('https://www.google.com/ping?sitemap=' . $sitemapUrl);
    @file_get_contents('https://www.bing.com/ping?sitemap=' . $sitemapUrl);
}
