<?php
// Pintu masuk halaman publik dinamis (lihat .htaccess dan app/site_router.php).
define('APP_RUNNING', true);
$parts = ['bootstrap', 'public_data', 'site_layout', 'site_router'];
foreach ($parts as $part) {
    if (!is_file(__DIR__ . '/app/' . $part . '.php')) {
        error_log('[site] file hilang: app/' . $part . '.php');
        http_response_code(500);
        exit('Something went wrong. Please try again later.');
    }
}
foreach ($parts as $part) {
    require __DIR__ . '/app/' . $part . '.php';
}
site_dispatch();
