<?php
if (!defined('APP_RUNNING')) {
    http_response_code(403);
    exit;
}
$user = require_login();
$id = (int)($params[0] ?? 0);
$product = product_get($id);
if ($product === null) {
    not_found();
    return;
}
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    csrf_check();
    $imgs = product_images_of($id);
    product_delete($id);
    foreach ($imgs as $im) {
        delete_upload_file($im['file_path']);   // hanya berkas unggahan dashboard; gambar lama tidak disentuh
    }
    audit('delete', 'product', $id, mb_substr((string)$product['name'], 0, 200));
    flash_set('success', 'Product deleted.');
    redirect(url('products'));
}
html_head('Delete product');
admin_nav($user, 'products');
?>
<main class="container py-4" style="max-width:560px">
  <div class="card card-body">
    <h1 class="h5 mb-3">Delete this product?</h1>
    <p><strong><?= e($product['name']) ?></strong><?= $product['color'] ? ' &middot; ' . e($product['color']) : '' ?></p>
    <p class="text-muted">This removes the product from the dashboard and the website. Uploaded images are deleted as well. It cannot be undone.</p>
    <form method="post" action="<?= e(product_url($id, 'delete')) ?>" class="d-flex gap-2">
      <?= csrf_field() ?>
      <button class="btn btn-danger" type="submit"><i class="fa-solid fa-trash me-1" aria-hidden="true"></i>Yes, delete</button>
      <a class="btn btn-outline-secondary" href="<?= e(url('products')) ?>">Cancel</a>
    </form>
  </div>
</main>
<?php html_foot();
