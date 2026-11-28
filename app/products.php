<?php
// Repositori produk: query, validasi, urutan, dan fungsi bantu tampilan. Tahap 6a (tanpa unggah gambar).
if (!defined('APP_RUNNING')) {
    http_response_code(403);
    exit;
}

function product_categories(): array
{
    return db()->query(
        "SELECT c.id, CONCAT(p.name, ' > ', c.name) AS label FROM categories c "
        . "JOIN categories p ON p.id = c.parent_id ORDER BY p.sort_order, c.sort_order"
    )->fetchAll();
}

function product_url(int $id, string $action): string
{
    return '/products/' . $id . '/' . $action;
}

function public_image_url(?string $path): string
{
    if (!$path) {
        return '';
    }
    $base = rtrim(app_config()['site_url'] ?? 'https://mjsmedan.com', '/');
    return $base . '/' . ltrim($path, '/');
}

function product_list(array $f, int $page, int $per): array
{
    $where = [];
    $args = [];
    if ($f['q'] !== '') {
        $like = '%' . addcslashes($f['q'], '%_\\') . '%';
        $where[] = '(p.name LIKE ? OR p.color LIKE ? OR p.slug LIKE ?)';
        array_push($args, $like, $like, $like);
    }
    if ($f['category'] > 0) {
        $where[] = 'p.category_id = ?';
        $args[] = $f['category'];
    }
    if ($f['status'] !== '') {
        $where[] = 'p.status = ?';
        $args[] = $f['status'];
    }
    $w = $where ? 'WHERE ' . implode(' AND ', $where) : '';

    $st = db()->prepare("SELECT COUNT(*) FROM products p $w");
    $st->execute($args);
    $total = (int)$st->fetchColumn();
    $pages = max(1, (int)ceil($total / $per));
    $page = min(max(1, $page), $pages);
    $off = ($page - 1) * $per;
    $per = (int)$per;

    $st = db()->prepare(
        "SELECT p.*, CONCAT(pc.name, ' > ', c.name) AS category_label, "
        . "(SELECT i.file_path FROM product_images i WHERE i.product_id = p.id "
        . " ORDER BY i.is_primary DESC, i.sort_order, i.id LIMIT 1) AS image "
        . "FROM products p JOIN categories c ON c.id = p.category_id "
        . "LEFT JOIN categories pc ON pc.id = c.parent_id $w "
        . "ORDER BY p.sort_order, p.id LIMIT $per OFFSET $off"
    );
    $st->execute($args);
    return ['rows' => $st->fetchAll(), 'total' => $total, 'page' => $page, 'pages' => $pages];
}

function product_get(int $id): ?array
{
    $st = db()->prepare('SELECT * FROM products WHERE id = ?');
    $st->execute([$id]);
    return $st->fetch() ?: null;
}

function product_images_of(int $id): array
{
    $st = db()->prepare('SELECT id, file_path, alt_text, is_primary FROM product_images WHERE product_id = ? ORDER BY is_primary DESC, sort_order, id');
    $st->execute([$id]);
    return $st->fetchAll();
}

function unique_slug(string $base, ?int $ignoreId): string
{
    $slug = $base;
    $n = 2;
    $st = db()->prepare('SELECT COUNT(*) FROM products WHERE slug = ? AND id <> ?');
    while (true) {
        $st->execute([$slug, $ignoreId ?? 0]);
        if ((int)$st->fetchColumn() === 0) {
            return $slug;
        }
        $slug = $base . '-' . $n++;
    }
}

function product_validate(array $in, ?int $id): array
{
    $t = fn(string $k): string => trim((string)($in[$k] ?? ''));
    $d = [
        'category_id' => (int)($in['category_id'] ?? 0),
        'name' => $t('name'), 'slug' => $t('slug'), 'tfm' => $t('tfm'), 'tom' => $t('tom'),
        'color' => $t('color'), 'packing' => $t('packing'), 'loadability' => $t('loadability'),
        'size' => $t('size'), 'description' => $t('description'), 'status' => $t('status'),
        'show_home' => !empty($in['show_home']) ? 1 : 0,
    ];
    $e = [];
    $valid = array_map(fn($c) => (int)$c['id'], product_categories());
    if (!in_array($d['category_id'], $valid, true)) {
        $e[] = 'Please choose a category.';
    }
    if ($d['name'] === '' || mb_strlen($d['name']) > 190) {
        $e[] = 'Name is required (max 190 characters).';
    }
    foreach (['tfm' => 20, 'tom' => 20, 'color' => 60, 'packing' => 190, 'loadability' => 190, 'size' => 190] as $k => $max) {
        if (mb_strlen($d[$k]) > $max) {
            $e[] = ucfirst($k) . ' is too long (max ' . $max . ' characters).';
        }
    }
    if (mb_strlen($d['description']) > 5000) {
        $e[] = 'Description is too long (max 5000 characters).';
    }
    if (!in_array($d['status'], ['draft', 'published'], true)) {
        $d['status'] = 'draft';
        $e[] = 'Invalid status.';
    }
    $base = $d['slug'] !== '' ? slugify($d['slug']) : slugify($d['name'] . ' ' . $d['color']);
    $d['slug'] = unique_slug(substr($base, 0, 180), $id);
    return [$d, $e];
}

