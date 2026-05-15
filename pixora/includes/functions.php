<?php
/**
 * Frontend yardımcı fonksiyonlar
 */
require_once __DIR__ . '/db.php';

/**
 * Public sayfalar için cache header'ları ayarla.
 * Admin veya ?preview ile gelindiyse cache kapalı.
 */
function setPublicCache(): void {
    $isAdminPreview = !empty($_GET['preview'])
        || (isset($_SERVER['HTTP_REFERER']) && strpos($_SERVER['HTTP_REFERER'], '/admin') !== false);
    if ($isAdminPreview) {
        header('Cache-Control: no-cache, no-store, must-revalidate');
        header('Pragma: no-cache');
        header('Expires: 0');
    } else {
        header('Cache-Control: public, max-age=300');
        header('Expires: ' . gmdate('D, d M Y H:i:s', time() + 300) . ' GMT');
    }
}

/**
 * Projeler / IndieSync: id biçimi seed/admin/DB arasında farklı olabiliyor (p_12, p-12, 12).
 * Detay sayfası ve çok dilliyi eşlerken katı string karşılaştırması içeriği "yok" gösterir.
 */
function projectIdsLooselyMatch(mixed $a, mixed $b): bool {
    if ($a === null || $b === null) {
        return false;
    }
    if ((string) $a === (string) $b) {
        return true;
    }
    $sa = trim((string) $a);
    $sb = trim((string) $b);
    if ($sa === '' || $sb === '') {
        return false;
    }
    $digitsA = null;
    $digitsB = null;
    if (preg_match('/^p[_-]?(\d+)$/i', $sa, $m)) {
        $digitsA = $m[1];
    } elseif (ctype_digit($sa)) {
        $digitsA = $sa;
    }
    if (preg_match('/^p[_-]?(\d+)$/i', $sb, $m)) {
        $digitsB = $m[1];
    } elseif (ctype_digit($sb)) {
        $digitsB = $sb;
    }

    return $digitsA !== null && $digitsB !== null && $digitsA === $digitsB;
}

function getSeo(string $pageSlug): array {
    $seo = getSection('seo');
    $global = [
        'siteName'    => $seo['siteName'] ?? '23 Studios',
        'canonical'   => $seo['canonical'] ?? '',
        'defaultDesc' => $seo['defaultDesc'] ?? '',
        'ogImage'     => $seo['ogImage'] ?? '',
        'gaId'        => $seo['gaId'] ?? '',
        'gtmId'       => $seo['gtmId'] ?? '',
        'gsc'         => $seo['gsc'] ?? '',
        'headCode'    => $seo['headCode'] ?? '',
    ];
    $page = $seo['pages'][$pageSlug] ?? [];
    return array_merge($global, [
        'title'    => $page['title'] ?? $global['siteName'],
        'desc'     => $page['desc'] ?? $global['defaultDesc'],
        'ogTitle'  => $page['ogTitle'] ?? '',
        'keywords' => $page['keywords'] ?? '',
    ]);
}

function getNav(): array {
    return getSection('navigation');
}

function getFooter(): array {
    return getSection('footer');
}

function nl2items(string $text): array {
    return array_filter(array_map('trim', explode("\n", $text)));
}

/**
 * Dile göre arayüz etiketi döndürür (DB gerektirmeyen kısa UI metinleri için).
 * Kullanım: uiLabel('prev'), uiLabel('next', 'ar')
 */
function uiLabel(string $key, string $lang = ''): string {
    if (!$lang) $lang = currentLang();
    static $map = [
        'prev'       => ['tr' => 'Önceki',          'en' => 'Previous',     'ar' => 'السابق'],
        'next'       => ['tr' => 'Sonraki',          'en' => 'Next',         'ar' => 'التالي'],
        'video'      => ['tr' => 'Hero videosu',     'en' => 'Hero video',   'ar' => 'فيديو البطل'],
        'search'     => ['tr' => 'Ara',              'en' => 'Search',       'ar' => 'بحث'],
        'play'       => ['tr' => 'Oynat',            'en' => 'Play',         'ar' => 'تشغيل'],
        'close'      => ['tr' => 'Kapat',            'en' => 'Close',        'ar' => 'إغلاق'],
        'open_menu'  => ['tr' => 'Menüyü aç',       'en' => 'Open menu',    'ar' => 'افتح القائمة'],
        'read_more'  => ['tr' => 'Devamını oku',     'en' => 'Read more',    'ar' => 'اقرأ المزيد'],
        'form_msg'   => ['tr' => 'Projenizden bahsedin…', 'en' => 'Tell us about your project…', 'ar' => 'أخبرنا عن مشروعك…'],
    ];
    return $map[$key][$lang] ?? $map[$key]['en'] ?? $key;
}

