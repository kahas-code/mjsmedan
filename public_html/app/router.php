<?php
// Router dashboard: SATU tempat untuk semua alamat. Menambah halaman = menambah satu baris di route_table()
// (dan satu nama di route_names() jika halaman perlu dibuat tautannya lewat url()).
if (!defined('APP_RUNNING')) {
    http_response_code(403);
    exit;
}

function route_table(): array
{
    // [metode (dipisah |), pola alamat (regex), berkas di app/pages/, perlu login?]
    return [
        ['GET',      '/',                      'dashboard',      true],
        ['GET|POST', '/login',                 'login',          false],
        ['POST',     '/logout',                'logout',         false],
        ['GET|POST', '/forgot-password',       'forgot',         false],
        ['GET|POST', '/reset-password',        'reset',          false],
        ['GET',      '/products',              'products',       true],
        ['GET|POST', '/products/new',          'product_form',   true],
        ['GET|POST', '/products/(\d+)/edit',   'product_form',   true],
        ['GET|POST', '/products/(\d+)/delete', 'product_delete', true],
        ['POST',     '/products/(\d+)/move',   'product_action', true],
        ['POST',     '/products/(\d+)/toggle', 'product_action', true],
        ['GET',      '/site-data',             'site_data',      true],
    ];
}

function route_names(): array
{
    return [
        'home'        => '/',
        'login'       => '/login',
        'logout'      => '/logout',
        'forgot'      => '/forgot-password',
        'reset'       => '/reset-password',
        'products'    => '/products',
        'product_new' => '/products/new',
    ];
}

function url(string $name = 'home', array $query = []): string
{
    $path = route_names()[$name] ?? '/';
    return $query ? $path . '?' . http_build_query($query) : $path;
}

function asset(string $path): string
{
    $file = rtrim($_SERVER['DOCUMENT_ROOT'], '/') . $path;
    return $path . '?v=' . (int)@filemtime($file);
}

function redirect(string $to, int $code = 302): void
{
    header('Location: ' . $to, true, $code);
    exit;
}

function error_page(int $code, string $title, string $message): void
{
    http_response_code($code);
    $candidates = [
        __DIR__ . '/error-pages/' . $code . '.html',                              // bawaan aplikasi (versi dashboard)
        rtrim($_SERVER['DOCUMENT_ROOT'], '/') . '/' . $code . '.shtml',          // cadangan: berkas dari cPanel
    ];
    foreach ($candidates as $file) {
        if (is_readable($file)) {
            header('Content-Type: text/html; charset=UTF-8');
            echo str_replace('/assets/js/back.js', asset('/assets/js/back.js'), (string)file_get_contents($file));
            return;
        }
    }
    html_head($title);
    echo '<main class="container py-5 text-center"><h1 class="h3 brand">' . $code . ' - ' . e($title) . '</h1>'
        . '<p class="text-muted">' . e($message) . '</p>'
        . '<a href="' . e(url('home')) . '">Back to dashboard</a></main>';
    html_foot();
}

function not_found(): void
{
    error_page(404, 'Page not found', 'The page you are looking for does not exist.');
}

function dispatch(): void
{
    $path = (string)parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    if ($path === '' || $path[0] !== '/') {
        $path = '/';
    }
    if ($path === '/index.php') {
        redirect('/', 301);
    }
    if ($path !== '/' && substr($path, -1) === '/') {
        $qs = (string)($_SERVER['QUERY_STRING'] ?? '');
        redirect(rtrim($path, '/') . ($qs !== '' ? '?' . $qs : ''), 301);
    }

    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    if ($method === 'HEAD') {
        $method = 'GET';
    }
    $allowedHere = [];
    foreach (route_table() as [$methods, $pattern, $page, $needsLogin]) {
        if (!preg_match('#^' . $pattern . '$#', $path, $m)) {
            continue;
        }
        $allowed = explode('|', $methods);
        if (!in_array($method, $allowed, true)) {
            $allowedHere = array_merge($allowedHere, $allowed);
            continue;
        }
        if ($needsLogin) {
            require_login();
        }
        $params = array_slice($m, 1);
        $pageFile = __DIR__ . '/pages/' . $page . '.php';
        if (!is_file($pageFile)) {
            error_log('[app] halaman hilang: app/pages/' . $page . '.php');
            http_response_code(500);
            echo 'Something went wrong. Please try again later.';
            return;
        }
        require $pageFile;
        return;
    }
    if ($allowedHere) {
        http_response_code(405);
        header('Allow: ' . implode(', ', array_unique($allowedHere)));
        echo 'Method not allowed.';
        return;
    }
    not_found();
}
