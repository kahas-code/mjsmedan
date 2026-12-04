<?php
if (!defined('APP_RUNNING')) {
    http_response_code(403);
    exit;
}
$user = require_login();

$status = in_array($_GET['status'] ?? '', ['draft', 'published'], true) ? (string)$_GET['status'] : '';
$f = ['q' => trim((string)($_GET['q'] ?? '')), 'category' => (int)($_GET['category'] ?? 0), 'status' => $status];
$res = product_list($f, (int)($_GET['page'] ?? 1), 10);
$cats = product_categories();
$qs = array_filter(['q' => $f['q'], 'category' => $f['category'], 'status' => $f['status']], fn($v) => $v !== '' && $v !== 0);
$back = http_build_query($qs + ($res['page'] > 1 ? ['page' => $res['page']] : []));

html_head('Products');
admin_nav($user, 'products');
flash_show();
?>
<main class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Products <span class="text-muted fs-6">(<?= (int)$res['total'] ?>)</span></h1>
    <a class="btn btn-brand" href="<?= e(url('product_new')) ?>"><i class="fa-solid fa-plus me-1" aria-hidden="true"></i>Add product</a>
  </div>

  <form method="get" action="<?= e(url('products')) ?>" class="row g-2 mb-3">
    <div class="col-md-4"><input type="search" class="form-control" name="q" placeholder="Search name, color or slug" value="<?= e($f['q']) ?>"></div>
    <div class="col-md-3"><select class="form-select" name="category">
      <option value="0">All categories</option>
      <?php foreach ($cats as $c): ?><option value="<?= (int)$c['id'] ?>"<?= $f['category'] === (int)$c['id'] ? ' selected' : '' ?>><?= e($c['label']) ?></option><?php endforeach; ?>
    </select></div>
    <div class="col-md-2"><select class="form-select" name="status">
      <option value="">Any status</option>
      <option value="published"<?= $f['status'] === 'published' ? ' selected' : '' ?>>Published</option>
      <option value="draft"<?= $f['status'] === 'draft' ? ' selected' : '' ?>>Draft</option>
    </select></div>
    <div class="col-md-3 d-flex gap-2"><button class="btn btn-outline-secondary flex-grow-1" type="submit" title="Filter" aria-label="Filter"><i class="fa-solid fa-filter" aria-hidden="true"></i></button><?php if ($qs): ?><a class="btn btn-outline-danger" href="<?= e(url('products')) ?>" title="Reset filter" aria-label="Reset filter"><i class="fa-solid fa-filter-circle-xmark" aria-hidden="true"></i></a><?php endif; ?></div>
  </form>

  <div class="card"><div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead><tr><th>Image</th><th>Name</th><th>Category</th><th>Color</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
      <tbody>
      <?php if (!$res['rows']): ?>
        <tr><td colspan="6" class="text-center text-muted py-4">No products found.</td></tr>
      <?php endif; ?>
      <?php foreach ($res['rows'] as $r): $id = (int)$r['id']; ?>
        <tr>
          <td style="width:64px"><?php if ($r['image']): ?><img src="<?= e(public_image_url($r['image'])) ?>" alt="" width="48" height="48" style="object-fit:cover;border-radius:6px"><?php endif; ?></td>
          <td><?= e($r['name']) ?><?= !empty($r['show_home']) ? ' <span class="badge text-bg-warning">Home</span>' : '' ?><div class="small text-muted"><?= e($r['slug']) ?></div></td>
          <td><?= e($r['category_label']) ?></td>
          <td><?= e($r['color']) ?></td>
          <td><span class="badge text-bg-<?= $r['status'] === 'published' ? 'success' : 'secondary' ?>"><?= e($r['status']) ?></span></td>
          <td class="text-end text-nowrap">
            <?php foreach (['up' => 'fa-arrow-up', 'down' => 'fa-arrow-down'] as $dir => $sym): ?>
              <form method="post" action="<?= e(product_url($id, 'move')) ?>" class="d-inline">
                <?= csrf_field() ?><input type="hidden" name="dir" value="<?= $dir ?>"><input type="hidden" name="qs" value="<?= e($back) ?>">
                <button class="btn btn-sm btn-outline-secondary" type="submit" aria-label="Move <?= $dir ?>" title="Move <?= $dir ?>"><i class="fa-solid <?= $sym ?>" aria-hidden="true"></i></button>
              </form>
            <?php endforeach; ?>
            <form method="post" action="<?= e(product_url($id, 'toggle')) ?>" class="d-inline">
              <?= csrf_field() ?><input type="hidden" name="qs" value="<?= e($back) ?>">
              <button class="btn btn-sm btn-outline-secondary" type="submit" title="<?= $r['status'] === 'published' ? 'Unpublish' : 'Publish' ?>" aria-label="<?= $r['status'] === 'published' ? 'Unpublish' : 'Publish' ?>"><i class="fa-solid <?= $r['status'] === 'published' ? 'fa-eye-slash' : 'fa-eye' ?>" aria-hidden="true"></i></button>
            </form>
            <a class="btn btn-sm btn-outline-secondary" href="<?= e(product_url($id, 'edit')) ?>" title="Edit" aria-label="Edit"><i class="fa-solid fa-pen-to-square" aria-hidden="true"></i></a>
            <a class="btn btn-sm btn-outline-danger" href="<?= e(product_url($id, 'delete')) ?>" title="Delete" aria-label="Delete"><i class="fa-solid fa-trash" aria-hidden="true"></i></a>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div></div>

  <?php if ($res['pages'] > 1): ?>
  <nav class="mt-3" aria-label="Pages"><ul class="pagination">
    <?php for ($n = 1; $n <= $res['pages']; $n++): ?>
      <li class="page-item<?= $n === $res['page'] ? ' active' : '' ?>"><a class="page-link" href="<?= e(url('products', $qs + ['page' => $n])) ?>"><?= $n ?></a></li>
    <?php endfor; ?>
  </ul></nav>
  <?php endif; ?>
</main>
<?php html_foot();
