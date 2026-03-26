<?php
include "seo.php";
include "css.php";

$page = basename($_SERVER['PHP_SELF'], ".php");
$currentSeo = $seo[$page] ?? [
    "title"       => "Bestday Safaris",
    "description" => "",
    "keywords"    => "",
    "url"         => "",
    "image"       => ""
];
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- SEO -->
    <title><?= htmlspecialchars($currentSeo['title']); ?></title>
    <meta name="description" content="<?= htmlspecialchars($currentSeo['description']); ?>">
    <meta name="keywords" content="<?= htmlspecialchars($currentSeo['keywords']); ?>">
    <link rel="canonical" href="<?= htmlspecialchars($currentSeo['url']); ?>">

    <!-- Open Graph -->
    <meta property="og:title" content="<?= htmlspecialchars($currentSeo['title']); ?>">
    <meta property="og:description" content="<?= htmlspecialchars($currentSeo['description']); ?>">
    <meta property="og:url" content="<?= htmlspecialchars($currentSeo['url']); ?>">
    <meta property="og:image" content="<?= htmlspecialchars($currentSeo['image']); ?>">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Bestday Safaris">

    <!-- Favicon icon-->
    <link rel="icon" type="image/x-icon" href="assets/images/bds-logo.png">

    <!-- LCP image preload (dynamic) -->
    <?php if (!empty($lcp_image)) : ?>
        <link rel="preload" as="image" href="<?= htmlspecialchars($lcp_image); ?>">
    <?php endif; ?>

    <!-- Bootstrap CSS v5.3.3 (non-blocking) -->
    <link rel="preload" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    </noscript>

    <!-- Global CSS (non-blocking) -->
    <link rel="preload" href="assets/css/global.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link rel="stylesheet" href="assets/css/global.css">
    </noscript>

    <!-- Page-specific css bggdb  (dynamic, non-blocking) -->
    <?php
    foreach ($css as $file => $pages) {
        if (in_array($page, $pages)) {
            $css_path = "assets/css/" . $file;
            echo '<link rel="preload" href="' . $css_path . '" as="style" onload="this.onload=null;this.rel=\'stylesheet\'">';
            echo '<noscript><link rel="stylesheet" href="' . $css_path . '"></noscript>';
            break;
        }
    }
    ?>

</head>

<body>


    <header class="bestday-head">
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container">
                <a class="navbar-brand" href="index.php">
                    <img src="assets/images/bds-logo.png"alt="Bestday Safaris" height="40" width="auto" loading="eager">
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNavDropdown">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="#">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Features</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Pricing</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Dropdown link
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#">Action</a></li>
                                <li><a class="dropdown-item" href="#">Another action</a></li>
                                <li><a class="dropdown-item" href="#">Something else here</a></li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main>
        <section class="hero-sec">
            <img src="https://bestdaysafaris.com/images/bestday-safaris-banner.webp" class="w-100 img-fluid" alt="Bestday Safaris" title="Bestday Safaris" idth="1920" height="800" fetchpriority="high" loading="eager">
        </section>
        <section class="welcome-sec">
            <div class="container">
                <h1>What is Lorem Ipsum?</h1>
                <h4>What is Lorem Ipsum?</h4>
                <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>
                <p><strong>Lorem Ipsum</strong>&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>
                
            </div>
        </section>
    </main>

    <!-- ===== MAIN CONTENT END===== -->
    <footer class="bestday-footer bg-dark text-light pt-5 pb-3 mt-5">
        <div class="container">
            <div class="row gy-4">
                <div class="col-12 col-md-4">
                    <a href="index.php">
                        <img src="assets/images/bds-logo.png" alt="Bestday Safaris" height="48" width="auto" loading="lazy" class="mb-3">
                    </a>
                    <p class="text-secondary small">
                        Bestday Safaris offers unforgettable wildlife experiences across Kenya, Tanzania, and Uganda. Your adventure starts here.
                    </p>
                    <!-- Social Icons -->
                    <div class="d-flex gap-3 mt-3">
                        <a href="#" aria-label="Facebook" class="text-secondary text-decoration-none fs-5">&#xf09a;</a>
                        <a href="#" aria-label="Instagram" class="text-secondary text-decoration-none fs-5">&#xf16d;</a>
                        <a href="#" aria-label="Twitter" class="text-secondary text-decoration-none fs-5">&#xf099;</a>
                        <a href="#" aria-label="YouTube" class="text-secondary text-decoration-none fs-5">&#xf167;</a>
                    </div>
                </div>
                <div class="col-6 col-md-2">
                    <h6 class="text-uppercase fw-semibold mb-3 text-light">Quick Links</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a href="index.php" class="text-secondary text-decoration-none">Home</a></li>
                        <li class="mb-2"><a href="safaris.php" class="text-secondary text-decoration-none">Safaris</a></li>
                        <li class="mb-2"><a href="about.php" class="text-secondary text-decoration-none">About Us</a></li>
                        <li class="mb-2"><a href="contact.php" class="text-secondary text-decoration-none">Contact</a></li>
                        <li class="mb-2"><a href="#" class="text-secondary text-decoration-none">Blog</a></li>
                    </ul>
                </div>
                <div class="col-6 col-md-2">
                    <h6 class="text-uppercase fw-semibold mb-3 text-light">Destinations</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a href="#" class="text-secondary text-decoration-none">Kenya</a></li>
                        <li class="mb-2"><a href="#" class="text-secondary text-decoration-none">Tanzania</a></li>
                        <li class="mb-2"><a href="#" class="text-secondary text-decoration-none">Uganda</a></li>
                        <li class="mb-2"><a href="#" class="text-secondary text-decoration-none">Rwanda</a></li>
                        <li class="mb-2"><a href="#" class="text-secondary text-decoration-none">All Destinations</a></li>
                    </ul>
                </div>
                <div class="col-12 col-md-4">
                    <h6 class="text-uppercase fw-semibold mb-3 text-light">Contact Us</h6>
                    <ul class="list-unstyled small text-secondary">
                        <li class="mb-2">
                            <span class="me-2">&#128205;</span>
                            Nairobi, Kenya
                        </li>
                        <li class="mb-2">
                            <span class="me-2">&#128222;</span>
                            <a href="tel:+254700000000" class="text-secondary text-decoration-none">+254 700 000 000</a>
                        </li>
                        <li class="mb-2">
                            <span class="me-2">&#128231;</span>
                            <a href="mailto:info@bestdaysafaris.com" class="text-secondary text-decoration-none">info@bestdaysafaris.com</a>
                        </li>
                        <li class="mb-2">
                            <span class="me-2">&#127758;</span>
                            <a href="https://bestdaysafaris.com" class="text-secondary text-decoration-none" target="_blank" rel="noopener">bestdaysafaris.com</a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Divider -->
            <hr class="border-secondary mt-4 mb-3">
            <div class="row align-items-center">
                <div class="col-12 col-md-6 text-center text-md-start small text-secondary">
                    &copy; <?= date('Y'); ?> Bestday Safaris. All rights reserved.
                </div>
                <div class="col-12 col-md-6 text-center text-md-end small mt-2 mt-md-0">
                    <a href="#" class="text-secondary text-decoration-none me-3">Privacy Policy</a>
                    <a href="#" class="text-secondary text-decoration-none me-3">Terms of Use</a>
                    <a href="sitemap.xml" class="text-secondary text-decoration-none">Sitemap</a>
                </div>
            </div>

        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>