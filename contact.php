<?php
/* ============================================================
   TANU MANU TOUR N TRAVELS — Contact Page (contact.php)
   ============================================================ */
require_once 'includes/config.php';
require_once 'includes/send_mail.php';

$metaTitle       = 'Contact Us | Book a Taxi or Tour — Tanu Manu Tour N Travels';
$metaDescription = 'Contact Tanu Manu Tour N Travels for car rental, taxi booking, and tour packages. Call +91 9784413267 or fill our online form. Based in Teetriya, Rajasthan.';

// Handle form submission
$formSuccess = false;
$formError   = false;
$errors      = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {
  $name    = trim(strip_tags($_POST['name']    ?? ''));
  $phone   = trim(strip_tags($_POST['phone']   ?? ''));
  $email   = trim(strip_tags($_POST['email']   ?? ''));
  $subject = trim(strip_tags($_POST['subject'] ?? ''));
  $message = trim(strip_tags($_POST['message'] ?? ''));

  if (!$name)    $errors[] = 'Name is required.';
  if (!$phone)   $errors[] = 'Phone number is required.';
  if ($phone && !tmt_is_valid_phone($phone)) $errors[] = 'Invalid phone number.';
  if ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email address.';
  if (!$message) $errors[] = 'Message is required.';

  if (empty($errors)) {
    $formSuccess = tmt_send_enquiry_fields('Contact Page', [
      'Name'    => $name,
      'Phone'   => $phone,
      'Email'   => $email,
      'Subject' => $subject,
      'Message' => $message,
    ]);
  } else {
    $formError = true;
  }
}

require_once 'includes/header.php';
?>

<!-- Page Hero -->
<section class="page-hero">
  <div class="container position-relative">
    <div class="badge-label mb-3" style="background:rgba(245,166,35,0.15);border:1px solid var(--gold);color:var(--gold)">
      <i class="bi bi-headset me-1"></i> Get In Touch
    </div>
    <h1>Contact Us</h1>
    <p class="mb-4">We're just a call or message away — always happy to help you travel better.</p>
    <nav aria-label="Breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Contact</li>
      </ol>
    </nav>
  </div>
</section>

