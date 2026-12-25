<?php
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../config/db.php';

if (isset($_POST['tambah'])) {
    $gambar = '';
    if (!empty($_FILES['gambar']['name'])) {
        $gambar = time() . '_' . basename($_FILES['gambar']['name']);
        move_uploaded_file($_FILES['gambar']['tmp_name'], __DIR__ . '/../uploads/' . $gambar);
    }
    $pdo->prepare("INSERT INTO gallery (judul,gambar,deskripsi) VALUES (?,?,?)")
        ->execute([$_POST['judul'],$gambar,$_POST['deskripsi']]);
    header('Location: gallery.php'); exit;
}
if (isset($_GET['hapus'])) {
    $pdo->prepare("DELETE FROM gallery WHERE id=?")->execute([$_GET['hapus']]);
    header('Location: gallery.php'); exit;
}
$rows = $pdo->query("SELECT * FROM gallery ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Gallery — Admin</title>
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
      <a href="gallery.php" class="active">Gallery</a>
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
      <div><h2>Gallery</h2><div class="sub">Upload and manage photos.</div></div>
    </div>

    <div class="panel">
      <h4>Add Photo</h4>
      <form method="post" enctype="multipart/form-data">
        <div class="row g-2">
          <div class="col-md-4"><label>Title</label><input name="judul" class="form-control"></div>
          <div class="col-md-4"><label>Image File</label><input type="file" name="gambar" class="form-control" required></div>
          <div class="col-md-4"><label>Description</label><input name="deskripsi" class="form-control"></div>
          <div class="col-12 mt-2"><button name="tambah" class="btn-aik">Upload</button></div>
        </div>
      </form>
    </div>

    <div class="panel">
      <h4>All Photos</h4>
      <div class="row g-3">
        <?php foreach ($rows as $r): ?>
        <div class="col-md-3">
          <div style="border:1px solid #eee9e0;border-radius:10px;overflow:hidden;background:#faf7f1;">
            <img src="../uploads/<?= htmlspecialchars($r['gambar']) ?>" style="width:100%;height:150px;object-fit:cover;">
            <div style="padding:0.7rem;">
              <div style="font-size:0.85rem;font-weight:600;margin-bottom:0.5rem;"><?= htmlspecialchars($r['judul']) ?></div>
              <a href="?hapus=<?= $r['id'] ?>" class="btn-danger-sm" onclick="return confirm('Delete this photo?')">Delete</a>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </main>
</div>
</body>
</html>