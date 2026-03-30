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

    <!-- ✅ Preconnect for faster CDN -->
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>

    <!-- ✅ Bootstrap CSS (non-blocking) -->
    <link rel="preload" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    </noscript>

    <!-- ✅ Bootstrap Icons (non-blocking) -->
    <link rel="preload" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    </noscript>

    <!-- Global CSS (non-blocking) -->
    <link rel="stylesheet" href="assets/css/global.css">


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

    <header class="bestday-head optinal-heder">
        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <a class="navbar-brand" href="index.php">
                    <img src="assets/images/bds-logo.png" alt="Bestday Safaris" height="60" width="auto" loading="eager">
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse bestday-menu-hedaer" id="navbarNavDropdown">
                    <div class="top-bestday-menu">
                        <ul class="to-hed-menu">
                            <li><a href="#"><i class="bi bi-facebook"></i></a></li>
                            <li><a href="#"><i class="bi bi-instagram"></i></a></li>
                            <li><a href="#"><i class="bi bi-youtube"></i></a></li>
                            <li><a href="#" class="enq-head-btn">Future Enquiry- +255 767 130448</a></li>
                        </ul>
                    </div>
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="#">Safaris</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Destinations</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Discover</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Planning</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Our Story</a>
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
                        <li><a href="#" class="best-day-bgl-btn">Contact</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>