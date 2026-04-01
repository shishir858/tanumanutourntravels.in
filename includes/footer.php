<?php
/* ============================================================
   TANU MANU TOUR N TRAVELS — Footer Include
   ============================================================ */
?>

<!-- ── FOOTER ── -->
<footer id="footer" role="contentinfo">
  <div class="footer-top">
    <div class="container">
      <div class="row g-4 g-lg-5">

        <!-- Brand Column -->
        <div class="col-12 col-md-6 col-lg-4">
          <div class="footer-brand-logo">
            <img src="assets/images/logo.png" alt="<?= SITE_NAME ?>" class="brand-logo d-block" style="max-height: 60px;" loading="lazy">
          </div>
          <p class="footer-about">
            Your trusted travel partner for car rentals, taxi services, and tour packages across Rajasthan and all of India. Over a decade of making journeys memorable.
          </p>
          <!-- Social Links -->
          <div class="social-links" aria-label="Follow us on social media">
            <a href="<?= SOCIAL_FACEBOOK ?>"  class="social-link" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
              <i class="bi bi-facebook"></i>
            </a>
            <a href="<?= SOCIAL_INSTAGRAM ?>" class="social-link" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
              <i class="bi bi-instagram"></i>
            </a>
            <a href="<?= SOCIAL_TWITTER ?>"   class="social-link" target="_blank" rel="noopener noreferrer" aria-label="Twitter / X">
              <i class="bi bi-twitter-x"></i>
            </a>
            <a href="<?= SOCIAL_YOUTUBE ?>"   class="social-link" target="_blank" rel="noopener noreferrer" aria-label="YouTube">
              <i class="bi bi-youtube"></i>
            </a>
            <a href="https://wa.me/91<?= SITE_WHATSAPP ?>" class="social-link" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp">
              <i class="bi bi-whatsapp"></i>
            </a>
          </div>
        </div>

        <!-- Quick Links -->
        <div class="col-6 col-md-3 col-lg-2">
          <h3 class="footer-heading">Quick Links</h3>
          <ul class="footer-links">
            <li><a href="index.php"><i class="bi bi-chevron-right"></i>Home</a></li>
            <li><a href="index.php#about"><i class="bi bi-chevron-right"></i>About Us</a></li>
            <li><a href="service.php"><i class="bi bi-chevron-right"></i>Services</a></li>
            <li><a href="index.php#routes"><i class="bi bi-chevron-right"></i>Popular Routes</a></li>
            <li><a href="index.php#fleet"><i class="bi bi-chevron-right"></i>Our Fleet</a></li>
            <li><a href="contact.php"><i class="bi bi-chevron-right"></i>Contact Us</a></li>
          </ul>
        </div>

        <!-- Services Links -->
        <div class="col-6 col-md-3 col-lg-3">
          <h3 class="footer-heading">Our Services</h3>
          <ul class="footer-links">
            <li><a href="service.php#car-rental"><i class="bi bi-chevron-right"></i>Car Rental</a></li>
            <li><a href="service.php#tour-packages"><i class="bi bi-chevron-right"></i>Tour Packages</a></li>
            <li><a href="service.php#jaipur-udaipur"><i class="bi bi-chevron-right"></i>Jaipur → Udaipur</a></li>
            <li><a href="service.php#jaipur-delhi"><i class="bi bi-chevron-right"></i>Jaipur → Delhi</a></li>
            <li><a href="service.php#jaipur-mumbai"><i class="bi bi-chevron-right"></i>Jaipur → Mumbai</a></li>
            <li><a href="service.php#jaipur-jaisalmer"><i class="bi bi-chevron-right"></i>Jaipur → Jaisalmer</a></li>
          </ul>
        </div>

        <!-- Contact Info -->
        <div class="col-12 col-md-6 col-lg-3">
          <h3 class="footer-heading">Get in Touch</h3>
          <ul class="footer-links">
            <li>
              <a href="tel:+91<?= SITE_PHONE_1 ?>">
                <i class="bi bi-telephone-fill" style="color:var(--primary);font-size:0.85rem"></i>
                +91 <?= SITE_PHONE_1 ?>
              </a>
            </li>
            <li>
              <a href="tel:+91<?= SITE_PHONE_2 ?>">
                <i class="bi bi-telephone-fill" style="color:var(--primary);font-size:0.85rem"></i>
                +91 <?= SITE_PHONE_2 ?>
              </a>
            </li>
            <li>
              <a href="mailto:<?= SITE_EMAIL ?>">
                <i class="bi bi-envelope-fill" style="color:var(--primary);font-size:0.85rem"></i>
                <?= SITE_EMAIL ?>
              </a>
            </li>
            <li style="margin-top:6px">
              <span style="color:rgba(255,255,255,0.55);font-size:0.87rem;display:flex;gap:8px;align-items:flex-start">
                <i class="bi bi-geo-alt-fill" style="color:var(--primary);font-size:0.85rem;margin-top:3px;flex-shrink:0"></i>
                <?= SITE_ADDRESS ?>
              </span>
            </li>
          </ul>
        </div>

      </div>
    </div>
  </div>

  <!-- Footer Bottom -->
  <div class="footer-bottom">
    <div class="container">
      <p class="mb-0">
        &copy; <?= date('Y') ?> <a href="index.php"><?= SITE_NAME ?></a>. All rights reserved.
<a href="https://www.sspsoftproindia.com/" class="text-danger" target="_blank" rel="noopener noreferrer">SSP Softpro India PVT LTD</a></p>
        &nbsp;|&nbsp; Teetriya, Rajasthan &nbsp;|&nbsp; All Over India Taxi Service
      </p>
    </div>
  </div>
</footer>

<!-- Floating WhatsApp Button -->
<a href="https://wa.me/91<?= SITE_WHATSAPP ?>?text=Hello%2C%20I%20would%20like%20to%20book%20a%20cab%20with%20Tanu%20Manu%20Tour%20N%20Travels."
   class="float-call" target="_blank" rel="noopener noreferrer"
   aria-label="Chat on WhatsApp" title="Chat on WhatsApp">
  <i class="bi bi-whatsapp"></i>
</a>

<!-- Floating Call Button -->
<a href="tel:+91<?= SITE_PHONE_1 ?>" class="float-call voice-call" aria-label="Call Now" title="Call Now" style=";bottom: 100px;">
  <i class="bi bi-telephone-fill"></i>
</a>

<!-- Back to Top -->
<button id="backToTop" aria-label="Back to top">
  <i class="bi bi-arrow-up"></i>
</button>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Custom JS -->
<script src="assets/js/main.js"></script>
</body>
</html>