function imgSrc(string $path, string $imageSrc = ''): string {
    if ($imageSrc && strpos($imageSrc, 'data:') === 0) return $imageSrc;
    if ($path) return $path;
    return '';
}

/**
 * Statik medya yolu (assets/, uploads/…) için tarayıcıda doğru mutlak path.
 * /projects/index.php altında çalışırken göreli "assets/..." → /projects/assets/... olur (404);
 * bu fonksiyon uygulama köküne göre /assets/... veya /pixora/assets/... üretir.
 */
function publicAssetUrl(string $path): string {
    $path = trim($path);
    if ($path === '') {
        return '';
    }
    if (preg_match('#^(https?:)?//#i', $path) || str_starts_with($path, 'data:')) {
        return $path;
    }
    $path = str_replace('\\', '/', $path);
    $path = ltrim($path, '/');

    $sn = $_SERVER['SCRIPT_NAME'] ?? '';
    if ($sn === '') {
        return '/' . $path;
    }
    $scriptDir = str_replace('\\', '/', dirname($sn));
    if ($scriptDir === '/' || $scriptDir === '.' || $scriptDir === '') {
        $base = '';
    } else {
        $base = rtrim($scriptDir, '/');
        /* projects/index.php, indiesync/index.php, blog/index.php → göreli asset kökü bir üstte */
        if (preg_match('#/(projects|indiesync|blog)$#i', $base)) {
            $parent = dirname($base);
            if ($parent === '/' || $parent === '.' || $parent === '' || $parent === '\\') {
                $base = '';
            } else {
                $base = rtrim(str_replace('\\', '/', $parent), '/');
            }
        }
    }
    if ($base === '' || $base === '/') {
        return '/' . $path;
    }
    return $base . '/' . $path;
}

/**
 * Proje kartı / liste kapak görseli URL’si (DB’deki cover + eski klasör yolu düzeltmesi).
 */
function projectCoverUrl(array $project): string {
    $coverSrc = $project['coverSrc'] ?? '';
    if ($coverSrc !== '' && str_starts_with($coverSrc, 'data:')) {
        return $coverSrc;
    }
    $path = trim($project['cover'] ?? '');
    if ($path === '') {
        return '';
    }
    if (preg_match('#^(https?:)?//#i', $path) || str_starts_with($path, 'data:')) {
        return $path;
    }
    if (!str_contains($path, 'projects-image/')
        && str_contains($path, 'assets/img/projects/')) {
        $alt = str_replace('assets/img/projects/', 'assets/img/projects-image/', $path);
        $root = dirname(__DIR__);
        $check = $root . '/' . ltrim(str_replace('\\', '/', $alt), '/');
        if (is_file($check)) {
            $path = $alt;
        }
    }
    return publicAssetUrl($path);
}

/**
 * Yükleme dizininin base path'ini döndürür.
 * Root kurulum: ''  |  Alt dizin kurulum: '/subdir' vb.
 */
function basePath(): string {
    return defined('BASE_PATH') ? BASE_PATH : '';
}

/**
 * What We Do başlığı için güvenli HTML: sadece <b> ve <br> etiketlerine izin verir.
 * Admin panelde <b>kelime</b> ile işaretlenen kısımlar kırmızı görünür.
 */
function wwdTitleHtml(string $str): string {
    $escaped = htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
    $escaped = preg_replace('/&lt;b&gt;(.*?)&lt;\/b&gt;/s', '<b>$1</b>', $escaped);
    $escaped = str_replace(['&lt;br&gt;', '&lt;br\/&gt;', '&lt;br \/&gt;'], '<br>', $escaped);
    return $escaped;
}

