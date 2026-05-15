<?php
/**
 * 23 Studios — PHP Front Controller (router.php)
 *
 * ÜÇ FARKLI YOL İLE TETİKLENEBİLİR:
 *   1) mod_rewrite  → REQUEST_URI = orijinal URL  (/projects/witcher)
 *   2) ErrorDocument 404 → REDIRECT_URL = orijinal URL, REQUEST_URI = /router.php
 *   3) Doğrudan /router.php?_url=/projects/witcher (fallback)
 */

// ── 1) Orijinal URL'yi bul ─────────────────────────────────────────────────
// Öncelik: ?_url= > REDIRECT_URL > REQUEST_URI
// Not: mod_rewrite "RewriteRule ^(.*)$ router.php?_url=/$1" ile çağrılınca
//      her zaman $_GET['_url'] dolu gelir — en güvenilir yöntem.
if (!empty($_GET['_url'])) {
    $rawUri = '/' . ltrim(urldecode($_GET['_url']), '/');
    // QSA ile birlikte gelen orijinal query string'i de dahil et
    if (!empty($_SERVER['REDIRECT_QUERY_STRING'])) {
        parse_str($_SERVER['REDIRECT_QUERY_STRING'], $_rqs2);
        foreach ($_rqs2 as $k => $v) {
            if ($k !== '_url') $_GET[$k] = $v;
        }
    }
} elseif (!empty($_SERVER['REDIRECT_URL'])) {
    // FallbackResource veya ErrorDocument 404 yoluyla geldi
    $rawUri = $_SERVER['REDIRECT_URL'];
    if (!empty($_SERVER['REDIRECT_QUERY_STRING'])) {
        parse_str($_SERVER['REDIRECT_QUERY_STRING'], $_redirectQs);
        foreach ($_redirectQs as $k => $v) {
            if ($k !== '_url') $_GET[$k] = $v;
        }
    }
} else {
    // Doğrudan çağrı ya da REQUEST_URI güvenilir (mod_rewrite internal rewrite)
    $rawUri = $_SERVER['REQUEST_URI'] ?? '/';
}

// ── 2) Base path hesapla (alt dizin desteği) ───────────────────────────────
// SCRIPT_NAME örn: /router.php  veya  /pixora/router.php
$_sn = $_SERVER['SCRIPT_NAME'] ?? '';
$_scriptDir = rtrim(str_replace('\\', '/', dirname($_sn)), '/');
if ($_scriptDir === '.' || $_scriptDir === '/') $_scriptDir = '';

// ── 3) Sadece path'i al, query string'i ayır ──────────────────────────────
$parsed   = parse_url($rawUri);
$fullPath = $parsed['path'] ?? '/';

// Base path'i yol başından çıkar
if ($_scriptDir !== '' && strpos($fullPath, $_scriptDir) === 0) {
    $fullPath = substr($fullPath, strlen($_scriptDir));
}
$path = '/' . ltrim($fullPath, '/');

// Trailing slash kaldır (/ hariç)
if ($path !== '/' && substr($path, -1) === '/') {
    $path = rtrim($path, '/');
}

// Query string'den lang parametresini $_GET'e aktar
if (!empty($parsed['query'])) {
    parse_str($parsed['query'], $_pqs);
    foreach ($_pqs as $k => $v) $_GET[$k] = $v;
}

$pathLower = strtolower($path);

// ── 4) Statik dosya kontrolü ───────────────────────────────────────────────
$_physicalFile = __DIR__ . $path;
if ($path !== '/' && is_file($_physicalFile)) {
    // .htaccess zaten statik dosyaları doğrudan sunuyor ama güvence için:
    $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
    $mimes = [
        'jpg'=>'image/jpeg','jpeg'=>'image/jpeg','png'=>'image/png',
        'gif'=>'image/gif','webp'=>'image/webp','svg'=>'image/svg+xml',
        'css'=>'text/css','js'=>'application/javascript','ico'=>'image/x-icon',
        'woff'=>'font/woff','woff2'=>'font/woff2','ttf'=>'font/ttf',
        'mp4'=>'video/mp4','webm'=>'video/webm','pdf'=>'application/pdf',
    ];
    if (isset($mimes[$ext])) {
        header('Content-Type: ' . $mimes[$ext]);
        readfile($_physicalFile);
        exit;
    }
    return false;
}

// ── 5) Türkçe slug → 301 redirect ─────────────────────────────────────────
$_trRedirects = [
    '/hakkimizda'     => '/about',
    '/hakkinda'       => '/about',
    '/hakkimizdaki'   => '/about',
    '/iletisim'       => '/contact',
    '/iletisim-formu' => '/contact',
    '/bize-ulasin'    => '/contact',
    '/hizmetler'      => '/services',
    '/hizmetlerimiz'  => '/services',
    '/servisler'      => '/services',
    '/projeler'       => '/projects',
    '/projelerimiz'   => '/projects',
    '/ekip'           => '/team',
    '/ekibimiz'       => '/team',
    '/takim'          => '/team',
    '/indiesenkron'   => '/indiesync',
    '/blog-yazilari'  => '/blog',
];

if (isset($_trRedirects[$pathLower])) {
    $lang = $_GET['lang'] ?? '';
    $target = $_scriptDir . $_trRedirects[$pathLower];
    if ($lang) $target .= '?lang=' . urlencode($lang);
    header('Location: ' . $target, true, 301);
    exit;
}

