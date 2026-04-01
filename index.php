<?php
/* ============================================================
   TANU MANU TOUR N TRAVELS — Homepage (index.php)
   ============================================================ */
require_once 'includes/config.php';
require_once 'includes/send_mail.php';

$metaTitle       = 'Tanu Manu Tour N Travels | Car Rental & Taxi Service Jaipur, Rajasthan';
$metaDescription = 'Tanu Manu Tour N Travels offers reliable car rental, taxi services, and tour packages from Jaipur across all of India. Jaipur to Udaipur, Delhi, Mumbai, Jaisalmer and more. Call: +91 9784413267';
$metaKeywords    = 'car rental Jaipur, taxi service Jaipur, Jaipur Udaipur taxi, Jaipur Delhi cab, tour packages Rajasthan, travel agent Jaipur, tempo traveller Jaipur';

require_once 'includes/header.php';
?>



<!-- ══════════════════════════════════════════════
     HERO SECTION — Carousel
══════════════════════════════════════════════ -->
<section id="hero" aria-label="Hero Banner">
    <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5500">

        <!-- Indicators -->
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="3" aria-label="Slide 4"></button>
        </div>

        <!-- Slides -->
        <div class="carousel-inner">

            <!-- Slide 1 -->
            <div class="carousel-item active hero-slide"
                style="background-image: url('assets/images/banner/tour-and-travel-banner.png')">
                <div class="hero-slide-content">
                    <div class="container">
                        <div class="row">
                            <div class="col-12 col-lg-8">
                                <div class="hero-badge">
                                    <i class="bi bi-star-fill me-1"></i> Trusted Since 2010
                                </div>
                                <h1 class="hero-title">
                                    Explore the <em>Pink City</em><br>& Beyond in Style
                                </h1>
                                <p class="hero-subtitle">
                                    From Jaipur's royal forts to Rajasthan's golden deserts — we provide
                                    comfortable, safe, and affordable travel for every journey.
                                </p>
                                <div class="d-flex flex-wrap gap-3">
                                    <a href="#contact" class="btn-primary-custom">
                                        <i class="bi bi-telephone-fill"></i> Book Now
                                    </a>
                                    <a href="service.php" class="btn-outline-custom">
                                        <i class="bi bi-grid-fill"></i> Our Services
                                    </a>
                                </div>
                              
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 2 -->
            <div class="carousel-item hero-slide"
                style="background-image: url('assets/images/banner/desert-banner.png')">
                <div class="hero-slide-content">
                    <div class="container">
                        <div class="row">
                            <div class="col-12 col-lg-8">
                                <div class="hero-badge">
                                    <i class="bi bi-map-fill me-1"></i> All Over India
                                </div>
                                <h1 class="hero-title">
                                    Rajasthan's Desert<br><em>Awaits Your Journey</em>
                                </h1>
                                <p class="hero-subtitle">
                                    Jaipur to Jaisalmer — ride through golden dunes and ancient forts
                                    with our expert drivers who know every road.
                                </p>
                                <div class="d-flex flex-wrap gap-3">
                                    <a href="#contact" class="btn-primary-custom">
                                        <i class="bi bi-calendar-check-fill"></i> Plan Your Trip
                                    </a>
                                    <a href="#routes" class="btn-outline-custom">
                                        <i class="bi bi-signpost-2-fill"></i> View Routes
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 3 -->
            <div class="carousel-item hero-slide"
                style="background-image: url('assets/images/banner/car-banner.png')">
                <div class="hero-slide-content">
                    <div class="container">
                        <div class="row">
                            <div class="col-12 col-lg-8">
                                <div class="hero-badge">
                                    <i class="bi bi-car-front-fill me-1"></i> Premium Fleet
                                </div>
                                <h1 class="hero-title">
                                    Comfortable Cars<br>for <em>Every Journey</em>
                                </h1>
                                <p class="hero-subtitle">
                                    Sedan, SUV, Innova Crysta or Tempo Traveller — pick the vehicle
                                    that suits your group, travel safe and arrive refreshed.
                                </p>
                                <div class="d-flex flex-wrap gap-3">
                                    <a href="#fleet" class="btn-primary-custom">
                                        <i class="bi bi-truck-front-fill"></i> View Our Fleet
                                    </a>
                                    <a href="tel:+91<?= SITE_PHONE_1 ?>" class="btn-outline-custom">
                                        <i class="bi bi-telephone-fill"></i> Call Now
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 4 -->
            <div class="carousel-item hero-slide"
                style="background-image: url('assets/images/banner/jaipur-banner.png')">
                <div class="hero-slide-content">
                    <div class="container">
                        <div class="row">
                            <div class="col-12 col-lg-8">
                                <div class="hero-badge">
                                    <i class="bi bi-briefcase-fill me-1"></i> Tour Packages
                                </div>
                                <h1 class="hero-title">
                                    Unforgettable Tours<br><em>Across India</em>
                                </h1>
                                <p class="hero-subtitle">
                                    Let us handle your entire trip — from hotel bookings to sightseeing.
                                    Custom packages for families, couples, and corporate groups.
                                </p>
                                <div class="d-flex flex-wrap gap-3">
                                    <a href="service.php" class="btn-primary-custom">
                                        <i class="bi bi-arrow-right-circle-fill"></i> Explore Packages
                                    </a>
                                    <a href="#about" class="btn-outline-custom">
                                        <i class="bi bi-info-circle-fill"></i> About Us
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div><!-- /carousel-inner -->

        <!-- Controls -->
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev" aria-label="Previous slide">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next" aria-label="Next slide">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
        </button>


    </div>
