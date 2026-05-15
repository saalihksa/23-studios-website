<?php
/**
 * Frontend veritabanı bağlantısı ve yardımcı fonksiyonlar
 */

// ── Alt dizin tespiti ──────────────────────────────────────────────────────
// SCRIPT_NAME örn: /router.php → BASE_PATH = ''
//                  /pixora/router.php → BASE_PATH = '/pixora'
if (!defined('BASE_PATH')) {
    $_sn = $_SERVER['SCRIPT_NAME'] ?? '';
    $_bp = rtrim(str_replace('\\', '/', dirname($_sn)), '/');
    if ($_bp === '.' || $_bp === '/' || $_bp === '') {
        define('BASE_PATH', '');
    } else {
        define('BASE_PATH', $_bp);
    }
    unset($_sn, $_bp);
}
// ──────────────────────────────────────────────────────────────────────────

define('DB_HOST', 'localhost');
define('DB_NAME', 'studios_23-website-demo-database');
define('DB_USER', 'studios_23-user-new');
define('DB_PASS', 'Salihkisa9x1@');
define('DB_CHARSET', 'utf8mb4');
define('VALID_LANGS', ['tr', 'en', 'ar']);
define('DEFAULT_LANG', 'en');

require_once __DIR__ . '/portfolio-section-helpers.php';

function db(): PDO {
    static $pdo = null;
    if ($pdo) return $pdo;
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
        PDO::MYSQL_ATTR_FOUND_ROWS   => true,
    ]);
    return $pdo;
}

function currentLang(): string {
    $cookieOpts = [
        'expires'  => time() + 365 * 86400,
        'path'     => '/',
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => false,
        'samesite' => 'Lax',
    ];

    /* ?lang= parametresi açıkça verilmişse onu kullan ve cookie'ye yaz */
    if (isset($_GET['lang'])) {
        $fromGet = (string) $_GET['lang'];
        if (in_array($fromGet, VALID_LANGS, true)) {
            if (!headers_sent()) {
                setcookie('pixora-ui-lang', $fromGet, $cookieOpts);
            }
            return $fromGet;
        }
        /* Geçersiz lang= değeri: parametre mevcut ama tanımsız → cookie'yi değiştirme */
        $fromCookie = isset($_COOKIE['pixora-ui-lang']) ? (string) $_COOKIE['pixora-ui-lang'] : '';
        if (in_array($fromCookie, VALID_LANGS, true)) {
            return $fromCookie;
        }
        return DEFAULT_LANG;
    }

    /*
     * ?lang= parametresi HİÇ yok → bu, EN dil butonuna basılarak temiz URL'ye
     * gidildiği anlamına gelir. Cookie'yi DEFAULT_LANG (en) olarak sıfırla;
     * böylece eski TR/AR cookie sayfayı yanlış dilde göstermez.
     */
    if (!headers_sent()) {
        setcookie('pixora-ui-lang', DEFAULT_LANG, $cookieOpts);
    }
    return DEFAULT_LANG;
}

/**
 * getSection() ve getSections() arasında paylaşılan önbellek referansı.
 * Bu şekilde getSections() toplu çekimi getSection()'ın statik önbelleğini doldurabilir.
 */
function &_getSection_cache(): array {
    static $cache = [];
    return $cache;
}

function getSection(string $key, ?string $lang = null): array {
    $lang = $lang ?? currentLang();
    $cacheKey = $key . ':' . $lang;
    $cache = &_getSection_cache();

    if (isset($cache[$cacheKey])) return $cache[$cacheKey];

    try {
        $stmt = db()->prepare('SELECT `data` FROM `sections` WHERE section_key = ? AND lang = ? ORDER BY id DESC LIMIT 1');

        $stmt->execute([$key, $lang]);
        $row = $stmt->fetch();
        if ($row && $row['data']) {
            $d = json_decode($row['data'], true);
            if (is_array($d)) {
                if ($key === 'projects' || $key === 'indiesync') {
                    px_portfolio_strip_admin_state($d);
                }
                return $cache[$cacheKey] = $d;
            }
        }

        /* Portföy bölümleri dil başına ayrı — başka dile düşme (AR seçiliyken EN kartları gösterme) */
        if (in_array($key, ['projects', 'indiesync'], true)) {
            return $cache[$cacheKey] = [];
        }

        // İstenen dilde veri yoksa İngilizce'ye, sonra Türkçe'ye düş
        foreach (['en', 'tr'] as $fallback) {
            if ($fallback === $lang) continue;
            $fbKey = $key . ':' . $fallback;
            if (isset($cache[$fbKey])) return $cache[$cacheKey] = $cache[$fbKey];
            $stmt->execute([$key, $fallback]);
            $row = $stmt->fetch();
            if ($row && $row['data']) {
                $d = json_decode($row['data'], true);
                if (is_array($d)) {
                    if ($key === 'projects' || $key === 'indiesync') {
                        px_portfolio_strip_admin_state($d);
                    }
                    return $cache[$cacheKey] = $cache[$fbKey] = $d;
                }
            }
        }
    } catch (Throwable $e) {
        error_log('[getSection] DB hatası (' . $key . '/' . $lang . '): ' . $e->getMessage());
    }

    return $cache[$cacheKey] = [];
}

