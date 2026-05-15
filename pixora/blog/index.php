<?php
/**
 * /blog      → blog listesi
 * /blog/slug → blog detayı
 *
 * Bu dosya hem doğrudan çağrılabilir hem de router.php üzerinden.
 * Slug tespiti: önce $_GET['bslug'], sonra URL'den parse et.
 */
http_response_code(200);

// Query string'den parametreleri aktar (REDIRECT_QUERY_STRING varsa)
if (!empty($_SERVER['REDIRECT_QUERY_STRING'])) {
    parse_str($_SERVER['REDIRECT_QUERY_STRING'], $_rqs);
    foreach ($_rqs as $k => $v) $_GET[$k] = $v;
}

// Slug tespiti — 5 farklı kaynaktan dene
$_slugFound = '';

// 1) router.php zaten $_GET['bslug'] set ettiyse direkt kullan
if (!empty($_GET['bslug'])) {
    $_slugFound = urldecode($_GET['bslug']);
}
// 2) router.php $_GET['slug'] set ettiyse
elseif (!empty($_GET['slug'])) {
    $_slugFound = urldecode($_GET['slug']);
}
// 3) ?_url= parametresi ile gelindiyse (/blog/slug)
elseif (!empty($_GET['_url'])) {
    $_u = parse_url(urldecode($_GET['_url']), PHP_URL_PATH);
    if (preg_match('#/blog/([^/?]+)$#i', $_u, $_m) && !preg_match('#\.php$#i', $_m[1])) {
        $_slugFound = urldecode($_m[1]);
    }
}
// 4) REDIRECT_URL veya REQUEST_URI'dan parse et
else {
    foreach ([
        $_SERVER['REDIRECT_URL']       ?? '',
        $_SERVER['REQUEST_URI']        ?? '',
        $_SERVER['ORIG_PATH_INFO']     ?? '',
        $_SERVER['PATH_INFO']          ?? '',
    ] as $_c) {
        if (!$_c) continue;
        $_p = parse_url($_c, PHP_URL_PATH);
        if ($_p && preg_match('#/blog/([^/?]+)$#i', $_p, $_m) && !preg_match('#\.php$#i', $_m[1])) {
            $_slugFound = urldecode($_m[1]);
            break;
        }
    }
}

if (!defined('BASE_PATH')) define('BASE_PATH', '');

if ($_slugFound) {
    $_GET['bslug'] = $_slugFound;
    $_GET['slug']  = $_slugFound;
    require dirname(__DIR__) . '/blog-detail.php';
} else {
    require dirname(__DIR__) . '/blog.php';
}
