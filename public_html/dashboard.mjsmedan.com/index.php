<?php
// Pintu masuk tunggal dashboard. Semua alamat lewat sini (lihat .htaccess dan app/router.php).
define('APP_RUNNING', true);

$parts = ['bootstrap', 'auth', 'layout', 'mailer', 'products', 'images', 'public_data', 'router'];
foreach ($parts as $part) {
    if (!is_file(__DIR__ . '/../app/' . $part . '.php')) {
        error_log('[app] file hilang: app/' . $part . '.php');
        http_response_code(500);
        exit('Something went wrong. Please try again later.');
    }
}
foreach ($parts as $part) {
    require __DIR__ . '/../app/' . $part . '.php';
}

send_security_headers();
dispatch();
