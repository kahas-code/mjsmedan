<?php
if (!defined('APP_RUNNING')) {
    http_response_code(403);
    exit;
}
$slug = $params[0] ?? '';
$cats = catalog_categories();
$current = null;
if ($slug !== '') {
    foreach ($cats as $c) {
        if ($c['slug'] === $slug) {
            $current = $c;
        }
    }
    if ($current === null) {
        site_not_found();
        return;
    }
}
$res = catalog_products($current ? (int)$current['id'] : 0, (int)($_GET['page'] ?? 1), 12);
$counts = catalog_counts();

$activeParent = null;
if ($current) {
    $activeParent = $current['parent_id'] === null ? $current['slug'] : $current['parent_slug'];
}
$parents = array_values(array_filter($cats, fn($c) => $c['parent_id'] === null));
$children = $activeParent ? array_values(array_filter($cats, fn($c) => $c['parent_slug'] === $activeParent)) : [];

$label = $current ? ($current['parent_name'] ? $current['name'] . ' - ' . $current['parent_name'] : $current['name']) : '';
$title = $current ? $label . ' in Indonesia | Multitama Jaya Sentosa' : 'Soap Noodles & Soap Bars in Indonesia | Multitama Jaya Sentosa';
$desc = ($current ? $label . ' from PT Multitama Jaya Sentosa, ' : 'Soap noodles and soap bars from PT Multitama Jaya Sentosa, ') . 'a soap noodles manufacturer in Indonesia. Based in Medan, North Sumatera.';
$base = '/products' . ($slug !== '' ? '/' . $slug : '');
$first = $res['rows'][0]['image'] ?? '';
site_head($title, $desc, [
    'canonical' => 'https://mjsmedan.com' . $base . ($res['page'] > 1 ? '?page=' . $res['page'] : ''),
    'image' => $first ? 'https://mjsmedan.com/' . ltrim($first, '/') : 'https://mjsmedan.com/assets/img/pabrik1.jpg',
]);
?>
<main class="container catalog-main text-center">
  <nav aria-label="breadcrumb" class="mb-2"><ol class="breadcrumb justify-content-center">
    <li class="breadcrumb-item"><a href="/">Home</a></li>
    <li class="breadcrumb-item<?= $current ? '' : ' active' ?>"><?php if ($current): ?><a href="/products">Products</a><?php else: ?>Products<?php endif; ?></li>
    <?php if ($current): ?><li class="breadcrumb-item active"><?= e($current['parent_name'] ? $current['parent_name'] . ' › ' . $current['name'] : $current['name']) ?></li><?php endif; ?>
  </ol></nav>
  <h1 class="h1"><?= e($current ? $current['name'] : 'Products') ?></h1>
  <hr>
  <ul class="nav nav-pills justify-content-center mb-3">
    <li class="nav-item"><a class="nav-link<?= $current ? '' : ' active' ?>" href="/products">All</a></li>
    <?php foreach ($parents as $c): ?>
      <li class="nav-item"><a class="nav-link<?= $activeParent === $c['slug'] ? ' active' : '' ?>" href="/products/<?= e($c['slug']) ?>"><?= e($c['name']) ?></a></li>
    <?php endforeach; ?>
  </ul>
  <?php if ($children): ?>
  <ul class="nav nav-pills justify-content-center mb-4">
    <li class="nav-item"><a class="nav-link<?= $current && $current['slug'] === $activeParent ? ' active' : '' ?>" href="/products/<?= e($activeParent) ?>">All</a></li>
    <?php foreach ($children as $c): ?>
      <li class="nav-item"><a class="nav-link<?= $current && $current['slug'] === $c['slug'] ? ' active' : '' ?>" href="/products/<?= e($c['slug']) ?>"><?= e($c['name']) ?><?= empty($counts[$c['slug']]) ? ' <span class="badge text-bg-secondary ms-1">Soon</span>' : '' ?></a></li>
    <?php endforeach; ?>
  </ul>
  <?php endif; ?>

  <?php if (!$res['rows']): ?>
    <div class="product-empty mb-4">
      <h2 class="h5">Products are not available yet</h2>
      <p>This range is being prepared. Please contact us for the latest availability.</p>
      <a class="btn btn-outline-success" href="/#contactUs">Contact us</a>
    </div>
  <?php else: ?>
    <div class="product-wrapper mb-4"><?php foreach ($res['rows'] as $r) { product_card($r); } ?></div>
  <?php endif; ?>

  <?php if ($res['pages'] > 1): ?>
  <nav aria-label="Pages"><ul class="pagination justify-content-center">
    <?php for ($n = 1; $n <= $res['pages']; $n++): ?>
      <li class="page-item<?= $n === $res['page'] ? ' active' : '' ?>"><a class="page-link" href="<?= e($base . ($n > 1 ? '?page=' . $n : '')) ?>"><?= $n ?></a></li>
    <?php endfor; ?>
  </ul></nav>
  <?php endif; ?>
</main>
<?php site_foot();
