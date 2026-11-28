<?php
// Data produk TERBIT untuk situs publik (mjsmedan.com). Urutan = prioritas yang diatur di dashboard.
if (!defined('APP_RUNNING')) {
    http_response_code(403);
    exit;
}

function site_products(): array
{
    $rows = db()->query(
        "SELECT p.id, p.name, p.slug, p.color, p.packing, p.loadability, p.size, p.show_home, c.slug AS cat_slug, pc.slug AS line_slug, "
        . "(SELECT i.file_path FROM product_images i WHERE i.product_id = p.id ORDER BY i.is_primary DESC, i.sort_order, i.id LIMIT 1) AS image, "
        . "(SELECT i.alt_text FROM product_images i WHERE i.product_id = p.id ORDER BY i.is_primary DESC, i.sort_order, i.id LIMIT 1) AS alt "
        . "FROM products p JOIN categories c ON c.id = p.category_id LEFT JOIN categories pc ON pc.id = c.parent_id "
        . "WHERE p.status = 'published' ORDER BY p.sort_order, p.id"
    )->fetchAll();

    $out = [];
    foreach ($rows as $r) {
        $lines = [];
        foreach (['Color' => 'color', 'Packing' => 'packing', 'Loadability' => 'loadability', 'Size' => 'size'] as $label => $key) {
            if ($r[$key] !== null && $r[$key] !== '') {
                $lines[] = $label . ' : ' . $r[$key];
            }
        }
        $out[] = [
            'id'    => (int)$r['id'],
            'name'  => (string)$r['name'],
            'slug'  => (string)$r['slug'],
            'desc'  => $lines,
            'image' => $r['image'] ? '/' . ltrim($r['image'], '/') : '',
            'alt'   => (string)($r['alt'] ?: $r['name']),
            'type'  => (strpos((string)$r['cat_slug'], 'noodles') !== false) ? 'noodles' : 'bars',
            'line'  => (string)$r['line_slug'],
            'home'  => (bool)$r['show_home'],
        ];
    }
    return $out;
}

// Dipakai hanya jika database tidak terjangkau (data awal situs, ejaan sudah dirapikan).
function site_products_fallback(): array
{
    $mk = function (string $type, string $color, string $packing, ?string $load, ?string $size, string $img): array {
        $noodle = ($type === 'noodles');
        $name = 'Translucent Soap ' . ($noodle ? 'Noodles' : 'Bars') . ' TFM 65 (TOM 68)';
        $desc = ['Color : ' . $color, 'Packing : ' . $packing];
        if ($load) { $desc[] = 'Loadability : ' . $load; }
        if ($size) { $desc[] = 'Size : ' . $size; }
        return ['id' => 0, 'name' => $name, 'slug' => '', 'desc' => $desc, 'image' => '/assets/img/products/' . $img,
                'alt' => $name . ' - ' . $color, 'type' => $type, 'line' => 'translucent-soap', 'home' => false];
    };
    $n = '25 kg PP Woven Bags';
    $l = '1.000 Bags = 25.00 MTs';
    $s = 'Customized as required';
    $list = [
        $mk('noodles', 'Brown', $n, $l, null, 'produk4.jpg'),
        $mk('noodles', 'Green', $n, $l, null, 'produk5.png'),
        $mk('bars', 'Dark Brown', 'In Brown Carton', null, $s, 'produk7.png'),
        $mk('noodles', 'Pink', $n, $l, null, 'produk1.png'),
        $mk('noodles', 'Yellow', $n, $l, null, 'produk2.png'),
        $mk('noodles', 'Dark Brown', $n, $l, null, 'produk3.png'),
        $mk('bars', 'Brown', 'In Brown Carton', null, $s, 'produk6.png'),
        $mk('bars', 'Green', 'In Green Carton', null, $s, 'produk8.png'),
        $mk('bars', 'Pink', 'In Pink Carton', null, $s, 'produk9.jpg'),
    ];
}

// ===== Katalog publik (halaman /products dan /product/{slug}) =====
function catalog_categories(): array
{
    return db()->query(
        'SELECT c.id, c.parent_id, c.name, c.slug, p.slug AS parent_slug, p.name AS parent_name '
        . 'FROM categories c LEFT JOIN categories p ON p.id = c.parent_id '
        . 'ORDER BY COALESCE(c.parent_id, c.id), (c.parent_id IS NOT NULL), c.sort_order'
    )->fetchAll();
}

