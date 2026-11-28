<?php
if (!defined('APP_RUNNING')) {
    http_response_code(403);
    exit;
}
require_login();
csrf_check();
$id = (int)($params[0] ?? 0);
$action = basename((string)parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH));
if (product_get($id) !== null) {
    if ($action === 'move') {
        product_move($id, ($_POST['dir'] ?? '') === 'up' ? 'up' : 'down');
        audit('reorder', 'product', $id);
    } elseif ($action === 'toggle') {
        product_toggle($id);
        audit('toggle_status', 'product', $id);
    }
}
redirect(back_to_products());