<!-- Quick Contact Cards -->
<section class="section-pad-sm" style="background:var(--light)">
  <div class="container">
    <div class="row g-4">

      <div class="col-12 col-sm-6 col-lg-3 fade-up">
        <div style="background:#fff;border-radius:var(--radius-lg);padding:28px;text-align:center;box-shadow:var(--shadow);height:100%;transition:var(--transition)"
             onmouseover="this.style.transform='translateY(-6px)'" onmouseout="this.style.transform=''">
          <div style="width:58px;height:58px;background:linear-gradient(135deg,var(--primary),var(--gold));border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.5rem;color:#fff;margin:0 auto 16px">
            <i class="bi bi-telephone-fill"></i>
          </div>
          <h4 style="font-size:1rem;font-weight:700;margin-bottom:8px">Call Us</h4>
          <a href="tel:+91<?= SITE_PHONE_1 ?>" style="color:var(--primary);font-weight:600;display:block;font-size:0.95rem">+91 <?= SITE_PHONE_1 ?></a>
          <a href="tel:+91<?= SITE_PHONE_2 ?>" style="color:var(--text-muted);font-size:0.88rem">+91 <?= SITE_PHONE_2 ?></a>
        </div>
      </div>

      <div class="col-12 col-sm-6 col-lg-3 fade-up delay-1">
        <div style="background:#fff;border-radius:var(--radius-lg);padding:28px;text-align:center;box-shadow:var(--shadow);height:100%;transition:var(--transition)"
             onmouseover="this.style.transform='translateY(-6px)'" onmouseout="this.style.transform=''">
          <div style="width:58px;height:58px;background:linear-gradient(135deg,#25D366,#128C7E);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.5rem;color:#fff;margin:0 auto 16px">
            <i class="bi bi-whatsapp"></i>
          </div>
          <h4 style="font-size:1rem;font-weight:700;margin-bottom:8px">WhatsApp</h4>
          <a href="https://wa.me/91<?= SITE_WHATSAPP ?>" target="_blank" rel="noopener noreferrer"
             style="color:#25D366;font-weight:600;display:block;font-size:0.95rem">Chat Now</a>
          <span style="color:var(--text-muted);font-size:0.88rem">Instant Replies</span>
        </div>
      </div>

      <div class="col-12 col-sm-6 col-lg-3 fade-up delay-2">
        <div style="background:#fff;border-radius:var(--radius-lg);padding:28px;text-align:center;box-shadow:var(--shadow);height:100%;transition:var(--transition)"
             onmouseover="this.style.transform='translateY(-6px)'" onmouseout="this.style.transform=''">
          <div style="width:58px;height:58px;background:linear-gradient(135deg,var(--accent),var(--accent-dk));border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.5rem;color:#fff;margin:0 auto 16px">
            <i class="bi bi-envelope-fill"></i>
          </div>
          <h4 style="font-size:1rem;font-weight:700;margin-bottom:8px">Email Us</h4>
          <a href="mailto:<?= SITE_EMAIL ?>" style="color:var(--accent);font-weight:600;display:block;font-size:0.88rem;word-break:break-all"><?= SITE_EMAIL ?></a>
          <span style="color:var(--text-muted);font-size:0.88rem">24 hr Response</span>
        </div>
      </div>

      <div class="col-12 col-sm-6 col-lg-3 fade-up delay-3">
        <div style="background:#fff;border-radius:var(--radius-lg);padding:28px;text-align:center;box-shadow:var(--shadow);height:100%;transition:var(--transition)"
             onmouseover="this.style.transform='translateY(-6px)'" onmouseout="this.style.transform=''">
          <div style="width:58px;height:58px;background:linear-gradient(135deg,#EA4335,#c23321);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.5rem;color:#fff;margin:0 auto 16px">
            <i class="bi bi-geo-alt-fill"></i>
          </div>
          <h4 style="font-size:1rem;font-weight:700;margin-bottom:8px">Our Office</h4>
          <span style="color:var(--text-muted);font-size:0.83rem;line-height:1.6"><?= SITE_ADDRESS ?></span>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- Contact Form + Map -->
