<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/security.php';
require_once __DIR__ . '/lang.php';
require_once __DIR__ . '/content_text.php';
$base = '/visit-aikbukak';
$pageTitle = $pageTitle ?? 'Visit Aikbukak — Travel Beyond Limits';
$metaDesc  = $metaDesc  ?? 'Curated stays and nature tours in Aikbukak. Comfort, connection, and calm — wherever you go.';
$metaDesc = ui($metaDesc);
if (str_ends_with($pageTitle, ' — Visit Aikbukak')) {
    $titlePrefix = substr($pageTitle, 0, -strlen(' — Visit Aikbukak'));
    $pageTitle = ui($titlePrefix) . ' — Visit Aikbukak';
} else {
    $pageTitle = ui($pageTitle);
}
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="icon" href="<?= $base ?>/favicon.ico" sizes="any">
<link rel="icon" type="image/svg+xml" href="<?= $base ?>/assets/img/visit-aikbukak-logo.svg">
<title><?= e($pageTitle) ?></title>
<meta name="description" content="<?= e($metaDesc) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="<?= $base ?>/assets/css/style.css">
<link rel="stylesheet" href="<?= $base ?>/assets/css/browse.css">
<?php if (!empty($showDestinationMap)): ?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="anonymous">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin="anonymous" defer></script>
<script src="<?= $base ?>/assets/js/destination-map.js" defer></script>
<?php endif; ?>
</head>
<body>

<header class="site-header<?= basename($_SERVER['SCRIPT_NAME'] ?? '') === 'index.php' ? '' : ' is-inner' ?>">
  <div class="container">
    <div class="nav-inner">
      <a href="<?= $base ?>/index.php" class="nav-brand"><img src="<?= $base ?>/assets/img/visit-aikbukak-logo.svg" alt="" width="38" height="38"><span class="brand-name">Visit <span>Aikbukak</span></span></a>

      <nav class="nav-links d-none d-lg-flex">
        <a href="<?= $base ?>/index.php#about"><?= $lang === 'id' ? 'Tentang Kami' : 'About Us' ?></a>
        <a href="<?= $base ?>/chat.php"><?= e(ui('Chat CS')) ?></a>
        <a href="<?= $base ?>/packages.php"><?= e(ui('Packages')) ?></a>
        <a href="<?= $base ?>/gallery.php"><?= e(ui('Gallery')) ?></a>
        <a href="<?= $base ?>/index.php#destinations"><?= e(ui('Destination map')) ?></a>
        <a href="<?= $base ?>/articles.php"><?= e(ui('Articles')) ?></a>
        <a href="<?= $base ?>/experiences.php"><?= e(ui('Stories')) ?></a>
        <a href="<?= $base ?>/ratings.php"><?= e(ui('Reviews')) ?></a>
        <a href="<?= $base ?>/tripod.php">Tripod & Google</a>
      </nav>

      <div class="nav-actions">
        <details class="language-picker">
          <summary class="lang-btn" aria-label="<?= e(ui('Language')) ?>">
            <?= strtoupper($lang) ?>
          </summary>
          <ul class="language-options">
            <li><a href="<?= e(language_url('en')) ?>" lang="en">English</a></li>
            <li><a href="<?= e(language_url('id')) ?>" lang="id">Bahasa Indonesia</a></li>
          </ul>
        </details>
        <a href="<?= $base ?>/contact.php" class="btn-nav-contact"><?= e(ui('Contact')) ?></a>
        <button class="mobile-toggle" type="button" aria-label="Menu"
          onclick="(function(){var m=document.getElementById('mobileMenu');m.classList.toggle('open');document.querySelector('.site-header').classList.toggle('force-show', m.classList.contains('open'));})()">☰</button>
      </div>
    </div>

    <div class="mobile-menu" id="mobileMenu">
      <a href="<?= $base ?>/index.php#about"><?= $lang === 'id' ? 'Tentang Kami' : 'About Us' ?></a>
      <a href="<?= $base ?>/chat.php"><?= e(ui('Chat CS')) ?></a>
      <a href="<?= $base ?>/packages.php"><?= e(ui('Packages')) ?></a>
      <a href="<?= $base ?>/gallery.php"><?= e(ui('Gallery')) ?></a>
      <a href="<?= $base ?>/index.php#destinations"><?= e(ui('Destination map')) ?></a>
      <a href="<?= $base ?>/articles.php"><?= e(ui('Articles')) ?></a>
      <a href="<?= $base ?>/experiences.php"><?= e(ui('Stories')) ?></a>
      <a href="<?= $base ?>/ratings.php"><?= e(ui('Reviews')) ?></a>
      <a href="<?= $base ?>/tripod.php">Tripod & Google</a>
      <a href="<?= $base ?>/contact.php"><?= e(ui('Contact')) ?></a>
      <a href="<?= $base ?>/booking.php" style="background:rgba(255,255,255,0.2);text-align:center;margin-top:0.4rem;"><?= e(ui('Book Now')) ?></a>
    </div>
  </div>
</header>

<div class="floating-contact" aria-label="<?= $lang === 'id' ? 'Bantuan perjalanan' : 'Travel support' ?>">
  <?php if (!empty($_SESSION['service_tools'])): ?>
    <a class="float-link" href="<?= $base ?>/track.php<?= !empty($_SESSION['latest_tracking']) ? '?code=' . rawurlencode($_SESSION['latest_tracking']) : '' ?>">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 3h6l2 3h3v15H4V6h3zM8 11h8M8 15h6"/></svg>
      <span><?= $lang === 'id' ? 'Lacak Tour' : 'Track Tour' ?></span>
    </a>
    <a class="float-link" href="<?= $base ?>/chat.php">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4h16v12H9l-5 4zM8 9h8M8 12h5"/></svg>
      <span>Chat CS</span>
    </a>
  <?php endif; ?>
  <a href="https://wa.me/6281234567890" target="_blank" rel="noopener" class="float-link float-wa" aria-label="WhatsApp">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.5 11.5a8.5 8.5 0 0 1-12.7 7.4L3 20l1.2-4.6A8.5 8.5 0 1 1 20.5 11.5z"/><path d="M8.5 8.5c.5 3.5 2.5 5.5 6 6l1.2-1.6-2.1-1-1 1c-1.5-.6-2.3-1.4-2.9-2.8l.9-1-1-2z"/></svg>
    <span>WhatsApp</span>
  </a>
</div>
<main>
