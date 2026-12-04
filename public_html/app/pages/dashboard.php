<?php
if (!defined('APP_RUNNING')) {
    http_response_code(403);
    exit;
}

send_security_headers();
$user = require_login();

$status = ['draft' => 0, 'published' => 0];
foreach (db()->query('SELECT status, COUNT(*) AS n FROM products GROUP BY status') as $r) {
    $status[$r['status']] = (int)$r['n'];
}
$cats = db()->query(
    "SELECT c.name, pc.name AS parent_name, COUNT(p.id) AS n FROM categories c "
    . "LEFT JOIN categories pc ON pc.id = c.parent_id "
    . "LEFT JOIN products p ON p.category_id = c.id AND p.status = 'published' "
    . "WHERE c.parent_id IS NOT NULL GROUP BY c.id, c.name, pc.name ORDER BY c.parent_id, c.sort_order"
)->fetchAll();

html_head('Dashboard');
?>
<?php admin_nav($user, 'home'); flash_show(); ?>
<main class="container py-4">
  <h1 class="h4 mb-3">Overview</h1>
  <div class="row g-3 mb-4">
    <div class="col-sm-6"><div class="card"><div class="card-body">
      <div class="text-muted">Published products</div><div class="display-6"><?= (int)$status['published'] ?></div>
    </div></div></div>
    <div class="col-sm-6"><div class="card"><div class="card-body">
      <div class="text-muted">Draft products</div><div class="display-6"><?= (int)$status['draft'] ?></div>
    </div></div></div>
  </div>
  <div class="card mb-4"><div class="card-body">
    <h2 class="h6 mb-3">Published products per category</h2>
    <ul class="mb-0">
      <?php foreach ($cats as $c): ?>
        <li><?= e($c['parent_name']) ?> &rsaquo; <?= e($c['name']) ?>: <strong><?= (int)$c['n'] ?></strong></li>
      <?php endforeach; ?>
    </ul>
  </div></div>
  <a class="btn btn-brand" href="<?= e(url('products')) ?>">Manage products</a>
</main>
<?php html_foot();
