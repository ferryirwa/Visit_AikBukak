<?php
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../includes/security.php';

$counts = [
  'packages'  => $pdo->query("SELECT COUNT(*) FROM packages")->fetchColumn(),
  'gallery'   => $pdo->query("SELECT COUNT(*) FROM gallery")->fetchColumn(),
  'articles'  => $pdo->query("SELECT COUNT(*) FROM articles")->fetchColumn(),
  'bookings'  => $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn(),
  'contacts'  => $pdo->query("SELECT COUNT(*) FROM contacts")->fetchColumn(),
  'ratings'   => $pdo->query("SELECT COUNT(*) FROM ratings")->fetchColumn(),
];
$baru = $pdo->query("SELECT COUNT(*) FROM bookings WHERE status='baru'")->fetchColumn();
$recent = $pdo->query("SELECT b.*, p.nama AS paket FROM bookings b LEFT JOIN packages p ON p.id=b.package_id ORDER BY b.id DESC LIMIT 5")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard — Visit Aikbukak Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<div class="admin-wrap">
  <aside class="admin-side">
    <div class="brand">Visit <span>Aikbukak</span></div>
    <nav>
      <a href="index.php" class="active">Dashboard</a>
      <a href="packages.php">Packages</a>
      <a href="slides.php">Homepage Slides</a>
      <a href="guides.php">Guides</a>
      <a href="gallery.php">Gallery</a>
      <a href="articles.php">Articles</a>
      <a href="experiences.php">Experiences</a>
      <a href="ratings.php">Ratings</a>
      <a href="tripod.php">Tripod & Google</a>
      <a href="contact.php">Messages</a>
      <a href="chats.php">Chat CS</a>
      <a href="bookings.php">Bookings</a>
    </nav>
    <a href="logout.php" class="logout">→ Logout</a>
  </aside>
  <main class="admin-main">
    <div class="admin-head">
      <div>
        <h2>Dashboard</h2>
        <div class="sub">Welcome back — here's what's happening today.</div>
      </div>
    </div>

    <?php if ($baru > 0): ?>
      <div class="alert-ok" style="background:#fff4e0;border-color:#f3d49a;color:#8a5b12;">
        You have <strong><?= $baru ?></strong> new booking<?= $baru>1?'s':'' ?> waiting for review.
        <a href="chats.php">Chat CS</a>
      <a href="bookings.php" style="color:#8a5b12;font-weight:700;margin-left:0.4rem;">Review →</a>
      </div>
    <?php endif; ?>

    <div class="stat-grid">
      <div class="stat"><div class="n"><?= $counts['packages'] ?></div><div class="l">Packages</div></div>
      <div class="stat"><div class="n"><?= $counts['gallery'] ?></div><div class="l">Gallery</div></div>
      <div class="stat"><div class="n"><?= $counts['articles'] ?></div><div class="l">Articles</div></div>
      <div class="stat"><div class="n"><?= $counts['bookings'] ?></div><div class="l">Bookings</div></div>
      <div class="stat"><div class="n"><?= $counts['contacts'] ?></div><div class="l">Messages</div></div>
      <div class="stat"><div class="n"><?= $counts['ratings'] ?></div><div class="l">Ratings</div></div>
    </div>

    <div class="panel">
      <h4>Recent Bookings</h4>
      <?php if (!$recent): ?>
        <p style="color:#6b6b6b;font-size:0.9rem;">No bookings yet.</p>
      <?php else: ?>
      <table class="table-aik">
        <thead><tr><th>Name</th><th>Package</th><th>Date</th><th>Status</th></tr></thead>
        <tbody>
          <?php foreach ($recent as $r): ?>
          <tr>
            <td><?= e($r['nama']) ?></td>
            <td><?= e($r['paket'] ?? '—') ?></td>
            <td><?= e($r['tanggal_trip']) ?></td>
            <td><?= e($r['status']) ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <?php endif; ?>
    </div>
  </main>
</div>
</body>
</html>