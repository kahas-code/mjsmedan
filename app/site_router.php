<?php
// Router situs publik: /products, /products/{kategori}, /product/{slug}, /sitemap.xml
if (!defined('APP_RUNNING')) {
    http_response_code(403);
    exit;
}

function site_route_table(): array
{
    // [pola alamat (regex), berkas di app/site_pages/]
    return [
        ['/products',               'catalog'],
        ['/products/([a-z0-9-]+)',  'catalog'],
        ['/product/([a-z0-9-]+)',   'product'],
        ['/sitemap.xml',            'sitemap'],
    ];
}

function site_redirect(string $to, int $code = 302): void
{
    header('Location: ' . $to, true, $code);
    exit;
}

function site_not_found(): void
{
    http_response_code(404);
    $file = rtrim($_SERVER['DOCUMENT_ROOT'], '/') . '/404.shtml';   // halaman error dari cPanel (situs utama)
    if (is_readable($file)) {
        header('Content-Type: text/html; charset=UTF-8');
        readfile($file);
        return;
    }
    echo 'Page not found.';
}

function site_dispatch(): void
{
    $path = (string)parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    if ($path !== '/' && substr($path, -1) === '/') {
        $qs = (string)($_SERVER['QUERY_STRING'] ?? '');
        site_redirect(rtrim($path, '/') . ($qs !== '' ? '?' . $qs : ''), 301);
    }
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    if ($method !== 'GET' && $method !== 'HEAD') {
        http_response_code(405);
        header('Allow: GET, HEAD');
        echo 'Method not allowed.';
        return;
    }
    foreach (site_route_table() as [$pattern, $page]) {
        if (!preg_match('#^' . $pattern . '$#', $path, $m)) {
            continue;
        }
        $params = array_slice($m, 1);
        $file = __DIR__ . '/site_pages/' . $page . '.php';
        if (!is_file($file)) {
            error_log('[site] halaman hilang: app/site_pages/' . $page . '.php');
            http_response_code(500);
            echo 'Something went wrong. Please try again later.';
            return;
        }
        require $file;
        return;
    }
    site_not_found();
}
