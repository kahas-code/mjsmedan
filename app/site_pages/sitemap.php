<?php
if (!defined('APP_RUNNING')) {
    http_response_code(403);
    exit;
}
header('Content-Type: application/xml; charset=UTF-8');
$x = fn(string $v): string => htmlspecialchars($v, ENT_XML1 | ENT_QUOTES, 'UTF-8');
$counts = catalog_counts();
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
echo '  <url><loc>https://mjsmedan.com/</loc></url>' . "\n";
echo '  <url><loc>https://mjsmedan.com/products</loc></url>' . "\n";
foreach (catalog_categories() as $c) {
    if (!empty($counts[$c['slug']])) {
        echo '  <url><loc>' . $x('https://mjsmedan.com/products/' . $c['slug']) . '</loc></url>' . "\n";
    }
}
foreach (catalog_sitemap_rows() as $r) {
    echo '  <url><loc>' . $x('https://mjsmedan.com/product/' . $r['slug']) . '</loc><lastmod>' . $x(substr((string)$r['updated_at'], 0, 10)) . '</lastmod></url>' . "\n";
}
echo '</urlset>' . "\n";
