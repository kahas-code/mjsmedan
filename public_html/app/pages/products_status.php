<?php
if (!defined('APP_RUNNING')) {
    http_response_code(403);
    exit;
}
csrf_check();
$id = (int)$params[0];
$st = db()->prepare('SELECT status FROM products WHERE id = ?');
$st->execute([$id]);
$row = $st->fetch();
if (!$row) {
    not_found();
    return;
}
$new = ($row['status'] === 'published') ? 'draft' : 'published';
db()->prepare('UPDATE products SET status = ? WHERE id = ?')->execute([$new, $id]);
audit('product_status', 'product', $id, $new);
flash_set('success', 'Product is now ' . $new . '.');
redirect(products_url((string)($_POST['back'] ?? '')));