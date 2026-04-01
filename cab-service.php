<?php
/* ============================================================
   TANU MANU TOUR N TRAVELS — Cab Service Page (cab-service.php)
   ============================================================ */
require_once 'includes/config.php';
require_once 'includes/send_mail.php';

$metaTitle       = 'Cab Service in Jaipur | Innova, Crysta, Ertiga, Dzire, Aura, Etios — ' . SITE_NAME;
$metaDescription = 'Book cab service in Jaipur with Tanu Manu Tour N Travels. Choose Innova, Innova Crysta, Ertiga, Dzire, Aura, Etios for local, outstation and tour travel. Quick enquiry form and fast response.';
$metaKeywords    = 'cab service Jaipur, innova taxi Jaipur, innova crysta rental Jaipur, ertiga taxi Jaipur, dzire taxi Jaipur, aura taxi Jaipur, etios taxi Jaipur, outstation cab Jaipur';

// Handle enquiry form submission
$formSuccess = false;
$formError   = false;
$errors      = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cab_submit'])) {
  $name    = trim(strip_tags($_POST['name'] ?? ''));
  $phone   = trim(strip_tags($_POST['phone'] ?? ''));

  if (!$name)  $errors[] = 'Name is required.';
  if (!$phone) $errors[] = 'Phone number is required.';
  if ($phone && !tmt_is_valid_phone($phone)) $errors[] = 'Invalid phone number.';

  if (empty($errors)) {
    $formSuccess = tmt_send_enquiry('Cab Service', $name, $phone);
  } else {
    $formError = true;
  }
}

$cabFleet = [
  ['name' => 'Innova',         'tag' => 'SUV / MUV',  'seats' => '6–7 Seater', 'img' => 'assets/images/vehicle/Innova.png',      'highlights' => ['AC', 'Outstation', 'Family trips']],
  ['name' => 'Innova Crysta',  'tag' => 'Premium',    'seats' => '6–7 Seater', 'img' => 'assets/images/vehicle/Innova-Crysta-728x482.avif','highlights' => ['Premium comfort', 'Long drives', 'Spacious']],
  ['name' => 'Ertiga',         'tag' => 'MUV',        'seats' => '6–7 Seater', 'img' => 'assets/images/vehicle/SUV-MUV-360x240.avif',      'highlights' => ['Budget friendly', 'Group travel', 'Good luggage']],
  ['name' => 'Dzire',          'tag' => 'Sedan',      'seats' => '4 Seater',   'img' => 'assets/images/vehicle/SEDAN-CARS-600x337.avif',   'highlights' => ['City rides', 'Airport pickup', 'Best value']],
  ['name' => 'Aura',           'tag' => 'Sedan',      'seats' => '4 Seater',   'img' => 'assets/images/vehicle/Aura.png',   'highlights' => ['Comfort', 'Clean interior', 'Smooth ride']],
  ['name' => 'Etios',          'tag' => 'Sedan',      'seats' => '4 Seater',   'img' => 'assets/images/vehicle/Etios.png',   'highlights' => ['Reliable', 'Outstation', 'Comfortable']],
];

require_once 'includes/header.php';
?>

<!-- Hero Banner with Enquiry Form -->
<section class="hero-slide service-hero" style="background-image:url('assets/images/banner/car-banner.png')" aria-label="Cab Service Banner">
  <div class="hero-slide-content">
    <div class="container">
      <div class="row align-items-center g-4 g-lg-5">
        <!-- Left Content -->
        <div class="col-12 col-lg-7">
          <div class="hero-badge">
            <i class="bi bi-car-front-fill me-1"></i> Cab Service
          </div>
          <h1 class="hero-title">Affordable Cab Service | Easy <em>Taxi Booking</em></h1>
        </div>

        <!-- Right Form -->
        <div class="col-12 col-lg-5">
          <div class="contact-form-box" style="background:rgba(255,255,255,0.95);border-radius:var(--radius-lg);box-shadow:var(--shadow-lg);padding:18px">
            <h3 style="color:var(--dark);font-size:1.15rem;margin-bottom:6px">Quick Enquiry</h3>
            <p style="color:var(--text-muted);font-size:0.86rem;margin-bottom:12px">Name aur phone number fill karein — hum jaldi call back karenge.</p>

            <?php if ($formSuccess): ?>
              <div class="alert-success-custom">
                <i class="bi bi-check-circle-fill me-2"></i>
                <strong>Thank you!</strong> Your enquiry has been sent. We will contact you soon.
              </div>
            <?php endif; ?>

            <?php if ($formError): ?>
              <div class="alert-error-custom">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <strong>Please fix the following:</strong>
                <ul class="mb-0 mt-1 ps-3">
                  <?php foreach ($errors as $e): ?>
                    <li><?= htmlspecialchars($e) ?></li>
                  <?php endforeach; ?>
                </ul>
              </div>
            <?php endif; ?>

            <form action="cab-service.php#enquiry" method="POST" novalidate id="enquiry">
              <div class="row g-2">
                <div class="col-12 col-sm-6">
                  <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                  <input type="text" id="name" name="name" class="form-control" required
                         placeholder="Your full name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
                </div>
                <div class="col-12 col-sm-6">
                  <label for="phone" class="form-label">Phone <span class="text-danger">*</span></label>
                  <input type="tel" id="phone" name="phone" class="form-control" required
                         placeholder="+91 XXXXX XXXXX" pattern="[0-9+\s\-()]{8,15}"
                         value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                </div>
                <div class="col-12">
                  <button type="submit" name="cab_submit" class="form-submit-btn" style="padding:12px 16px;font-size:0.92rem">
                    <i class="bi bi-send-fill"></i> Send Enquiry
                  </button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Cab Cards -->
