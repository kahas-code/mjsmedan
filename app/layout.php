<?php
// Kerangka HTML sederhana untuk halaman dashboard (warna merek MJS).
if (!defined('APP_RUNNING')) {
    http_response_code(403);
    exit;
}

function html_head(string $title): void
{
    session_boot(); // sesi harus dimulai SEBELUM ada keluaran HTML (csrf_field() memakainya)
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8">'
        . '<meta name="viewport" content="width=device-width, initial-scale=1">'
        . '<meta name="robots" content="noindex, nofollow">'
        . '<title>' . e($title) . ' | MJS Dashboard</title>'
        . '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">'
        . '<link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.6.0/css/all.min.css" rel="stylesheet">'
        . '<style>:root{--green:#039d6a;--green-dark:#027a52}body{background:#f4faf7}'
        . '.btn-brand{background:var(--green-dark);border-color:var(--green-dark);color:#fff}'
        . '.btn-brand:hover,.btn-brand:focus-visible{background:#025f40;border-color:#025f40;color:#fff}'
        . '.brand{color:var(--green-dark);font-weight:700}.card{border:0;border-top:4px solid var(--green);box-shadow:0 4px 18px rgba(3,157,106,.1)}'
        . '</style></head><body>';
}

function html_foot(): void
{
    echo '</body></html>';
}

function flash_set(string $type, string $msg): void
{
    session_boot();
    $_SESSION['flash'][] = [$type, $msg];
}

function flash_show(): void
{
    session_boot();
    foreach ($_SESSION['flash'] ?? [] as [$type, $msg]) {
        echo '<div class="container mt-3"><div class="alert alert-' . e($type) . ' mb-0" role="status">' . e($msg) . '</div></div>';
    }
    unset($_SESSION['flash']);
}

function admin_nav(array $user, string $active): void
{
    $link = function (string $key, string $name, string $label) use ($active): string {
        return '<a class="nav-link' . ($active === $key ? ' active fw-bold' : '') . '" href="' . e(url($name)) . '">' . e($label) . '</a>';
    };
    echo '<nav class="navbar navbar-expand bg-white border-bottom"><div class="container">'
        . '<span class="navbar-brand brand">MJS Dashboard</span>'
        . '<div class="navbar-nav me-auto">' . $link('home', 'home', 'Overview') . $link('products', 'products', 'Products') . '</div>'
        . '<form method="post" action="' . e(url('logout')) . '" class="d-flex align-items-center gap-3 mb-0">' . csrf_field()
        . '<span class="text-muted small d-none d-sm-inline">Signed in as <strong>' . e($user['username']) . '</strong></span>'
        . '<button type="submit" class="btn btn-outline-secondary btn-sm">Sign out</button></form>'
        . '</div></nav>';
}
