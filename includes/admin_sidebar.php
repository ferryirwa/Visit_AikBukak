<?php
// The admin pages include this after authentication and database setup.
$adminPage = basename($_SERVER['SCRIPT_NAME'] ?? '');
$adminNav = [
    'Aktivitas' => [
        'index.php' => 'Dashboard', 'bookings.php' => 'Pemesanan',
        'customers.php' => 'Pelanggan', 'chats.php' => 'Chat CS', 'contact.php' => 'Pesan masuk',
    ],
    'Konten situs' => [
        'packages.php' => 'Paket wisata', 'hero.php' => 'Hero & Banner',
        'slides.php' => 'Slide beranda', 'guides.php' => 'Pemandu',
        'gallery.php' => 'Galeri', 'articles.php' => 'Artikel',
        'experiences.php' => 'Cerita', 'ratings.php' => 'Ulasan',
        'tripod.php' => 'Tripod & Google', 'translations.php' => 'Terjemahan',
    ],
];
require_once __DIR__ . '/admin_activity.php';
$adminActivity = admin_activity($pdo);
$adminAlerts = array_map(fn($item) => $item['count'], $adminActivity);
?>
<aside class="admin-side" id="adminSidebar">
  <div class="brand">Visit <span>Aikbukak</span></div>
  <nav aria-label="Navigasi admin">
    <?php foreach ($adminNav as $group => $links): ?>
      <div class="admin-nav-group"><?= e($group) ?></div>
      <?php foreach ($links as $file => $label):
        $key = ['bookings.php'=>'bookings', 'chats.php'=>'chats', 'contact.php'=>'contacts'][$file] ?? '';
      ?>
        <a href="<?= e($file) ?>" class="<?= $adminPage === $file ? 'active' : '' ?>" <?= $adminPage === $file ? 'aria-current="page"' : '' ?>>
          <?= e($label) ?>
          <?php if ($key): ?><span class="admin-count" data-alert-count="<?= e($key) ?>" data-alert-last="<?= $adminActivity[$key]['last'] ?>" <?= !$adminAlerts[$key] ? 'hidden' : '' ?>><?= $adminAlerts[$key] ?></span><?php endif; ?>
        </a>
      <?php endforeach; ?>
    <?php endforeach; ?>
  </nav>
  <a class="admin-site-link" href="../index.php" target="_blank" rel="noopener">Lihat Website ↗</a>
  <a href="logout.php" class="logout">Keluar</a>
</aside>
<div class="admin-mobile-bar">
  <button type="button" id="adminMenuToggle" aria-controls="adminSidebar" aria-expanded="false">☰ Menu</button>
  <a href="../index.php" target="_blank" rel="noopener">Lihat Website ↗</a>
</div>
<script src="../assets/js/admin.js" defer></script>
