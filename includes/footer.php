<footer class="bestday-footer">
    <div class="container">
        <div class="brochure-bar d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div>
                <h4>Order your FREE Bestday Safaris brochure now</h4>
                <p>Get our latest brochure sent straight to you free of charge.</p>
            </div>
            <a href="contact.php" class="btn-order">
                Order now
            </a>
        </div>
        <div class="logo-bar">
            <img src="assets/images/bds-logo.png" alt="Bestday Safaris Logo">
            <div class="divider-v"></div>
            <div class="winner-badge">
                <span class="star">&#9733;</span>
                <div>
                    <div style="font-weight:700;color:#fff;font-size:13px;">WINNER</div>
                    <div>Travel &amp; Tourism Awards</div>
                </div>
            </div>
        </div>
        <div class="links-section row gy-4">

            <!-- Bestday Safaris links -->
            <div class="col-md-3 col-lg-3 footer-col">
                <h6>Bestday Safaris</h6>
                <ul>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="#">Our Team</a></li>
                    <li><a href="#">Careers</a></li>
                    <li><a href="#">Environmental Policy</a></li>
                    <li><a href="#">Modern Slavery Act</a></li>
                    <li><a href="#">Our Team</a></li>
                    <li><a href="#">Careers</a></li>
                    <li><a href="#">Environmental Policy</a></li>
                    <li><a href="#">Modern Slavery Act</a></li>
                </ul>
            </div>
            <div class="col-md-3 col-lg-3 footer-col">
                <h6>Manage Booking</h6>
                <ul>
                    <li><a href="#">Manage my booking</a></li>
                    <li><a href="#">Booking conditions</a></li>
                    <li><a href="#">Insurance</a></li>
                    <li><a href="#">Our Team</a></li>
                    <li><a href="#">Careers</a></li>
                    <li><a href="#">Environmental Policy</a></li>
                    <li><a href="#">Modern Slavery Act</a></li>
                    <li><a href="#">Booking conditions</a></li>
                    <li><a href="#">Insurance</a></li>
                </ul>
            </div>
            <!-- Manage Booking -->
            <div class="col-md-2 col-lg-2 footer-col">
                <h6>Manage Booking</h6>
                <ul>
                    <li><a href="#">Manage my booking</a></li>
                    <li><a href="#">Booking conditions</a></li>
                    <li><a href="#">Insurance</a></li>
                    <li><a href="#">Our Team</a></li>
                    <li><a href="#">Careers</a></li>
                    <li><a href="#">Environmental Policy</a></li>
                    <li><a href="#">Modern Slavery Act</a></li>
                    <li><a href="#">Booking conditions</a></li>
                    <li><a href="#">Insurance</a></li>
                </ul>
            </div>
            <!-- Newsletter -->
            <div class="col-md-4 col-lg-4 footer-col">
                <h6>Stay in the Know</h6>
                <div class="newsletter-form">
                    <div class="row g-2">
                        <div class="col-6">
                            <label for="fn">First Name</label>
                            <input type="text" id="fn" class="form-control" placeholder="">
                        </div>
                        <div class="col-6">
                            <label for="ln">Last Name</label>
                            <input type="text" id="ln" class="form-control" placeholder="">
                        </div>
                        <div class="col-12 mt-2">
                            <label for="em">Email Address</label>
                            <input type="email" id="em" class="form-control" placeholder="">
                        </div>
                    </div>
                    <button type="button" class="btn-subscribe">
                        Subscribe

                    </button>
                    <p class="gdpr-note">
                        In accordance with the latest GDPR data regulations, you can unsubscribe from our emails at any time. You can read our privacy policy that provides further information about how we use personal data.
                    </p>
                </div>
            </div>

        </div>
        <div class="bottom-bar d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
            <span>&copy; <?= date('Y'); ?> Bestday Safaris. All rights reserved.</span>
            <div class="d-flex gap-3">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Use</a>
                <a href="sitemap.xml">Sitemap</a>
            </div>
        </div>
    </div>
