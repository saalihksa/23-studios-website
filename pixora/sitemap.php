<?php
/**
 * 23 Studios — Dinamik XML Sitemap
 * .htaccess ile sitemap.xml olarak sunulur.
 *
 * URL kuralı:
 *   EN (varsayılan, Google bu URL'leri indexler) = temiz URL, lang parametresi YOK
 *   TR = URL?lang=tr
 *   AR = URL?lang=ar
 */
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/seo-helpers.php';

// Cache: sitemap 1 saatlik ETag/Last-Modified
$cacheKey = 'sitemap_generated';
$stmt = db()->prepare('SELECT MAX(updated_at) AS last FROM sections');
$stmt->execute();
$lastRow   = $stmt->fetch();
$lastmod   = $lastRow['last'] ?? date('Y-m-d H:i:s');
$etag      = md5($lastmod);
$lastmodTs = strtotime($lastmod);

header('Content-Type: application/xml; charset=utf-8');
header('Last-Modified: ' . gmdate('D, d M Y H:i:s', $lastmodTs) . ' GMT');
header('Cache-Control: public, max-age=3600');
header('ETag: "' . $etag . '"');

// 304 Not Modified kontrolü
if (
    (isset($_SERVER['HTTP_IF_NONE_MATCH'])     && trim($_SERVER['HTTP_IF_NONE_MATCH']) === '"' . $etag . '"') ||
    (isset($_SERVER['HTTP_IF_MODIFIED_SINCE']) && strtotime($_SERVER['HTTP_IF_MODIFIED_SINCE']) >= $lastmodTs)
) {
    http_response_code(304);
    exit;
}

$base = rtrim(SEO_BASE_URL, '/');

// Tüm section lastmod değerlerini tek sorguda çek
$_sitemapLastmods = [];
try {
    $lmStmt = db()->prepare("SELECT section_key, MAX(updated_at) AS m FROM sections GROUP BY section_key");
    $lmStmt->execute();
    foreach ($lmStmt->fetchAll(PDO::FETCH_ASSOC) as $lmRow) {
        $_sitemapLastmods[$lmRow['section_key']] = $lmRow['m'];
    }
} catch (Throwable $_lmEx) {
    error_log('[sitemap] lastmod sorgusu hatası: ' . $_lmEx->getMessage());
}

/**
 * EN temiz URL döndürür: https://23studios.org/about
 */
function urlEn(string $path): string {
    global $base;
    $p = ltrim($path, '/');
    return $p === '' ? $base . '/' : $base . '/' . $p;
}

/**
 * TR / AR URL döndürür: https://23studios.org/about?lang=tr
 */
function urlLang(string $path, string $lang): string {
    $en  = urlEn($path);
    $sep = (strpos($en, '?') !== false) ? '&' : '?';
    return $en . $sep . 'lang=' . $lang;
}

/**
 * Sections tablosundan en son güncelleme zamanını alır.
 * Tüm anahtar/tarih çiftleri tek sorguda önceden yüklenmiştir.
 */
function sectionLastmod(string ...$keys): string {
    global $_sitemapLastmods;
    if (!$keys) return date('c');
    $best = null;
    foreach ($keys as $k) {
        $ts = $_sitemapLastmods[$k] ?? null;
        if ($ts !== null && ($best === null || $ts > $best)) {
            $best = $ts;
        }
    }
    return $best !== null ? date('c', strtotime($best)) : date('c');
}

/**
 * Tek <url> kaydı yazar.
 * EN = canonical (temiz), TR + AR = alternate, x-default = EN
 * $image = ['loc' => '...', 'title' => '...'] — opsiyonel görsel (image sitemap)
 */
function writeUrl(XMLWriter $x, string $path, float $pri, string $lastmod, string $freq = 'monthly', ?array $image = null): void {
    $x->startElement('url');
    $x->writeElement('loc',        urlEn($path));
    // hreflang: en + x-default = temiz URL
    foreach ([
        'en'        => urlEn($path),
        'tr'        => urlLang($path, 'tr'),
        'ar'        => urlLang($path, 'ar'),
        'x-default' => urlEn($path),
    ] as $hl => $href) {
        $x->startElementNs('xhtml', 'link', null);
        $x->writeAttribute('rel',      'alternate');
        $x->writeAttribute('hreflang', $hl);
        $x->writeAttribute('href',     $href);
        $x->endElement();
    }
    // Görsel (image sitemap) — Google resim indexlemesi için
    if ($image && !empty($image['loc'])) {
        $x->startElementNs('image', 'image', null);
        $x->writeElementNs('image', 'loc', null, $image['loc']);
        if (!empty($image['title'])) {
            $x->writeElementNs('image', 'title', null, $image['title']);
        }
        $x->endElement();
    }
    $x->writeElement('lastmod',    $lastmod);
    $x->writeElement('changefreq', $freq);
    $x->writeElement('priority',   number_format($pri, 1));
    $x->endElement();
}

