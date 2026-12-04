<?php
if (!defined('APP_RUNNING')) {
    http_response_code(403);
    exit;
}
csrf_check();
$id = (int)$params[0];
$dir = (string)($_POST['dir'] ?? '');
$pdo = db();
$st = $pdo->prepare('SELECT category_id FROM products WHERE id = ?');
$st->execute([$id]);
$cat = $st->fetchColumn();
if ($cat === false || !in_array($dir, ['up', 'down'], true)) {
    not_found();
    return;
}
$pdo->beginTransaction();
$st = $pdo->prepare('SELECT id FROM products WHERE category_id = ? ORDER BY sort_order, id FOR UPDATE');
$st->execute([$cat]);
$ids = array_map('intval', $st->fetchAll(PDO::FETCH_COLUMN));
$i = array_search($id, $ids, true);
$j = ($dir === 'up') ? $i - 1 : $i + 1;
if ($i !== false && isset($ids[$j])) {
    [$ids[$i], $ids[$j]] = [$ids[$j], $ids[$i]];
}
$up = $pdo->prepare('UPDATE products SET sort_order = ? WHERE id = ?');
foreach ($ids as $pos => $pid) {
    $up->execute([$pos + 1, $pid]);
}
$pdo->commit();
audit('product_move', 'product', $id, $dir);
redirect(products_url((string)($_POST['back'] ?? '')));