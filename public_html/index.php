<?php 
/**
 *  Given a file, i.e. /css/base.css, replaces it with a string containing the
 *  file's mtime, i.e. /css/base.1221534296.css.
 *
 *  @param $file  The file to be loaded. works on all type of paths.
 */
function auto_version($file) {
  if($file[0] !== '/') {
    $file = rtrim(str_replace(DIRECTORY_SEPARATOR, '/', dirname($_SERVER['PHP_SELF'])), '/') . '/' . $file;
  }
  
  if (!file_exists($_SERVER['DOCUMENT_ROOT'] . $file))
  return $file;
  
  $mtime = filemtime($_SERVER['DOCUMENT_ROOT'] . $file);
  return preg_replace('{\\.([^./]+)$}', ".$mtime.\$1", $file);
}

// Data produk dari database (dashboard). Jika database tidak terjangkau, pakai data cadangan agar situs tidak kosong.
$siteProducts = null;
$appDir = __DIR__ . '/app';
if (is_file($appDir . '/bootstrap.php') && is_file($appDir . '/public_data.php')) {
    try {
        define('APP_RUNNING', true);
        require $appDir . '/bootstrap.php';
        require $appDir . '/public_data.php';
        $siteProducts = site_products();
    } catch (Throwable $e) {
        error_log('[site] ' . $e->getMessage());
    }
}
if ($siteProducts === null) {
    $siteProducts = function_exists('site_products_fallback') ? site_products_fallback() : [];
}
$productsJson = json_encode($siteProducts, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PARTIAL_OUTPUT_ON_ERROR);
if ($productsJson === false) {
    $productsJson = '[]';
}
$productCount = [];
foreach ($siteProducts as $p) {
    $productCount[$p['line']][$p['type']] = ($productCount[$p['line']][$p['type']] ?? 0) + 1;
}
function soon_badge($count, $line, $type)
{
    return empty($count[$line][$type]) ? ' <span class="badge text-bg-secondary ms-1">Soon</span>' : '';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soap Noodles Manufacturer in Indonesia | Multitama Jaya Sentosa</title>
    <meta name="description" content="Soap noodles manufacturer in Indonesia. PT Multitama Jaya Sentosa, based in Medan, supplies soap noodles in Indonesia and worldwide, plus soap bars.">
    <link rel="canonical" href="https://mjsmedan.com/">
    <meta name="theme-color" content="#039d6a">
    <meta property="og:type" content="website">
    <meta property="og:title" content="Soap Noodles Manufacturer in Indonesia | Multitama Jaya Sentosa">
    <meta property="og:description" content="Soap noodles manufacturer in Indonesia. We supply soap noodles in Indonesia and worldwide, plus soap bars, from Medan, North Sumatera.">
    <meta property="og:image" content="https://mjsmedan.com/assets/img/pabrik1.jpg">
    <meta property="og:url" content="https://mjsmedan.com/">
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Organization",
        "name": "PT Multitama Jaya Sentosa",
        "alternateName": "Multitama Jaya Sentosa",
        "url": "https://mjsmedan.com/",
        "logo": "https://mjsmedan.com/assets/img/logo-mjs.png",
        "description": "Soap noodles manufacturer in Indonesia, based in Medan, North Sumatera. Supplier of soap noodles and soap bars.",
        "foundingDate": "2023",
        "email": "168multi@gmail.com",
        "telephone": "+62-61-44037020",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "Jl. Raya Hamparan Perak, Dusun I Pauh No. 99",
            "addressLocality": "Hamparan Perak, Deli Serdang",
            "addressRegion": "Sumatera Utara",
            "postalCode": "20374",
            "addressCountry": "ID"
        },
        "knowsAbout": [
            "Soap noodles",
            "Soap bars"
        ]
    }
    </script>
    <link rel="shortcut icon" href="/assets/img/logo-mjs.png" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
        integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="<?php echo auto_version('/assets/css/styles2.css');?>" type="text/css">
    <link rel="stylesheet" href="<?php echo auto_version('/assets/css/catalog.css');?>" type="text/css">

</head>

