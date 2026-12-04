<?php
// Kerangka halaman publik (katalog dan detail produk): head, navbar, footer yang sama dengan beranda.
if (!defined('APP_RUNNING')) {
    http_response_code(403);
    exit;
}

function site_asset(string $path): string
{
    return $path . '?v=' . (int)@filemtime(rtrim($_SERVER['DOCUMENT_ROOT'], '/') . $path);
}

function site_head(string $title, string $description, array $opt = []): void
{
    $canonical = $opt['canonical'] ?? '';
    $image = $opt['image'] ?? 'https://mjsmedan.com/assets/img/pabrik1.jpg';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?></title>
    <meta name="description" content="<?= e($description) ?>">
    <meta name="theme-color" content="#039d6a">
<?php if ($canonical !== ''): ?>
    <link rel="canonical" href="<?= e($canonical) ?>">
    <meta property="og:url" content="<?= e($canonical) ?>">
<?php endif; ?>
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= e($title) ?>">
    <meta property="og:description" content="<?= e($description) ?>">
    <meta property="og:image" content="<?= e($image) ?>">
    <link rel="shortcut icon" href="/assets/img/logo-mjs.png" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="<?= e(site_asset('/assets/css/styles2.css')) ?>">
    <link rel="stylesheet" href="<?= e(site_asset('/assets/css/catalog.css')) ?>">
<?php if (!empty($opt['jsonld'])): ?>
    <script type="application/ld+json"><?= json_encode($opt['jsonld'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
<?php endif; ?>
</head>
<body>
<?php
    site_nav();
}

function site_nav(): void
{
    $counts = [];
    try {
        $counts = catalog_counts();
    } catch (Throwable $ex) {
        error_log('[site] ' . $ex->getMessage());
    }
    $groups = [
        ['Translucent Soap', 'translucent-soap', [['Soap Noodles', 'translucent-soap-noodles'], ['Soap Bars', 'translucent-soap-bars']]],
        ['Multipurpose Soap', 'multipurpose-soap', [['Soap Noodles', 'multipurpose-soap-noodles'], ['Soap Bars', 'multipurpose-soap-bars']]],
    ];
?>
    <nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top">
        <div class="container">
            <button id="buttonToggler" class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ">
                    <li class="nav-item"><a class="nav-link" href="/#about">About Us</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle active" href="/products" id="productMenu" role="button" data-bs-toggle="dropdown" aria-expanded="false">Products</a>
                        <ul class="dropdown-menu" aria-labelledby="productMenu">
                            <li><a class="dropdown-item" href="/products">All products</a></li>
                            <li><a class="dropdown-item" data-brochure href="/assets/files/mjs-brochure.pdf" download="MJS-Product-Catalog-EN.pdf"><i class="fa-solid fa-file-pdf text-danger me-1" aria-hidden="true"></i>Download catalog (PDF)</a></li>
                            <li><a class="dropdown-item" data-brochure href="/assets/files/mjs-brochure.pdf" target="_blank" rel="noopener"><i class="fa-solid fa-eye text-success me-1" aria-hidden="true"></i>View catalog (PDF)</a></li>
<?php foreach ($groups as [$label, $slug, $children]): ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-header text-decoration-none" href="/products/<?= e($slug) ?>"><?= e($label) ?></a></li>
<?php foreach ($children as [$childLabel, $childSlug]): ?>
                            <li><a class="dropdown-item" href="/products/<?= e($childSlug) ?>"><?= e($childLabel) ?><?= empty($counts[$childSlug]) ? ' <span class="badge text-bg-secondary ms-1">Soon</span>' : '' ?></a></li>
<?php endforeach; endforeach; ?>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="/#market">Market Range</a></li>
                    <li class="nav-item"><a class="nav-link" href="/#contactUs">Contact Us</a></li>
                    <li class="nav-item lang-switch" role="group" aria-label="Language">
                        <button type="button" class="lang-btn active" data-lang="en" aria-pressed="true">EN</button>
                        <button type="button" class="lang-btn" data-lang="id" aria-pressed="false">ID</button>
                    </li>
                </ul>
            </div>
            <a id="navbarBrand" class="navbar-brand" href="/"><img src="/assets/img/logo-mjs.png" alt="Multitama Jaya Sentosa logo" /></a>
        </div>
    </nav>
<?php
}

function site_foot(): void
{
?>
    <!-- Footer -->
    <footer class="text-center">
      <div class="container">
        <div class="row mb-3 ">
            <div class="col-md-6 text-center">
                <img src="/assets/img/logo-mjs.png" alt="logo mjs" class="img-fluid mb-4"> <br>

            </div>
            <div class="col-md-6">
                <a href="https://www.google.com/maps/search/?api=1&amp;query=PT+Multitama+Jaya+Sentosa%2C+Jl.+Raya+Hamparan+Perak%2C+Dusun+I+Pauh+No.+99%2C+Hamparan+Perak%2C+Deli+Serdang%2C+Sumatera+Utara+20374"
                   target="_blank" rel="noopener" title="Open in Google Maps">
                    <span>Address <i class="fa-solid fa-map-location-dot text-success"></i> : Jl. Raya
                    Hamparan Perak, Dusun I Pauh
                    No. 99, Hamparan Perak, Deli Serdang,
                    Sumatera Utara, 20374 – Indonesia</span>
                </a> <br>
                <a href="tel:+626144037020">
                    <span>Phone <i class="fa-solid fa-phone text-dark"></i> : +62 61
                        44037020</span><br>
                </a>

                <span>Whatsapp <i class="fa-brands fa-square-whatsapp text-success"></i> :
                   <!-- <a href="https://wa.me/+6281380055986" target="_blank">+6281380055986 </a> <br> -->
                    <a href="https://wa.me/6281513560039" target="_blank" rel="noopener noreferrer">+6281513560039 </a></span><br>

                <a href="mailto:168multi@gmail.com">
                    <span>Email <i class="fa-solid fa-envelope text-warning"></i>
                        :168multi@gmail.com</span><br>
                </a>
                <a data-brochure href="/assets/files/mjs-brochure.pdf" download="MJS-Product-Catalog-EN.pdf">
                    <span>Brochure <i class="fa-solid fa-file-pdf text-danger"></i> : Download company brochure (PDF)</span><br>
                </a>
                <a data-brochure href="/assets/files/mjs-brochure.pdf" target="_blank" rel="noopener">
                    <span>Brochure <i class="fa-solid fa-eye text-success"></i> : View company brochure (PDF)</span><br>
                </a>
            </div>
        </div>
        <hr>
        <div class="row">

            <p>&copy; <?php echo date('Y'); ?> Multitama Jaya Sentosa. All rights reserved</p>

        </div>


          </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= e(site_asset('/assets/js/i18n.js')) ?>"></script>
</body>
</html>
<?php
}

function product_card(array $r): void
{
    $url = '/product/' . rawurlencode($r['slug']);
?>
        <div class="flex-product">
<?php if ($r['image']): ?>
            <a href="<?= e($url) ?>"><img src="/<?= e(ltrim($r['image'], '/')) ?>" alt="<?= e($r['alt'] ?: $r['name']) ?>" class="img-product" loading="lazy"></a>
<?php endif; ?>
            <hr>
            <p><a class="product-link" href="<?= e($url) ?>"><?= e($r['name']) ?></a></p>
<?php if (!empty($r['color'])): ?>
            <p class="small text-muted mb-2"><?= e($r['color']) ?></p>
<?php endif; ?>
        </div>
<?php
}
