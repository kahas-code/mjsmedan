<?php
if (!defined('APP_RUNNING')) {
    http_response_code(403);
    exit;
}

send_security_headers();
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    csrf_check();
    if (current_user() !== null) {
        audit('logout', 'user', (int)($_SESSION['uid'] ?? 0));
    }
    logout_session();
}
header('Location: ' . url('login'));
exit;
