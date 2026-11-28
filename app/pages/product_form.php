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
                  'loadability' => '', 'size' => '', 'description' => '', 'status' => 'draft', 'show_home' => 0];
$images = $id !== null ? product_images_of($id) : [];

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (empty($_POST) && (int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
        $errors[] = 'The upload is too large for the server (max 10 MB in total). Please upload fewer or smaller images.';
    } else {
        csrf_check();
        [$d, $errors] = product_validate($_POST, $id);
        $deleteIds = array_map('intval', (array)($_POST['delete_images'] ?? []));
        $kept = count(array_filter($images, fn($im) => !in_array((int)$im['id'], $deleteIds, true)));
        $uploads = uploaded_files('images');
        if ($kept + count($uploads) > MAX_IMAGES_PER_PRODUCT) {
            $errors[] = 'A product can have at most ' . MAX_IMAGES_PER_PRODUCT . ' images.';
        }
        if ($d['status'] === 'published' && $kept + count($uploads) === 0) {
            $errors[] = 'Add at least one image before publishing.';
        }

        $stored = [];
        if (!$errors) {
            try {
                foreach ($uploads as $file) {
                    $stored[] = store_uploaded_image($file);
                }
            } catch (InvalidArgumentException $ex) {
                $errors[] = $ex->getMessage();
                foreach ($stored as $s) {
                    delete_upload_file($s[0]);
                }
            }
        }
        if (!$errors) {
            $pdo = db();
            $removed = [];
            try {
                $pdo->beginTransaction();
                $savedId = product_save($d, $id);
                if ($id !== null) {
                    $removed = product_images_remove($savedId, $deleteIds);
                    product_images_update_alts($savedId, (array)($_POST['alt'] ?? []));
                }
                product_images_add($savedId, $stored, trim($d['name'] . ' ' . $d['color']));
                product_images_set_primary($savedId, (int)($_POST['primary'] ?? 0));
                $pdo->commit();
            } catch (Throwable $ex) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                foreach ($stored as $s) {
                    delete_upload_file($s[0]);
                }
                throw $ex;
            }
            foreach ($removed as $path) {
                delete_upload_file($path);
            }
            audit($id === null ? 'create' : 'update', 'product', $savedId, mb_substr($d['name'], 0, 200));
            flash_set('success', $id === null ? 'Product created.' : 'Product updated.');
            redirect(url('products'));
        }
    }
}

$cats = product_categories();
html_head($id === null ? 'Add product' : 'Edit product');
admin_nav($user, 'products');
?>
<main class="container py-4" style="max-width:760px">
  <h1 class="h4 mb-3"><?= $id === null ? 'Add product' : 'Edit product' ?></h1>
  <?php foreach ($errors as $err): ?><div class="alert alert-danger py-2"><?= e($err) ?></div><?php endforeach; ?>
  <form method="post" enctype="multipart/form-data" action="<?= e($id === null ? url('product_new') : product_url($id, 'edit')) ?>" class="card card-body">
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

    <div class="form-check mb-3">
      <input class="form-check-input" type="checkbox" id="f_show_home" name="show_home" value="1"<?= !empty($d['show_home']) ? ' checked' : '' ?>>
      <label class="form-check-label" for="f_show_home">Show on the homepage</label>
      <div class="form-text">Only Published products appear. Checked products form the preview at the top of the Products section (recommended: 3, maximum 6, in the order set on the Products page). If none is checked, the first 3 published products are shown.</div>
    </div>
    <div class="mb-3"><div class="form-label">Images</div>
      <?php if ($images): ?>
        <div class="d-flex flex-wrap gap-3 mb-3">
          <?php foreach ($images as $im): $iid = (int)$im['id']; ?>
            <div class="border rounded p-2" style="width:170px">
              <img src="<?= e(public_image_url($im['file_path'])) ?>" alt="<?= e($im['alt_text']) ?>" class="w-100 mb-2" style="height:120px;object-fit:cover;border-radius:6px">
              <div class="form-check"><input class="form-check-input" type="radio" name="primary" id="p_<?= $iid ?>" value="<?= $iid ?>"<?= $im['is_primary'] ? ' checked' : '' ?>><label class="form-check-label small" for="p_<?= $iid ?>">Main image</label></div>
              <input class="form-control form-control-sm my-1" name="alt[<?= $iid ?>]" maxlength="190" value="<?= e($im['alt_text']) ?>" aria-label="Image description">
              <div class="form-check"><input class="form-check-input" type="checkbox" name="delete_images[]" id="d_<?= $iid ?>" value="<?= $iid ?>"><label class="form-check-label small text-danger" for="d_<?= $iid ?>">Remove</label></div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
      <input class="form-control" type="file" id="f_images" name="images[]" accept="image/jpeg,image/png,image/webp" multiple>
      <div id="newPreview" class="d-flex flex-wrap gap-2 mt-2"></div>
      <div class="form-text">JPG, PNG or WebP, up to 5 MB each, at most <?= (int)MAX_IMAGES_PER_PRODUCT ?> images in total. They are resized to <?= (int)MAX_WIDTH ?> px wide and converted to WebP automatically.</div>
    </div>

    <div class="d-flex gap-2">
      <button class="btn btn-brand" type="submit"><i class="fa-solid fa-floppy-disk me-1" aria-hidden="true"></i>Save</button>
      <a class="btn btn-outline-secondary" href="<?= e(url('products')) ?>">Cancel</a>
    </div>
  </form>
</main>
<script src="<?= e(asset('/assets/js/admin.js')) ?>" defer></script>
<?php html_foot();