function product_save(array $d, ?int $id): int
{
    $n = fn(string $v): ?string => $v === '' ? null : $v;
    $pdo = db();
    $vals = [$d['category_id'], $d['name'], $d['slug'], $n($d['tfm']), $n($d['tom']), $n($d['color']),
             $n($d['packing']), $n($d['loadability']), $n($d['size']), $n($d['description']), $d['status'], (int)$d['show_home']];
    if ($id === null) {
        $max = (int)$pdo->query('SELECT COALESCE(MAX(sort_order), 0) FROM products')->fetchColumn();
        $pdo->prepare(
            'INSERT INTO products (category_id, name, slug, tfm, tom, color, packing, loadability, size, description, status, show_home, sort_order, created_by) '
            . 'VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)'
        )->execute(array_merge($vals, [$max + 1, $_SESSION['uid'] ?? null]));
        return (int)$pdo->lastInsertId();
    }
    $pdo->prepare(
        'UPDATE products SET category_id=?, name=?, slug=?, tfm=?, tom=?, color=?, packing=?, loadability=?, size=?, description=?, status=?, show_home=? WHERE id=?'
    )->execute(array_merge($vals, [$id]));
    return $id;
}

function product_delete(int $id): void
{
    db()->prepare('DELETE FROM products WHERE id = ?')->execute([$id]);   // baris gambar ikut terhapus (CASCADE)
}

function product_toggle(int $id): void
{
    db()->prepare("UPDATE products SET status = IF(status = 'published', 'draft', 'published') WHERE id = ?")->execute([$id]);
}

function product_move(int $id, string $dir): void
{
    $pdo = db();
    $rows = $pdo->query('SELECT id, category_id FROM products ORDER BY sort_order, id')->fetchAll();
    $order = [];
    $cats = [];
    foreach ($rows as $r) {
        $order[] = (int)$r['id'];
        $cats[(int)$r['id']] = (int)$r['category_id'];
    }
    $pos = array_search($id, $order, true);
    if ($pos === false) {
        return;
    }
    $step = ($dir === 'up') ? -1 : 1;
    for ($j = $pos + $step; $j >= 0 && $j < count($order); $j += $step) {
        if ($cats[$order[$j]] === $cats[$id]) {
            [$order[$pos], $order[$j]] = [$order[$j], $order[$pos]];
            break;
        }
    }
    $pdo->beginTransaction();
    $st = $pdo->prepare('UPDATE products SET sort_order = ? WHERE id = ?');
    foreach ($order as $k => $pid) {
        $st->execute([$k + 1, $pid]);
    }
    $pdo->commit();
}

function back_to_products(): string
{
    parse_str((string)($_POST['qs'] ?? ''), $q);
    $keep = [];
    foreach (['q', 'category', 'status', 'page'] as $k) {
        if (isset($q[$k]) && is_string($q[$k]) && $q[$k] !== '') {
            $keep[$k] = $q[$k];
        }
    }
    return url('products', $keep);
}

function form_text(string $name, string $label, ?string $value, int $max, string $help = ''): void
{
    echo '<div class="mb-3"><label class="form-label" for="f_' . e($name) . '">' . e($label) . '</label>'
        . '<input class="form-control" id="f_' . e($name) . '" name="' . e($name) . '" maxlength="' . $max . '" value="' . e($value) . '">'
        . ($help !== '' ? '<div class="form-text">' . e($help) . '</div>' : '') . '</div>';
}

function product_images_add(int $pid, array $stored, string $alt): void
{
    if (!$stored) {
        return;
    }
    $st = db()->prepare('SELECT COALESCE(MAX(sort_order), 0) FROM product_images WHERE product_id = ?');
    $st->execute([$pid]);
    $n = (int)$st->fetchColumn();
    $ins = db()->prepare('INSERT INTO product_images (product_id, file_path, alt_text, is_primary, sort_order, width, height) VALUES (?,?,?,0,?,?,?)');
    foreach ($stored as $item) {
        $ins->execute([$pid, $item[0], mb_substr($alt, 0, 190), ++$n, $item[1], $item[2]]);
    }
}

function product_images_remove(int $pid, array $ids): array
{
    $ids = array_values(array_filter(array_map('intval', $ids)));
    if (!$ids) {
        return [];
    }
    $in = implode(',', array_fill(0, count($ids), '?'));
    $st = db()->prepare("SELECT file_path FROM product_images WHERE product_id = ? AND id IN ($in)");
    $st->execute(array_merge([$pid], $ids));
    $paths = $st->fetchAll(PDO::FETCH_COLUMN);
    db()->prepare("DELETE FROM product_images WHERE product_id = ? AND id IN ($in)")->execute(array_merge([$pid], $ids));
    return $paths;
}

function product_images_update_alts(int $pid, array $alts): void
{
    $st = db()->prepare('UPDATE product_images SET alt_text = ? WHERE id = ? AND product_id = ?');
    foreach ($alts as $imageId => $text) {
        $st->execute([mb_substr(trim((string)$text), 0, 190), (int)$imageId, $pid]);
    }
}

function product_images_set_primary(int $pid, int $wanted): void
{
    $st = db()->prepare('SELECT id FROM product_images WHERE product_id = ? ORDER BY is_primary DESC, sort_order, id');
    $st->execute([$pid]);
    $all = array_map('intval', $st->fetchAll(PDO::FETCH_COLUMN));
    if (!$all) {
        return;
    }
    $primary = in_array($wanted, $all, true) ? $wanted : $all[0];
    db()->prepare('UPDATE product_images SET is_primary = (id = ?) WHERE product_id = ?')->execute([$primary, $pid]);
}
