<?php
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../includes/security.php';

if (isset($_POST['tambah'])) {
    csrf_check();
    $gambar = '';
    if (!empty($_FILES['gambar']['name'])) {
        $gambar = time() . '_' . basename($_FILES['gambar']['name']);
        move_uploaded_file($_FILES['gambar']['tmp_name'], __DIR__ . '/../uploads/' . $gambar);
    }
    $pdo->prepare("INSERT INTO homepage_slides (judul,subjudul,gambar,urutan) VALUES (?,?,?,?)")
        ->execute([clean($_POST['judul']), clean($_POST['subjudul']), $gambar, (int)$_POST['urutan']]);
    header('Location: slides.php'); exit;
}
if (isset($_GET['hapus'])) {
    $pdo->prepare("DELETE FROM homepage_slides WHERE id=?")->execute([(int)$_GET['hapus']]);
    header('Location: slides.php'); exit;
}
$rows = $pdo->query("SELECT * FROM homepage_slides ORDER BY urutan ASC, id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Homepage Slides — Admin</title>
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
      <a href="slides.php" class="active">Homepage Slides</a>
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
      <div><h2>Homepage Slides</h2><div class="sub">Photos for the curved "Highlights" cards on homepage.</div></div>
    </div>

    <div class="panel">
      <h4>Add Slide</h4>
      <form method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="row g-2">
          <div class="col-md-4"><label>Title</label><input name="judul" class="form-control" required></div>
          <div class="col-md-4"><label>Subtitle</label><input name="subjudul" class="form-control"></div>
          <div class="col-md-2"><label>Order</label><input name="urutan" type="number" class="form-control" value="1"></div>
          <div class="col-md-2"><label>Photo</label><input type="file" name="gambar" class="form-control" required></div>
          <div class="col-12 mt-2"><button name="tambah" class="btn-aik">Add Slide</button></div>
        </div>
      </form>
    </div>

    <div class="panel">
      <h4>All Slides</h4>
      <table class="table-aik">
        <thead><tr><th>Photo</th><th>Title</th><th>Subtitle</th><th>Order</th><th>Action</th></tr></thead>
        <tbody>
          <?php foreach ($rows as $r): ?>
          <tr>
            <td><img src="../uploads/<?= e($r['gambar']) ?>"></td>
            <td><?= e($r['judul']) ?></td>
            <td><?= e($r['subjudul']) ?></td>
            <td><?= (int)$r['urutan'] ?></td>
            <td><a href="?hapus=<?= $r['id'] ?>" class="btn-danger-sm" onclick="return confirm('Delete this slide?')">Delete</a></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </main>
</div>
</body>
</html>