</section>
<!-- /HERO -->


<!-- ══════════════════════════════════════════════
     ABOUT US SECTION
══════════════════════════════════════════════ -->
<section id="about" class="section-pad">
    <div class="container">
        <div class="row align-items-center g-5">

            <!-- Image Column -->
            <div class="col-12 col-lg-6 fade-up">
                <div class="about-img-wrap" style="padding: 0 28px 28px 0;">
                    <div class="about-badge-float">
                        <span class="num" data-counter data-target="15" data-suffix="+">15+</span>
                        <span class="lbl">Years of<br>Excellence</span>
                    </div>
                    <div class="about-img-main">
                        <img src="assets/images/banner/desert-banner.png"
                            alt="Tanu Manu Tour N Travels team in Jaipur"
                            width="1328" height="490"
                            loading="lazy">
                    </div>
                    <div class="about-img-accent">
                        <img src="assets/images/Taxi-Routes/Udaipur-960x495.jpg"
                            alt="Udaipur — one of our popular destinations"
                            width="960" height="495"
                            loading="lazy">
                    </div>
                </div>
            </div>

            <!-- Text Column -->
            <div class="col-12 col-lg-6 fade-up delay-2">
                <div class="badge-label">
                    <i class="bi bi-award-fill me-1"></i> About Us
                </div>
                <h2 class="section-title">
                    Your Trusted <span>Travel Partner</span> in Rajasthan
                </h2>
                <p class="text-muted mb-3" style="font-size:0.95rem;line-height:1.8">
                    <strong>Tanu Manu Tour N Travels</strong> was founded with a simple mission — to make
                    travel across India as comfortable, safe, and affordable as possible. Based in the
                    heart of Rajasthan, we have been serving thousands of happy travellers since 2010.
                </p>
                <p class="text-muted mb-4" style="font-size:0.95rem;line-height:1.8">
                    From local city rides to long-distance intercity taxi services, from curated tour
                    packages to group tempo traveller bookings — we are a one-stop solution for all your
                    travel needs. Our drivers are experienced, our vehicles are well-maintained, and our
                    service is always personalised.
                </p>

                <div class="about-features">
                    <div class="about-feature-item">
                        <i class="bi bi-shield-check-fill"></i>
                        <div>
                            <strong>Fully Verified Drivers</strong>
                            <span>Background-checked, trained professionals</span>
                        </div>
                    </div>                   
                    <div class="about-feature-item">
                        <i class="bi bi-clock-fill"></i>
                        <div>
                            <strong>24/7 Availability</strong>
                            <span>Always reachable, day or night</span>
                        </div>
                    </div>                   
                </div>

                <div class="mt-4 d-flex flex-wrap gap-3">
                    <a href="#contact" class="btn-primary-custom">
                        <i class="bi bi-telephone-fill"></i> Book a Ride
                    </a>
                    <a href="service.php" class="btn-accent">
                        <i class="bi bi-arrow-right-circle-fill"></i> Our Services
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>
<!-- /ABOUT -->


<!-- ══════════════════════════════════════════════
     SERVICES SECTION
