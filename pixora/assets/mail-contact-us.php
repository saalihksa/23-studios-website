<?php
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(403);
    echo "Forbidden.";
    exit;
}

$name    = trim($_POST['name']    ?? '');
$email   = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
$company = trim($_POST['company'] ?? '');
$message = trim($_POST['message'] ?? '');

if (empty($name) || empty($message) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo "Please complete the form and try again.";
    exit;
}

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = 'mail.23studios.org.tr';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'webform@23studios.org.tr';
    $mail->Password   = 'Salihkisa9x1@';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port       = 465;
    $mail->CharSet    = 'UTF-8';

    $mail->setFrom('webform@23studios.org.tr', '23 Studios Web Form');
    $mail->addAddress('contact@23studios.org');
    $mail->addReplyTo($email, $name);

    $mail->isHTML(true);
    $mail->Subject = "23 Studios - Yeni İletişim Formu: $name";
    $mail->Body = "
    <html><body style='font-family:Arial,sans-serif;'>
        <h2 style='color:#dc2626;'>Yeni İletişim Formu</h2>
        <p><strong>Ad:</strong> " . htmlspecialchars($name) . "</p>
        <p><strong>E-posta:</strong> " . htmlspecialchars($email) . "</p>
        <p><strong>Şirket / Stüdyo:</strong> " . htmlspecialchars($company) . "</p>
        <p><strong>Mesaj:</strong><br>" . nl2br(htmlspecialchars($message)) . "</p>
    </body></html>";
    $mail->AltBody = "Ad: $name\nE-posta: $email\nŞirket: $company\n\nMesaj:\n$message";

    $mail->send();

    http_response_code(200);
    echo "Thank You! Your message has been sent.";

} catch (Exception $e) {
    http_response_code(500);
    echo "Message could not be sent. Please try again later.";
    error_log('[mail-contact-us] PHPMailer hatası: ' . $mail->ErrorInfo);
}
?>