<body data-i18n-home data-bs-spy="scroll" data-bs-target="#navbarNav" data-bs-root-margin="-80px 0px -60%" data-bs-smooth-scroll="true" tabindex="0">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top">
        <div class="container">
            <button id="buttonToggler" class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ">
                    <li class="nav-item"><a class="nav-link" href="#about">About Us</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#product" id="productMenu" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">Products</a>
                        <ul class="dropdown-menu" aria-labelledby="productMenu">
                            <li><a class="dropdown-item" href="/products" data-line="all" data-type="">All products</a></li>
                            <li><a class="dropdown-item" data-brochure href="/assets/files/mjs-brochure.pdf" download="MJS-Product-Catalog-EN.pdf"><i class="fa-solid fa-file-pdf text-danger me-1" aria-hidden="true"></i>Download catalog (PDF)</a></li>
                            <li><a class="dropdown-item" data-brochure href="/assets/files/mjs-brochure.pdf" target="_blank" rel="noopener"><i class="fa-solid fa-eye text-success me-1" aria-hidden="true"></i>View catalog (PDF)</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><h6 class="dropdown-header">Translucent Soap</h6></li>
                            <li><a class="dropdown-item" href="/products/translucent-soap-noodles" data-line="translucent-soap" data-type="noodles">Soap Noodles<?= soon_badge($productCount, 'translucent-soap', 'noodles') ?></a></li>
                            <li><a class="dropdown-item" href="/products/translucent-soap-bars" data-line="translucent-soap" data-type="bars">Soap Bars<?= soon_badge($productCount, 'translucent-soap', 'bars') ?></a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><h6 class="dropdown-header">Multipurpose Soap</h6></li>
                            <li><a class="dropdown-item" href="/products/multipurpose-soap-noodles" data-line="multipurpose-soap" data-type="noodles">Soap Noodles<?= soon_badge($productCount, 'multipurpose-soap', 'noodles') ?></a></li>
                            <li><a class="dropdown-item" href="/products/multipurpose-soap-bars" data-line="multipurpose-soap" data-type="bars">Soap Bars<?= soon_badge($productCount, 'multipurpose-soap', 'bars') ?></a></li>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="#market">Market Range</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contactUs">Contact Us</a></li>
                    <li class="nav-item lang-switch" role="group" aria-label="Language">
                        <button type="button" class="lang-btn active" data-lang="en" aria-pressed="true">EN</button>
                        <button type="button" class="lang-btn" data-lang="id" aria-pressed="false">ID</button>
                    </li>
                </ul>
            </div>
            <a id="navbarBrand" class="navbar-brand" href="#"><img src="/assets/img/logo-mjs.png" alt="Multitama Jaya Sentosa logo" /></a>
        </div>
    </nav>

    <!-- Hero Section -->

    <section class="hero text-center">
        <h1 class="visually-hidden">Soap Noodles Manufacturer in Indonesia - PT Multitama Jaya Sentosa</h1>
        <div id="carouselExample" class="carousel slide carousel-fade" data-bs-ride="carousel">
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev"><span class="carousel-control-prev-icon" aria-hidden="true"></span><span class="visually-hidden">Previous</span></button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next"><span class="carousel-control-next-icon" aria-hidden="true"></span><span class="visually-hidden">Next</span></button>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <picture>
                        <source type="image/webp" srcset="/assets/img/hero/pabrik1-800.webp 800w, /assets/img/hero/pabrik1-1600.webp 1600w" sizes="100vw">
                        <img src="/assets/img/pabrik1.jpg" class="d-block w-100" alt="Soap noodles factory of PT Multitama Jaya Sentosa in Medan, Indonesia - view 1" fetchpriority="high">
                    </picture>
                </div>
                <div class="carousel-item">
                    <picture>
                        <source type="image/webp" srcset="/assets/img/hero/pabrik3-800.webp 800w, /assets/img/hero/pabrik3-1600.webp 1600w" sizes="100vw">
                        <img src="/assets/img/pabrik3.jpg" class="d-block w-100" alt="Soap noodles factory of PT Multitama Jaya Sentosa in Medan, Indonesia - view 2" loading="lazy">
                    </picture>
                </div>
                <div class="carousel-item">
                    <picture>
                        <source type="image/webp" srcset="/assets/img/hero/pabrik2-800.webp 800w, /assets/img/hero/pabrik2-1600.webp 1600w" sizes="100vw">
                        <img src="/assets/img/pabrik2.jpg" class="d-block w-100" alt="Soap noodles factory of PT Multitama Jaya Sentosa in Medan, Indonesia - view 3" loading="lazy">
                    </picture>
                </div>
                <div class="carousel-item">
                    <picture>
                        <source type="image/webp" srcset="/assets/img/hero/pabrik5-800.webp 800w, /assets/img/hero/pabrik5-1600.webp 1600w" sizes="100vw">
                        <img src="/assets/img/pabrik5.jpg" class="d-block w-100" alt="Soap noodles factory of PT Multitama Jaya Sentosa in Medan, Indonesia - view 4" loading="lazy">
                    </picture>
                </div>
            </div>

        </div>
    </section>


    <!-- specialized section -->
    <section class="specialized py-5 mb-3" id="about">
        <div class="container justify-content-center ">
            <h2 class="h1 text-center">About US</h2>
            <hr>
           
             <div class="row mb-3">
                <div class="col-12">
                    <div class="video-embed" data-video-id="koViqXlr-7I">
                        <button type="button" class="video-embed__play" aria-label="Play company video">
                            <img src="https://i.ytimg.com/vi/koViqXlr-7I/maxresdefault.jpg" alt="Company video thumbnail" loading="lazy">
                            <span class="video-embed__icon" aria-hidden="true"></span>
                        </button>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 col-xl-6 d-flex flex-wrap justify-content-center">
                    <img src="/assets/img/pabrik4.jpg" alt="industry" style="max-width: 100%; object-fit: cover; ">
                </div>
                <div class="col-md-6 col-xl-6 mt-3 mb-5 text-justify">
                    <p class="text-justify" data-i18n-html="about"> <span class="fw-bold">PT MULTITAMA JAYA SENTOSA</span> was founded in 2023 and is headquartered in Medan, North Sumatera, Indonesia.
                    We are a manufacturer of soap noodles and soap bars in Indonesia. Our primary goal is to meet customer demand for soap products - such as soap noodles (soap raw materials) and soap bars - by offering superior quality at competitive prices, thereby ensuring our products remain competitive in the global market.
                    We are committed to customer satisfaction through the quality of our services, with the aim of building long-term business relationships.
                    </p>
                    <div class="vm-card"><h3>Vision</h3>
                    <p class="text-justify">
                        We strive to be leading and trusted company for supply the soaps product to our local and
                        worldwide customers.
                    </p></div>

                    <div class="vm-card"><h3>Mission</h3>
                    <p class="text-justify">
                        Provide the soaps products with best quality and competitive pricing for our customers and
                        ensuring our customers to achieve their goals for growing their business as well
                    </p></div>
                    <div class="row text-center">
                        <div class="col-md-4">
                            <img src="/assets/img/icon-sustainability.png" alt="sustainability" srcset="">
                            <p>Sustainability</p>
                        </div>
                        <div class="col-md-4">
                            <img src="/assets/img/icon-eco-solutions.png" alt="eco solutions" srcset="">
                            <p>Eco Solutions</p>

                        </div>
                        <div class="col-md-4">
                            <img src="/assets/img/icon-recycling.png" alt="recycling program" srcset="">
                            <p>Recycling Program</p>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section class="products py-5" id="product">
        <div class="container text-center">
            <h2 class="h1"> Products</h2>
            <hr>
            <p class="mb-4">
                <a class="btn btn-success" data-brochure href="/assets/files/mjs-brochure.pdf" download="MJS-Product-Catalog-EN.pdf">
                    <i class="fa-solid fa-file-arrow-down me-2" aria-hidden="true"></i>Download Product Catalog (PDF)
                </a>
                <a class="btn btn-outline-success ms-1" data-brochure href="/assets/files/mjs-brochure.pdf" target="_blank" rel="noopener">
                    <i class="fa-solid fa-eye me-2" aria-hidden="true"></i>View
                </a>
            </p>
            <div id="productFilters"></div>
            <div id="productWrapper" class="mb-3"></div>
            <button class="btn btn-outline-success" id="btnProduct" type="button">See More</button>
            <noscript><p class="mt-3"><a href="/products">Browse all soap noodles and soap bars</a></p></noscript>
        </div>
        <script>
            // Data dari database; urutan = prioritas yang diatur di dashboard.
            const listOfProduct = <?= $productsJson ?>;
            const LINES = [['all', 'All'], ['translucent-soap', 'Translucent Soap'], ['multipurpose-soap', 'Multipurpose Soap']];
            const TYPES = [['noodles', 'Soap Noodles'], ['bars', 'Soap Bars']];
            const state = { expanded: false, line: 'all', type: 'noodles' };
            const productWrapper = document.getElementById('productWrapper');
            const productFilters = document.getElementById('productFilters');
            const btnProduct = document.getElementById('btnProduct');

            function productCard(p) {
                const card = document.createElement('div');
                card.className = 'flex-product';
                if (p.image) {
                    const img = document.createElement('img');
                    img.src = p.image;
                    img.alt = p.alt;
                    img.loading = 'lazy';
                    img.className = 'img-product';
                    card.appendChild(img);
                }
                card.appendChild(document.createElement('hr'));
                const name = document.createElement('p');
                if (p.slug) {
                    const link = document.createElement('a');
                    link.href = '/product/' + encodeURIComponent(p.slug);
                    link.className = 'product-link';
                    link.textContent = p.name;
                    name.appendChild(link);
                } else {
                    name.textContent = p.name;
                }
                card.appendChild(name);
                const middle = document.createElement('div');
                middle.className = 'middle';
                const text = document.createElement('div');
                text.className = 'text';
                p.desc.forEach(function (line, i) {
                    if (i) { text.appendChild(document.createElement('br')); }
                    text.appendChild(document.createTextNode(line));
                });
                middle.appendChild(text);
                card.appendChild(middle);
                return card;
            }

            function emptyPanel() {
                const box = document.createElement('div');
                box.className = 'product-empty';
                const h = document.createElement('h3');
                h.className = 'h5';
                h.textContent = 'Products are not available yet';
                const t = document.createElement('p');
                t.textContent = 'This range is being prepared. Please contact us for the latest availability.';
                const a = document.createElement('a');
                a.className = 'btn btn-outline-success';
                a.href = '#contactUs';
                a.textContent = 'Contact us';
                box.append(h, t, a);
                return box;
            }

            function pills(items, current, key) {
                const ul = document.createElement('ul');
                ul.className = 'nav nav-pills justify-content-center mb-3';
                items.forEach(function (item) {
                    const li = document.createElement('li');
                    li.className = 'nav-item';
                    const b = document.createElement('button');
                    b.type = 'button';
                    b.className = 'nav-link' + (item[0] === current ? ' active' : '');
                    b.setAttribute('aria-pressed', item[0] === current ? 'true' : 'false');
                    b.textContent = item[1];
                    b.addEventListener('click', function () { state[key] = item[0]; render(); });
                    li.appendChild(b);
                    ul.appendChild(li);
                });
                return ul;
            }

            function matches(p) {
                return p.type === state.type && (state.line === 'all' || p.line === state.line);
            }

            function render() {
                productFilters.replaceChildren();
                productWrapper.replaceChildren();
                if (!listOfProduct.length) {
                    productWrapper.appendChild(emptyPanel());
                    btnProduct.hidden = true;
                    return;
                }
                btnProduct.hidden = false;
                btnProduct.textContent = state.expanded ? 'See Less' : 'See More';
                let items;
                if (state.expanded) {
                    productFilters.appendChild(pills(TYPES, state.type, 'type'));
                    productFilters.appendChild(pills(LINES, state.line, 'line'));
                    items = listOfProduct.filter(matches);
                } else {
                    const featured = listOfProduct.filter(function (p) { return p.home; });
                    items = featured.length ? featured.slice(0, 6) : listOfProduct.slice(0, 3);
                }
                if (!items.length) {
                    productWrapper.appendChild(emptyPanel());
                    return;
                }
                const grid = document.createElement('div');
                grid.className = 'product-wrapper';
                items.forEach(function (p) { grid.appendChild(productCard(p)); });
                productWrapper.appendChild(grid);
            }

            function scrollToProducts() {
                window.scrollTo({ top: document.getElementById('product').offsetTop - 80, behavior: 'smooth' });
            }

            btnProduct.addEventListener('click', function () {
                state.expanded = !state.expanded;
                if (state.expanded && !listOfProduct.some(matches)) {
                    const other = TYPES.map(function (t) { return t[0]; }).find(function (t) {
                        return listOfProduct.some(function (p) { return p.type === t && (state.line === 'all' || p.line === state.line); });
                    });
                    if (other) { state.type = other; }
                }
                render();
                scrollToProducts();
            });

            // Sub menu Products di navbar
            document.querySelectorAll('[data-line][data-type]').forEach(function (a) {
                a.addEventListener('click', function (e) {
                    e.preventDefault();
                    state.line = a.dataset.line;
                    if (a.dataset.type) { state.type = a.dataset.type; state.expanded = true; } else { state.expanded = false; }
                    render();
                    scrollToProducts();
                    const nav = document.getElementById('navbarNav');
                    if (nav.classList.contains('show') && window.bootstrap) { bootstrap.Collapse.getOrCreateInstance(nav).hide(); }
                });
            });

            render();
        </script>
    </section>

    <section class="market-range py-5" id="market">
        <div class="container">

            <h2 class="text-center">Market Range</h2>
            <hr>
            <p>We have a strong presence in various locations globally. Hover over or tap the map markers to see more
                details.
            </p>

            <div id="map"></div>
            <ul id="marketList" class="market-list"></ul>
        </div>
    </section>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // Inisialisasi peta
        var map = L.map('map', {
            scrollWheelZoom: false,
            dragging: !L.Browser.mobile,
            minZoom: 1,
            maxBounds: [[-85.0511, -180], [85.0511, 180]],
            maxBoundsViscosity: 1.0
        }).setView([0, 0], 1);
        map.on('click', function () { map.scrollWheelZoom.enable(); });
        map.on('mouseout', function () { map.scrollWheelZoom.disable(); });

        // Tambahkan tile layer dari OpenStreetMap
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            noWrap: true,
            bounds: [[-85.0511, -180], [85.0511, 180]],
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        // Tambahkan marker untuk berbagai lokasi pasar
        var locations = [{
                name: "Luanda, Angola",
                lat: -8.839988,
                lon: 13.289437
            },
            {
                name: "Banjul, Gambia",
                lat: 13.454876,
                lon: -16.579032
            },
            {
                name: "Djibouti, Djibouti",
                lat: 11.825138,
                lon: 42.590275
            },
            {
                name: "Tema, Ghana",
                lat: 5.669850,
                lon: -0.017391
            },
            {
                name: "Bata, Equatorial Guinea",
                lat: 1.863907,
                lon: 9.765822
            },
            {
                name: "Malabo, Equatorial Guinea",
                lat: 3.750712,
                lon: 8.783216
            },
            {
                name: "Port Sudan, Sudan",
                lat: 19.617450,
                lon: 37.216440
            },
            {
                name: " Pointe Noire, Republic of the Congo",
                lat: -4.769161,
                lon: 11.866158
            },
            {
                name: "Ouagadougou, Burkina Faso",
                lat: 12.364001,
                lon: -1.538756
            },
            {
                name: "Conakry, Guinea",
                lat: 9.641185,
                lon: -13.578401
            },
            {
                name: "Monrovia, Liberia",
                lat: 6.300774,
                lon: -10.797133
            },
            {
                name: "Lome, Togo",
                lat: 6.131944,
                lon: 1.222778
            },
            {
                name: "Dodoma, Tanzania",
                lat: -6.1630,
                lon: 35.7516
            },
            {
                name: "Zanzibar City, Tanzania",
                lat: -6.1659,
                lon: 39.2026
            },
            {
                name: "Kabul, Afghanistan",
                lat: 34.5553,
                lon: 69.2075
            }
        ];
        const fontAwesomeIcon = L.divIcon({
            html: '<i class="fa-solid fa-location-dot" style="color:#039d6a; font-size:1.2rem;"></i>',
            iconSize: [20, 20],

            className: 'myDivIcon'
        })
        var listEl = document.getElementById('marketList');
        if (listEl) {
            listEl.textContent = '';
            locations.forEach(function (l) {
                var li = document.createElement('li');
                li.textContent = l.name.trim();
                listEl.appendChild(li);
            });
        }
        locations.forEach(function (location) {
            var marker = L.marker([location.lat, location.lon], {
                icon: fontAwesomeIcon
            }).addTo(map);

            var label = '<div class="info-box"><strong>' + location.name.trim() + '</strong></div>';
            marker.bindTooltip(location.name.trim()).bindPopup(label);
        });
    </script>


    <!-- Contact Us Section -->
    <section class="contact-us-section py-5" id="contactUs">
        <div class="container">
            <h2 class="text-center mb-2">Contact Us</h2>
            <hr>
            <p class="text-start mb-5">Any question or remarks? Just write us a message!</p>
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h4 class="fw-bold text-dark">Send a message</h4>
                    <p class="mb-5">Our friendly team would love to hear from you.</p>
                    <form name="contactForm" action="/contact" method="POST" novalidate>
                        <input type="text" name="website" class="visually-hidden" tabindex="-1" autocomplete="off" aria-hidden="true">
                        <div class="mb-3">
                            <div class="row">
                                <div class="col">
                                    <label for="firstName" class="form-label">First name</label>
                                    <input type="text" class="form-control" id="firstName" name="firstName"
                                        placeholder="First name">
                                </div>
                                <div class="col">

                                    <label for="lastName" class="form-label">Last name</label>
                                    <input type="text" class="form-control" id="lastName" name="lastName"
                                        placeholder="Last name">
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email"
                                placeholder="you@company.com">
                        </div>
                        <!-- <div class="mb-3">
                                <label for="phoneNumber" class="form-label">Phone number</label>
                                <div class="input-group">
                                    <span class="input-group-text" id="basic-addon1">ID +62</span>
                                    <input type="text" class="form-control" id="phoneNumber" name="phoneNumber"
                                        placeholder="0853 0000 0000">
                                </div>
                            </div> -->
                        <div class="mb-3">
                            <label for="message" class="form-label">Message</label>
                            <textarea class="form-control" id="message" rows="4" name="message"
                                placeholder="Write your message..."></textarea>
                        </div>
                        <!-- <div class="form-check mb-3">
                                <input type="checkbox" class="form-check-input" id="privacyPolicy">
                                <label class="form-check-label" for="privacyPolicy">
                                    You agree to our friendly <a href="#">privacy policy</a>.
                                </label>
                            </div> -->
                        <div id="formStatus" class="mb-3" role="status" aria-live="polite"></div>
                        <button type="submit" class="btn w-100 btn-brand">Send
                            message</button>
                    </form>
                </div>

            </div>
        </div>
    </section>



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
    <script src="https://code.jquery.com/jquery-3.7.1.js"
        integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/assets/js/i18n.js?v=<?php echo (int)@filemtime($_SERVER['DOCUMENT_ROOT'] . '/assets/js/i18n.js'); ?>"></script>
    <script>
        var contactForm = document.forms["contactForm"];
        contactForm.addEventListener('submit', function (e) {
            e.preventDefault();
            var status = document.getElementById('formStatus');
            var button = contactForm.querySelector('button[type="submit"]');
            function show(text, ok) {
                status.className = 'mb-3 ' + (ok ? 'text-success' : 'text-danger');
                status.textContent = text;
            }
            var errors = [];
            if (contactForm.firstName.value.trim() === '') errors.push('Please enter your first name.');
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(contactForm.email.value.trim())) errors.push('Please enter a valid email address.');
            if (contactForm.message.value.trim() === '') errors.push('Please write your message.');
            if (errors.length) { show(errors.join(' '), false); return; }
            button.disabled = true;
            show('Sending...', true);
            fetch(contactForm.getAttribute('action'), { method: 'POST', body: new FormData(contactForm), headers: { 'Accept': 'application/json' } })
                .then(function (r) { return r.json(); })
                .then(function (d) { show(d.message, d.ok); if (d.ok) contactForm.reset(); })
                .catch(function () { show('Sorry, the message could not be sent. Please try again or contact us by WhatsApp or phone.', false); })
                .finally(function () { button.disabled = false; });
        });
        const myCarouselElement = document.querySelector('.carousel');
        const carousel = new bootstrap.Carousel(myCarouselElement, {
            interval: 5000,
        })
    </script>


<script>
        document.querySelectorAll('.video-embed').forEach(function (box) {
            box.querySelector('.video-embed__play').addEventListener('click', function () {
                var f = document.createElement('iframe');
                f.src = 'https://www.youtube-nocookie.com/embed/' + box.dataset.videoId + '?autoplay=1&rel=0';
                f.title = 'Company video';
                f.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen';
                f.allowFullscreen = true;
                box.innerHTML = '';
                box.appendChild(f);
            });
        });
    </script>
<script>
        (function () {
            var nav = document.querySelector('.navbar');
            function onScroll() { nav.classList.toggle('navbar-scrolled', window.scrollY > 10); }
            window.addEventListener('scroll', onScroll, { passive: true });
            onScroll();
        })();
    </script>
</body>

</html>