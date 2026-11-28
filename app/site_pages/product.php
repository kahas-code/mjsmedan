<?php
if (!defined('APP_RUNNING')) {
    http_response_code(403);
    exit;
}
$p = catalog_product((string)($params[0] ?? ''));
if ($p === null) {
    site_not_found();
    return;
}
$images = catalog_images((int)$p['id']);
$related = catalog_related($p, 3);
$main = $images[0] ?? null;
$specs = ['Category' => $p['parent_name'] ? $p['parent_name'] . ' › ' . $p['category_name'] : $p['category_name'],
          'TFM' => $p['tfm'], 'TOM' => $p['tom'], 'Color' => $p['color'], 'Packing' => $p['packing'],
          'Loadability' => $p['loadability'], 'Size' => $p['size']];
$url = 'https://mjsmedan.com/product/' . $p['slug'];
$desc = $p['description'] ? mb_substr(preg_replace('/\s+/', ' ', (string)$p['description']), 0, 155)
      : $p['name'] . ($p['color'] ? ' - ' . $p['color'] : '') . ' from PT Multitama Jaya Sentosa, a soap noodles manufacturer in Indonesia (Medan).';
$imgUrls = array_map(fn($i) => 'https://mjsmedan.com/' . ltrim($i['file_path'], '/'), $images);

site_head($p['name'] . ($p['color'] ? ' - ' . $p['color'] : '') . ' | Multitama Jaya Sentosa', $desc, [
    'canonical' => $url,
    'image' => $imgUrls[0] ?? 'https://mjsmedan.com/assets/img/pabrik1.jpg',
    'jsonld' => ['@context' => 'https://schema.org', '@type' => 'Product', 'name' => $p['name'], 'url' => $url,
                 'image' => $imgUrls, 'description' => $desc, 'brand' => ['@type' => 'Brand', 'name' => 'PT Multitama Jaya Sentosa']],
]);
?>
<main class="container catalog-main">
  <nav aria-label="breadcrumb" class="mb-3"><ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="/">Home</a></li>
    <li class="breadcrumb-item"><a href="/products">Products</a></li>
    <li class="breadcrumb-item"><a href="/products/<?= e($p['category_slug']) ?>"><?= e($p['category_name']) ?></a></li>
    <li class="breadcrumb-item active"><?= e($p['name']) ?></li>
  </ol></nav>
  <div class="row g-4">
    <div class="col-md-6">
      <?php if ($main): ?>
        <img class="detail-main-img" src="/<?= e(ltrim($main['file_path'], '/')) ?>" alt="<?= e($main['alt_text'] ?: $p['name']) ?>">
        <?php if (count($images) > 1): ?><div class="d-flex flex-wrap gap-2 mt-2">
          <?php foreach (array_slice($images, 1) as $im): ?><a href="/<?= e(ltrim($im['file_path'], '/')) ?>" target="_blank" rel="noopener"><img class="thumb" src="/<?= e(ltrim($im['file_path'], '/')) ?>" alt="<?= e($im['alt_text'] ?: $p['name']) ?>" loading="lazy"></a><?php endforeach; ?>
        </div><?php endif; ?>
      <?php endif; ?>
    </div>
    <div class="col-md-6">
      <h1 class="h2"><?= e($p['name']) ?></h1>
      <table class="table spec-table"><tbody>
        <?php foreach ($specs as $label => $value): if ($value === null || $value === '') { continue; } ?>
          <tr><th scope="row"><?= e($label) ?></th><td><?= e((string)$value) ?></td></tr>
        <?php endforeach; ?>
      </tbody></table>
      <?php if ($p['description']): ?><p><?= nl2br(e((string)$p['description'])) ?></p><?php endif; ?>
      <div class="d-flex gap-2 flex-wrap">
        <a class="btn btn-brand" href="/#contactUs">Request a quote</a>
        <a class="btn btn-outline-success" href="/products/<?= e($p['category_slug']) ?>">Back to products</a>
      </div>
    </div>
  </div>
  <?php if ($related): ?>
  <h2 class="h4 mt-5 text-center">Related products</h2>
  <div class="product-wrapper mb-4 text-center"><?php foreach ($related as $r) { product_card($r); } ?></div>
  <?php endif; ?>
</main>
<?php site_foot();
