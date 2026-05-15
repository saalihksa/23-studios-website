<?php
require_once __DIR__ . '/config.php';

/**
 * POST /api/contact-form.php — İletişim formu gönderimi
 * Form verisini alır, e-posta gönderir ve kaydeder.
 */

requireMethod('POST');

$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$company = trim($_POST['company'] ?? '');
$message = trim($_POST['message'] ?? '');

if (!$name || !$email || !$message) {
    jsonError('Ad, e-posta ve mesaj alanları zorunludur.');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    jsonError('Geçerli bir e-posta adresi giriniz.');
}

$db = getDB();

$tables = $db->query("SHOW TABLES LIKE 'contact_submissions'")->fetchAll();
if (empty($tables)) {
    $db->exec("CREATE TABLE IF NOT EXISTS `contact_submissions` (
        `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        `name` VARCHAR(255) NOT NULL,
        `email` VARCHAR(255) NOT NULL,
        `company` VARCHAR(255) DEFAULT '',
        `message` TEXT NOT NULL,
        `ip` VARCHAR(45) DEFAULT '',
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB");
}

$stmt = $db->prepare(
    'INSERT INTO contact_submissions (name, email, company, message, ip) VALUES (?, ?, ?, ?, ?)'
);
$stmt->execute([$name, $email, $company, $message, $_SERVER['REMOTE_ADDR'] ?? '']);

/* ── SMTP ile e-posta gönder (PHPMailer) ── */
$mailerError = '';
try {
    require_once __DIR__ . '/../assets/PHPMailer/src/Exception.php';
    require_once __DIR__ . '/../assets/PHPMailer/src/PHPMailer.php';
    require_once __DIR__ . '/../assets/PHPMailer/src/SMTP.php';

    $mail = new PHPMailer\PHPMailer\PHPMailer(true);

    /* Sunucu ayarları */
    $mail->isSMTP();
    $mail->Host       = 'mail.23studios.org.tr';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'webform@23studios.org.tr';
    $mail->Password   = 'Salihkisa9x1@';
    $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS; // SSL — port 465
    $mail->Port       = 465;
    $mail->CharSet    = 'UTF-8';

    /* Gönderici & alıcı */
    $mail->setFrom('webform@23studios.org.tr', '23 Studios Web Form');
    $mail->addAddress('contact@23studios.org');
    $mail->addReplyTo($email, $name);

    /* İçerik */
    $mail->Subject = '23 Studios - Yeni İletişim Formu: ' . $name;
    $mail->isHTML(false);
    $mail->Body =
        "Ad      : $name\n" .
        "E-posta : $email\n" .
        "Şirket  : $company\n\n" .
        "Mesaj:\n$message";

    $mail->send();
} catch (Exception $e) {
    /* E-posta gönderilemese de form kaydedildi, hata logla */
    $mailerError = $e->getMessage();
    error_log('[contact-form] PHPMailer hatası: ' . $mailerError);
}

jsonResponse(['ok' => true, 'message' => 'Mesajınız başarıyla gönderildi.']);