/**
 * Birden fazla section'ı tek sorguda çeker (performans için).
 * Örn: getSections(['contact','services','projects',...])
 * Döner: ['contact' => [...], 'services' => [...], ...]
 * Dil önceliği: currentLang > en > tr (projects / indiesync hariç — yalnızca istenen dil)
 */
function getSections(array $keys, ?string $lang = null): array {
    if (empty($keys)) return array_fill_keys($keys, []);
    $lang = $lang ?? currentLang();
    $langs = array_unique(array_merge([$lang], ['en', 'tr']));

    $placeholders     = implode(',', array_fill(0, count($keys),  '?'));
    $langPlaceholders = implode(',', array_fill(0, count($langs), '?'));

    $result = array_fill_keys($keys, []);

    try {
        /*
         * Her (section_key, lang) çifti için yalnızca en son kaydedilen satırı al.
         */
        $sql = "SELECT s.section_key, s.lang, s.`data`
                FROM `sections` s
                INNER JOIN (
                    SELECT section_key, lang, MAX(id) AS max_id
                    FROM `sections`
                    WHERE section_key IN ($placeholders) AND lang IN ($langPlaceholders)
                    GROUP BY section_key, lang
                ) latest
                ON  s.section_key = latest.section_key
                AND s.lang        = latest.lang
                AND s.id          = latest.max_id";
        $stmt = db()->prepare($sql);
        $stmt->execute(array_merge($keys, $langs));
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $usedLang = [];
        $priority = array_flip($langs);

        // getSection() statik önbelleğini doldur (tekrarlayan sorguları engeller)
        $getSecCache = &_getSection_cache();

        foreach ($rows as $r) {
            if (!$r['data']) continue;
            $key = $r['section_key'];
            $data = json_decode($r['data'], true);
            if (!is_array($data)) continue;

            if (in_array($key, ['projects', 'indiesync'], true)) {
                if (($r['lang'] ?? '') !== $lang) continue;
                px_portfolio_strip_admin_state($data);
                $result[$key] = $data;
                $usedLang[$key] = $r['lang'];
                $getSecCache[$key . ':' . $lang] = $data;
                continue;
            }

            $currLang = $usedLang[$key] ?? null;
            $currPri = $currLang !== null ? ($priority[$currLang] ?? 999) : 999;
            $newPri = $priority[$r['lang']] ?? 999;
            if ($currLang === null || $newPri < $currPri) {
                $result[$key] = $data;
                $usedLang[$key] = $r['lang'];
            }
            // Her dil varyantını da önbelleğe al
            $getSecCache[$key . ':' . $r['lang']] = $data;
        }

        // Kazanan dil seçimini istenen lang anahtarına da yaz
        foreach ($result as $k => $v) {
            if ($v !== [] && !isset($getSecCache[$k . ':' . $lang])) {
                $getSecCache[$k . ':' . $lang] = $v;
            }
        }
    } catch (Throwable $e) {
        error_log('[getSections] DB hatası: ' . $e->getMessage());
        /* Hata durumunda boş array döndür — sayfa varsayılan içerikle devam eder */
    }

    return $result;
}


function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

function langUrl(string $path, ?string $lang = null): string {
    $lang = $lang ?? currentLang();
    $path = preg_replace('/\.php$/', '', $path);
    if ($path === 'index' || $path === '') $path = '/';
    $sep = (strpos($path, '?') !== false) ? '&' : '?';
    return $path . $sep . 'lang=' . $lang;
}

