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


    <header class="bestday-head">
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
    <main>

        <section class="hero-sec">
            <img src="assets/images/safaris-tours-banner.webp" class="w-100 img-fluid" alt="Bestday Safaris" title="Bestday Safaris" idth="1920" height="800" fetchpriority="high" loading="eager">
            <div class="banner-tiitle">
                <h3>Bestday Safaris</h3>
                <h1>Tanzania Safaris Tours</h1>
            </div>
        </section>
        <section class="breadcrumb-sec">
            <div class="container">
                <ul class="breadcrumb-list">
                    <li><a href="#">Home</a></li>
                    <li><a href="#">Tanzania</a></li>
                    <li class="active">Safaris Tours</li>
                </ul>
            </div>
        </section>
        <section class="welcome-sec">
            <div class="container">
                <div class="safari-landing-welcome">
                    <h1>Tanzania Safari in 2026–2027</h1>
                    <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker.</p>
                </div>
                <div class="safari-filder-box">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="filter-box">

                                <p class="result-count">Showing <span class="showing-pack">12 </span> of 76</p>

                                <h5>Where you want to go ?</h5>

                                <!-- Price -->
                                <div class="filter-group">
                                    <label>Price</label>
                                    <input type="range" class="form-range" id="priceRange" min="10" max="10000" value="100">
                                    <div class="range-values">
                                        <span>$10</span>
                                        <span>$10000+</span>
                                    </div>
                                </div>

                                <!-- Tour Length -->
                                <div class="filter-group">
                                    <label>Tour Length</label>
                                    <input type="range" class="form-range" id="dayRange" min="1" max="21" value="12">
                                    <div class="range-values">
                                        <span>1-Day</span>
                                        <span>21+Day</span>
                                    </div>
                                </div>

                                <hr>

                                <!-- Destinations -->
                                <div class="filter-group">
                                    <label>Destinations</label>

                                    <div class="check-box">
                                        <input type="checkbox" class="filter-destination" value="arusha"> Arusha <span>(66)</span>
                                    </div>
                                    <div class="check-box">
                                        <input type="checkbox" class="filter-destination" value="daressalaam"> Dar es Salaam <span>(1)</span>
                                    </div>
                                    <div class="check-box">
                                        <input type="checkbox" class="filter-destination" value="moshi"> Moshi <span>(0)</span>
                                    </div>
                                    <div class="check-box">
                                        <input type="checkbox" class="filter-destination" value="nairobi"> Nairobi <span>(5)</span>
                                    </div>
                                    <div class="check-box">
                                        <input type="checkbox" class="filter-destination" value="zanzibar"> Zanzibar <span>(3)</span>
                                    </div>
                                </div>

                                <hr>

                                <!-- Safari Types -->
                                <div class="filter-group">
                                    <label>Safari Types</label>

                                    <div class="check-box"><input type="checkbox" class="filter-type" value="budget"> Budget</div>
                                    <div class="check-box"><input type="checkbox" class="filter-type" value="mid"> Mid Range</div>
                                    <div class="check-box"><input type="checkbox" class="filter-type" value="luxury"> Luxury</div>
                                </div>

                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="safari-card-collection">
                                <div class="row g-4">
                                    <div class="col-md-6 col-sm-12 safari-item" data-destination="arusha" data-type="budget" data-price="200" data-days="14">
                                        <div class="safari-card-box">
                                            <a href="#">
                                                <div class="safari-card-pic">
                                                    <img src="assets/images/safari-card.webp" class="w-100 img-fluid" alt="Bestday Safaris" title="Bestday Safaris" loading="lazy" decoding="async">
                                                </div>
                                                <div class="safari-card-details">
                                                    <ul class="tour-hiegt-points">
                                                        <li>Tanzania</li>
                                                        <li>Private</li>
                                                        <li>Mid Range</li>
                                                        <li>Lodge</li>
                                                    </ul>
                                                    <h3>Big Cats & Serengeti Balloon Safari: 4 Days in Tanzania's Top Parks</h3>
                                                    <div class="pack-pricebox">
                                                        <h4>Starts from:$2230 <span>pp</span></h4>
                                                        <a href="#" class="best-day-bgl-btn">View Tour</a>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12 safari-item" data-destination="daressalaam" data-type="mid" data-price="2230" data-days="4">
                                        <div class="safari-card-box">
                                            <a href="#">
                                                <div class="safari-card-pic">
                                                    <img src="assets/images/safari-card.webp" class="w-100 img-fluid" alt="Bestday Safaris" title="Bestday Safaris" loading="lazy" decoding="async">
                                                </div>
                                                <div class="safari-card-details">
                                                    <ul class="tour-hiegt-points">
                                                        <li>Tanzania</li>
                                                        <li>Private</li>
                                                        <li>Mid Range</li>
                                                        <li>Lodge</li>
                                                    </ul>
                                                    <h3>Big Cats & Serengeti Balloon Safari: 4 Days in Tanzania's Top Parks</h3>
                                                    <div class="pack-pricebox">
                                                        <h4>Starts from:$2230 <span>pp</span></h4>
                                                        <a href="#" class="best-day-bgl-btn">View Tour</a>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12 safari-item" data-destination="arusha" data-type="mid" data-price="220" data-days="9">
                                        <div class="safari-card-box">
                                            <a href="#">
                                                <div class="safari-card-pic">
                                                    <img src="assets/images/safari-card.webp" class="w-100 img-fluid" alt="Bestday Safaris" title="Bestday Safaris" loading="lazy" decoding="async">
                                                </div>
                                                <div class="safari-card-details">
                                                    <ul class="tour-hiegt-points">
                                                        <li>Tanzania</li>
                                                        <li>Private</li>
                                                        <li>Mid Range</li>
                                                        <li>Lodge</li>
                                                    </ul>
                                                    <h3>Big Cats & Serengeti Balloon Safari: 4 Days in Tanzania's Top Parks</h3>
                                                    <div class="pack-pricebox">
                                                        <h4>Starts from:$2230 <span>pp</span></h4>
                                                        <a href="#" class="best-day-bgl-btn">View Tour</a>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12 safari-item" data-destination="arusha" data-type="luxury" data-price="230" data-days="10">
                                        <div class="safari-card-box">
                                            <a href="#">
                                                <div class="safari-card-pic">
                                                    <img src="assets/images/safari-card.webp" class="w-100 img-fluid" alt="Bestday Safaris" title="Bestday Safaris" loading="lazy" decoding="async">
                                                </div>
                                                <div class="safari-card-details">
                                                    <ul class="tour-hiegt-points">
                                                        <li>Tanzania</li>
                                                        <li>Private</li>
                                                        <li>Mid Range</li>
                                                        <li>Lodge</li>
                                                    </ul>
                                                    <h3>Big Cats & Serengeti Balloon Safari: 4 Days in Tanzania's Top Parks</h3>
                                                    <div class="pack-pricebox">
                                                        <h4>Starts from:$2230 <span>pp</span></h4>
                                                        <a href="#" class="best-day-bgl-btn">View Tour</a>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12 safari-item" data-destination="daressalaam" data-type="mid" data-price="2030" data-days="14">
                                        <div class="safari-card-box">
                                            <a href="#">
                                                <div class="safari-card-pic">
                                                    <img src="assets/images/safari-card.webp" class="w-100 img-fluid" alt="Bestday Safaris" title="Bestday Safaris" loading="lazy" decoding="async">
                                                </div>
                                                <div class="safari-card-details">
                                                    <ul class="tour-hiegt-points">
                                                        <li>Tanzania</li>
                                                        <li>Private</li>
                                                        <li>Mid Range</li>
                                                        <li>Lodge</li>
                                                    </ul>
                                                    <h3>Big Cats & Serengeti Balloon Safari: 4 Days in Tanzania's Top Parks</h3>
                                                    <div class="pack-pricebox">
                                                        <h4>Starts from:$2230 <span>pp</span></h4>
                                                        <a href="#" class="best-day-bgl-btn">View Tour</a>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12 safari-item" data-destination="arusha" data-type="luxury" data-price="3230" data-days="12">
                                        <div class="safari-card-box">
                                            <a href="#">
                                                <div class="safari-card-pic">
                                                    <img src="assets/images/safari-card.webp" class="w-100 img-fluid" alt="Bestday Safaris" title="Bestday Safaris" loading="lazy" decoding="async">
                                                </div>
                                                <div class="safari-card-details">
                                                    <ul class="tour-hiegt-points">
                                                        <li>Tanzania</li>
                                                        <li>Private</li>
                                                        <li>Mid Range</li>
                                                        <li>Lodge</li>
                                                    </ul>
                                                    <h3>Big Cats & Serengeti Balloon Safari: 4 Days in Tanzania's Top Parks</h3>
                                                    <div class="pack-pricebox">
                                                        <h4>Starts from:$2230 <span>pp</span></h4>
                                                        <a href="#" class="best-day-bgl-btn">View Tour</a>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-sm-12 safari-item" data-destination="arusha" data-type="mid" data-price="2230" data-days="11">
                                        <div class="safari-card-box">
                                            <a href="#">
                                                <div class="safari-card-pic">
                                                    <img src="assets/images/safari-pack2.webp" class="w-100 img-fluid" alt="Bestday Safaris" title="Bestday Safaris" loading="lazy" decoding="async">
                                                </div>
                                                <div class="safari-card-details">
                                                    <ul class="tour-hiegt-points">
                                                        <li>Tanzania</li>
                                                        <li>Private</li>
                                                        <li>Mid Range</li>
                                                        <li>Lodge</li>
                                                    </ul>
                                                    <h3>Big Cats & Serengeti Balloon Safari: 4 Days in Tanzania's Top Parks</h3>
                                                    <div class="pack-pricebox">
                                                        <h4>Starts from:$2230 <span>pp</span></h4>
                                                        <a href="#" class="best-day-bgl-btn">View Tour</a>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12 safari-item" data-destination="daressalaam" data-type="luxury" data-price="2230" data-days="12">
                                        <div class="safari-card-box">
                                            <a href="#">
                                                <div class="safari-card-pic">
                                                    <img src="assets/images/safari-pack1.webp" class="w-100 img-fluid" alt="Bestday Safaris" title="Bestday Safaris" loading="lazy" decoding="async">
                                                </div>
                                                <div class="safari-card-details">
                                                    <ul class="tour-hiegt-points">
                                                        <li>Tanzania</li>
                                                        <li>Private</li>
                                                        <li>Mid Range</li>
                                                        <li>Lodge</li>
                                                    </ul>
                                                    <h3>Big Cats & Serengeti Balloon Safari: 4 Days in Tanzania's Top Parks</h3>
                                                    <div class="pack-pricebox">
                                                        <h4>Starts from:$2230 <span>pp</span></h4>
                                                        <a href="#" class="best-day-bgl-btn">View Tour</a>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12 safari-item" data-destination="moshi" data-type="budget" data-price="2230" data-days="16">
                                        <div class="safari-card-box">
                                            <a href="#">
                                                <div class="safari-card-pic">
                                                    <img src="assets/images/safari-card.webp" class="w-100 img-fluid" alt="Bestday Safaris" title="Bestday Safaris" loading="lazy" decoding="async">
                                                </div>
                                                <div class="safari-card-details">
                                                    <ul class="tour-hiegt-points">
                                                        <li>Tanzania</li>
                                                        <li>Private</li>
                                                        <li>Mid Range</li>
                                                        <li>Lodge</li>
                                                    </ul>
                                                    <h3>Big Cats & Serengeti Balloon Safari: 4 Days in Tanzania's Top Parks</h3>
                                                    <div class="pack-pricebox">
                                                        <h4>Starts from:$2230 <span>pp</span></h4>
                                                        <a href="#" class="best-day-bgl-btn">View Tour</a>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12 safari-item" data-destination="arusha" data-type="mid" data-price="30" data-days="20">
                                        <div class="safari-card-box">
                                            <a href="#">
                                                <div class="safari-card-pic">
                                                    <img src="assets/images/safari-card.webp" class="w-100 img-fluid" alt="Bestday Safaris" title="Bestday Safaris" loading="lazy" decoding="async">
                                                </div>
                                                <div class="safari-card-details">
                                                    <ul class="tour-hiegt-points">
                                                        <li>Tanzania</li>
                                                        <li>Private</li>
                                                        <li>Mid Range</li>
                                                        <li>Lodge</li>
                                                    </ul>
                                                    <h3>Big Cats & Serengeti Balloon Safari: 4 Days in Tanzania's Top Parks</h3>
                                                    <div class="pack-pricebox">
                                                        <h4>Starts from:$2230 <span>pp</span></h4>
                                                        <a href="#" class="best-day-bgl-btn">View Tour</a>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12 safari-item" data-destination="moshi" data-type="luxury" data-price="130" data-days="8">
                                        <div class="safari-card-box">
                                            <a href="#">
                                                <div class="safari-card-pic">
                                                    <img src="assets/images/safari-card.webp" class="w-100 img-fluid" alt="Bestday Safaris" title="Bestday Safaris" loading="lazy" decoding="async">
                                                </div>
                                                <div class="safari-card-details">
                                                    <ul class="tour-hiegt-points">
                                                        <li>Tanzania</li>
                                                        <li>Private</li>
                                                        <li>Mid Range</li>
                                                        <li>Lodge</li>
                                                    </ul>
                                                    <h3>Big Cats & Serengeti Balloon Safari: 4 Days in Tanzania's Top Parks</h3>
                                                    <div class="pack-pricebox">
                                                        <h4>Starts from:$2230 <span>pp</span></h4>
                                                        <a href="#" class="best-day-bgl-btn">View Tour</a>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12 safari-item" data-destination="zanzibar" data-type="budget" data-price="430" data-days="7">
                                        <div class="safari-card-box">
                                            <a href="#">
                                                <div class="safari-card-pic">
                                                    <img src="assets/images/safari-card.webp" class="w-100 img-fluid" alt="Bestday Safaris" title="Bestday Safaris" loading="lazy" decoding="async">
                                                </div>
                                                <div class="safari-card-details">
                                                    <ul class="tour-hiegt-points">
                                                        <li>Tanzania</li>
                                                        <li>Private</li>
                                                        <li>Mid Range</li>
                                                        <li>Lodge</li>
                                                    </ul>
                                                    <h3>Big Cats & Serengeti Balloon Safari: 4 Days in Tanzania's Top Parks</h3>
                                                    <div class="pack-pricebox">
                                                        <h4>Starts from:$2230 <span>pp</span></h4>
                                                        <a href="#" class="best-day-bgl-btn">View Tour</a>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-sm-12 safari-item" data-destination="arusha" data-type="luxury" data-price="230" data-days="10">
                                        <div class="safari-card-box">
                                            <a href="#">
                                                <div class="safari-card-pic">
                                                    <img src="assets/images/safari-card.webp" class="w-100 img-fluid" alt="Bestday Safaris" title="Bestday Safaris" loading="lazy" decoding="async">
                                                </div>
                                                <div class="safari-card-details">
                                                    <ul class="tour-hiegt-points">
                                                        <li>Tanzania</li>
                                                        <li>Private</li>
                                                        <li>Mid Range</li>
                                                        <li>Lodge</li>
                                                    </ul>
                                                    <h3>Big Cats & Serengeti Balloon Safari: 4 Days in Tanzania's Top Parks</h3>
                                                    <div class="pack-pricebox">
                                                        <h4>Starts from:$2230 <span>pp</span></h4>
                                                        <a href="#" class="best-day-bgl-btn">View Tour</a>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12 safari-item" data-destination="daressalaam" data-type="mid" data-price="2030" data-days="14">
                                        <div class="safari-card-box">
                                            <a href="#">
                                                <div class="safari-card-pic">
                                                    <img src="assets/images/safari-card.webp" class="w-100 img-fluid" alt="Bestday Safaris" title="Bestday Safaris" loading="lazy" decoding="async">
                                                </div>
                                                <div class="safari-card-details">
                                                    <ul class="tour-hiegt-points">
                                                        <li>Tanzania</li>
                                                        <li>Private</li>
                                                        <li>Mid Range</li>
                                                        <li>Lodge</li>
                                                    </ul>
                                                    <h3>Big Cats & Serengeti Balloon Safari: 4 Days in Tanzania's Top Parks</h3>
                                                    <div class="pack-pricebox">
                                                        <h4>Starts from:$2230 <span>pp</span></h4>
                                                        <a href="#" class="best-day-bgl-btn">View Tour</a>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12 safari-item" data-destination="arusha" data-type="luxury" data-price="3230" data-days="12">
                                        <div class="safari-card-box">
                                            <a href="#">
                                                <div class="safari-card-pic">
                                                    <img src="assets/images/safari-card.webp" class="w-100 img-fluid" alt="Bestday Safaris" title="Bestday Safaris" loading="lazy" decoding="async">
                                                </div>
                                                <div class="safari-card-details">
                                                    <ul class="tour-hiegt-points">
                                                        <li>Tanzania</li>
                                                        <li>Private</li>
                                                        <li>Mid Range</li>
                                                        <li>Lodge</li>
                                                    </ul>
                                                    <h3>Big Cats & Serengeti Balloon Safari: 4 Days in Tanzania's Top Parks</h3>
                                                    <div class="pack-pricebox">
                                                        <h4>Starts from:$2230 <span>pp</span></h4>
                                                        <a href="#" class="best-day-bgl-btn">View Tour</a>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12 safari-item" data-destination="arusha" data-type="mid" data-price="2230" data-days="11">
                                        <div class="safari-card-box">
                                            <a href="#">
                                                <div class="safari-card-pic">
                                                    <img src="assets/images/safari-pack2.webp" class="w-100 img-fluid" alt="Bestday Safaris" title="Bestday Safaris" loading="lazy" decoding="async">
                                                </div>
                                                <div class="safari-card-details">
                                                    <ul class="tour-hiegt-points">
                                                        <li>Tanzania</li>
                                                        <li>Private</li>
                                                        <li>Mid Range</li>
                                                        <li>Lodge</li>
                                                    </ul>
                                                    <h3>Big Cats & Serengeti Balloon Safari: 4 Days in Tanzania's Top Parks</h3>
                                                    <div class="pack-pricebox">
                                                        <h4>Starts from:$2230 <span>pp</span></h4>
                                                        <a href="#" class="best-day-bgl-btn">View Tour</a>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12 safari-item" data-destination="daressalaam" data-type="luxury" data-price="2230" data-days="12">
                                        <div class="safari-card-box">
                                            <a href="#">
                                                <div class="safari-card-pic">
                                                    <img src="assets/images/safari-pack1.webp" class="w-100 img-fluid" alt="Bestday Safaris" title="Bestday Safaris" loading="lazy" decoding="async">
                                                </div>
                                                <div class="safari-card-details">
                                                    <ul class="tour-hiegt-points">
                                                        <li>Tanzania</li>
                                                        <li>Private</li>
                                                        <li>Mid Range</li>
                                                        <li>Lodge</li>
                                                    </ul>
                                                    <h3>Big Cats & Serengeti Balloon Safari: 4 Days in Tanzania's Top Parks</h3>
                                                    <div class="pack-pricebox">
                                                        <h4>Starts from:$2230 <span>pp</span></h4>
                                                        <a href="#" class="best-day-bgl-btn">View Tour</a>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12 safari-item" data-destination="moshi" data-type="budget" data-price="2230" data-days="16">
                                        <div class="safari-card-box">
                                            <a href="#">
                                                <div class="safari-card-pic">
                                                    <img src="assets/images/safari-card.webp" class="w-100 img-fluid" alt="Bestday Safaris" title="Bestday Safaris" loading="lazy" decoding="async">
                                                </div>
                                                <div class="safari-card-details">
                                                    <ul class="tour-hiegt-points">
                                                        <li>Tanzania</li>
                                                        <li>Private</li>
                                                        <li>Mid Range</li>
                                                        <li>Lodge</li>
                                                    </ul>
                                                    <h3>Big Cats & Serengeti Balloon Safari: 4 Days in Tanzania's Top Parks</h3>
                                                    <div class="pack-pricebox">
                                                        <h4>Starts from:$2230 <span>pp</span></h4>
                                                        <a href="#" class="best-day-bgl-btn">View Tour</a>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-sm-12 safari-item" data-destination="arusha" data-type="luxury" data-price="230" data-days="10">
                                        <div class="safari-card-box">
                                            <a href="#">
                                                <div class="safari-card-pic">
                                                    <img src="assets/images/safari-card.webp" class="w-100 img-fluid" alt="Bestday Safaris" title="Bestday Safaris" loading="lazy" decoding="async">
                                                </div>
                                                <div class="safari-card-details">
                                                    <ul class="tour-hiegt-points">
                                                        <li>Tanzania</li>
                                                        <li>Private</li>
                                                        <li>Mid Range</li>
                                                        <li>Lodge</li>
                                                    </ul>
                                                    <h3>Big Cats & Serengeti Balloon Safari: 4 Days in Tanzania's Top Parks</h3>
                                                    <div class="pack-pricebox">
                                                        <h4>Starts from:$2230 <span>pp</span></h4>
                                                        <a href="#" class="best-day-bgl-btn">View Tour</a>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12 safari-item" data-destination="daressalaam" data-type="mid" data-price="2030" data-days="14">
                                        <div class="safari-card-box">
                                            <a href="#">
                                                <div class="safari-card-pic">
                                                    <img src="assets/images/safari-card.webp" class="w-100 img-fluid" alt="Bestday Safaris" title="Bestday Safaris" loading="lazy" decoding="async">
                                                </div>
                                                <div class="safari-card-details">
                                                    <ul class="tour-hiegt-points">
                                                        <li>Tanzania</li>
                                                        <li>Private</li>
                                                        <li>Mid Range</li>
                                                        <li>Lodge</li>
                                                    </ul>
                                                    <h3>Big Cats & Serengeti Balloon Safari: 4 Days in Tanzania's Top Parks</h3>
                                                    <div class="pack-pricebox">
                                                        <h4>Starts from:$2230 <span>pp</span></h4>
                                                        <a href="#" class="best-day-bgl-btn">View Tour</a>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12 safari-item" data-destination="arusha" data-type="luxury" data-price="3230" data-days="12">
                                        <div class="safari-card-box">
                                            <a href="#">
                                                <div class="safari-card-pic">
                                                    <img src="assets/images/safari-card.webp" class="w-100 img-fluid" alt="Bestday Safaris" title="Bestday Safaris" loading="lazy" decoding="async">
                                                </div>
                                                <div class="safari-card-details">
                                                    <ul class="tour-hiegt-points">
                                                        <li>Tanzania</li>
                                                        <li>Private</li>
                                                        <li>Mid Range</li>
                                                        <li>Lodge</li>
                                                    </ul>
                                                    <h3>Big Cats & Serengeti Balloon Safari: 4 Days in Tanzania's Top Parks</h3>
                                                    <div class="pack-pricebox">
                                                        <h4>Starts from:$2230 <span>pp</span></h4>
                                                        <a href="#" class="best-day-bgl-btn">View Tour</a>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12 safari-item" data-destination="arusha" data-type="mid" data-price="2230" data-days="11">
                                        <div class="safari-card-box">
                                            <a href="#">
                                                <div class="safari-card-pic">
                                                    <img src="assets/images/safari-pack2.webp" class="w-100 img-fluid" alt="Bestday Safaris" title="Bestday Safaris" loading="lazy" decoding="async">
                                                </div>
                                                <div class="safari-card-details">
                                                    <ul class="tour-hiegt-points">
                                                        <li>Tanzania</li>
                                                        <li>Private</li>
                                                        <li>Mid Range</li>
                                                        <li>Lodge</li>
                                                    </ul>
                                                    <h3>Big Cats & Serengeti Balloon Safari: 4 Days in Tanzania's Top Parks</h3>
                                                    <div class="pack-pricebox">
                                                        <h4>Starts from:$2230 <span>pp</span></h4>
                                                        <a href="#" class="best-day-bgl-btn">View Tour</a>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12 safari-item" data-destination="daressalaam" data-type="luxury" data-price="2230" data-days="12">
                                        <div class="safari-card-box">
                                            <a href="#">
                                                <div class="safari-card-pic">
                                                    <img src="assets/images/safari-pack1.webp" class="w-100 img-fluid" alt="Bestday Safaris" title="Bestday Safaris" loading="lazy" decoding="async">
                                                </div>
                                                <div class="safari-card-details">
                                                    <ul class="tour-hiegt-points">
                                                        <li>Tanzania</li>
                                                        <li>Private</li>
                                                        <li>Mid Range</li>
                                                        <li>Lodge</li>
                                                    </ul>
                                                    <h3>Big Cats & Serengeti Balloon Safari: 4 Days in Tanzania's Top Parks</h3>
                                                    <div class="pack-pricebox">
                                                        <h4>Starts from:$2230 <span>pp</span></h4>
                                                        <a href="#" class="best-day-bgl-btn">View Tour</a>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12 safari-item" data-destination="moshi" data-type="budget" data-price="2230" data-days="16">
                                        <div class="safari-card-box">
                                            <a href="#">
                                                <div class="safari-card-pic">
                                                    <img src="assets/images/safari-card.webp" class="w-100 img-fluid" alt="Bestday Safaris" title="Bestday Safaris" loading="lazy" decoding="async">
                                                </div>
                                                <div class="safari-card-details">
                                                    <ul class="tour-hiegt-points">
                                                        <li>Tanzania</li>
                                                        <li>Private</li>
                                                        <li>Mid Range</li>
                                                        <li>Lodge</li>
                                                    </ul>
                                                    <h3>Big Cats & Serengeti Balloon Safari: 4 Days in Tanzania's Top Parks</h3>
                                                    <div class="pack-pricebox">
                                                        <h4>Starts from:$2230 <span>pp</span></h4>
                                                        <a href="#" class="best-day-bgl-btn">View Tour</a>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>

                                </div>
                                <div class="pagination-box">
                                    <ul class="pagination justify-content-center mt-4">
                                        <li class="page-item disabled"><a class="page-link">Prev</a></li>
                                        <li class="page-item active"><a class="page-link">1</a></li>
                                        <li class="page-item"><a class="page-link">2</a></li>
                                        <li class="page-item"><a class="page-link">3</a></li>
                                        <li class="page-item"><a class="page-link">Next</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <div class="safari-cta-sec">
            <div class="container">
                <div class="safari-cta-box">
                <div class="row">
                    <div class="col-md-2">
                        <div class="cta-sa-logo">
                            <a href="./">
                                <img src="assets/images/bds-logo.png" alt="Bestday Safaris" height="60" width="w-100" loading="eager">
                            </a>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="cta-sa-cont">
                            <h4>Speak To An Expert</h4>
                            <h6>Connect with our Travel Experts to begin planning your personalized getaway.</h6>
                            <p>Call our expert or schedule a video consultation for inspiration and expert guidance.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="cta-sa-btn">
                            <h4>Call Us At</h4>
                            <p>+255 767 130448  <span>|</span>  +255 784 130448</p>
                            <a href="#" class="best-day-bgl-btn">Make An Enquiry</a>
                        </div>
                    </div>
                </div>
                </div>
            </div>
        </div>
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
    <script>
        window.addEventListener('scroll', function() {
            const header = document.querySelector('header.bestday-head');
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });
    </script>

    <script>
        const itemsPerPage = 6;
        const allItems = document.querySelectorAll(".safari-item");
        const pagination = document.querySelector(".pagination");
        const showingPack = document.querySelector(".showing-pack");

        let filteredItems = [];
        let currentPage = 1;

        /* APPLY FILTER */
        function applyFilters() {

            const selectedDest = [...document.querySelectorAll(".filter-destination:checked")].map(el => el.value);
            const selectedType = [...document.querySelectorAll(".filter-type:checked")].map(el => el.value);

            const maxPrice = parseInt(document.getElementById("priceRange").value);
            const maxDays = parseInt(document.getElementById("dayRange").value);

            filteredItems = [...allItems].filter(item => {
                const dest = item.dataset.destination;
                const type = item.dataset.type;
                const price = parseInt(item.dataset.price);
                const days = parseInt(item.dataset.days);

                const matchDest = selectedDest.length ? selectedDest.includes(dest) : true;
                const matchType = selectedType.length ? selectedType.includes(type) : true;
                const matchPrice = price <= maxPrice;
                const matchDays = days <= maxDays;

                return matchDest && matchType && matchPrice && matchDays;
            });

            currentPage = 1;

            setupPagination();
            showPage(currentPage);
            updateCount();
        }

        /* SHOW PAGE */
        function showPage(page) {
            currentPage = page;

            const start = (page - 1) * itemsPerPage;
            const end = start + itemsPerPage;

            allItems.forEach(item => item.style.display = "none");

            filteredItems.slice(start, end).forEach(item => {
                item.style.display = "block";
            });

            updateActivePage();
        }

        /* PAGINATION */
        function setupPagination() {
            pagination.innerHTML = "";

            const pageCount = Math.ceil(filteredItems.length / itemsPerPage);

            if (pageCount === 0) {
                pagination.innerHTML = `<li class="page-item"><span class="page-link">No Results</span></li>`;
                return;
            }

            for (let i = 1; i <= pageCount; i++) {
                const li = document.createElement("li");
                li.className = "page-item";

                if (i === currentPage) li.classList.add("active");

                li.innerHTML = `<a class="page-link" href="#">${i}</a>`;

                li.addEventListener("click", (e) => {
                    e.preventDefault();
                    showPage(i);
                });

                pagination.appendChild(li);
            }
        }

        /* ACTIVE PAGE */
        function updateActivePage() {
            document.querySelectorAll(".pagination .page-item").forEach((li, index) => {
                li.classList.toggle("active", index + 1 === currentPage);
            });
        }

        /* RESULT COUNT */
        function updateCount() {
            if (showingPack) {
                showingPack.innerText = filteredItems.length;
            }
        }

        /* EVENTS */
        document.querySelectorAll(".filter-destination, .filter-type")
            .forEach(el => el.addEventListener("change", applyFilters));

        document.getElementById("priceRange").addEventListener("input", applyFilters);
        document.getElementById("dayRange").addEventListener("input", applyFilters);

        /* INIT (VERY IMPORTANT) */
        window.addEventListener("DOMContentLoaded", function() {
            filteredItems = [...allItems]; // default show all
            setupPagination();
            showPage(1); // show first 6 items
            updateCount();
        });
    </script>


</body>

</html>