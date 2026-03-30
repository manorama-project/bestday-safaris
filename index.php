

    <?php 
    $lcp_image = "assets/images/13-days-city-bush-beach-safari-banner.webp";
    include_once 'includes/header.php';
      ?>

    <main>
        <section class="welcome-sec" style="padding-top: 130px;">
            <div class="container">
                <div class="coomon-heading-box">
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
        <section class="safari-cta-sec">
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
                                <p>+255 767 130448 <span>|</span> +255 784 130448</p>
                                <a href="#" class="best-day-bgl-btn">Make An Enquiry</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <?php include_once 'includes/testimonial.php'; ?>
        <section class="way-to-explore-sec mt-80">
            <div class="container">
                <div class="coomon-heading-box">
                    <h3>Ways to Explore</h3>
                    <h1>What type of adventure are you looking for?</h1>
                    <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting</p>
                </div>
                <div class="way-to-expo-tab mb-5">
                    <ul class="nav-pills mb-5 mt-5 new-tab-sdesig-box" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">Tailormade Journeys</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">Small Group Journeys</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-contact-tab" data-bs-toggle="pill" data-bs-target="#pills-contact" type="button" role="tab" aria-controls="pills-contact" aria-selected="false">Small Jet Journeys</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-jet-tab" data-bs-toggle="pill" data-bs-target="#pills-jet" type="button" role="tab" aria-controls="pills-jet" aria-selected="false">Private Jet Journeys</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-experiences-tab" data-bs-toggle="pill" data-bs-target="#pills-experiences" type="button" role="tab" aria-controls="pills-experiences" aria-selected="false">Safari Experiences</button>
                        </li>
                    </ul>
                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab" tabindex="0">
                            <div class="way-to-explore-details">
                                <div class="row align-items-stretch">

                                    <!-- Image Column -->
                                    <div class="col-lg-6 p-0">
                                        <div class="explore-image h-100">
                                            <img src="assets/images/ex-tab1.webp" alt="Tailormade Journey" class="img-fluid h-100 w-100" style="object-fit: cover;">
                                        </div>
                                    </div>

                                    <!-- Content Column -->
                                    <div class="col-lg-6 d-flex align-items-center">
                                        <div class="explore-content p-4">
                                            <h6 class="text-uppercase">Tailormade Journeys</h6>
                                            <h2>Adventures custom-made for you.</h2>
                                            <p>
                                                Every A&amp;K private journey is unique. Whether you want to personalize one of our expert-designed Tailormade Journeys,
                                                or an adventure that’s completely bespoke, we will craft the trip of your dreams, exclusively for you.
                                            </p>
                                            <a href="#" class="noram-line-btn">Explore Tailormade Journeys</a>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab" tabindex="0">
                            <div class="way-to-explore-details">
                                <div class="row align-items-stretch">

                                    <!-- Image Column -->
                                    <div class="col-lg-6 p-0">
                                        <div class="explore-image h-100">
                                            <img src="assets/images/ex-tab2.webp" alt="Tailormade Journey" class="img-fluid h-100 w-100" style="object-fit: cover;">
                                        </div>
                                    </div>

                                    <!-- Content Column -->
                                    <div class="col-lg-6 d-flex align-items-center">
                                        <div class="explore-content p-4">
                                            <h6 class="text-uppercase">Tailormade Journeys</h6>
                                            <h2>Adventures custom-made for you.</h2>
                                            <p>
                                                Every A&amp;K private journey is unique. Whether you want to personalize one of our expert-designed Tailormade Journeys,
                                                or an adventure that’s completely bespoke, we will craft the trip of your dreams, exclusively for you.
                                            </p>
                                            <a href="#" class="noram-line-btn">Explore Tailormade Journeys</a>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab" tabindex="0">
                            <div class="way-to-explore-details">
                                <div class="row align-items-stretch">

                                    <!-- Image Column -->
                                    <div class="col-lg-6 p-0">
                                        <div class="explore-image h-100">
                                            <img src="assets/images/ex-tab1.webp" alt="Tailormade Journey" class="img-fluid h-100 w-100" style="object-fit: cover;">
                                        </div>
                                    </div>

                                    <!-- Content Column -->
                                    <div class="col-lg-6 d-flex align-items-center">
                                        <div class="explore-content p-4">
                                            <h6 class="text-uppercase">Tailormade Journeys</h6>
                                            <h2>Adventures custom-made for you.</h2>
                                            <p>
                                                Every A&amp;K private journey is unique. Whether you want to personalize one of our expert-designed Tailormade Journeys,
                                                or an adventure that’s completely bespoke, we will craft the trip of your dreams, exclusively for you.
                                            </p>
                                            <a href="#" class="noram-line-btn">Explore Tailormade Journeys</a>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="pills-jet" role="tabpanel" aria-labelledby="pills-jet-tab" tabindex="0">
                            <div class="way-to-explore-details">
                                <div class="row align-items-stretch">

                                    <!-- Image Column -->
                                    <div class="col-lg-6 p-0">
                                        <div class="explore-image h-100">
                                            <img src="assets/images/ex-tab2.webp" alt="Tailormade Journey" class="img-fluid h-100 w-100" style="object-fit: cover;">
                                        </div>
                                    </div>

                                    <!-- Content Column -->
                                    <div class="col-lg-6 d-flex align-items-center">
                                        <div class="explore-content p-4">
                                            <h6 class="text-uppercase">Tailormade Journeys</h6>
                                            <h2>Adventures custom-made for you.</h2>
                                            <p>
                                                Every A&amp;K private journey is unique. Whether you want to personalize one of our expert-designed Tailormade Journeys,
                                                or an adventure that’s completely bespoke, we will craft the trip of your dreams, exclusively for you.
                                            </p>
                                            <a href="#" class="noram-line-btn">Explore Tailormade Journeys</a>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="pills-experiences" role="tabpanel" aria-labelledby="pills-experiences-tab" tabindex="0">
                            <div class="way-to-explore-details">
                                <div class="row align-items-stretch">

                                    <!-- Image Column -->
                                    <div class="col-lg-6 p-0">
                                        <div class="explore-image h-100">
                                            <img src="assets/images/ex-tab1.webp" alt="Tailormade Journey" class="img-fluid h-100 w-100" style="object-fit: cover;">
                                        </div>
                                    </div>

                                    <!-- Content Column -->
                                    <div class="col-lg-6 d-flex align-items-center">
                                        <div class="explore-content p-4">
                                            <h6 class="text-uppercase">Tailormade Journeys</h6>
                                            <h2>Adventures custom-made for you.</h2>
                                            <p>
                                                Every A&amp;K private journey is unique. Whether you want to personalize one of our expert-designed Tailormade Journeys,
                                                or an adventure that’s completely bespoke, we will craft the trip of your dreams, exclusively for you.
                                            </p>
                                            <a href="#" class="noram-line-btn">Explore Tailormade Journeys</a>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="coomon-center-btn-box">
                    <a href="#" class="best-day-bgl-btn">Explore Safari Journey</a>
                </div>
            </div>
        </section>
        <section class="when-to-visit-sec">
            <div class="container">
                <div class="coomon-heading-box">
                    <h3>When to Visit</h3>
                    <h1>From Cubs to Crossings</h1>
                    <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting</p>
                </div>
                <div class="best-time-month-box mt-5 mb-5">
                    <h5 class="pb-2">Best time to visit</h5>
                    <ul>
                        <li class="best-season">Jan <i class="bi bi-award"></i></li>
                        <li class="best-season">Feb<i class="bi bi-award"></i></li>
                        <li class="best-season">Mar<i class="bi bi-award"></i></li>
                        <li class="poor-season">Apr</li>
                        <li class="poor-season">May</li>
                        <li class="best-season">Jun<i class="bi bi-award"></i></li>
                        <li class="best-season">Jul<i class="bi bi-award"></i></li>
                        <li class="best-season">Aug<i class="bi bi-award"></i></li>
                        <li class="best-season">Sep<i class="bi bi-award"></i></li>
                        <li class="best-season">Oct<i class="bi bi-award"></i></li>
                        <li class="poor-season">Nov</li>
                        <li class="mid-season">Dec</li>
                    </ul>
                </div>
                <div class="top-best-season">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="best-season-card-box">
                                <h4>Big Game Season <i class="bi bi-award"></i></h4>
                                <ul class="mb-4 mt-4">
                                    <li><i class="bi bi-calendar4"></i>January - March</li>
                                    <li><i class="bi bi-thermometer"></i>20–30°C</li>
                                    <li><i class="bi bi-droplet"></i>Minimal rainfall</li>
                                    <li><i class="bi bi-sun"></i>Warm and dry</li>
                                </ul>
                                <h6>Sightings Score <span>9/10</span></h6>
                                <hr>
                                <h5>Highlights</h5>
                                <ul class="mt-4">
                                    <li><i class="bi bi-check2"></i>Calving season in the southern Serengeti</li>
                                    <li><i class="bi bi-check2"></i>Excellent visibility for big cats and plains game</li>
                                    <li><i class="bi bi-check2"></i>Fewer vehicles than peak migration months</li>
                                    <li><i class="bi bi-check2"></i>Ideal conditions for family safaris and photography</li>
                                    <li><i class="bi bi-check2"></i>Beautiful light and open grasslands</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="best-season-card-box bg-best-white">
                                <h4>Lush Green Season <i class="bi bi-award"></i></h4>
                                <ul class="mb-4 mt-4">
                                    <li><i class="bi bi-calendar4"></i>January - March</li>
                                    <li><i class="bi bi-thermometer"></i>20–30°C</li>
                                    <li><i class="bi bi-droplet"></i>Minimal rainfall</li>
                                    <li><i class="bi bi-sun"></i>Warm and dry</li>
                                </ul>
                                <h6>Sightings Score <span>9/10</span></h6>
                                <hr>
                                <h5>Highlights</h5>
                                <ul class="mt-4">
                                    <li><i class="bi bi-check2"></i>Calving season in the southern Serengeti</li>
                                    <li><i class="bi bi-check2"></i>Excellent visibility for big cats and plains game</li>
                                    <li><i class="bi bi-check2"></i>Fewer vehicles than peak migration months</li>
                                    <li><i class="bi bi-check2"></i>Ideal conditions for family safaris and photography</li>
                                    <li><i class="bi bi-check2"></i>Beautiful light and open grasslands</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="best-season-card-box">
                                <h4>Migration Season <i class="bi bi-award"></i></h4>
                                <ul class="mb-4 mt-4">
                                    <li><i class="bi bi-calendar4"></i>January - March</li>
                                    <li><i class="bi bi-thermometer"></i>20–30°C</li>
                                    <li><i class="bi bi-droplet"></i>Minimal rainfall</li>
                                    <li><i class="bi bi-sun"></i>Warm and dry</li>
                                </ul>
                                <h6>Sightings Score <span>9/10</span></h6>
                                <hr>
                                <h5>Highlights</h5>
                                <ul class="mt-4">
                                    <li><i class="bi bi-check2"></i>Calving season in the southern Serengeti</li>
                                    <li><i class="bi bi-check2"></i>Excellent visibility for big cats and plains game</li>
                                    <li><i class="bi bi-check2"></i>Fewer vehicles than peak migration months</li>
                                    <li><i class="bi bi-check2"></i>Ideal conditions for family safaris and photography</li>
                                    <li><i class="bi bi-check2"></i>Beautiful light and open grasslands</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="best-season-card-box bg-best-white">
                                <h4>Short Rains Season <i class="bi bi-award"></i></h4>
                                <ul class="mb-4 mt-4">
                                    <li><i class="bi bi-calendar4"></i>January - March</li>
                                    <li><i class="bi bi-thermometer"></i>20–30°C</li>
                                    <li><i class="bi bi-droplet"></i>Minimal rainfall</li>
                                    <li><i class="bi bi-sun"></i>Warm and dry</li>
                                </ul>
                                <h6>Sightings Score <span>9/10</span></h6>
                                <hr>
                                <h5>Highlights</h5>
                                <ul class="mt-4">
                                    <li><i class="bi bi-check2"></i>Calving season in the southern Serengeti</li>
                                    <li><i class="bi bi-check2"></i>Excellent visibility for big cats and plains game</li>
                                    <li><i class="bi bi-check2"></i>Fewer vehicles than peak migration months</li>
                                    <li><i class="bi bi-check2"></i>Ideal conditions for family safaris and photography</li>
                                    <li><i class="bi bi-check2"></i>Beautiful light and open grasslands</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="travel-style-sec">
            <div class="container">
                <div class="coomon-heading-box white-hedding">
                    <h3>Best Trvel Styles</h3>
                    <h1>Trvel Styles</h1>
                    <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting</p>
                </div>
            </div>
            <div class="travel-style-main">
                <div class="travel-style-slider mt-5">
                    <button class="nav prev">&#10094;</button>
                    <div class="slider-viewport">
                        <div class="slider-track">

                            <!-- CLONE LAST -->
                            <div class="slide clone">
                                <img src="assets/images/travel-style4.webp" class="w-100 img-fluid" alt="Bestday Safaris" title="Bestday Safaris" loading="lazy" decoding="async">
                                <div class="top-con-style">
                                    <h3>Adventure</h3>
                                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Iusto, quisquam praesentium.</p>
                                </div>
                            </div>
                            <!-- REAL SLIDES -->
                            <div class="slide active">
                                <img src="assets/images/travel-style1.webp" class="w-100 img-fluid" alt="Bestday Safaris" title="Bestday Safaris" loading="lazy" decoding="async">
                                <div class="top-con-style">
                                    <h3>Adventure</h3>
                                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Iusto, quisquam praesentium.</p>
                                </div>
                            </div>
                            <div class="slide">
                                <img src="assets/images/travel-style2.webp" class="w-100 img-fluid" alt="Bestday Safaris" title="Bestday Safaris" loading="eager" fetchpriority="high" decoding="async">
                                <div class="top-con-style">
                                    <h3>Adventure</h3>
                                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Iusto, quisquam praesentium.</p>
                                </div>
                            </div>
                            <div class="slide">
                                <img src="assets/images/travel-style3.webp" class="w-100 img-fluid" alt="Bestday Safaris" title="Bestday Safaris" loading="eager" fetchpriority="high" decoding="async">
                                <div class="top-con-style">
                                    <h3>Adventure</h3>
                                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Iusto, quisquam praesentium.</p>
                                </div>
                            </div>
                            <div class="slide">
                                <img src="assets/images/travel-style4.webp" class="w-100 img-fluid" alt="Bestday Safaris" title="Bestday Safaris" loading="eager" fetchpriority="high" decoding="async">
                                <div class="top-con-style">
                                    <h3>Adventure</h3>
                                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Iusto, quisquam praesentium.</p>
                                </div>
                            </div>
                            <!-- CLONE FIRST -->
                            <div class="slide clone">
                                <img src="assets/images/travel-style1.webp" class="w-100 img-fluid" alt="Bestday Safaris" title="Bestday Safaris" loading="eager" fetchpriority="high" decoding="async">
                                <div class="top-con-style">
                                    <h3>Adventure</h3>
                                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Iusto, quisquam praesentium.</p>
                                </div>
                            </div>

                        </div>
                    </div>
                    <button class="nav next">&#10095;</button>
                </div>
            </div>
        </section>
        <section class="white-how-plan-sec">
            <div class="container">
                <div class="white-yellow-text-box">
                    <h2>How to plan Your Tanzania Trip</h2>
                    <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Aliquam nihil eum commodi vero pariatur nisi explicabo dicta, hic officiis possimus tenetur. Officiis doloribus aspernatur, consequuntur sequi cupiditate laudantium perferendis velit?
                        Autem reprehenderit quam, perspiciatis est voluptas modi quasi maxime eos qui repudiandae, dicta tempore blanditiis, ratione corrupti. Soluta similique animi adipisci ipsum accusantium. Ab magni, aliquam eligendi architecto molestias hic!
                        Assumenda, autem. debitis dolorum nemo quod sint laborum architecto aliquid deserunt? Quidem iure molestiae saepe a impedit.</p>
                    <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Expedita voluptates nostrum illum doloribus sint molestiae? Omnis nesciunt ullam ipsum quis illum est molestiae minus ad alias autem non, eius debitis.
                        Voluptatem magni hic veritatis asperiores, adipisci aliquam, earum possimus vel laboriosam placeat eius architecto nisi tenetur! Esse possimus, harum itaque repellendus voluptates, atque at quisquam aliquid ipsum quam consectetur dignissimos!
                        Ipsa laborum quasi neque, quam, dolore, commodi minima veniam rem mollitia soluta debitis. Nostrum labore repellat magnam illum ab consectetur animi, sequi dolorum dolores inventore illo numquam incidunt ut cum!</p>
                    <a href="#" class="noram-line-btn">Show fewer Details</a>
                    <h2 class="mt-5">Best time to go on a Safari</h2>
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Ab, distinctio quod quam totam ratione vel porro adipisci nisi aliquid voluptatibus ipsum saepe aut expedita esse reprehenderit eveniet enim nam alias!
                        Corrupti recusandae esse mollitia necessitatibus provident, aliquam velit nulla laborum, odio neque officia culpa! Aut reprehenderit eos eaque. Dicta deserunt neque illum officiis eius cumque aliquam, iusto impedit eaque placeat?
                        Fuga sequi quam similique obcaecati deleniti sint reprehenderit ex cumque laboriosam, velit laborum voluptatibus quia ad consequuntur voluptate molestiae sed pariatur, animi explicabo odio cum! Dignissimos dolorem earum ex maiores.</p>
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Laborum incidunt maxime veniam blanditiis temporibus delectus fuga magni fugit, voluptas, harum eaque corporis! Molestias beatae adipisci cumque saepe ad doloremque deleniti.
                        Quo delectus cupiditate similique, inventore libero sequi natus, voluptatem voluptatum earum reiciendis animi ad ab repellat neque nihil, aspernatur quos? Autem vero nisi, soluta explicabo corporis odit ducimus magni voluptatum?
                        Aliquam minus provident non unde saepe laborum illum laudantium ullam quaerat id, labore quo eum quasi autem in expedita aspernatur natus est? Assumenda, itaque non. Quia pariatur nisi dolorem facere.</p>
                    <ul class="linkking-para-box-list">
                        <li><a href="#">Best time to visit Tanzania</a></li>
                        <li><a href="#">Best time to visit Zanzibar Beach</a></li>
                        <li><a href="#">Best time to visit Mount Kilimanjaro</a></li>
                        <li><a href="#">Best time to visit Arusha National Park</a></li>
                        <li><a href="#">Best time to visit Serengeti</a></li>
                        <li><a href="#">Best time to visit Maasai Mara</a></li>
                    </ul>
                    <h2 class="mt-5">Highlights Of trips To Tanzania</h2>
                    <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. At ullam id alias nihil molestias. Aliquid facilis iusto magnam, doloremque expedita, cupiditate consequuntur dolorum ipsum a modi numquam amet! Assumenda, rem!
                        Maiores <a href="#">numquam</a> voluptatem quod vitae reprehenderit neque unde illo totam sapiente, tempore provident eos minus id non asperiores! Voluptatem perspiciatis ea tenetur quos eos? <a href="#">Mollitia praesentium</a> tempore sequi similique quasi.
                        Asperiores perferendis aliquid magni quam illo quidem voluptas voluptate impedit <a href="#">voluptatibus minus</a> facilis vel porro neque voluptatem quibusdam nihil cum quaerat, ipsa sint distinctio possimus fugiat numquam? Neque, quos maiores.</p>
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Deserunt, quasi officiis! Itaque ab ut autem laboriosam officiis, neque impedit eveniet, repellendus perspiciatis quia cum numquam eius adipisci consequuntur voluptatem et.
                        Quas architecto atque <a href="#"> voluptatum magni</a> dolorum veritatis ipsam corporis ab, reiciendis rerum similique, vitae nulla quo explicabo dolor accusamus ducimus quasi nisi recusandae magnam tenetur eveniet labore. Ipsam, porro.
                        Illo corrupti aliquam optio a deleniti ab officiis vitae eum saepe laboriosam quo inventore libero, similique ea rem ex quam tempore vel fugit, facere totam at animi quos voluptatem! Aliquam?
                        Aut in eligendi fugiat <a href="#">inventore quae</a> dolorum voluptates quidem quaerat corporis veritatis possimus architecto, repudiandae voluptatem illum sequi modi fuga earum alias ut <a href="#">perferendis?</a> Quasi deserunt natus hic dolor maxime.
                        Earum, voluptates esse incidunt alias repellendus ab <a href="#">accusamus optio soluta placeat </a> amet, asperiores eum illo at odit quo eius magni iste enim, natus quos dolore libero laborum voluptatum. Non.</p>
                    <ul class="linkking-para-box-list">
                        <li><a href="#">Best time to visit Tanzania</a></li>
                        <li><a href="#">Best time to visit Zanzibar Beach</a></li>
                        <li><a href="#">Best time to visit Mount Kilimanjaro</a></li>
                        <li><a href="#">Best time to visit Arusha National Park</a></li>
                        <li><a href="#">Best time to visit Serengeti</a></li>
                        <li><a href="#">Best time to visit Maasai Mara</a></li>
                    </ul>
                    <h2 class="mt-5">Cost Of travel planning</h2>
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Adipisci saepe quibusdam excepturi et at. Quas eum neque autem exercitationem nisi, accusantium impedit a pariatur quod saepe sint. Rem, aspernatur odio.
                        Adipisci, consequatur nihil sint hic ipsum accusamus doloremque excepturi qui quaerat, accusantium iste maxime. Eos praesentium beatae a sequi facilis? Consequatur, fugiat. Ipsum laborum debitis, repudiandae eum voluptatem rerum eligendi.
                        Exercitationem nihil est quo ipsum vitae. Nobis a quae asperiores dolorum quisquam blanditiis, beatae itaque eaque dolor esse veniam! Hic, libero quisquam pariatur odit animi ipsum illo exercitationem in eius.
                        Suscipit consectetur sint, tenetur dicta quidem iste nisi, sit laborum debitis molestiae obcaecati illum magni error voluptatem hic natus odit iusto? Sit inventore culpa quo doloremque et porro ex commodi!</p>
                    <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Laborum ex est dolor laboriosam deleniti odit amet dolorem laudantium officiis velit nihil illo itaque nobis, rem ullam facilis aspernatur accusamus nam!
                        Suscipit eos voluptatibus exercitationem vero cumque, cum voluptatum debitis aliquam ut fugit, dolores mollitia, natus dolorum consequatur? Aperiam ipsa aut quae repellendus sunt? Fugit tempora earum quasi eum, dolore minima?
                        Facere, ea tempora! Vero dicta reprehenderit incidunt soluta inventore saepe delectus ipsum possimus modi minima, deserunt sequi non a quia explicabo. Excepturi possimus beatae <a href="#">voluptas ratione earum</a> vitae obcaecati commodi.</p>
                    <ul class="linkking-para-box-list">
                        <li><a href="#">Best time to visit Tanzania</a></li>
                        <li><a href="#">Best time to visit Zanzibar Beach</a></li>
                        <li><a href="#">Best time to visit Serengeti</a></li>
                        <li><a href="#">Best time to visit Maasai Mara</a></li>
                    </ul>

                </div>
            </div>
        </section>
        <section class="travel-guide-sec">
            <div class="container">
                <div class="coomon-heading-box">
                    <h3>Trvel Guide</h3>
                    <h1>Explore Tanzania Wildlife Travel Guide</h1>
                    <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting</p>
                </div>
                <div class="travel-gude-slider mt-5 mb-5">
                    <div id="travelGuideCarousel" class="carousel slide travel-guide-slider" data-bs-ride="carousel">

                        <div class="carousel-inner">

                            <!-- Slide 1 -->
                            <div class="carousel-item active">
                                <div class="row g-3">
                                    <div class="col-lg-4 col-md-6">
                                        <div class="travel-guide-card">
                                            <a href="#">
                                                <div class="travel-guide-pic">
                                                    <img src="assets/images/travel-guide1.webp" class="w-100 img-fluid" alt="Best time to visit Kilimanjaro" loading="lazy" decoding="async">
                                                </div>
                                                <div class="travel-guide-para">
                                                    <h6>Travel Guide</h6>
                                                    <h4>Best time to visit Kilimanjaro</h4>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-6">
                                        <div class="travel-guide-card">
                                            <a href="#">
                                                <div class="travel-guide-pic">
                                                    <img src="assets/images/guide2.webp" class="w-100 img-fluid" alt="Kilimanjaro climbing routes guide" loading="lazy" decoding="async">
                                                </div>
                                                <div class="travel-guide-para">
                                                    <h6>Travel Guide</h6>
                                                    <h4>Kilimanjaro climbing routes guide</h4>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 d-md-none d-lg-block">
                                        <div class="travel-guide-card">
                                            <a href="#">
                                                <div class="travel-guide-pic">
                                                    <img src="assets/images/guide3.webp" class="w-100 img-fluid" alt="Kilimanjaro packing essentials guide" loading="lazy" decoding="async">
                                                </div>
                                                <div class="travel-guide-para">
                                                    <h6>Travel Guide</h6>
                                                    <h4>Kilimanjaro packing essentials guide</h4>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Slide 2 -->
                            <div class="carousel-item">
                                <div class="row g-3">
                                    <div class="col-lg-4 col-md-6">
                                        <div class="travel-guide-card">
                                            <a href="#">
                                                <div class="travel-guide-pic">
                                                    <img src="assets/images/guide2.webp" class="w-100 img-fluid" alt="Tanzania safari travel planning guide" loading="lazy" decoding="async">
                                                </div>
                                                <div class="travel-guide-para">
                                                    <h6>Travel Guide</h6>
                                                    <h4>Tanzania safari travel planning guide</h4>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-6">
                                        <div class="travel-guide-card">
                                            <a href="#">
                                                <div class="travel-guide-pic">
                                                    <img src="assets/images/guide3.webp" class="w-100 img-fluid" alt="Serengeti wildlife safari complete guide" loading="lazy" decoding="async">
                                                </div>
                                                <div class="travel-guide-para">
                                                    <h6>Travel Guide</h6>
                                                    <h4>Serengeti wildlife safari complete guide</h4>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 d-md-none d-lg-block">
                                        <div class="travel-guide-card">
                                            <a href="#">
                                                <div class="travel-guide-pic">
                                                    <img src="assets/images/travel-guide1.webp" class="w-100 img-fluid" alt="Ngorongoro crater travel guide tips" loading="lazy" decoding="async">
                                                </div>
                                                <div class="travel-guide-para">
                                                    <h6>Travel Guide</h6>
                                                    <h4>Ngorongoro crater travel guide tips</h4>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!-- Controls -->
                        <div class="travel-guide-controls">
                            <button class="carousel-control-prev" type="button" data-bs-target="#travelGuideCarousel" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon"></span>
                            </button>

                            <button class="carousel-control-next" type="button" data-bs-target="#travelGuideCarousel" data-bs-slide="next">
                                <span class="carousel-control-next-icon"></span>
                            </button>
                        </div>

                    </div>
                </div>
                <div class="coomon-center-btn-box">
                    <a href="#" class="best-day-bgl-btn">Explore All Guides</a>
                </div>
            </div>
        </section>
        <section class="faq-sec mt-80 mb-80">
            <div class="container">
                <div class="coomon-heading-box">
                    <h3>Safari Faqs</h3>
                    <h1>Frequently Asked Questions</h1>
                    <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting</p>
                </div>
                <div class="faq-best-day-box mt-5">
                    <div class="accordion" id="accordionExample">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    What is Lorem Ipsum?
                                </button>
                            </h2>
                            <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quia eos nihil aliquid quidem cupiditate soluta voluptate! Aliquid mollitia excepturi temporibus labore, laboriosam voluptates doloremque perspiciatis id dignissimos obcaecati quibusdam nulla.
                                        Tenetur alias sit minus autem, odio debitis laudantium voluptates illo enim ullam, accusamus dignissimos accusantium magnam, voluptatem vitae harum ipsa ipsam? Porro praesentium dolor voluptatibus doloribus molestias blanditiis. Architecto, natus.
                                        Nostrum consectetur odit molestias reiciendis, placeat ea nesciunt aperiam, eligendi facilis officia dignissimos. Non, similique laboriosam quidem sint placeat voluptas amet nam, officia tenetur nulla sapiente consectetur distinctio reiciendis molestiae.</p>
                                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Suscipit laborum, nulla a amet, impedit accusamus iusto magni velit ipsam maxime cumque odio, consequatur reprehenderit officia rem nobis perspiciatis neque enim!
                                        Quos quia exercitationem voluptates amet provident similique maiores repudiandae nulla blanditiis magni rem officiis, saepe deserunt molestiae tempora eveniet voluptate natus possimus corrupti eaque deleniti commodi vitae necessitatibus? Nisi, debitis.</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                    Where can I get some?
                                </button>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Debitis totam ipsam nam ducimus maiores, molestiae consequuntur perspiciatis odit officiis ipsum error temporibus quas quaerat ipsa et dolorum aperiam soluta quasi.
                                        Porro velit modi culpa qui. Nulla, quam? Dolores sint obcaecati ratione quia ab quae, optio sed distinctio aspernatur vero culpa corporis omnis. Officiis velit nobis perspiciatis veniam molestias odio itaque.
                                        Labore minima aliquam ut in ex totam iusto blanditiis dolorum. Error illum illo eveniet officia culpa, non vitae veritatis, accusantium unde voluptates quas necessitatibus, aliquam iure facere tempora eaque autem!
                                        Sequi, voluptate nam vitae cumque saepe quidem iure ducimus beatae ad amet magni possimus aliquam, rerum, in sunt nisi ab ipsam labore velit aperiam doloremque mollitia tempora similique accusantium. Natus.
                                        Possimus nisi sed aspernatur distinctio! Iusto aliquam, reprehenderit deleniti, aliquid accusantium cum reiciendis aut quia voluptates soluta quos tenetur sint nisi, fuga nemo optio. Aperiam ratione atque voluptates est modi?</p>
                                    <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Porro consectetur numquam mollitia cum! Delectus ad tempora assumenda dolorem molestiae pariatur voluptas? Architecto id, dignissimos nisi repudiandae fugiat corporis provident temporibus?
                                        Repellat eius voluptates cumque facilis possimus rerum qui dolorum reiciendis tempora, labore saepe magni nulla debitis? Culpa natus, eligendi obcaecati veniam atque est voluptatum voluptatem eaque maiores repellat! Maxime, molestiae.</p>

                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                    Where does it come from?
                                </button>
                            </h2>
                            <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Sequi velit impedit praesentium pariatur quis illum esse eum ipsam voluptatem recusandae, saepe consectetur quae earum obcaecati architecto animi exercitationem ex ipsum!
                                        Fugiat veniam nemo nam accusantium tenetur necessitatibus cupiditate neque ipsa repellat voluptatum distinctio dolor, iure explicabo quas aliquid cum iusto voluptas beatae ad quibusdam mollitia, temporibus nulla esse aliquam! Nulla.
                                        Iusto maiores assumenda numquam esse ut soluta repellat. Praesentium ut earum iure illo modi molestias maiores esse. Libero ad minus, et animi quod provident harum maxime necessitatibus porro ipsum possimus!
                                        Deleniti fugit aspernatur nisi facilis cum quod culpa, eveniet nulla nesciunt praesentium asperiores nemo veritatis voluptas iure beatae repellat placeat harum veniam rerum eius hic commodi ex necessitatibus. Nulla, amet.</p>
                                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quibusdam, officia doloribus. Voluptatum doloribus perferendis repellendus ex soluta. Eveniet quisquam officia consectetur minus possimus magnam labore asperiores sint, totam, et vero.
                                        Aliquam ullam repellendus inventore explicabo animi, sit eius veritatis perferendis ipsam facilis reiciendis, aut sequi eaque voluptatibus, dolorum alias vel perspiciatis. Saepe, sunt est. Esse porro recusandae amet incidunt itaque.</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4">
                                    Where can I get some?
                                </button>
                            </h2>
                            <div id="collapse4" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Debitis totam ipsam nam ducimus maiores, molestiae consequuntur perspiciatis odit officiis ipsum error temporibus quas quaerat ipsa et dolorum aperiam soluta quasi.
                                        Porro velit modi culpa qui. Nulla, quam? Dolores sint obcaecati ratione quia ab quae, optio sed distinctio aspernatur vero culpa corporis omnis. Officiis velit nobis perspiciatis veniam molestias odio itaque.
                                        Labore minima aliquam ut in ex totam iusto blanditiis dolorum. Error illum illo eveniet officia culpa, non vitae veritatis, accusantium unde voluptates quas necessitatibus, aliquam iure facere tempora eaque autem!
                                        Sequi, voluptate nam vitae cumque saepe quidem iure ducimus beatae ad amet magni possimus aliquam, rerum, in sunt nisi ab ipsam labore velit aperiam doloremque mollitia tempora similique accusantium. Natus.
                                        Possimus nisi sed aspernatur distinctio! Iusto aliquam, reprehenderit deleniti, aliquid accusantium cum reiciendis aut quia voluptates soluta quos tenetur sint nisi, fuga nemo optio. Aperiam ratione atque voluptates est modi?</p>
                                    <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Porro consectetur numquam mollitia cum! Delectus ad tempora assumenda dolorem molestiae pariatur voluptas? Architecto id, dignissimos nisi repudiandae fugiat corporis provident temporibus?
                                        Repellat eius voluptates cumque facilis possimus rerum qui dolorum reiciendis tempora, labore saepe magni nulla debitis? Culpa natus, eligendi obcaecati veniam atque est voluptatum voluptatem eaque maiores repellat! Maxime, molestiae.</p>

                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse5" aria-expanded="false" aria-controls="collapse5">
                                    Where can I get some?
                                </button>
                            </h2>
                            <div id="collapse5" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Debitis totam ipsam nam ducimus maiores, molestiae consequuntur perspiciatis odit officiis ipsum error temporibus quas quaerat ipsa et dolorum aperiam soluta quasi.
                                        Porro velit modi culpa qui. Nulla, quam? Dolores sint obcaecati ratione quia ab quae, optio sed distinctio aspernatur vero culpa corporis omnis. Officiis velit nobis perspiciatis veniam molestias odio itaque.
                                        Labore minima aliquam ut in ex totam iusto blanditiis dolorum. Error illum illo eveniet officia culpa, non vitae veritatis, accusantium unde voluptates quas necessitatibus, aliquam iure facere tempora eaque autem!
                                        Sequi, voluptate nam vitae cumque saepe quidem iure ducimus beatae ad amet magni possimus aliquam, rerum, in sunt nisi ab ipsam labore velit aperiam doloremque mollitia tempora similique accusantium. Natus.
                                        Possimus nisi sed aspernatur distinctio! Iusto aliquam, reprehenderit deleniti, aliquid accusantium cum reiciendis aut quia voluptates soluta quos tenetur sint nisi, fuga nemo optio. Aperiam ratione atque voluptates est modi?</p>
                                    <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Porro consectetur numquam mollitia cum! Delectus ad tempora assumenda dolorem molestiae pariatur voluptas? Architecto id, dignissimos nisi repudiandae fugiat corporis provident temporibus?
                                        Repellat eius voluptates cumque facilis possimus rerum qui dolorum reiciendis tempora, labore saepe magni nulla debitis? Culpa natus, eligendi obcaecati veniam atque est voluptatum voluptatem eaque maiores repellat! Maxime, molestiae.</p>

                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse6" aria-expanded="false" aria-controls="collapse6">
                                    Where can I get some?
                                </button>
                            </h2>
                            <div id="collapse6" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Debitis totam ipsam nam ducimus maiores, molestiae consequuntur perspiciatis odit officiis ipsum error temporibus quas quaerat ipsa et dolorum aperiam soluta quasi.
                                        Porro velit modi culpa qui. Nulla, quam? Dolores sint obcaecati ratione quia ab quae, optio sed distinctio aspernatur vero culpa corporis omnis. Officiis velit nobis perspiciatis veniam molestias odio itaque.
                                        Labore minima aliquam ut in ex totam iusto blanditiis dolorum. Error illum illo eveniet officia culpa, non vitae veritatis, accusantium unde voluptates quas necessitatibus, aliquam iure facere tempora eaque autem!
                                        Sequi, voluptate nam vitae cumque saepe quidem iure ducimus beatae ad amet magni possimus aliquam, rerum, in sunt nisi ab ipsam labore velit aperiam doloremque mollitia tempora similique accusantium. Natus.
                                        Possimus nisi sed aspernatur distinctio! Iusto aliquam, reprehenderit deleniti, aliquid accusantium cum reiciendis aut quia voluptates soluta quos tenetur sint nisi, fuga nemo optio. Aperiam ratione atque voluptates est modi?</p>
                                    <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Porro consectetur numquam mollitia cum! Delectus ad tempora assumenda dolorem molestiae pariatur voluptas? Architecto id, dignissimos nisi repudiandae fugiat corporis provident temporibus?
                                        Repellat eius voluptates cumque facilis possimus rerum qui dolorum reiciendis tempora, labore saepe magni nulla debitis? Culpa natus, eligendi obcaecati veniam atque est voluptatum voluptatem eaque maiores repellat! Maxime, molestiae.</p>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <?php include_once 'includes/footer-cta.php'; ?>

    </main>

    <!-- ===== MAIN CONTENT END===== -->
 
    <?php include_once 'includes/footer.php'; ?>