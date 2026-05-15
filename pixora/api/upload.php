<?php
/* 50 MB yükleme limiti — php.ini değerini runtime'da artır */
@ini_set('upload_max_filesize', '50M');
@ini_set('post_max_size',       '55M');

define('MAX_UPLOAD_BYTES', 50 * 1024 * 1024); // 50 MB

require_once __DIR__ . '/config.php';

/**
 * POST /api/upload.php — Dosya yükle
 *   multipart/form-data: file (required), folder (optional, e.g. "blog", "team")
 *   Döndürür: { ok: true, filename, path, url }
 */

requireMethod('POST');

if (empty($_FILES['file'])) {
    jsonError('Dosya alınamadı — sunucu post_max_size limitini aşıyor olabilir veya file_uploads kapalı');
}

if ($_FILES['file']['error'] !== UPLOAD_ERR_OK) {
    $phpErrCodes = [
        UPLOAD_ERR_INI_SIZE   => 'Dosya upload_max_filesize limitini aşıyor (php.ini)',
        UPLOAD_ERR_FORM_SIZE  => 'Dosya form MAX_FILE_SIZE limitini aşıyor',
        UPLOAD_ERR_PARTIAL    => 'Dosya kısmen yüklendi, tekrar deneyin',
        UPLOAD_ERR_NO_FILE    => 'Dosya seçilmedi',
        UPLOAD_ERR_NO_TMP_DIR => 'PHP geçici yükleme dizini bulunamadı',
        UPLOAD_ERR_CANT_WRITE => 'PHP geçici dizinine yazılamıyor — sunucu disk/izin sorunu',
        UPLOAD_ERR_EXTENSION  => 'PHP uzantısı yüklemeyi durdurdu',
    ];
    $code = $_FILES['file']['error'];
    jsonError($phpErrCodes[$code] ?? 'PHP yükleme hatası (kod: ' . $code . ')');
}

$file     = $_FILES['file'];
$folder   = preg_replace('/[^a-zA-Z0-9_\-]/', '', $_POST['folder'] ?? 'general');
$destDir  = UPLOAD_DIR . $folder . '/';

/* Dosya boyutu kontrolü */
if ($file['size'] > MAX_UPLOAD_BYTES) {
    jsonError('Dosya boyutu 50 MB limitini aşıyor. Lütfen daha küçük bir dosya seçin.');
}

if (!is_dir($destDir)) {
    if (!mkdir($destDir, 0755, true)) {
        jsonError('Yükleme klasörü oluşturulamadı: ' . $destDir . ' — sunucu dosya izinlerini kontrol edin');
    }
}
if (!is_writable($destDir)) {
    jsonError('Yükleme klasörüne yazma izni yok: ' . $destDir . ' — chmod 755 uygulayın');
}

$ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
$allowed  = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'mp4', 'webm', 'ico'];
if (!in_array($ext, $allowed, true)) {
    jsonError('Desteklenmeyen dosya formatı: ' . $ext);
}

$unique   = uniqid('', true);
$filename = $unique . '.' . $ext;
$destPath = $destDir . $filename;

if (!move_uploaded_file($file['tmp_name'], $destPath)) {
    jsonError('Dosya kaydedilemedi');
}

$relPath = 'uploads/' . $folder . '/' . $filename;

$db = getDB();
$stmt = $db->prepare(
    'INSERT INTO uploads (original_name, filename, path, mime_type, size) VALUES (?, ?, ?, ?, ?)'
);
$stmt->execute([
    $file['name'],
    $filename,
    $relPath,
    $file['type'],
    $file['size']
]);

jsonResponse([
    'ok'       => true,
    'filename' => $filename,
    'path'     => $relPath,
    'url'      => $relPath
]);
