<?php
/* ============================================================
   TANU MANU TOUR N TRAVELS — Services Page (service.php)
   ============================================================ */
require_once 'includes/config.php';

$metaTitle       = 'Our Services | Car Rental, Taxi & Tour Packages — Tanu Manu Tour N Travels';
$metaDescription = 'Explore the complete range of travel services offered by Tanu Manu Tour N Travels — car rental, taxi services (Jaipur to Delhi, Udaipur, Mumbai, Jaisalmer), tour packages, tempo traveller & more.';
$metaKeywords    = 'car rental Jaipur, taxi Jaipur to Delhi, tour packages Rajasthan, Jaipur Udaipur taxi, Jaipur Jaisalmer cab, tempo traveller Jaipur, travel agent Rajasthan';

require_once 'includes/header.php';

// Service ID slugs for anchor links
$serviceSlugs = [
    'car-rental',
    'travel-agents',
    'tour-operators',
    'tour-packages',
    'domestic-travel',
    'resort-adventure',
    'jaipur-udaipur',
    'jaipur-delhi',
    'jaipur-mumbai',
    'jaipur-jaisalmer'
];
?>

<!-- Page Hero -->
<section class="page-hero" aria-label="Services Page Header">
    <div class="container position-relative">
        <div class="badge-label mb-3" style="background:rgba(245,166,35,0.15);border:1px solid var(--gold);color:var(--gold)">
            <i class="bi bi-grid-3x3-gap-fill me-1"></i> What We Offer
        </div>
        <h1>Our Travel Services</h1>
        <p class="mb-4">Complete travel solutions across Rajasthan and all of India</p>
        <nav aria-label="Breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Services</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Services Intro -->
<section class="section-pad-sm" style="background:var(--light)">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-12 col-md-8">
                <h2 class="section-title mb-2" style="font-size:1.7rem">
                    Trusted Travel Services <span>Since 2010</span>
                </h2>
                <p class="text-muted mb-0" style="font-size:0.95rem;line-height:1.8">
                    From local city rides to cross-country journeys, from curated group tours to premium car rentals —
                    <strong>Tanu Manu Tour N Travels</strong> has been the first choice of thousands of travellers.
                    We serve individuals, families, corporate groups, and tour parties with equal dedication.
                </p>
            </div>
            <div class="col-12 col-md-4 text-md-end">
                <a href="#contact-service" class="btn-primary-custom me-3">
                    <i class="bi bi-telephone-fill"></i> Call Now
                </a>
                <a href="index.php#contact" class="btn-accent">
                    <i class="bi bi-calendar-check-fill"></i> Book
                </a>
            </div>
        </div>
    </div>
</section>