/**
 * Metni URL-uyumlu slug'a dönüştürür (Türkçe karakter desteği dahil).
 */
function slugify(string $text): string {
    $map = [
        'ğ'=>'g','Ğ'=>'g','ş'=>'s','Ş'=>'s','ı'=>'i','İ'=>'i',
        'ö'=>'o','Ö'=>'o','ü'=>'u','Ü'=>'u','ç'=>'c','Ç'=>'c',
        "\xE2\x80\x94"=>'-', "\xE2\x80\x93"=>'-',
        "\xE2\x84\xA2"=>'', "\xC2\xAE"=>'', "\xC2\xA9"=>'',
        ':'=>'',
        "\xE2\x80\x99"=>'', "\xE2\x80\x98"=>'',
        "\xE2\x80\x9C"=>'', "\xE2\x80\x9D"=>'',
        "'"=>'', '"'=>'',
    ];
    $text = strtr($text, $map);
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    return trim($text, '-');
}

/**
 * ID'den dil-bağımsız URL slug'ı türetir (geriye dönük uyumluluk için kalır).
 * b_1 → b-1 | p_1 → p-1 | i_1 → i-1
 */
function idSlug(string $id): string {
    return slugify(str_replace('_', '-', $id));
}

/**
 * Belirli bir section'ın EN verisinden ID'ye göre itemi bulup İngilizce başlığından slug üretir.
 * getSection static cache kullanır; döngüde çağırılsa bile tek DB sorgusu olur.
 *
 * @param string $id        Item ID (örn: b_1, p_2, i_3)
 * @param string $section   Section adı (blog | projects | indiesync)
 * @param string $field     Başlık alanı (title | cardTitle | name)
 * @param string $fallback  EN başlık bulunamazsa kullanılacak slug
 */
function enTitleSlug(string $id, string $section, string $field = 'title', string $fallback = ''): string {
    if (!$id) return $fallback ?: 'item';
    $idNorm = (string) $id;
    static $cache = [];
    $cacheKey = $section . ':' . $idNorm;
    if (isset($cache[$cacheKey])) return $cache[$cacheKey];

    $data  = getSection($section, 'en');
    $items = $data['posts'] ?? $data['projects'] ?? [];
    foreach ($items as $item) {
        if ((string) ($item['id'] ?? '') === $idNorm) {
            $title = $item[$field] ?? $item['cardTitle'] ?? $item['name'] ?? $item['title'] ?? '';
            return $cache[$cacheKey] = $title ? slugify($title) : idSlug($idNorm);
        }
    }
    return $cache[$cacheKey] = $fallback ?: idSlug($idNorm);
}

/**
 * Proje için sitemap/canonical path döndürür: projects/[slug]
 * Slug her zaman EN cardTitle'dan türetilir — dil değişse URL değişmez.
 */
function projectSeoPath(array $project): string {
    $id   = $project['id'] ?? '';
    $slug = $id
        ? enTitleSlug($id, 'projects', 'cardTitle')
        : slugify($project['cardTitle'] ?? $project['name'] ?? 'project');
    return 'projects/' . $slug;
}

/**
 * Proje için SEO-dostu URL döndürür: [BASE]/projects/[slug]
 */
function projectUrl(array $project, string $lang = 'en'): string {
    $id   = $project['id'] ?? '';
    $slug = $id
        ? enTitleSlug($id, 'projects', 'cardTitle')
        : slugify($project['cardTitle'] ?? $project['name'] ?? 'project');
    $base = basePath() . '/projects/' . $slug;
    return $lang === 'en' ? $base : $base . '?lang=' . rawurlencode($lang);
}

/**
 * Blog yazısı için sitemap/canonical path döndürür: blog/[slug]
 */
function blogSeoPath(array $post): string {
    $id   = $post['id'] ?? '';
    $slug = $id
        ? enTitleSlug($id, 'blog', 'title')
        : slugify($post['title'] ?? 'post');
    return 'blog/' . $slug;
}