══════════════════════════════════════════════ -->
<section id="services" class="section-pad">
    <div class="container">
        <div class="text-center mb-2 fade-up">
            <div class="badge-label" style="background:rgba(245,166,35,0.15);border:1px solid var(--gold);color:var(--gold)">
                <i class="bi bi-grid-3x3-gap-fill me-1"></i> What We Offer
            </div>
        </div>
        <div class="text-center fade-up delay-1">
            <h2 class="section-title" style="color:#fff">
                Our <span style="color:var(--gold)">Services</span>
            </h2>
            <p class="section-subtitle">
                From city rides to all-India adventures — explore our full range of travel services
                tailored to suit every budget and need.
            </p>
        </div>

        <div class="row g-4">
            <?php foreach (array_slice($services, 0, 6) as $i => $s): ?>
                <div class="col-12 col-sm-6 col-lg-4 fade-up delay-<?= min($i + 1, 5) ?>">
                    <div class="service-card">
                        <div class="service-icon-wrap">
                            <i class="bi <?= $s['icon'] ?>"></i>
                        </div>
                        <h4><?= htmlspecialchars($s['title']) ?></h4>
                        <p><?= htmlspecialchars($s['desc']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-5 fade-up">
            <a href="service.php" class="btn-primary-custom">
                <i class="bi bi-arrow-right-circle-fill"></i> View All Services
            </a>
        </div>
    </div>
</section>
<!-- /SERVICES -->


<!-- ══════════════════════════════════════════════
     POPULAR ROUTES SECTION
══════════════════════════════════════════════ -->
<section id="routes" class="section-pad">
    <div class="container">
        <div class="text-center mb-2 fade-up">
            <div class="badge-label">
                <i class="bi bi-signpost-2-fill me-1"></i> Popular Routes
            </div>
        </div>
        <div class="text-center fade-up delay-1">
            <h2 class="section-title">
                Most Booked <span>Taxi Routes</span>
            </h2>
            <p class="section-subtitle">
                Fast, comfortable, and reliable taxi services on the most popular routes from Jaipur.
                Call us or book online to confirm your seat.
            </p>
        </div>

        <!-- Routes Carousel (mobile) / Grid (desktop) -->
        <div class="row g-4">
            <?php foreach ($routes as $i => $r): ?>
                <div class="col-12 col-sm-6 col-xl-3 fade-up delay-<?= min($i + 1, 5) ?>">
                    <div class="route-card">
                        <div class="route-img-wrap">
                            <img src="<?= $r['img'] ?>"
                                alt="<?= $r['from'] ?> to <?= $r['to'] ?> taxi route"
                                width="960" height="495"
                                loading="lazy">
                            <div class="route-overlay"></div>
                            <div class="route-city-badge"><?= htmlspecialchars($r['to']) ?></div>
                        </div>
                        <div class="route-body">
                            <div class="route-title">
                                <i class="bi bi-arrow-right-circle-fill"></i>
                                <?= htmlspecialchars($r['from']) ?> &rarr; <?= htmlspecialchars($r['to']) ?>
                            </div>
                            <div class="route-meta">
                                <span><i class="bi bi-speedometer2"></i><?= $r['km'] ?></span>
                                <span><i class="bi bi-clock"></i><?= $r['time'] ?></span>
                                <span><i class="bi bi-signpost"></i><?= $r['via'] ?></span>
                            </div>
                            <a href="https://wa.me/91<?= SITE_WHATSAPP ?>?text=I+want+to+book+<?= urlencode($r['from'] . ' to ' . $r['to']) ?>+taxi"
                                class="btn-accent d-inline-flex" target="_blank" rel="noopener noreferrer">
                                <i class="bi bi-whatsapp me-1"></i> Book This Route
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<!-- /ROUTES -->


<!-- ══════════════════════════════════════════════
     FLEET SECTION
══════════════════════════════════════════════ -->
<section id="fleet" class="section-pad">
    <div class="container">
        <div class="text-center mb-2 fade-up">
            <div class="badge-label" style="background:rgba(245,166,35,0.15);border:1px solid var(--gold);color:var(--gold)">
                <i class="bi bi-truck-front-fill me-1"></i> Our Fleet
            </div>
        </div>
        <div class="text-center fade-up delay-1">
            <h2 class="section-title" style="color:#fff">
                Choose Your <span style="color:var(--gold)">Vehicle</span>
            </h2>
            <p class="section-subtitle" style="color:rgba(255,255,255,0.6)">
                We maintain a diverse fleet of well-serviced vehicles to cater to every group size and travel style.
            </p>
        </div>

        <!-- Fleet Carousel -->
        <div id="fleetCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000">
            <div class="carousel-inner">
                <?php
                $chunks = array_chunk($fleet, 3);
                foreach ($chunks as $ci => $chunk): ?>
                    <div class="carousel-item <?= $ci === 0 ? 'active' : '' ?>">
                        <div class="row g-4">
                            <?php foreach ($chunk as $f): ?>
                                <div class="col-12 col-md-6 col-lg-4">
                                    <div class="fleet-card">
                                        <div class="fleet-img-wrap">
                                            <img src="<?= htmlspecialchars($f['img']) ?>"
                                                alt="<?= htmlspecialchars($f['name']) ?> available at Tanu Manu Tour N Travels"
                                                loading="lazy">
                                        </div>
                                        <div class="fleet-body">
                                            <div class="fleet-name"><?= htmlspecialchars($f['name']) ?></div>
                                            <p class="fleet-desc"><?= htmlspecialchars($f['desc']) ?></p>
                                            <div class="fleet-features">
                                                <?php foreach ($f['tags'] as $t): ?>
                                                    <span class="fleet-tag"><i class="bi bi-check2 me-1"></i><?= htmlspecialchars($t) ?></span>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#fleetCarousel" data-bs-slide="prev" aria-label="Previous">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#fleetCarousel" data-bs-slide="next" aria-label="Next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>

        <div class="text-center mt-5 fade-up">
            <a href="#contact" class="btn-primary-custom">
                <i class="bi bi-calendar-check-fill"></i> Book a Vehicle
            </a>
        </div>
    </div>
</section>
<!-- /FLEET -->


<!-- ══════════════════════════════════════════════
     WHY CHOOSE US
══════════════════════════════════════════════ -->
<section id="why" class="section-pad">
    <div class="container">
        <div class="text-center mb-2 fade-up">
            <div class="badge-label">
                <i class="bi bi-patch-check-fill me-1"></i> Why Choose Us
            </div>
        </div>
        <div class="text-center fade-up delay-1">
            <h2 class="section-title">
                Why Thousands Choose <span>Tanu Manu</span>
            </h2>
            <p class="section-subtitle">
                We don't just offer rides — we offer peace of mind, reliability, and an unforgettable travel experience.
            </p>
        </div>

        <div class="why-grid fade-up delay-2">
            <?php foreach ($whyUs as $w): ?>
                <div class="why-card">
                    <div class="why-icon" aria-hidden="true">
                        <i class="bi <?= $w['icon'] ?>"></i>
                    </div>
                    <h4><?= htmlspecialchars($w['title']) ?></h4>
                    <p><?= htmlspecialchars($w['desc']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<!-- /WHY -->


<!-- ══════════════════════════════════════════════
     TESTIMONIALS
══════════════════════════════════════════════ -->
<section id="testimonials" class="section-pad">
    <div class="container">
        <div class="text-center mb-2 fade-up">
            <div class="badge-label">
                <i class="bi bi-chat-quote-fill me-1"></i> Testimonials
            </div>
        </div>
        <div class="text-center fade-up delay-1">
            <h2 class="section-title">
                What Our <span>Travellers Say</span>
            </h2>
            <p class="section-subtitle">
                Real experiences from real customers who trusted us with their journeys.
            </p>
        </div>

        <!-- Testimonials Carousel -->
        <div id="testimonialsCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
            <div class="carousel-inner">
                <?php
                $tChunks = array_chunk($testimonials, 3);
                foreach ($tChunks as $ti => $tChunk): ?>
                    <div class="carousel-item <?= $ti === 0 ? 'active' : '' ?>">
                        <div class="row g-4">
                            <?php foreach ($tChunk as $t): ?>
                                <div class="col-12 col-md-6 col-lg-4">
                                    <div class="testimonial-card">
                                        <div class="quote-icon" aria-hidden="true">&ldquo;</div>
                                        <div class="stars" aria-label="<?= $t['rating'] ?> out of 5 stars">
                                            <?php for ($s = 0; $s < $t['rating']; $s++): ?>
                                                <i class="bi bi-star-fill"></i>
                                            <?php endfor; ?>
                                        </div>
                                        <p class="testimonial-text"><?= htmlspecialchars($t['text']) ?></p>
                                        <div class="testimonial-author">
                                            <div class="author-avatar" aria-hidden="true">
                                                <?= strtoupper(substr($t['name'], 0, 1)) ?>
                                            </div>
                                            <div>
                                                <span class="author-name"><?= htmlspecialchars($t['name']) ?></span>
                                                <span class="author-location">
                                                    <i class="bi bi-geo-alt-fill" style="color:var(--primary)"></i>
                                                    <?= htmlspecialchars($t['location']) ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#testimonialsCarousel" data-bs-slide="prev" aria-label="Previous">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#testimonialsCarousel" data-bs-slide="next" aria-label="Next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
    </div>
</section>
<!-- /TESTIMONIALS -->


<!-- ══════════════════════════════════════════════
     CONTACT / BOOKING SECTION
══════════════════════════════════════════════ -->
<section id="contact" class="section-pad">
    <div class="container">
        <div class="text-center mb-2 fade-up">
            <div class="badge-label" style="background:rgba(245,166,35,0.15);border:1px solid var(--gold);color:var(--gold)">
                <i class="bi bi-calendar-check-fill me-1"></i> Book Your Ride
            </div>
        </div>
        <div class="text-center fade-up delay-1">
            <h2 class="section-title" style="color:#fff">
                Get in <span style="color:var(--gold)">Touch</span> With Us
            </h2>
            <p class="section-subtitle" style="color:rgba(255,255,255,0.6)">
                Ready to travel? Fill the form below or call us directly — we'll get back to you within minutes.
            </p>
        </div>

        <div class="row g-4 g-lg-5">

            <!-- Contact Info -->
            <div class="col-12 col-lg-5 fade-up delay-1">
                <div class="contact-info-box">
                    <h3>Contact Information</h3>
                    <p>We're always ready to help you plan your perfect journey.</p>

                    <div class="contact-item">
                        <div class="contact-icon"><i class="bi bi-telephone-fill"></i></div>
                        <div class="contact-detail">
                            <strong>Phone / WhatsApp</strong>
                            <a href="tel:+91<?= SITE_PHONE_1 ?>">+91 <?= SITE_PHONE_1 ?></a><br>
                            <a href="tel:+91<?= SITE_PHONE_2 ?>">+91 <?= SITE_PHONE_2 ?></a>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-icon"><i class="bi bi-envelope-fill"></i></div>
                        <div class="contact-detail">
                            <strong>Email Address</strong>
                            <a href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-icon"><i class="bi bi-geo-alt-fill"></i></div>
                        <div class="contact-detail">
                            <strong>Our Location</strong>
                            <span><?= SITE_ADDRESS ?></span>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-icon"><i class="bi bi-clock-fill"></i></div>
                        <div class="contact-detail">
                            <strong>Working Hours</strong>
                            <span>24 Hours, 7 Days a Week</span>
                        </div>
                    </div>

                    <div class="social-links" style="margin-top:28px">
                        <a href="<?= SOCIAL_FACEBOOK ?>" class="social-link" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                        <a href="<?= SOCIAL_INSTAGRAM ?>" class="social-link" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                        <a href="<?= SOCIAL_TWITTER ?>" class="social-link" target="_blank" rel="noopener noreferrer" aria-label="Twitter"><i class="bi bi-twitter-x"></i></a>
                        <a href="https://wa.me/91<?= SITE_WHATSAPP ?>" class="social-link" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                    </div>
                </div>
            </div>

            <!-- Booking Form -->
            <div class="col-12 col-lg-7 fade-up delay-2">
                <div class="contact-form-box">
                    <h3>Book Your Trip</h3>
                    <p>Fill in the details and our team will contact you shortly.</p>

                    <?php
                    // Handle form submission
                    $formSuccess = false;
                    $formError   = false;

                    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['booking_submit'])) {
                        $name    = trim(strip_tags($_POST['name']    ?? ''));
                        $phone   = trim(strip_tags($_POST['phone']   ?? ''));
                        $email   = trim(strip_tags($_POST['email']   ?? ''));
                        $from    = trim(strip_tags($_POST['from']    ?? ''));
                        $to      = trim(strip_tags($_POST['to']      ?? ''));
                        $date    = trim(strip_tags($_POST['date']    ?? ''));
                        $vehicle = trim(strip_tags($_POST['vehicle'] ?? ''));
                        $message = trim(strip_tags($_POST['message'] ?? ''));

                        if (!$name) $formError = true;
                        if (!$phone || !tmt_is_valid_phone($phone)) $formError = true;
                        if (!$from) $formError = true;
                        if (!$to) $formError = true;
                        if ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) $formError = true;

                        if (!$formError) {
                            $formSuccess = tmt_send_enquiry_fields('Homepage', [
                                'Name'    => $name,
                                'Phone'   => $phone,
                                'Email'   => $email,
                                'From'    => $from,
                                'To'      => $to,
                                'Date'    => $date,
                                'Vehicle' => $vehicle,
                                'Message' => $message,
                            ]);
                        } else {
                            $formSuccess = false;
                        }
                    }
                    ?>

                    <?php if ($formSuccess): ?>
                        <div class="alert-success-custom">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            <strong>Thank you!</strong> Your booking request has been sent. We will contact you within the next 30 minutes.
                        </div>
                    <?php endif; ?>

                    <?php if ($formError): ?>
                        <div class="alert-error-custom">
                            <i class="bi bi-exclamation-circle-fill me-2"></i>
                            Please fill in all required fields (Name, Phone, From & To locations).
                        </div>
                    <?php endif; ?>

                    <form id="bookingForm" action="index.php#contact" method="POST" novalidate>
                        <div class="row g-3">

                            <div class="col-12 col-sm-6">
                                <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                                <input type="text" id="name" name="name" class="form-control"
                                    placeholder="Your full name" required
                                    value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
                                <div class="invalid-feedback">Please enter your name.</div>
                            </div>

                            <div class="col-12 col-sm-6">
                                <label for="phone" class="form-label">Phone Number <span class="text-danger">*</span></label>
                                <input type="tel" id="phone" name="phone" class="form-control"
                                    placeholder="+91 XXXXX XXXXX" required
                                    pattern="[0-9+\s\-()]{8,15}"
                                    value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                                <div class="invalid-feedback">Please enter a valid phone number.</div>
                            </div>

                            <div class="col-12">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" id="email" name="email" class="form-control"
                                    placeholder="your@email.com"
                                    value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                            </div>

                            <div class="col-12 col-sm-6">
                                <label for="from" class="form-label">Pickup Location <span class="text-danger">*</span></label>
                                <input type="text" id="from" name="from" class="form-control"
                                    placeholder="Jaipur" required
                                    value="<?= htmlspecialchars($_POST['from'] ?? '') ?>">
                                <div class="invalid-feedback">Please enter pickup location.</div>
                            </div>

                            <div class="col-12 col-sm-6">
                                <label for="to" class="form-label">Drop Location <span class="text-danger">*</span></label>
                                <input type="text" id="to" name="to" class="form-control"
                                    placeholder="Udaipur, Delhi, Mumbai..." required
                                    value="<?= htmlspecialchars($_POST['to'] ?? '') ?>">
                                <div class="invalid-feedback">Please enter drop location.</div>
                            </div>

                            <div class="col-12 col-sm-6">
                                <label for="date" class="form-label">Travel Date</label>
                                <input type="date" id="date" name="date" class="form-control"
                                    min="<?= date('Y-m-d') ?>"
                                    value="<?= htmlspecialchars($_POST['date'] ?? '') ?>">
                            </div>

                            <div class="col-12 col-sm-6">
                                <label for="vehicle" class="form-label">Preferred Vehicle</label>
                                <select id="vehicle" name="vehicle" class="form-select">
                                    <option value="">-- Select Vehicle --</option>
                                    <option <?= (($_POST['vehicle'] ?? '') === 'Sedan') ? 'selected' : '' ?>>Sedan (Dzire / Etios)</option>
                                    <option <?= (($_POST['vehicle'] ?? '') === 'SUV') ? 'selected' : '' ?>>SUV / MUV (Innova)</option>
                                    <option <?= (($_POST['vehicle'] ?? '') === 'Innova Crysta') ? 'selected' : '' ?>>Innova Crysta (Premium)</option>
                                    <option <?= (($_POST['vehicle'] ?? '') === 'Tempo 12') ? 'selected' : '' ?>>12-Seater Tempo Traveller</option>
                                    <option <?= (($_POST['vehicle'] ?? '') === 'Tempo 17') ? 'selected' : '' ?>>17-Seater Tempo Traveller</option>
                                </select>
                            </div>

                            <div class="col-12">
                                <label for="message" class="form-label">Additional Requirements</label>
                                <textarea id="message" name="message" class="form-control"
                                    placeholder="Any specific requirements, stopovers, or questions..."><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
                            </div>

                            <div class="col-12">
                                <button type="submit" name="booking_submit" class="form-submit-btn">
                                    <i class="bi bi-send-fill"></i> Send Booking Request
                                </button>
                            </div>

                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- /CONTACT -->


<?php require_once 'includes/footer.php'; ?>