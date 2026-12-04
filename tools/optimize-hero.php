<?php
// Alat sekali pakai: membuat salinan WebP gambar carousel (800 px dan 1600 px).
// File asli di assets/img TIDAK diubah atau dihapus. Hapus file ini setelah selesai.
// Cara pakai: /tools/optimize-hero.php?token=ISI_migration_token_dari_app-config.php
header('Content-Type: text/plain; charset=utf-8');
header('X-Robots-Tag: noindex');
$root = rtrim((string)($_SERVER['DOCUMENT_ROOT'] ?? ''), '/');
$cfgFile = dirname($root) . '/app-config.php';
$cfg = is_file($cfgFile) ? include $cfgFile : null;
$expected = is_array($cfg) ? (string)($cfg['migration_token'] ?? '') : '';
$given = (string)($_GET['token'] ?? '');
if ($expected === '' || strlen($expected) < 20 || !hash_equals($expected, $given)) {
    http_response_code(403);
    exit("Forbidden: token tidak cocok.\n");
}
if (!function_exists('imagewebp') || !function_exists('imagecreatefromjpeg')) {
    exit("GD dengan dukungan WebP tidak tersedia.\n");
}
@ini_set('memory_limit', '512M');
@set_time_limit(120);

$src = $root . '/assets/img';
$dst = $src . '/hero';
if (!is_dir($dst) && !@mkdir($dst, 0755)) { exit("Gagal membuat folder assets/img/hero\n"); }

$total = 0;
foreach (['pabrik1', 'pabrik2', 'pabrik3', 'pabrik5'] as $name) {
    $file = "$src/$name.jpg";
    if (!is_file($file)) { echo "$name.jpg: TIDAK ADA, dilewati\n"; continue; }
    $im = @imagecreatefromjpeg($file);
    if (!$im) { echo "$name.jpg: gagal dibaca\n"; continue; }
    $w = imagesx($im); $h = imagesy($im);
    printf("%s.jpg: %dx%d, %.0f KB\n", $name, $w, $h, filesize($file) / 1024);
    foreach ([1600, 800] as $target) {
        if ($w > $target) { $out = imagescale($im, $target, -1, IMG_BICUBIC); }
        else { $out = $im; }   // jangan diperbesar
        $path = "$dst/$name-$target.webp";
        if (imagewebp($out, $path, 78)) {
            $total += filesize($path);
            printf("  -> hero/%s-%d.webp: %dx%d, %.0f KB\n", $name, $target, imagesx($out), imagesy($out), filesize($path) / 1024);
        } else { echo "  -> gagal menulis $target\n"; }
        if ($out !== $im) { imagedestroy($out); }
    }
    imagedestroy($im);
}
printf("\nSelesai. Total file baru: %.0f KB. Hapus tools/optimize-hero.php sekarang.\n", $total / 1024);