function catalog_counts(): array
{
    $rows = db()->query(
        "SELECT c.slug, c.parent_id, COUNT(p.id) AS n FROM categories c "
        . "LEFT JOIN products p ON p.category_id = c.id AND p.status = 'published' GROUP BY c.id, c.slug, c.parent_id"
    )->fetchAll();
    $slugById = [];
    foreach (db()->query('SELECT id, slug FROM categories')->fetchAll() as $r) {
        $slugById[(int)$r['id']] = $r['slug'];
    }
    $out = [];
    foreach ($rows as $r) {
        $out[$r['slug']] = ($out[$r['slug']] ?? 0) + (int)$r['n'];
        if ($r['parent_id'] !== null) {
            $ps = $slugById[(int)$r['parent_id']] ?? null;
            if ($ps !== null) {
                $out[$ps] = ($out[$ps] ?? 0) + (int)$r['n'];
            }
        }
    }
    return $out;
}

function catalog_products(int $categoryId, int $page, int $per): array
{
    $where = "p.status = 'published'";
    $args = [];
    if ($categoryId > 0) {
        $where .= ' AND (p.category_id = ? OR c.parent_id = ?)';
        $args = [$categoryId, $categoryId];
    }
    $st = db()->prepare("SELECT COUNT(*) FROM products p JOIN categories c ON c.id = p.category_id WHERE $where");
    $st->execute($args);
    $total = (int)$st->fetchColumn();
    $pages = max(1, (int)ceil($total / $per));
    $page = min(max(1, $page), $pages);
    $off = ($page - 1) * $per;
    $per = (int)$per;
    $st = db()->prepare(
        "SELECT p.id, p.name, p.slug, p.color, c.name AS category_name, "
        . "(SELECT i.file_path FROM product_images i WHERE i.product_id = p.id ORDER BY i.is_primary DESC, i.sort_order, i.id LIMIT 1) AS image, "
        . "(SELECT i.alt_text FROM product_images i WHERE i.product_id = p.id ORDER BY i.is_primary DESC, i.sort_order, i.id LIMIT 1) AS alt "
        . "FROM products p JOIN categories c ON c.id = p.category_id WHERE $where ORDER BY p.sort_order, p.id LIMIT $per OFFSET $off"
    );
    $st->execute($args);
    return ['rows' => $st->fetchAll(), 'total' => $total, 'page' => $page, 'pages' => $pages];
}

function catalog_product(string $slug): ?array
{
    $st = db()->prepare(
        "SELECT p.*, c.name AS category_name, c.slug AS category_slug, pc.name AS parent_name, pc.slug AS parent_slug "
        . "FROM products p JOIN categories c ON c.id = p.category_id LEFT JOIN categories pc ON pc.id = c.parent_id "
        . "WHERE p.slug = ? AND p.status = 'published' LIMIT 1"
    );
    $st->execute([$slug]);
    return $st->fetch() ?: null;
}

function catalog_images(int $productId): array
{
    $st = db()->prepare('SELECT file_path, alt_text FROM product_images WHERE product_id = ? ORDER BY is_primary DESC, sort_order, id');
    $st->execute([$productId]);
    return $st->fetchAll();
}

function catalog_related(array $p, int $n): array
{
    $n = (int)$n;
    $st = db()->prepare(
        "SELECT p.id, p.name, p.slug, p.color, "
        . "(SELECT i.file_path FROM product_images i WHERE i.product_id = p.id ORDER BY i.is_primary DESC, i.sort_order, i.id LIMIT 1) AS image, "
        . "(SELECT i.alt_text FROM product_images i WHERE i.product_id = p.id ORDER BY i.is_primary DESC, i.sort_order, i.id LIMIT 1) AS alt "
        . "FROM products p WHERE p.status = 'published' AND p.category_id = ? AND p.id <> ? ORDER BY p.sort_order, p.id LIMIT $n"
    );
    $st->execute([(int)$p['category_id'], (int)$p['id']]);
    return $st->fetchAll();
}

function catalog_sitemap_rows(): array
{
    return db()->query("SELECT slug, updated_at FROM products WHERE status = 'published' ORDER BY sort_order, id")->fetchAll();
}
