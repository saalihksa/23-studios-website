<?php
/**
 * /indiesync      → indiesync listesi
 * /indiesync/slug → indiesync detayı
 */
http_response_code(200);

if (!empty($_SERVER['REDIRECT_QUERY_STRING'])) {
    parse_str($_SERVER['REDIRECT_QUERY_STRING'], $_rqs);
    foreach ($_rqs as $k => $v) $_GET[$k] = $v;
}

$_slugFound = '';

if (!empty($_GET['slug'])) {
    $_slugFound = urldecode($_GET['slug']);
} elseif (!empty($_GET['_url'])) {
    $_u = parse_url(urldecode($_GET['_url']), PHP_URL_PATH);
    if (preg_match('#/indiesync/([^/?]+)$#i', $_u, $_m) && !preg_match('#\.php$#i', $_m[1])) {
        $_slugFound = urldecode($_m[1]);
    }
} else {
    foreach ([
        $_SERVER['REDIRECT_URL']   ?? '',
        $_SERVER['REQUEST_URI']    ?? '',
        $_SERVER['ORIG_PATH_INFO'] ?? '',
        $_SERVER['PATH_INFO']      ?? '',
    ] as $_c) {
        if (!$_c) continue;
        $_p = parse_url($_c, PHP_URL_PATH);
        if ($_p && preg_match('#/indiesync/([^/?]+)$#i', $_p, $_m) && !preg_match('#\.php$#i', $_m[1])) {
            $_slugFound = urldecode($_m[1]);
            break;
        }
    }
}

if (!defined('BASE_PATH')) define('BASE_PATH', '');

if ($_slugFound) {
    $_GET['slug'] = $_slugFound;
    require dirname(__DIR__) . '/indiesync-detail.php';
} else {
    require dirname(__DIR__) . '/indiesync.php';
}