<!-- All Services -->
<section class="section-pad" style="background:var(--white)">
    <div class="container">

        <?php foreach ($services as $idx => $s):
            $slug = $serviceSlugs[$idx] ?? 'service-' . $idx;
            $isEven = $idx % 2 === 0;
        ?>
            <!-- Service Item: <?= $s['title'] ?> -->
            <div id="<?= $slug ?>" class="row align-items-center g-4 g-lg-5 mb-5 pb-5
         <?= $idx < count($services) - 1 ? 'border-bottom' : '' ?> fade-up">

                <!-- Image -->
                <div class="col-12 col-lg-5 <?= $isEven ? 'order-lg-1' : 'order-lg-2' ?>">
                    <div style="border-radius:var(--radius-lg);overflow:hidden;box-shadow:var(--shadow-lg)">
                        <img src="<?= htmlspecialchars($s['img']) ?>"
                            alt="<?= htmlspecialchars($s['title']) ?> — Tanu Manu Tour N Travels"
                            style="width:100%;height:280px;object-fit:cover"
                            loading="lazy">
                    </div>
                </div>

                <!-- Text -->
                <div class="col-12 col-lg-7 <?= $isEven ? 'order-lg-2' : 'order-lg-1' ?>">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div style="width:52px;height:52px;background:linear-gradient(135deg,var(--primary),var(--gold));
                      border-radius:50%;display:flex;align-items:center;justify-content:center;
                      font-size:1.4rem;color:#fff;flex-shrink:0">
                            <i class="bi <?= $s['icon'] ?>"></i>
                        </div>
                        <span class="badge-label mb-0"><?= htmlspecialchars($s['title']) ?></span>
                    </div>

                    <h2 style="font-size:1.7rem;font-weight:800;color:var(--dark);margin-bottom:14px">
                        <?= htmlspecialchars($s['title']) ?>
                    </h2>
                    <p style="font-size:0.95rem;color:var(--text-muted);line-height:1.8;margin-bottom:20px">
                        <?= htmlspecialchars($s['desc']) ?>
                    </p>

                    <ul style="list-style:none;padding:0;margin-bottom:28px">
                        <?php
                        $bullets = [
                            ['Professional, licensed drivers', 'Comfortable & AC vehicles', '24/7 availability'],
                            ['Custom itineraries', 'Budget & luxury options', 'All-India coverage'],
                            ['End-to-end management', 'Real-time trip support', 'Expert local guides'],
                            ['Heritage & adventure packages', 'Family & group deals', 'Flexible customisation'],
                            ['All states covered', 'Flight & train integration', 'Hotel bookings included'],
                            ['Adventure camps', 'Desert glamping', 'Wildlife safari resorts'],
                            ['Comfortable AC cabs', 'Experienced drivers', 'Jaipur–Udaipur route experts'],
                            ['Express & relaxed options', 'Clean, maintained vehicles', 'Jaipur–Delhi specialists'],
                            ['Long-distance experts', 'Premium vehicles', 'Multiple stopovers available'],
                            ['Desert route specialists', 'Jaisalmer sightseeing tips', 'Night travel options'],
                        ];
                        $b = $bullets[$idx] ?? $bullets[0];
                        foreach ($b as $point): ?>
                            <li style="display:flex;align-items:center;gap:10px;margin-bottom:8px;font-size:0.9rem;color:var(--text)">
                                <i class="bi bi-check-circle-fill" style="color:var(--accent);flex-shrink:0"></i>
                                <?= htmlspecialchars($point) ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <div class="d-flex flex-wrap gap-3">
                        <a href="index.php#contact" class="btn-primary-custom">
                            <i class="bi bi-calendar-check-fill"></i> Book This Service
                        </a>
                        <a href="https://wa.me/91<?= SITE_WHATSAPP ?>?text=I+am+interested+in+<?= urlencode($s['title']) ?>"
                            class="btn-accent" target="_blank" rel="noopener noreferrer">
                            <i class="bi bi-whatsapp"></i> WhatsApp Us
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

    </div>
</section>

<!-- Contact CTA -->
<section id="contact-service" class="section-pad-sm"
    style="background:linear-gradient(135deg,var(--dark),var(--dark-soft))">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-12 col-md-8">
                <div class="badge-label mb-3" style="background:rgba(245,166,35,0.15);border:1px solid var(--gold);color:var(--gold)">
                    <i class="bi bi-telephone-fill me-1"></i> Get in Touch
                </div>
                <h2 style="color:#fff;font-size:1.9rem;font-weight:800;margin-bottom:10px">
                    Ready to Plan Your Journey?
                </h2>
                <p style="color:rgba(255,255,255,0.65);font-size:0.95rem;margin:0">
                    Call us or send a WhatsApp message — our team will plan the perfect trip for you.
                </p>
            </div>
            <div class="col-12 col-md-4 text-md-end d-flex flex-wrap gap-3 justify-content-md-end">
                <a href="tel:+91<?= SITE_PHONE_1 ?>" class="btn-primary-custom">
                    <i class="bi bi-telephone-fill"></i> +91 <?= SITE_PHONE_1 ?>
                </a>
                <a href="https://wa.me/91<?= SITE_WHATSAPP ?>"
                    class="btn-outline-custom" target="_blank" rel="noopener noreferrer">
                    <i class="bi bi-whatsapp"></i> WhatsApp
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>