// ── 6) .html redirect → temiz URL ─────────────────────────────────────────
if (preg_match('#^/(.+)\.html$#i', $path, $m)) {
    header('Location: ' . $_scriptDir . '/' . $m[1], true, 301);
    exit;
}

// ── 7) .php uzantısını kes → temiz URL'ye redirect ─────────────────────────
if (preg_match('#^/(.+)\.php$#i', $path, $m) && $m[1] !== 'router') {
    $lang = $_GET['lang'] ?? '';
    $target = $_scriptDir . '/' . $m[1];
    if ($lang) $target .= '?lang=' . urlencode($lang);
    header('Location: ' . $target, true, 301);
    exit;
}

// ── 8) Sayfa yönlendirme tablosu ──────────────────────────────────────────
$_pageRoutes = [
    '/'                => 'index.php',
    '/index'           => 'index.php',
    '/about'           => 'about.php',
    '/blog'            => 'blog.php',
    '/contact'         => 'contact.php',
    '/indiesync'       => 'indiesync.php',
    '/projects'        => 'projects.php',
    '/services'        => 'services.php',
    '/team'            => 'team.php',
    '/sitemap'         => 'sitemap.php',
    '/sitemap.xml'     => 'sitemap.php',
    '/blog-detail'     => 'blog-detail.php',
    '/project-detail'  => 'project-detail.php',
    '/indiesync-detail'=> 'indiesync-detail.php',
];

if (isset($_pageRoutes[$pathLower])) {
    $f = __DIR__ . '/' . $_pageRoutes[$pathLower];
    if (is_file($f)) {
        if (!defined('PAGE_PATH')) define('PAGE_PATH', $path);
        require_once __DIR__ . '/includes/functions.php';
        setPublicCache();
        http_response_code(200);
        require $f;
        exit;
    }
}

// ── 9) SEO slug rotaları ───────────────────────────────────────────────────

// /projects/[slug]
if (preg_match('#^/projects/([^/]+)$#i', $path, $m)) {
    $_GET['slug'] = urldecode($m[1]);
    $f = __DIR__ . '/project-detail.php';
    if (is_file($f)) {
        if (!defined('PAGE_PATH')) define('PAGE_PATH', $path);
        require_once __DIR__ . '/includes/functions.php';
        setPublicCache();
        http_response_code(200);
        require $f;
        exit;
    }
}

// /indiesync/[slug]
if (preg_match('#^/indiesync/([^/]+)$#i', $path, $m)) {
    $_GET['slug'] = urldecode($m[1]);
    $f = __DIR__ . '/indiesync-detail.php';
    if (is_file($f)) {
        if (!defined('PAGE_PATH')) define('PAGE_PATH', $path);
        require_once __DIR__ . '/includes/functions.php';
        setPublicCache();
        http_response_code(200);
        require $f;
        exit;
    }
}

// /blog/[slug]
if (preg_match('#^/blog/([^/]+)$#i', $path, $m)) {
    $_GET['bslug'] = urldecode($m[1]);
    $_GET['slug']  = $_GET['bslug'];
    $f = __DIR__ . '/blog-detail.php';
    if (is_file($f)) {
        if (!defined('PAGE_PATH')) define('PAGE_PATH', $path);
        require_once __DIR__ . '/includes/functions.php';
        setPublicCache();
        http_response_code(200);
        require $f;
        exit;
    }
}

// ── 10) Genel fallback: /[page] → [page].php ──────────────────────────────
if (preg_match('#^/([a-zA-Z0-9_-]+)$#', $path, $m)) {
    $f = __DIR__ . '/' . $m[1] . '.php';
    if (is_file($f)) {
        if (!defined('PAGE_PATH')) define('PAGE_PATH', $path);
        require_once __DIR__ . '/includes/functions.php';
        setPublicCache();
        http_response_code(200);
        require $f;
        exit;
    }
}

// ── 11) 404 ───────────────────────────────────────────────────────────────
http_response_code(404);
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>404 — Not Found | 23 Studios</title>
<meta name="robots" content="noindex, nofollow">
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{min-height:100vh;display:flex;align-items:center;justify-content:center;
  font-family:Inter,system-ui,sans-serif;background:#0a0a0a;color:#fff;text-align:center}
.w{max-width:480px;padding:40px}
h1{font-size:120px;font-weight:800;line-height:1;opacity:.12}
h2{font-size:22px;margin:16px 0 10px;font-weight:600}
p{color:rgba(255,255,255,.5);margin-bottom:24px;line-height:1.6;font-size:14px}
a{display:inline-block;padding:12px 32px;background:#ff5500;color:#fff;
  text-decoration:none;border-radius:8px;font-weight:600;transition:opacity .2s}
a:hover{opacity:.8}
small{display:block;margin-top:16px;color:rgba(255,255,255,.2);font-size:12px;font-family:monospace}
</style>
</head>
<body>
<div class="w">
<h1>404</h1>
<h2>Page Not Found</h2>
<p>The page you're looking for doesn't exist.</p>
<a href="<?= htmlspecialchars($_scriptDir . '/') ?>">← Back to Homepage</a>
<small><?= htmlspecialchars($path) ?></small>
</div>
</body>
</html>
