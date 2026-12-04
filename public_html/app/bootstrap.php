<?php
// Dimuat oleh halaman dashboard, situs publik, dan skrip migrasi. Tidak menampilkan apa pun sendiri.
if (!defined('APP_RUNNING')) {
    http_response_code(403);
    exit;
}

if (function_exists('ini_set')) {
    ini_set('display_errors', '0');
}

// Menampilkan halaman error bergaya merek (berkas 400/401/403/404/500.shtml di public_html) dengan kode status yang benar.
function render_error(int $code): void
{
    if (!in_array($code, [400, 401, 403, 404, 500], true)) {
        $code = 500;
    }
    http_response_code($code);
    header('Content-Type: text/html; charset=UTF-8');
    $file = dirname(__DIR__) . '/' . $code . '.shtml';
    $html = is_readable($file) ? file_get_contents($file) : false;
    if ($html === false) {
        echo 'Error ' . $code;
        return;
    }
    // Logo dan tautan kontak memakai alamat situs utama agar benar juga di subdomain dashboard.
    echo str_replace(['src="/assets/', 'href="/#contactUs"'], ['src="https://mjsmedan.com/assets/', 'href="https://mjsmedan.com/#contactUs"'], $html);
}

set_exception_handler(function (Throwable $ex) {
    error_log('[app] ' . get_class($ex) . ': ' . $ex->getMessage() . ' @ ' . basename($ex->getFile()) . ':' . $ex->getLine());
    render_error(500);
});

function app_config(): array
{
    static $cfg = null;
    if ($cfg === null) {
        $root = rtrim($_SERVER['DOCUMENT_ROOT'], '/');
        foreach ([dirname($root), dirname($root, 2)] as $dir) {
            $file = $dir . '/app-config.php';
            if (is_readable($file)) {
                // Buffer: jika berkas konfigurasi salah format (mis. tanpa "<?php"), isinya TIDAK boleh tampil ke browser.
                ob_start();
                $loaded = require $file;
                ob_end_clean();
                if (!is_array($loaded)) {
                    throw new RuntimeException('app-config.php tidak valid: harus diawali <?php dan berisi return [ ... ];');
                }
                $cfg = $loaded;
                return $cfg;
            }
        }
        throw new RuntimeException('app-config.php tidak ditemukan');
    }
    return $cfg;
}

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $c = app_config()['db'];
        $pdo = new PDO(
            'mysql:host=' . $c['host'] . ';dbname=' . $c['name'] . ';charset=utf8mb4',
            $c['user'],
            $c['pass'],
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]
        );
    }
    return $pdo;
}

function e(?string $v): string
{
    return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function slugify(string $s): string
{
    $s = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $s), '-'));
    return $s !== '' ? $s : 'item';
}
