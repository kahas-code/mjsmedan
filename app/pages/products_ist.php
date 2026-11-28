<?php
if (!defined('APP_RUNNING')) {
    http_response_code(403);
    exit;
}
$user = require_login();
$pdo = db();

$q = trim((string)($_GET['q'] ?? ''));
$catId = (int)($_GET['category'] ?? 0);
$status = (string)($_GET['status'] ?? '');
if (!in_array($status, ['draft', 'published'], true)) {
    $status = '';
}
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$args = [];
if ($q !== '') {
    $like = '%' . addcslashes($q, '%_\\') . '%';
    $where[] = '(p.name LIKE ? OR p.color LIKE ? OR p.slug LIKE ?)';
    array_push($args, $like, $like, $like);
}
if ($catId > 0) {
    $where[] = 'p.category_id = ?';
    $args[] = $catId;
}
if ($status !== '') {
    $where[] = 'p.status = ?';
    $args[] = $status;
}
$sqlWhere = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$st = $pdo->prepare("SELECT COUNT(*) FROM products p $sqlWhere");
$st->execute($args);
$total = (int)$st->fetchColumn();
$pages = max(1, (int)ceil($total / $perPage));
$page = min($page, $pages);
$offset = ($page - 1) * $perPage;

$st = $pdo->prepare(
    "SELECT p.id, p.name, p.color, p.status, c.name AS cat, pc.name AS parent, "
    . "(SELECT pi.file_path FROM product_images pi WHERE pi.product_id = p.id ORDER BY pi.is_primary DESC, pi.sort_order, pi.id LIMIT 1) AS image "
    . "FROM products p JOIN categories c ON c.id = p.category_id LEFT JOIN categories pc ON pc.id = c.parent_id "
    . "$sqlWhere ORDER BY pc.sort_order, c.sort_order, p.sort_order, p.id LIMIT $perPage OFFSET $offset"
);
$st->execute($args);
$rows = $st->fetchAll();
$cats = leaf_categories();
$back = (string)($_SERVER['QUERY_STRING'] ?? '');
$pageLink = function (int $n) use ($q, $catId, $status): string {
    return url('products', array_filter(['q' => $q, 'category' => $catId ?: null, 'status' => $status, 'page' => $n > 1 ? $n : null]));
};

html_head('Products');
admin_nav($user);
?>
<main class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Products <span class="text-muted fs-6">(<?= $total ?>)</span></h1>
    <button class="btn btn-brand" type="button" disabled title="Coming in the next stage">+ Add product</button>
  </div>
  <?php admin_flash(); ?>
  <form method="get" action="<?= e(url('products')) ?>" class="row g-2 mb-3">
    <div class="col-md-5"><input type="search" class="form-control" name="q" value="<?= e($q) ?>" placeholder="Search name, color or slug" maxlength="100"></div>
    <div class="col-md-3">
      <select name="category" class="form-select" aria-label="Category">
        <option value="0">All categories</option>
        <?php foreach ($cats as $c): ?>
          <option value="<?= (int)$c['id'] ?>"<?= $catId === (int)$c['id'] ? ' selected' : '' ?>><?= e($c['parent_name'] . ' > ' . $c['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-2">
      <select name="status" class="form-select" aria-label="Status">
        <option value="">All statuses</option>
        <option value="published"<?= $status === 'published' ? ' selected' : '' ?>>Published</option>
        <option value="draft"<?= $status === 'draft' ? ' selected' : '' ?>>Draft</option>
      </select>
    </div>
    <div class="col-md-2 d-grid"><button class="btn btn-outline-secondary" type="submit">Filter</button></div>
  </form>

  <div class="table-responsive card"><table class="table align-middle mb-0">
    <thead><tr><th>Image</th><th>Name</th><th>Category</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
    <tbody>
    <?php if (!$rows): ?>
      <tr><td colspan="5" class="text-center text-muted py-4">No products found.</td></tr>
    <?php endif; ?>
    <?php foreach ($rows as $r): $id = (int)$r['id']; ?>
      <tr>
        <td style="width:70px"><?php if ($r['image']): ?><img src="<?= e('https://mjsmedan.com/' . ltrim($r['image'], '/')) ?>" alt="" width="56" height="56" style="object-fit:cover;border-radius:6px"><?php endif; ?></td>
        <td><?= e($r['name']) ?><div class="text-muted small"><?= e((string)$r['color']) ?></div></td>
        <td class="small"><?= e((string)$r['parent']) ?> &rsaquo; <?= e($r['cat']) ?></td>
        <td><span class="badge <?= $r['status'] === 'published' ? 'text-bg-success' : 'text-bg-secondary' ?>"><?= e($r['status']) ?></span></td>
        <td class="text-end text-nowrap">
          <form method="post" action="<?= e('/products/' . $id . '/status') ?>" class="d-inline">
            <?= csrf_field() ?><input type="hidden" name="back" value="<?= e($back) ?>">
            <button class="btn btn-sm btn-outline-secondary" type="submit"><?= $r['status'] === 'published' ? 'Unpublish' : 'Publish' ?></button>
          </form>
          <?php foreach (['up' => '&uarr;', 'down' => '&darr;'] as $dir => $label): ?>
            <form method="post" action="<?= e('/products/' . $id . '/move') ?>" class="d-inline">
              <?= csrf_field() ?><input type="hidden" name="back" value="<?= e($back) ?>"><input type="hidden" name="dir" value="<?= $dir ?>">
              <button class="btn btn-sm btn-outline-secondary" type="submit" aria-label="Move <?= $dir ?>"><?= $label ?></button>
            </form>
          <?php endforeach; ?>
          <a class="btn btn-sm btn-outline-danger" href="<?= e('/products/' . $id . '/delete?back=' . rawurlencode($back)) ?>">Delete</a>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>

  <?php if ($pages > 1): ?>
    <nav class="mt-3" aria-label="Pages"><ul class="pagination mb-0">
      <?php for ($i = 1; $i <= $pages; $i++): ?>
        <li class="page-item<?= $i === $page ? ' active' : '' ?>"><a class="page-link" href="<?= e($pageLink($i)) ?>"><?= $i ?></a></li>
      <?php endfor; ?>
    </ul></nav>
  <?php endif; ?>
  <p class="text-muted small mt-3">Add and edit (with image upload) come in the next stage. The arrows change the display order inside a category.</p>
</main>
<?php html_foot();