/**
 * Görsel URL'sini mutlak URL'ye çevirir; görsel yoksa null döner.
 */
function absoluteImgUrl(string $src): ?string {
    $src = trim($src);
    if (!$src) return null;
    if (strpos($src, 'http') === 0) return $src;
    global $base;
    return $base . '/' . ltrim($src, '/');
}

try {
    $xw = new XMLWriter();
    $xw->openMemory();
    $xw->setIndent(true);
    $xw->setIndentString('  ');
    $xw->startDocument('1.0', 'UTF-8');
    $xw->startElementNs(null, 'urlset', 'http://www.sitemaps.org/schemas/sitemap/0.9');
    $xw->writeAttributeNs('xmlns', 'xhtml', null, 'http://www.w3.org/1999/xhtml');
    $xw->writeAttributeNs('xmlns', 'image', null, 'http://www.google.com/schemas/sitemap-image/1.1');

    // Ana Sayfa
    writeUrl($xw, '/', 1.0, sectionLastmod('home_testimonials', 'home_blog_featured', 'seo'), 'weekly');

    // Hakkımızda
    writeUrl($xw, 'about', 0.8, sectionLastmod('seo'), 'monthly');

    // Hizmetler
    writeUrl($xw, 'services', 0.9, sectionLastmod('services'), 'weekly');

    // Projeler listesi
    writeUrl($xw, 'projects', 0.8, sectionLastmod('projects'), 'weekly');

    // Her proje detayı — SEO-friendly URL: /projects/[slug]
    $projData = getSection('projects', 'en');
    $projLast = sectionLastmod('projects');
    foreach ($projData['projects'] ?? [] as $p) {
        $pTitle = trim($p['cardTitle'] ?? ($p['name'] ?? ''));
        if (!$pTitle && empty($p['id'])) continue;
        $pCover = absoluteImgUrl($p['detail']['banner'] ?? ($p['cover'] ?? ($p['coverSrc'] ?? '')));
        writeUrl($xw, projectSeoPath($p), 0.7, $projLast, 'monthly',
            $pCover ? ['loc' => $pCover, 'title' => $pTitle] : null);
    }

    // IndieSync listesi
    writeUrl($xw, 'indiesync', 0.7, sectionLastmod('indiesync'), 'weekly');

    // Her IndieSync proje detayı — SEO-friendly URL: /indiesync/[slug]
    $indieData = getSection('indiesync', 'en');
    $indieLast = sectionLastmod('indiesync');
    foreach ($indieData['projects'] ?? [] as $p) {
        $iTitle = trim($p['cardTitle'] ?? ($p['name'] ?? ''));
        if (!$iTitle && empty($p['id'])) continue;
        $iCover = absoluteImgUrl($p['detail']['banner'] ?? ($p['cover'] ?? ($p['coverSrc'] ?? '')));
        writeUrl($xw, indiesyncSeoPath($p), 0.6, $indieLast, 'monthly',
            $iCover ? ['loc' => $iCover, 'title' => $iTitle] : null);
    }

    // Ekip
    writeUrl($xw, 'team', 0.7, sectionLastmod('team'), 'monthly');

    // Blog listesi
    writeUrl($xw, 'blog', 0.8, sectionLastmod('blog'), 'weekly');

    // Her blog yazısı — SEO-friendly URL: /blog/[slug], changefreq: weekly
    $blogData = getSection('blog', 'en');
    $blogLast = sectionLastmod('blog');
    foreach ($blogData['posts'] ?? [] as $post) {
        // Yayınlanmış + başlığı olan postları dahil et (index.php ile tutarlı)
        if (($post['status'] ?? 'published') === 'draft') continue;
        $bTitle = trim($post['title'] ?? '');
        if (!$bTitle) continue;
        // Per-post lastmod: post tarihi varsa onu kullan, yoksa section lastmod
        $bDate = '';
        if (!empty($post['date'])) {
            $bTs = strtotime($post['date']);
            if ($bTs) $bDate = date('c', $bTs);
        }
        $bLastmod = $bDate ?: $blogLast;
        $bImg = absoluteImgUrl($post['image'] ?? ($post['imageSrc'] ?? ''));
        writeUrl($xw, blogSeoPath($post), 0.7, $bLastmod, 'weekly',
            $bImg ? ['loc' => $bImg, 'title' => $bTitle] : null);
    }

    // İletişim
    writeUrl($xw, 'contact', 0.7, sectionLastmod('contact'), 'monthly');

    $xw->endElement(); // urlset
    $xw->endDocument();

    echo $xw->outputMemory();

} catch (Throwable $e) {
    http_response_code(500);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Sitemap oluşturulamadı.';
}
