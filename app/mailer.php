<?php
// Kirim email lewat SMTP (PHPMailer) memakai /home/mjsmed97/mail-config.php. Dipakai untuk reset kata sandi.
if (!defined('APP_RUNNING')) {
    http_response_code(403);
    exit;
}

use PHPMailer\PHPMailer\PHPMailer;

function mail_config(): array
{
    static $cfg = null;
    if ($cfg === null) {
        $root = rtrim($_SERVER['DOCUMENT_ROOT'], '/');
        foreach ([dirname($root), dirname($root, 2)] as $dir) {
            $file = $dir . '/mail-config.php';
            if (is_readable($file)) {
                ob_start();
                $loaded = require $file;
                ob_end_clean();
                if (is_array($loaded)) {
                    $cfg = $loaded;
                    return $cfg;
                }
            }
        }
        throw new RuntimeException('mail-config.php tidak ditemukan atau tidak valid');
    }
    return $cfg;
}

function dashboard_base_url(): string
{
    $cfg = app_config();
    return rtrim($cfg['dashboard_url'] ?? 'https://dashboard.mjsmedan.com', '/');
}

function send_plain_mail(string $to, string $subject, string $body): bool
{
    $base = dirname(__DIR__) . '/phpmailer/';
    require_once $base . 'Exception.php';
    require_once $base . 'PHPMailer.php';
    require_once $base . 'SMTP.php';
    $cfg = mail_config();
    try {
        $m = new PHPMailer(true);
        $m->isSMTP();
        $m->Host       = $cfg['host'];
        $m->Port       = (int)$cfg['port'];
        $m->SMTPAuth   = true;
        $m->Username   = $cfg['username'];
        $m->Password   = $cfg['password'];
        $m->SMTPSecure = ($cfg['secure'] === 'tls') ? PHPMailer::ENCRYPTION_STARTTLS : PHPMailer::ENCRYPTION_SMTPS;
        $m->Timeout    = 15;
        if (empty($cfg['verify_tls'])) {
            $m->SMTPOptions = ['ssl' => ['verify_peer' => false, 'verify_peer_name' => false, 'allow_self_signed' => true]];
        }
        $m->CharSet = 'UTF-8';
        $m->setFrom($cfg['username'], 'MJS Dashboard');
        $m->addAddress($to);
        $m->Subject = $subject;
        $m->Body    = $body;
        $m->send();
        return true;
    } catch (Throwable $e) {
        error_log('[mail] ' . $e->getMessage());
        return false;
    }
}