<section class="section-pad" style="background:var(--white)" aria-label="Cab Options">
  <div class="container">
    <div class="text-center mb-2 fade-up">
      <div class="badge-label">
        <i class="bi bi-truck-front-fill me-1"></i> Cab Options
      </div>
    </div>
    <div class="text-center fade-up delay-1">
      <h2 class="section-title">Available <span>Cabs</span></h2>
      <p class="section-subtitle">Select the right cab for your group size and comfort needs. We offer local, outstation and tour bookings.</p>
    </div>

    <div class="row g-4">
      <?php foreach ($cabFleet as $i => $c): ?>
        <div class="col-12 col-md-6 col-lg-4 fade-up delay-<?= min($i + 1, 5) ?>">
          <div class="service-card" style="height:100%;background:#fff;border:1px solid var(--border);box-shadow:var(--shadow)">
            <div style="border-radius:16px;overflow:hidden;margin-bottom:14px">
              <img src="<?= htmlspecialchars($c['img']) ?>"
                   alt="<?= htmlspecialchars($c['name']) ?> cab service in Jaipur"
                   width="800" height="450"
                   style="width:100%;height:180px;object-fit:cover"
                   loading="lazy">
            </div>
            <h4 style="margin-bottom:10px;color:var(--dark);font-size:1.25rem;font-weight:800;text-align:left">
              <?= htmlspecialchars($c['name']) ?>
            </h4>
            <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:12px">
              <span class="fleet-tag" style="background:rgba(232,84,10,0.08);border:1px solid rgba(232,84,10,0.18);color:var(--primary)">
                <?= htmlspecialchars($c['tag']) ?>
              </span>
              <span class="fleet-tag" style="background:rgba(0,180,200,0.08);border:1px solid rgba(0,180,200,0.18);color:var(--accent)">
                <?= htmlspecialchars($c['seats']) ?>
              </span>
            </div>
            <ul style="list-style:none;padding:0;margin:0">
              <?php foreach ($c['highlights'] as $h): ?>
                <li style="display:flex;align-items:center;gap:10px;margin-bottom:8px;font-size:0.92rem;color:var(--text)">
                  <?= htmlspecialchars($h) ?>
                </li>
              <?php endforeach; ?>
            </ul>
            <div class="mt-3 d-flex flex-wrap gap-2">
              <a class="btn-pill btn-pill-whatsapp"
                 href="https://wa.me/91<?= SITE_WHATSAPP ?>?text=I+want+to+book+<?= urlencode($c['name']) ?>+cab"
                 target="_blank" rel="noopener noreferrer" aria-label="WhatsApp for <?= htmlspecialchars($c['name']) ?>">
                <i class="bi bi-whatsapp"></i> WhatsApp
              </a>
              <a class="btn-pill btn-pill-call" href="tel:+91<?= SITE_PHONE_1 ?>" aria-label="Call now">
                <i class="bi bi-telephone-fill"></i> Call
              </a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- SEO Content -->
<section class="section-pad-sm" style="background:var(--light)" aria-label="Cab Service Details">
  <div class="container">
    <div class="row g-4">
      <div class="col-12 col-lg-7 fade-up">
        <h2 class="section-title mb-2" style="font-size:1.7rem;text-align:left">Cab Service <span>Jaipur</span> for Local & Outstation</h2>
        <p class="text-muted mb-0" style="font-size:0.95rem;line-height:1.9">
          We provide reliable cab service from Jaipur for sightseeing, airport pickup/drop, one-way and round-trip outstation travel.
          Our fleet includes sedan and SUV options like Dzire, Aura, Etios, Ertiga, Innova and Innova Crysta with professional drivers.
        </p>
      </div>
      <div class="col-12 col-lg-5 fade-up delay-2">
        <div style="background:#fff;border-radius:var(--radius-lg);padding:26px;box-shadow:var(--shadow)">
          <h3 style="font-size:1.05rem;font-weight:800;margin-bottom:12px">Why book with us</h3>
          <ul style="list-style:none;padding:0;margin:0">
            <li style="display:flex;gap:10px;margin-bottom:10px"><i class="bi bi-shield-check-fill" style="color:var(--primary)"></i><span>Verified drivers and well-maintained vehicles</span></li>
            <li style="display:flex;gap:10px;margin-bottom:10px"><i class="bi bi-clock-fill" style="color:var(--primary)"></i><span>Quick response on calls and WhatsApp</span></li>
            <li style="display:flex;gap:10px;margin-bottom:0"><i class="bi bi-geo-alt-fill" style="color:var(--primary)"></i><span>Jaipur local expertise + all-India routes</span></li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
