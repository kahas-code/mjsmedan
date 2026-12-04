<?php
if (!defined('APP_RUNNING')) {
    http_response_code(403);
    exit;
}
$user = require_login();
$id = isset($params[0]) ? (int)$params[0] : null;
$product = null;
if ($id !== null) {
    $product = product_get($id);
    if ($product === null) {
        not_found();
        return;
    }
}

$errors = [];
$d = $product ?? ['category_id' => 0, 'name' => '', 'slug' => '', 'tfm' => '', 'tom' => '', 'color' => '', 'packing' => '',
                  'loadability' => '', 'size' => '', 'description' => '', 'status' => 'draft'];

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    csrf_check();
    [$d, $errors] = product_validate($_POST, $id);
    if (!$errors) {
        $savedId = product_save($d, $id);
        audit($id === null ? 'create' : 'update', 'product', $savedId, mb_substr($d['name'], 0, 200));
        flash_set('success', $id === null ? 'Product created.' : 'Product updated.');
        redirect(url('products'));
    }
}

$cats = product_categories();
$images = $id !== null ? product_images_of($id) : [];
html_head($id === null ? 'Add product' : 'Edit product');
admin_nav($user, 'products');
?>
<main class="container py-4" style="max-width:760px">
  <h1 class="h4 mb-3"><?= $id === null ? 'Add product' : 'Edit product' ?></h1>
  <?php foreach ($errors as $err): ?><div class="alert alert-danger py-2"><?= e($err) ?></div><?php endforeach; ?>
  <form method="post" action="<?= e($id === null ? url('product_new') : product_url($id, 'edit')) ?>" class="card card-body">
    <?= csrf_field() ?>
    <div class="mb-3"><label class="form-label" for="f_category_id">Category</label>
      <select class="form-select" id="f_category_id" name="category_id" required>
        <option value="">Choose...</option>
        <?php foreach ($cats as $c): ?><option value="<?= (int)$c['id'] ?>"<?= (int)$d['category_id'] === (int)$c['id'] ? ' selected' : '' ?>><?= e($c['label']) ?></option><?php endforeach; ?>
      </select></div>
    <?php
    form_text('name', 'Name', $d['name'], 190);
    form_text('slug', 'URL slug', $d['slug'], 180, 'Leave empty to generate it from the name and color. Changing it later breaks links that were already shared.');
    ?>
    <div class="row"><div class="col-sm-6"><?php form_text('tfm', 'TFM', $d['tfm'], 20); ?></div><div class="col-sm-6"><?php form_text('tom', 'TOM', $d['tom'], 20); ?></div></div>
    <?php
    form_text('color', 'Color', $d['color'], 60);
    form_text('packing', 'Packing', $d['packing'], 190);
    form_text('loadability', 'Loadability', $d['loadability'], 190);
    form_text('size', 'Size', $d['size'], 190);
    ?>
    <div class="mb-3"><label class="form-label" for="f_description">Description</label>
      <textarea class="form-control" id="f_description" name="description" rows="4" maxlength="5000"><?= e($d['description']) ?></textarea></div>
    <div class="mb-3"><label class="form-label" for="f_status">Status</label>
      <select class="form-select" id="f_status" name="status">
        <option value="draft"<?= $d['status'] === 'draft' ? ' selected' : '' ?>>Draft (not visible on the website)</option>
        <option value="published"<?= $d['status'] === 'published' ? ' selected' : '' ?>>Published</option>
      </select></div>
    <?php if ($images): ?>
      <div class="mb-3"><div class="form-label">Images</div>
        <div class="d-flex flex-wrap gap-2">
          <?php foreach ($images as $im): ?><img src="<?= e(public_image_url($im['file_path'])) ?>" alt="<?= e($im['alt_text']) ?>" width="96" height="96" style="object-fit:cover;border-radius:6px"><?php endforeach; ?>
        </div>
        <div class="form-text">Adding, replacing and removing images comes in the next step.</div></div>
    <?php endif; ?>
    <div class="d-flex gap-2">
      <button class="btn btn-brand" type="submit">Save</button>
      <a class="btn btn-outline-secondary" href="<?= e(url('products')) ?>">Cancel</a>
    </div>
  </form>
</main>
<?php html_foot();