</footer>
<section class="footer-partner">
    <div class="container">
        <div class="footer-parnerr">
            <ul class="left-pay-option">
                <li><img src="assets/images/visa.svg" alt=""></li>
                <li><img src="assets/images/mastercard.svg" alt=""></li>
            </ul>
            <p>Website Designed By <a href="https://safarimarketingpro.com/" target="_blank">Safari Marketing Pro</a></p>
            <ul class="right-partner-option">
                <li><img src="assets/images/par-newr1.svg" alt=""></li>
                <li><img src="assets/images/par-newr2.svg" alt=""></li>
                <li><img src="assets/images/par-newr3.svg" alt=""></li>
            </ul>
        </div>
    </div>
</section>
<!-- ===== END FOOTER ===== -->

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
<script>
    const slider = document.querySelector('.travel-style-slider');
    const track = slider.querySelector('.slider-track');
    const slides = slider.querySelectorAll('.slide');
    const images = slider.querySelectorAll('img');
    const nextBtn = slider.querySelector('.next');
    const prevBtn = slider.querySelector('.prev');
    let index = 1;

    /* CORE FUNCTION */
    function updateSlider(animate = true) {
        const sliderWidth = slider.offsetWidth;
        const slideWidth = slides[0].offsetWidth;
        const gap = parseInt(getComputedStyle(slides[0]).marginLeft) * 2;
        if (!animate) track.style.transition = "none";
        else track.style.transition = "transform 0.5s ease";
        const center = (sliderWidth / 2) - (slideWidth / 2);
        const move = index * (slideWidth + gap);
        track.style.transform = `translateX(${center - move}px)`;
        slides.forEach(s => s.classList.remove('active'));
        slides[index].classList.add('active');
    }
    /*  WAIT FOR ALL IMAGES TO LOAD */
    let loadedImages = 0;

    images.forEach(img => {
        if (img.complete) {
            loadedImages++;
        } else {
            img.addEventListener('load', () => {
                loadedImages++;
                if (loadedImages === images.length) {
                    updateSlider(false);
                }
            });
        }
    });
    /* If all already cached */
    if (loadedImages === images.length) {
        updateSlider(false);
    }
    /* NEXT */
    nextBtn.addEventListener('click', () => {
        index++;
        updateSlider();
        if (index === slides.length - 1) {
            setTimeout(() => {
                index = 1;
                updateSlider(false);
            }, 500);
        }
    });
    /* PREV */
    prevBtn.addEventListener('click', () => {
        index--;
        updateSlider();

        if (index === 0) {
            setTimeout(() => {
                index = slides.length - 2;
                updateSlider(false);
            }, 500);
        }
    });
    /* RESIZE FIX */
    window.addEventListener('resize', () => {
        updateSlider(false);
    });
</script>

<script>
    document.querySelectorAll('.besttab').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            const target = document.querySelector(targetId);
            if (target) {
                window.scrollTo({
                    top: target.offsetTop - 80,
                    behavior: 'smooth'
                });
                document.querySelectorAll('.besttab').forEach(el => el.classList.remove('active'));
                this.classList.add('active');
                history.replaceState(null, null, window.location.pathname);
            }
        });

    });

    // ACTIVE ON SCROLL
    window.addEventListener('scroll', () => {
        let scrollPos = window.scrollY;
        document.querySelectorAll('.besttab').forEach(link => {
            const target = document.querySelector(link.getAttribute('href'));
            if (target) {
                let top = target.offsetTop - 120;
                let bottom = top + target.offsetHeight;
                if (scrollPos >= top && scrollPos < bottom) {
                    document.querySelectorAll('.besttab').forEach(el => el.classList.remove('active'));
                    link.classList.add('active');
                }
            }
        });
    });
</script>

<script>
    document.getElementById("exploreBtn").addEventListener("click", function() {
        const target = document.getElementById("tour-details");
        if (target) {
            window.scrollTo({
                top: target.offsetTop - 100,
                behavior: "smooth"
            });
        }
    });
</script>

</body>

</html>