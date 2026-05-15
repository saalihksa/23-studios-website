<?php
/**
 * 23 Studios — Veritabanı yapılandırması ve yardımcı fonksiyonlar
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'studios_23-website-demo-database');
define('DB_USER', 'studios_23-user-new');
define('DB_PASS', 'Salihkisa9x1@');
define('DB_CHARSET', 'utf8mb4');

define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('VALID_LANGS', ['tr', 'en', 'ar']);
define('DEFAULT_LANG', 'en');

function getDB(): PDO {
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

function jsonResponse(array $data, int $code = 200): void {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function jsonError(string $msg, int $code = 400): void {
    jsonResponse(['ok' => false, 'error' => $msg], $code);
}

function requireMethod(string ...$methods): void {
    if (!in_array($_SERVER['REQUEST_METHOD'], $methods, true)) {
        jsonError('Method not allowed', 405);
    }
}

function getJsonBody(): array {
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);
    if (!is_array($data)) jsonError('Invalid JSON body');
    return $data;
}

function getLang(): string {
    $lang = $_GET['lang'] ?? $_POST['lang'] ?? DEFAULT_LANG;
    return in_array($lang, VALID_LANGS, true) ? $lang : DEFAULT_LANG;
}

function cors(): void {
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization');
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(204);
        exit;
    }
}

session_start();
cors();
