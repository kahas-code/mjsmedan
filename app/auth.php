<?php
// Fungsi login, sesi, CSRF, pembatas percobaan login, dan log audit. Dimuat setelah bootstrap.php.
if (!defined('APP_RUNNING')) {
    http_response_code(403);
    exit;
}

const SESSION_IDLE_SECONDS = 1800;   // keluar otomatis setelah 30 menit tidak aktif
const SESSION_MAX_SECONDS  = 28800;  // dan paling lama 8 jam sejak login

function pw_algo()
{
    return defined('PASSWORD_ARGON2ID') ? PASSWORD_ARGON2ID : PASSWORD_DEFAULT;
}

function send_security_headers(): void
{
    header('X-Frame-Options: DENY');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: same-origin');
    header('X-Robots-Tag: noindex, nofollow');
    header('Cache-Control: no-store');
    header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net; "
        . "img-src 'self' https://mjsmedan.com data: blob:; font-src 'self' https://cdn.jsdelivr.net; "
        . "script-src 'self' https://cdn.jsdelivr.net; connect-src 'self' https://cdn.jsdelivr.net; frame-ancestors 'none'; form-action 'self'");
}

function session_boot(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    if (function_exists('ini_set')) {
        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
    }
    session_name('mjs_admin');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => true,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function client_ip(): string
{
    $ip = $_SERVER['HTTP_CF_CONNECTING_IP'] ?? ($_SERVER['REMOTE_ADDR'] ?? '');
    return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '0.0.0.0';
}

function csrf_token(): string
{
    session_boot();
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check(): void
{
    session_boot();
    $sent = (string)($_POST['_csrf'] ?? '');
    if (empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $sent)) {
        render_error(400);
        exit;
    }
}

function audit(string $action, string $entity, ?int $entityId = null, ?string $detail = null): void
{
    session_boot();
    db()->prepare('INSERT INTO audit_log (user_id, action, entity, entity_id, detail, ip) VALUES (?,?,?,?,?,?)')
        ->execute([$_SESSION['uid'] ?? null, $action, $entity, $entityId, $detail, client_ip()]);
}

function login_blocked(string $username): bool
{
    $ip = client_ip();
    $st = db()->prepare(
        'SELECT SUM(ip = ?) AS by_ip, SUM(username = ?) AS by_user FROM login_attempts '
        . 'WHERE attempted_at > (NOW() - INTERVAL 15 MINUTE) AND (ip = ? OR username = ?)'
    );
    $st->execute([$ip, $username, $ip, $username]);
    $r = $st->fetch();
    return ((int)$r['by_ip'] >= 5) || ((int)$r['by_user'] >= 10);
}

function login_fail(string $username): void
{
    db()->prepare('INSERT INTO login_attempts (ip, username) VALUES (?, ?)')
        ->execute([client_ip(), mb_substr($username, 0, 50)]);
}

function attempt_login(string $username, string $password): bool
{
    $pdo = db();
    $st = $pdo->prepare('SELECT id, username, password_hash, is_active FROM users WHERE username = ? LIMIT 1');
    $st->execute([$username]);
    $u = $st->fetch();

    static $dummy = null;   // agar waktu proses sama baik pengguna ada maupun tidak
    if ($dummy === null) {
        $dummy = password_hash('dummy-password', pw_algo());
    }
    $ok = password_verify($password, $u ? $u['password_hash'] : $dummy);

    if (!$u || !$ok || !(int)$u['is_active']) {
        login_fail($username);
        return false;
    }
    if (password_needs_rehash($u['password_hash'], pw_algo())) {
        $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?')
            ->execute([password_hash($password, pw_algo()), $u['id']]);
    }

    session_boot();
    session_regenerate_id(true);
    $_SESSION['uid']      = (int)$u['id'];
    $_SESSION['uname']    = $u['username'];
    $_SESSION['login_at'] = time();
    $_SESSION['last']     = time();

    $pdo->prepare('UPDATE users SET last_login_at = NOW() WHERE id = ?')->execute([$u['id']]);
    $pdo->prepare('DELETE FROM login_attempts WHERE ip = ? OR username = ?')->execute([client_ip(), $username]);
    audit('login', 'user', (int)$u['id']);
    return true;
}

function logout_session(): void
{
    session_boot();
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires'  => time() - 42000,
            'path'     => $p['path'],
            'domain'   => $p['domain'],
            'secure'   => true,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }
    session_destroy();
}

function current_user(): ?array
{
    session_boot();
    if (empty($_SESSION['uid'])) {
        return null;
    }
    $now = time();
    if ($now - (int)($_SESSION['last'] ?? 0) > SESSION_IDLE_SECONDS
        || $now - (int)($_SESSION['login_at'] ?? 0) > SESSION_MAX_SECONDS) {
        logout_session();
        return null;
    }
    $st = db()->prepare('SELECT id, username, email, role, is_active FROM users WHERE id = ?');
    $st->execute([$_SESSION['uid']]);
    $u = $st->fetch();
    if (!$u || !(int)$u['is_active']) {
        logout_session();
        return null;
    }
    $_SESSION['last'] = $now;
    return $u;
}

function require_login(): array
{
    $u = current_user();
    if ($u === null) {
        header('Location: ' . url('login'));
        exit;
    }
    return $u;
}
