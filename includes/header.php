<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/security.php';
require_once __DIR__ . '/lang.php';
$base = '/visit-aikbukak';
$pageTitle = $pageTitle ?? 'Visit Aikbukak — Travel Beyond Limits';
$metaDesc  = $metaDesc  ?? 'Curated stays and nature tours in Aikbukak. Comfort, connection, and calm — wherever you go.';
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?></title>
<meta name="description" content="<?= e($metaDesc) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="<?= $base ?>/assets/css/style.css">
</head>
<body>

<header class="site-header">
  <div class="container">
    <div class="nav-inner">
      <a href="<?= $base ?>/index.php" class="nav-brand">Visit <span>Aikbukak</span></a>

      <nav class="nav-links d-none d-lg-flex">
        <a href="<?= $base ?>/track.php">Lacak Tour</a>
        <a href="<?= $base ?>/chat.php">Chat CS</a>
        <a href="<?= $base ?>/packages.php">Packages</a>
        <a href="<?= $base ?>/gallery.php">Gallery</a>
        <a href="<?= $base ?>/articles.php">Articles</a>
        <a href="<?= $base ?>/experiences.php">Stories</a>
        <a href="<?= $base ?>/ratings.php">Reviews</a>
        <a href="<?= $base ?>/tripod.php">Tripod & Google</a>
      </nav>

      <div class="nav-actions">
        <div class="dropdown">
          <a href="#" class="lang-btn dropdown-toggle" data-bs-toggle="dropdown" style="text-decoration:none;">
            <?= strtoupper($lang) ?>
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="?lang=en">English</a></li>
            <li><a class="dropdown-item" href="?lang=id">Bahasa Indonesia</a></li>
          </ul>
        </div>
        <a href="<?= $base ?>/contact.php" class="btn-nav-contact">Contact</a>
        <button class="mobile-toggle" type="button" aria-label="Menu"
          onclick="(function(){var m=document.getElementById('mobileMenu');m.classList.toggle('open');document.querySelector('.site-header').classList.toggle('force-show', m.classList.contains('open'));})()">☰</button>
      </div>
    </div>

    <div class="mobile-menu" id="mobileMenu">
      <a href="<?= $base ?>/track.php">Lacak Tour</a>
<a href="<?= $base ?>/chat.php">Chat CS</a>
      <a href="<?= $base ?>/packages.php">Packages</a>
      <a href="<?= $base ?>/gallery.php">Gallery</a>
      <a href="<?= $base ?>/articles.php">Articles</a>
      <a href="<?= $base ?>/experiences.php">Stories</a>
      <a href="<?= $base ?>/ratings.php">Reviews</a>
      <a href="<?= $base ?>/tripod.php">Tripod & Google</a>
      <a href="<?= $base ?>/contact.php">Contact</a>
      <a href="<?= $base ?>/booking.php" style="background:rgba(255,255,255,0.2);text-align:center;margin-top:0.4rem;">Book Now</a>
    </div>
  </div>
</header>

<a href="https://wa.me/6281234567890" target="_blank" class="wa-float" aria-label="WhatsApp">💬</a>
<main>