/**
 * Blog yazısı için SEO-dostu URL: [BASE]/blog/[slug]
 */
function blogUrl(array $post, string $lang = 'en'): string {
    $id   = $post['id'] ?? '';
    $slug = $id
        ? enTitleSlug($id, 'blog', 'title')
        : slugify($post['title'] ?? 'post');
    $base = basePath() . '/blog/' . $slug;
    return $lang === 'en' ? $base : $base . '?lang=' . rawurlencode($lang);
}

/**
 * IndieSync projesi için sitemap/canonical path döndürür: indiesync/[slug]
 */
function indiesyncSeoPath(array $project): string {
    $id   = $project['id'] ?? '';
    $slug = $id
        ? enTitleSlug($id, 'indiesync', 'cardTitle')
        : slugify($project['cardTitle'] ?? $project['name'] ?? 'project');
    return 'indiesync/' . $slug;
}

/**
 * Indie Sync proje için SEO-dostu URL: [BASE]/indiesync/[slug]
 */
function indiesyncUrl(array $project, string $lang = 'en'): string {
    $id   = $project['id'] ?? '';
    $slug = $id
        ? enTitleSlug($id, 'indiesync', 'cardTitle')
        : slugify($project['cardTitle'] ?? $project['name'] ?? 'project');
    $base = basePath() . '/indiesync/' . $slug;
    return $lang === 'en' ? $base : $base . '?lang=' . rawurlencode($lang);
}

/**
 * Eski .html veya proje link formatını SEO-dostu URL'ye çevirir.
 * Testimonial imageLink, deck card href vb. için kullanılır.
 */
function resolveLink(string $link): string {
    if (!$link || $link === '#') return '#';
    if (strpos($link, 'http') === 0) return $link;
    $bp = basePath();
    if (strpos($link, '/') === 0) return $bp . $link;
    if (preg_match('#^indiesync-detail\.html$#', $link)) {
        return $bp . '/indiesync';
    }
    if (preg_match('#^[^/]+\.html$#', $link)) {
        return $bp . '/projects/' . preg_replace('#\.html$#', '', $link);
    }
    return $bp . '/' . ltrim($link, '/');
}

/**
 * Testimonial imageLink için: project-detail?id=p_X, x.html vb. formatları
 * proje URL'sine çevirir.
 */
function resolveTestimonialLink(string $link, array $projList = [], string $lang = 'en'): string {
    if (!$link || $link === '#') return '#';
    if (strpos($link, 'http') === 0) return $link;
    if (preg_match('#project-detail(\.php)?\?id=([^&]+)#', $link, $m)) {
        $id = trim($m[2]);
        foreach ($projList as $p) {
            if (($p['id'] ?? '') === $id) {
                return projectUrl($p, $lang);
            }
        }
    }
    return resolveLink($link);
}

/**
 * Sayfa URL'leri her zaman İngilizce slug kullanır.
 * TR/AR seçiliyse ?lang=XX parametresi eklenir.
 *
 * @param string $slug  İngilizce sayfa adı ('about', 'blog', '' = anasayfa)
 * @param string $lang  Aktif dil kodu ('en', 'tr', 'ar')
 * @param array  $extra Ek query parametreleri (['id' => 'b_1'] gibi)
 */
function navUrl(string $slug, string $lang = 'en', array $extra = []): string {
    $bp   = basePath();
    $base = ($slug === '' || $slug === '/') ? ($bp . '/') : ($bp . '/' . ltrim($slug, '/'));
    $params = $extra;
    if ($lang !== 'en') {
        $params['lang'] = $lang;
    }
    return $params ? $base . '?' . http_build_query($params) : $base;
}

/**
 * Hizmet ikonlarını döndürür (anasayfa ve services sayfası paylaşır).
 * @return array<int,string> SVG string dizisi (indeks: 0-based sıra)
 */
