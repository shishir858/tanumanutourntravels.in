<?php
/* ============================================================
   TANU MANU TOUR N TRAVELS — Tempo Service Page (tempo-service.php)
   ============================================================ */
require_once 'includes/config.php';
require_once 'includes/send_mail.php';

$metaTitle       = 'Tempo Traveller Service | 9–26 Seater Booking — ' . SITE_NAME;
$metaDescription = 'Book Tempo Traveller service for tours, weddings, corporate trips and group travel. Choose 9, 10, 12, 14, 16, 17, 20, 26 seater tempos with AC and comfortable seating. Fast enquiry and support.';
$metaKeywords    = 'tempo traveller Jaipur, tempo service Jaipur, 12 seater tempo Jaipur, 17 seater tempo Jaipur, 26 seater tempo, group travel Rajasthan, tempo booking Jaipur';

// Handle enquiry form submission
$formSuccess = false;
$formError   = false;
$errors      = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tempo_submit'])) {
  $name    = trim(strip_tags($_POST['name'] ?? ''));
  $phone   = trim(strip_tags($_POST['phone'] ?? ''));

  if (!$name)  $errors[] = 'Name is required.';
  if (!$phone) $errors[] = 'Phone number is required.';
  if ($phone && !tmt_is_valid_phone($phone)) $errors[] = 'Invalid phone number.';

  if (empty($errors)) {
    $formSuccess = tmt_send_enquiry('Tempo Service', $name, $phone);
  } else {
    $formError = true;
  }
}

$tempoFleet = [
  ['name' => '9 Seater Tempo Traveller',  'seats' => '9 Seater',  'tag' => 'Compact Group', 'img' => 'assets/images/vehicle/17-Seater-Tempo-Traveller-648x400.jpg', 'highlights' => ['AC available', 'Tour & local', 'Comfort seats']],
  ['name' => '10 Seater Tempo Traveller', 'seats' => '10 Seater', 'tag' => 'Small Group',   'img' => 'assets/images/vehicle/17-Seater-Tempo-Traveller-648x400.jpg', 'highlights' => ['AC available', 'Good luggage', 'City + outstation']],
  ['name' => '12 Seater Tempo Traveller', 'seats' => '12 Seater', 'tag' => 'Popular',       'img' => 'assets/images/vehicle/12-Seater-Tempo-Traveller-874x667.jpg', 'highlights' => ['Most booked', 'Recliner seats', 'Ideal for tours']],
  ['name' => '14 Seater Tempo Traveller', 'seats' => '14 Seater', 'tag' => 'Mid Group',     'img' => 'assets/images/vehicle/17-Seater-Tempo-Traveller-648x400.jpg', 'highlights' => ['Comfortable', 'Events & tours', 'Spacious']],
  ['name' => '16 Seater Tempo Traveller', 'seats' => '16 Seater', 'tag' => 'Large Group',   'img' => 'assets/images/vehicle/17-Seater-Tempo-Traveller-648x400.jpg', 'highlights' => ['Group travel', 'Outstation', 'Music system*']],
  ['name' => '17 Seater Tempo Traveller', 'seats' => '17 Seater', 'tag' => 'Large Group',   'img' => 'assets/images/vehicle/17-Seater-Tempo-Traveller-648x400.jpg', 'highlights' => ['Spacious', 'Corporate trips', 'Tour packages']],
  ['name' => '20 Seater Tempo Traveller', 'seats' => '20 Seater', 'tag' => 'Big Group',     'img' => 'assets/images/vehicle/17-Seater-Tempo-Traveller-648x400.jpg', 'highlights' => ['Pilgrimage', 'Wedding guests', 'Team outings']],
  ['name' => '26 Seater Tempo Traveller', 'seats' => '26 Seater', 'tag' => 'Max Capacity',  'img' => 'assets/images/vehicle/17-Seater-Tempo-Traveller-648x400.jpg', 'highlights' => ['Large tours', 'Event transport', 'Best per-seat value']],
];

require_once 'includes/header.php';
?>

<!-- Hero Banner with Enquiry Form -->
<section class="hero-slide service-hero" style="background-image:url('assets/images/banner/tour-and-travel-banner.png')" aria-label="Tempo Traveller Banner">
  <div class="hero-slide-content">
    <div class="container">
      <div class="row align-items-center g-4 g-lg-5">
        <!-- Left Content -->
        <div class="col-12 col-lg-7">
          <div class="hero-badge">
            <i class="bi bi-bus-front-fill me-1"></i> Tempo Traveller Service
          </div>
          <h1 class="hero-title">Tempo Traveller Service<br><em>Booking</em></h1>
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

            <form action="tempo-service.php#enquiry" method="POST" novalidate id="enquiry">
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
                  <button type="submit" name="tempo_submit" class="form-submit-btn" style="padding:12px 16px;font-size:0.92rem">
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

