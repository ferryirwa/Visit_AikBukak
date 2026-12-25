<?php
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../includes/security.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['status'], $_POST['id'])) {
    csrf_check();
    $allowed = ['baru','diproses','selesai','batal'];
    if (in_array($_POST['status'], $allowed)) {
        $pdo->prepare("UPDATE bookings SET status=? WHERE id=?")->execute([$_POST['status'], (int)$_POST['id']]);
    }
    header('Location: bookings.php'); exit;
}
if (isset($_GET['hapus'])) {
    $pdo->prepare("DELETE FROM bookings WHERE id=?")->execute([(int)$_GET['hapus']]);
    header('Location: bookings.php'); exit;
}
$rows = $pdo->query("SELECT b.*, p.nama AS paket FROM bookings b LEFT JOIN packages p ON p.id=b.package_id ORDER BY b.id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Bookings — Admin</title>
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
      <a href="contact.php">Messages</a>
      <a href="chats.php">Chat CS</a>
      <a href="bookings.php" class="active">Bookings</a>
    </nav>
    <a href="logout.php" class="logout">→ Logout</a>
  </aside>
  <main class="admin-main">
    <div class="admin-head">
      <div><h2>Bookings</h2><div class="sub">Manage incoming trip requests.</div></div>
    </div>

    <div class="panel">
      <h4>All Bookings</h4>
      <?php if (!$rows): ?><p style="color:#6b6b6b;font-size:0.9rem;">No bookings yet.</p><?php endif; ?>
      <table class="table-aik">
        <thead><tr><th>Name</th><th>Contact</th><th>Country</th><th>Package</th><th>Date</th><th>Guests</th><th>Status</th><th>Action</th><th>Tracking</th></tr></thead>
        <tbody>
          <?php foreach ($rows as $r): ?>
          <tr>
            <td style="font-size:0.8rem;font-family:monospace;"><?= e($r['tracking_code'] ?? '—') ?></td>
            <td><?= e($r['nama']) ?></td>
            <td style="font-size:0.82rem;">
              <?= e($r['email']) ?><br>
              <?= e($r['telepon']) ?>
            </td>
            <td><?= e($r['negara']) ?></td>
            <td><?= e($r['paket'] ?? '—') ?></td>
            <td><?= e($r['tanggal_trip']) ?></td>
            <td><?= (int)$r['jumlah_orang'] ?></td>
            <td>
              <form method="post" style="display:flex;gap:0.3rem;align-items:center;">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= $r['id'] ?>">
                <select name="status" class="form-select" style="width:auto;padding:0.3rem 0.5rem;font-size:0.8rem;">
                  <?php foreach (['baru','diproses','selesai','batal'] as $s): ?>
                    <option <?= $r['status']==$s?'selected':'' ?>><?= $s ?></option>
                  <?php endforeach; ?>
                  <?php if (!empty($r['tracking_code'])): ?>
  <a href="chats.php?open=<?= urlencode($r['tracking_code']) ?>" class="btn-edit-sm">Chat</a>
<?php endif; ?>
                </select>
                <button class="btn-aik" style="padding:0.3rem 0.7rem;font-size:0.78rem;">Save</button>
              </form>
            </td>
            <td>
              <?php if ($r['telepon']): ?>
                <a href="https://wa.me/<?= preg_replace('/\D/','',$r['telepon']) ?>" target="_blank" class="btn-aik" style="padding:0.3rem 0.6rem;font-size:0.75rem;background:#25D366;">WA</a>
              <?php endif; ?>
              <a href="?hapus=<?= $r['id'] ?>" class="btn-danger-sm" onclick="return confirm('Delete this booking?')">Delete</a>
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