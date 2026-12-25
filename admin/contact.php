<?php
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../includes/security.php';

if (isset($_GET['baca'])) {
    $pdo->prepare("UPDATE contacts SET dibaca=1 WHERE id=?")->execute([(int)$_GET['baca']]);
    header('Location: contact.php'); exit;
}
if (isset($_GET['hapus'])) {
    $pdo->prepare("DELETE FROM contacts WHERE id=?")->execute([(int)$_GET['hapus']]);
    header('Location: contact.php'); exit;
}
$rows = $pdo->query("SELECT * FROM contacts ORDER BY dibaca ASC, id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Messages — Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<div class="admin-wrap">
  <aside class="admin-side">
    <div class="brand">Visit <span>Aikbukak</span></div>
    <nav>
      <a href="index.php">Dashboard</a>
      <a href="hero.php">Hero <a href="index.php">Dashboard</a> Banner</a>
      <a href="packages.php">Packages</a>
      <a href="slides.php">Homepage Slides</a>
      <a href="guides.php">Guides</a>
      <a href="gallery.php">Gallery</a>
      <a href="articles.php">Articles</a>
      <a href="experiences.php">Experiences</a>
      <a href="ratings.php">Ratings</a>
      <a href="tripod.php">Tripod & Google</a>
      <a href="contact.php" class="active">Messages</a>
      <a href="chats.php">Chat CS</a>
      <a href="bookings.php">Bookings</a>
    </nav>
    <a href="logout.php" class="logout">→ Logout</a>
  </aside>
  <main class="admin-main">
    <div class="admin-head">
      <div><h2>Messages</h2><div class="sub">Contact form submissions.</div></div>
    </div>
    <div class="panel">
      <h4>Inbox</h4>
      <?php if (!$rows): ?><p style="color:#6b6b6b;font-size:0.9rem;">No messages yet.</p><?php endif; ?>
      <table class="table-aik">
        <thead><tr><th>Status</th><th>Name</th><th>Email</th><th>Subject</th><th>Message</th><th>Date</th><th>Action</th></tr></thead>
        <tbody>
          <?php foreach ($rows as $r): ?>
          <tr style="<?= $r['dibaca'] ? '' : 'background:#fff8e8;font-weight:600;' ?>">
            <td><?= $r['dibaca'] ? '<span style="color:#6b6b6b;font-size:0.75rem;">read</span>' : '<span style="color:#d9a441;font-size:0.75rem;">NEW</span>' ?></td>
            <td><?= e($r['nama']) ?></td>
            <td><?= e($r['email']) ?></td>
            <td><?= e($r['subjek']) ?></td>
            <td style="max-width:300px;"><?= nl2br(e($r['pesan'])) ?></td>
            <td><?= date('M d, Y', strtotime($r['created_at'])) ?></td>
            <td>
              <?php if (!$r['dibaca']): ?>
                <a href="?baca=<?= $r['id'] ?>" class="btn-aik" style="padding:0.3rem 0.6rem;font-size:0.75rem;">Mark read</a>
              <?php endif; ?>
              <a href="?hapus=<?= $r['id'] ?>" class="btn-danger-sm" onclick="return confirm('Delete this message?')">Delete</a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </main>
</div>
</body>
</html>