<!-- Tempo Cards -->
<section class="section-pad" style="background:var(--white)" aria-label="Tempo Traveller Options">
  <div class="container">
    <div class="text-center mb-2 fade-up">
      <div class="badge-label">
        <i class="bi bi-bus-front-fill me-1"></i> Tempo Options
      </div>
    </div>
    <div class="text-center fade-up delay-1">
      <h2 class="section-title">Tempo Traveller <span>Fleet</span></h2>
      <p class="section-subtitle">Har group size ke liye tempo available — pick the right seater and send enquiry.</p>
    </div>

    <div class="row g-4">
      <?php foreach ($tempoFleet as $i => $t): ?>
        <div class="col-12 col-md-6 col-lg-4 fade-up delay-<?= min($i + 1, 5) ?>">
          <div class="service-card" style="height:100%;background:#fff;border:1px solid var(--border);box-shadow:var(--shadow)">
            <div style="border-radius:16px;overflow:hidden;margin-bottom:14px">
              <img src="<?= htmlspecialchars($t['img']) ?>"
                   alt="<?= htmlspecialchars($t['name']) ?> booking"
                   width="900" height="520"
                   style="width:100%;height:180px;object-fit:cover"
                   loading="lazy">
            </div>
            <h4 style="margin-bottom:10px;color:var(--dark);font-size:1.25rem;font-weight:800;text-align:left">
              <?= htmlspecialchars($t['name']) ?>
            </h4>
            <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:12px">
              <span class="fleet-tag" style="background:rgba(245,166,35,0.10);border:1px solid rgba(245,166,35,0.22);color:var(--gold)">
                <?= htmlspecialchars($t['tag']) ?>
              </span>
              <span class="fleet-tag" style="background:rgba(0,180,200,0.08);border:1px solid rgba(0,180,200,0.18);color:var(--accent)">
                <?= htmlspecialchars($t['seats']) ?>
              </span>
            </div>
            <ul style="list-style:none;padding:0;margin:0">
              <?php foreach ($t['highlights'] as $h): ?>
                <li style="display:flex;align-items:center;gap:10px;margin-bottom:8px;font-size:0.92rem;color:var(--text)">
                  <?= htmlspecialchars($h) ?>
                </li>
              <?php endforeach; ?>
            </ul>
            <div class="mt-3 d-flex flex-wrap gap-2">
              <a class="btn-pill btn-pill-whatsapp"
                 href="https://wa.me/91<?= SITE_WHATSAPP ?>?text=I+want+to+book+<?= urlencode($t['name']) ?>"
                 target="_blank" rel="noopener noreferrer" aria-label="WhatsApp for <?= htmlspecialchars($t['name']) ?>">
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
<section class="section-pad-sm" style="background:var(--light)" aria-label="Tempo Traveller Service Details">
  <div class="container">
    <div class="row g-4">
      <div class="col-12 col-lg-7 fade-up">
        <h2 class="section-title mb-2" style="font-size:1.7rem;text-align:left">Tempo Traveller Service for <span>Tour & Events</span></h2>
        <p class="text-muted mb-0" style="font-size:0.95rem;line-height:1.9">
          Tempo Traveller booking is best for group travel like Rajasthan tours, school/college trips, corporate outings, weddings,
          and pilgrimage routes. We provide comfortable seating, experienced drivers, and flexible itineraries for Jaipur and all-India travel.
        </p>
      </div>
      <div class="col-12 col-lg-5 fade-up delay-2">
        <div style="background:#fff;border-radius:var(--radius-lg);padding:26px;box-shadow:var(--shadow)">
          <h3 style="font-size:1.05rem;font-weight:800;margin-bottom:12px">Best for</h3>
          <ul style="list-style:none;padding:0;margin:0">
            <li style="display:flex;gap:10px;margin-bottom:10px"><i class="bi bi-people-fill" style="color:var(--primary)"></i><span>Family tours, friends & large groups</span></li>
            <li style="display:flex;gap:10px;margin-bottom:10px"><i class="bi bi-briefcase-fill" style="color:var(--primary)"></i><span>Corporate events and team travel</span></li>
            <li style="display:flex;gap:10px;margin-bottom:0"><i class="bi bi-heart-fill" style="color:var(--primary)"></i><span>Wedding guest transfers and functions</span></li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
