<?php
/* ============================================================
   TANU MANU TOUR N TRAVELS — Header Include
   ============================================================ */

// Determine current page for active nav
$currentPage = basename($_SERVER['PHP_SELF'], '.php');

// Meta defaults (override before including this file)
$metaTitle       = $metaTitle       ?? SITE_NAME . ' | ' . SITE_TAGLINE;
$metaDescription = $metaDescription ?? 'Tanu Manu Tour N Travels — Your trusted travel partner for car rentals, tour packages, taxi services from Jaipur across all of India. Call: +91 ' . SITE_PHONE_1;
$metaKeywords    = $metaKeywords    ?? 'Jaipur taxi service, car rental Rajasthan, tour packages Jaipur, Jaipur to Udaipur taxi, Jaipur to Delhi taxi, travel agent Jaipur, tour operator Rajasthan';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">

  <!-- SEO Meta Tags -->
  <title><?= htmlspecialchars($metaTitle) ?></title>
  <meta name="description" content="<?= htmlspecialchars($metaDescription) ?>">
  <meta name="keywords"    content="<?= htmlspecialchars($metaKeywords) ?>">
  <meta name="author"      content="<?= SITE_NAME ?>">
  <meta name="robots"      content="index, follow">

  <!-- Open Graph -->
  <meta property="og:title"       content="<?= htmlspecialchars($metaTitle) ?>">
  <meta property="og:description" content="<?= htmlspecialchars($metaDescription) ?>">
  <meta property="og:type"        content="website">
  <meta property="og:url"         content="<?= SITE_URL ?>">
  <meta property="og:image"       content="<?= SITE_URL ?>/assets/images/banner/jaipur-banner.png">

  <!-- Canonical -->
  <link rel="canonical" href="<?= SITE_URL . '/' . basename($_SERVER['PHP_SELF']) ?>">

  <!-- Favicon -->
  <link rel="icon" type="image/png" href="assets/images/favicon.png">

  <!-- Bootstrap 5 CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <!-- Custom CSS -->
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- ── NAVIGATION ── -->
<nav id="mainNav" class="navbar navbar-expand-lg" role="navigation" aria-label="Main Navigation">
  <div class="container">

    <!-- Brand -->
    <a class="navbar-brand" href="index.php" aria-label="<?= SITE_NAME ?> Home">      
      <div class="brand-text">
        <img src="assets/images/logo.png" alt="<?= SITE_NAME ?>" class="brand-logo d-block" style="max-height: 60px;" loading="lazy">
      </div>
    </a>

    <!-- Toggler -->
    <button class="navbar-toggler border-0" type="button"
            data-bs-toggle="offcanvas" data-bs-target="#navbarNav" aria-controls="navbarNav"
            aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Links -->
    <div class="offcanvas-lg offcanvas-end nav-drawer" tabindex="-1" id="navbarNav" aria-labelledby="navbarNavLabel">
      <div class="offcanvas-header nav-drawer-header">
        <div id="navbarNavLabel" class="nav-drawer-title"><?= SITE_NAME ?></div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>
      <div class="offcanvas-body nav-drawer-body">
        <ul class="navbar-nav ms-auto align-items-lg-center">
        <li class="nav-item">
          <a class="nav-link <?= $currentPage==='index' ? 'active' : '' ?>" href="index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="index.php#about">About Us</a>
        </li>
        <li class="nav-item dropdown">
          <?php $servicesActive = in_array($currentPage, ['service','cab-service','tempo-service'], true); ?>
          <a class="nav-link dropdown-toggle <?= $servicesActive ? 'active' : '' ?>"
             href="#"
             id="servicesDropdown"
             role="button"
             data-bs-toggle="dropdown"
             data-bs-auto-close="outside"
             aria-expanded="false">
            Services
          </a>
          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="servicesDropdown">
            <li><a class="dropdown-item" href="service.php">All Services</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="cab-service.php">Cab Service</a></li>
            <li><a class="dropdown-item" href="tempo-service.php">Tempo Service</a></li>
          </ul>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="index.php#routes">Routes</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="index.php#fleet">Fleet</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $currentPage==='contact' ? 'active' : '' ?>" href="contact.php">Contact</a>
        </li>
        <li class="nav-item">
          <a class="nav-link nav-cta" href="index.php#contact">
            <i class="bi bi-telephone-fill me-1"></i> Book Now
          </a>
        </li>
      </ul>
      </div>
    </div>

  </div>
</nav>
<!-- /NAVIGATION -->