function svcIcons(): array {
    return [
        // 0 — Text Localization
        '<svg viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg" width="110" height="110"><path d="M16 8H50L64 22V72H16V8Z" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M50 8V22H64" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><line x1="26" y1="36" x2="46" y2="36" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/><line x1="26" y1="44" x2="40" y2="44" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/><line x1="26" y1="52" x2="36" y2="52" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/><path d="M46 50L56 50M56 50L53 47M56 50L53 53" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        // 1 — Voice-Over Production
        '<svg viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg" width="110" height="110"><rect x="30" y="8" width="20" height="34" rx="10" stroke="currentColor" stroke-width="3"/><path d="M18 36C18 49.3 28.7 60 40 60C51.3 60 62 49.3 62 36" stroke="currentColor" stroke-width="3" stroke-linecap="round"/><line x1="40" y1="60" x2="40" y2="72" stroke="currentColor" stroke-width="3" stroke-linecap="round"/><line x1="26" y1="72" x2="54" y2="72" stroke="currentColor" stroke-width="3" stroke-linecap="round"/><line x1="35" y1="20" x2="45" y2="20" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><line x1="35" y1="28" x2="45" y2="28" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><line x1="35" y1="36" x2="45" y2="36" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>',
        // 2 — Localization QA
        '<svg viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg" width="110" height="110"><path d="M40 8L64 18V40C64 55 52 65 40 72C28 65 16 55 16 40V18L40 8Z" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M28 40L36 48L52 32" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        // 3 — Project Management
        '<svg viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg" width="110" height="110"><rect x="10" y="12" width="60" height="56" rx="5" stroke="currentColor" stroke-width="3"/><line x1="10" y1="28" x2="70" y2="28" stroke="currentColor" stroke-width="2.5"/><line x1="36" y1="28" x2="36" y2="68" stroke="currentColor" stroke-width="2" stroke-dasharray="3 3"/><line x1="57" y1="28" x2="57" y2="68" stroke="currentColor" stroke-width="2" stroke-dasharray="3 3"/><rect x="16" y="36" width="16" height="9" rx="3" stroke="currentColor" stroke-width="2.5"/><rect x="16" y="52" width="16" height="9" rx="3" stroke="currentColor" stroke-width="2.5"/><rect x="40" y="36" width="13" height="9" rx="3" stroke="currentColor" stroke-width="2.5"/><rect x="62" y="36" width="4" height="9" rx="2" stroke="currentColor" stroke-width="2"/></svg>',
        // 4 — Marketing Localization
        '<svg viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg" width="110" height="110"><path d="M12 28H26L52 14V66L26 52H12V28Z" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M26 52L30 68H20L16 52" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M56 30C60 33.5 60 46.5 56 50" stroke="currentColor" stroke-width="3" stroke-linecap="round"/><path d="M62 24C70 29.5 70 50.5 62 56" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>',
        // 5 — Cultural Consultation
        '<svg viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg" width="110" height="110"><circle cx="38" cy="44" r="26" stroke="currentColor" stroke-width="3"/><line x1="12" y1="44" x2="64" y2="44" stroke="currentColor" stroke-width="2.5"/><path d="M38 18C31 27 31 61 38 70M38 18C45 27 45 61 38 70" stroke="currentColor" stroke-width="2"/><path d="M15 32H61M15 56H61" stroke="currentColor" stroke-width="1.5" stroke-dasharray="3 3"/><path d="M50 8H66C68.2 8 70 9.8 70 12V22C70 24.2 68.2 26 66 26H56L52 30V26H50C47.8 26 46 24.2 46 22V12C46 9.8 47.8 8 50 8Z" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>',
    ];
}

/**
 * Loader mesajı: { line1, line2 } veya eski tek string (satır 1’de gösterilir).
 *
 * @return array{0: string, 1: string}
 */
function px_loader_message_lines(mixed $raw): array {
    if ($raw === null || $raw === '') {
        return ['', ''];
    }
    if (is_array($raw)) {
        $l1 = trim((string) ($raw['line1'] ?? ''));
        $l2 = trim((string) ($raw['line2'] ?? ''));
        if ($l1 === '' && $l2 === '' && isset($raw['text'])) {
            $l1 = trim((string) $raw['text']);
        }

        return [$l1, $l2];
    }

    return [trim((string) $raw), ''];
}
