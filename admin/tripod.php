<?php
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../config/db.php';

if (isset($_POST['tambah'])) {
    $pdo->prepare("INSERT INTO tripod (nama,platform,url,deskripsi) VALUES (?,?,?,?)")
        ->execute([$_POST['nama'],$_POST['platform'],$_POST['url'],$_POST['deskripsi']]);
    header('Location: tripod.php'); exit;
}
if (isset($_GET['hapus'])) {
    $pdo->prepare("DELETE FROM tripod WHERE id=?")->execute([$_GET['hapus']]);
    header('Location: tripod.php'); exit;
}
$rows = $pdo->query("SELECT * FROM tripod ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Tripod & Google — Admin</title>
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
      <a href="tripod.php" class="active">Tripod & Google</a>
      <a href="contact.php">Messages</a>
      <a href="chats.php">Chat CS</a>
      <a href="bookings.php">Bookings</a>
    </nav>
    <a href="logout.php" class="logout">→ Logout</a>
  </aside>
  <main class="admin-main">
    <div class="admin-head">
      <div><h2>Tripod & Google</h2><div class="sub">External listings shown on the public site.</div></div>
    </div>

    <div class="panel">
      <h4>Add Listing</h4>
      <form method="post">
        <div class="row g-2">
          <div class="col-md-4"><label>Name</label><input name="nama" class="form-control" required></div>
          <div class="col-md-2"><label>Platform</label>
            <select name="platform" class="form-select">
              <option value="google">Google</option>
              <option value="tripod">Tripod</option>
            </select>
          </div>
          <div class="col-md-6"><label>URL</label><input name="url" class="form-control" required></div>
          <div class="col-12 mt-2"><label>Description</label><textarea name="deskripsi" class="form-control" rows="2"></textarea></div>
          <div class="col-12 mt-2"><button name="tambah" class="btn-aik">Add Listing</button></div>
        </div>
      </form>
    </div>

    <div class="panel">
      <h4>All Listings</h4>
      <table class="table-aik">
        <thead><tr><th>Name</th><th>Platform</th><th>URL</th><th>Action</th></tr></thead>
        <tbody>
          <?php foreach ($rows as $r): ?>
          <tr>
            <td><?= htmlspecialchars($r['nama']) ?></td>
            <td><span style="background:#e6f5ec;color:#1d6b46;padding:0.2rem 0.6rem;border-radius:99px;font-size:0.75rem;font-weight:600;"><?= htmlspecialchars($r['platform']) ?></span></td>
            <td><a href="<?= htmlspecialchars($r['url']) ?>" target="_blank" style="color:#2f7d5b;">Open ↗</a></td>
            <td><a href="?hapus=<?= $r['id'] ?>" class="btn-danger-sm" onclick="return confirm('Delete this listing?')">Delete</a></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </main>
</div>
</body>
</html>