<section class="section-pad" style="background:var(--white)">
  <div class="container">
    <div class="row g-5">

      <!-- Form -->
      <div class="col-12 col-lg-6 fade-up">
        <div class="badge-label mb-3">
          <i class="bi bi-envelope-fill me-1"></i> Send a Message
        </div>
        <h2 class="section-title mb-2" style="font-size:1.8rem;text-align:left">
          We'd Love to <span>Hear From You</span>
        </h2>
        <p class="text-muted mb-4" style="font-size:0.92rem">
          Fill in the form and our team will get back to you within 30 minutes during business hours.
        </p>

        <?php if ($formSuccess): ?>
        <div class="alert-success-custom">
          <i class="bi bi-check-circle-fill me-2"></i>
          <strong>Message sent!</strong> Thank you for reaching out. We'll contact you very soon.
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

        <form id="bookingForm" action="contact.php" method="POST" novalidate>
          <div class="row g-3">

            <div class="col-12 col-sm-6">
              <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
              <input type="text" id="name" name="name" class="form-control" required
                     placeholder="Your full name"
                     value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
              <div class="invalid-feedback">Please enter your name.</div>
            </div>

            <div class="col-12 col-sm-6">
              <label for="phone" class="form-label">Phone Number <span class="text-danger">*</span></label>
              <input type="tel" id="phone" name="phone" class="form-control" required
                     placeholder="+91 XXXXX XXXXX"
                     value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
              <div class="invalid-feedback">Please enter your phone number.</div>
            </div>

            <div class="col-12">
              <label for="email" class="form-label">Email Address</label>
              <input type="email" id="email" name="email" class="form-control"
                     placeholder="your@email.com"
                     value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>

            <div class="col-12">
              <label for="subject" class="form-label">Subject</label>
              <select id="subject" name="subject" class="form-select">
                <option value="">-- Select Subject --</option>
                <option <?= (($_POST['subject']??'')==='Car Rental Enquiry') ? 'selected' : '' ?>>Car Rental Enquiry</option>
                <option <?= (($_POST['subject']??'')==='Taxi Booking') ? 'selected' : '' ?>>Taxi Booking</option>
                <option <?= (($_POST['subject']??'')==='Tour Package') ? 'selected' : '' ?>>Tour Package</option>
                <option <?= (($_POST['subject']??'')==='Tempo Traveller') ? 'selected' : '' ?>>Tempo Traveller Booking</option>
                <option <?= (($_POST['subject']??'')==='Resort Booking') ? 'selected' : '' ?>>Resort Booking</option>
                <option <?= (($_POST['subject']??'')==='General Enquiry') ? 'selected' : '' ?>>General Enquiry</option>
              </select>
            </div>

            <div class="col-12">
              <label for="message" class="form-label">Message <span class="text-danger">*</span></label>
              <textarea id="message" name="message" class="form-control" rows="5" required
                        placeholder="Tell us about your travel plans, dates, group size, or any questions..."><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
              <div class="invalid-feedback">Please write a message.</div>
            </div>

            <div class="col-12">
              <button type="submit" name="contact_submit" class="form-submit-btn">
                <i class="bi bi-send-fill"></i> Send Message
              </button>
            </div>

          </div>
        </form>
      </div>

      <!-- Info + Map -->
      <div class="col-12 col-lg-6 fade-up delay-2">
        <div class="badge-label mb-3">
          <i class="bi bi-map-fill me-1"></i> Find Us
        </div>
        <h2 class="section-title mb-2" style="font-size:1.8rem;text-align:left">
          Our <span>Office Location</span>
        </h2>
        <p class="text-muted mb-4" style="font-size:0.92rem">
          Visit us at our office in Teetriya, Rajasthan or reach out via phone/WhatsApp for instant assistance.
        </p>

        <!-- Map Embed -->
        <div style="border-radius:var(--radius-lg);overflow:hidden;box-shadow:var(--shadow-lg);margin-bottom:28px">
          <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3561.0!2d75.75!3d26.90!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2sTeetriya%2C+Rajasthan+303903!5e0!3m2!1sen!2sin!4v1610000000000!5m2!1sen!2sin"
            width="100%" height="280" style="border:0;display:block"
            allowfullscreen loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            title="Tanu Manu Tour N Travels Location Map">
          </iframe>
        </div>

        <div style="background:var(--light);border-radius:var(--radius-lg);padding:28px">
          <div class="contact-item" style="border-bottom:1px solid var(--border);padding-bottom:18px;margin-bottom:18px">
            <div class="contact-icon"><i class="bi bi-geo-alt-fill"></i></div>
            <div class="contact-detail">
              <strong style="color:var(--dark)">Address</strong>
              <span style="color:var(--text-muted)"><?= SITE_ADDRESS ?></span>
            </div>
          </div>
          <div class="contact-item" style="border-bottom:1px solid var(--border);padding-bottom:18px;margin-bottom:18px">
            <div class="contact-icon"><i class="bi bi-telephone-fill"></i></div>
            <div class="contact-detail">
              <strong style="color:var(--dark)">Phone</strong>
              <a href="tel:+91<?= SITE_PHONE_1 ?>" style="color:var(--primary);display:block">+91 <?= SITE_PHONE_1 ?></a>
              <a href="tel:+91<?= SITE_PHONE_2 ?>" style="color:var(--text-muted)">+91 <?= SITE_PHONE_2 ?></a>
            </div>
          </div>
          <div class="contact-item">
            <div class="contact-icon"><i class="bi bi-clock-fill"></i></div>
            <div class="contact-detail">
              <strong style="color:var(--dark)">Working Hours</strong>
              <span style="color:var(--text-muted)">24 Hours / 7 Days a Week — We Never Close!</span>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>