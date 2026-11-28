<?php
use PHPMailer\PHPMailer\PHPMailer;

require __DIR__ . '/phpmailer/Exception.php';
require __DIR__ . '/phpmailer/PHPMailer.php';
require __DIR__ . '/phpmailer/SMTP.php';
/**
 * DRAFT perbaikan send_mail.php untuk mjsmedan.com
 * Unggah dulu ke folder uji/, jangan menimpa file live sebelum disetujui.
 * Kompatibel dengan form yang sekarang (firstName, lastName, email, message).
 */

const BACK_URL  = 'index.php#contactUs';

function respond(bool $ok, string $msg, int $code = 200)
{
    if (str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
        http_response_code($code);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode(['ok' => $ok, 'message' => $msg]);
        exit;
    }
    $color = $ok ? '#039d6a' : '#b00020';
    $safe  = htmlspecialchars($msg, ENT_QUOTES, 'UTF-8');
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8">'
       . '<meta name="viewport" content="width=device-width, initial-scale=1">'
       . '<title>Contact Us</title></head>'
       . '<body style="font-family:Inter,Arial,sans-serif;text-align:center;padding:3rem">'
       . '<p style="color:' . $color . ';font-size:1.1rem">' . $safe . '</p>'
       . '<p><a href="' . BACK_URL . '" style="color:#039d6a">&larr; Back to website</a></p>'
       . '</body></html>';
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    respond(false, 'Invalid request.', 405);
}

// Honeypot anti-spam: kolom "website" tidak boleh terisi (aktif setelah form diperbarui)
if (trim((string)($_POST['website'] ?? '')) !== '') {
    respond(true, 'Thank you! Your message has been sent successfully.');
}

// Hapus baris baru dari kolom satu baris agar tidak bisa menyisipkan header email
$oneLine = static fn(string $v): string => trim(str_replace(["\r", "\n"], ' ', strip_tags($v)));

$first   = $oneLine((string)($_POST['firstName'] ?? ''));
$last    = $oneLine((string)($_POST['lastName'] ?? ''));
$email   = trim((string)($_POST['email'] ?? ''));
$message = trim(strip_tags((string)($_POST['message'] ?? '')));

$errors = [];
if ($first === '') {
    $errors[] = 'First name is required.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}
if ($message === '') {
    $errors[] = 'Message is required.';
} elseif (strlen($message) > 5000) {
    $errors[] = 'Message is too long (max 5000 characters).';
}
if ($errors) {
    respond(false, implode(' ', $errors), 422);
}

$name    = trim($first . ' ' . $last);
$subject = 'New Contact Us Message from ' . $name;
$body    = "You have received a new message from the website.\n\n"
         . "Name: $name\nEmail: $email\n\nMessage:\n$message\n";

$configFile = dirname($_SERVER['DOCUMENT_ROOT']) . '/mail-config.php';
if (!is_readable($configFile)) {
    error_log('send_mail.php: mail-config.php tidak ditemukan di ' . $configFile);
    respond(false, 'Email service is not configured yet.', 500);
}
$cfg = require $configFile;

try {
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host       = $cfg['host'];
    $mail->Port       = (int)$cfg['port'];
    $mail->Timeout    = 15; // gagal cepat, tidak menggantung
    $mail->SMTPAuth   = true;
    $mail->Username   = $cfg['username'];
    $mail->Password   = $cfg['password'];
    $mail->SMTPSecure = ($cfg['secure'] === 'tls') ? PHPMailer::ENCRYPTION_STARTTLS : PHPMailer::ENCRYPTION_SMTPS;
    if (empty($cfg['verify_tls'])) {
        $mail->SMTPOptions = ['ssl' => ['verify_peer' => false, 'verify_peer_name' => false, 'allow_self_signed' => true]];
    }
    $mail->CharSet = 'UTF-8';
    $mail->setFrom($cfg['username'], 'Website MJS');
    $mail->addAddress($cfg['to']);
    $mail->addReplyTo($email, $name);
    $mail->Subject = $subject;
    $mail->Body    = $body;
    $mail->send();
    respond(true, 'Thank you! Your message has been sent successfully.');
} catch (Throwable $e) {
    error_log('send_mail.php: ' . $e->getMessage());
    respond(false, 'There was an error sending your message. Please try again later.', 500);
}