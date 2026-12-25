<?php
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../config/db.php';

if (isset($_POST['tambah'])) {
    $foto = '';
    if (!empty($_FILES['foto']['name'])) {
        $foto = time() . '_' . basename($_FILES['foto']['name']);
        move_uploaded_file($_FILES['foto']['tmp_name'], __DIR__ . '/../uploads/' . $foto);
    }
    $pdo->prepare("INSERT INTO experiences (nama,negara,cerita,foto) VALUES (?,?,?,?)")
        ->execute([$_POST['nama'],$_POST['negara'],$_POST['cerita'],$foto]);
    header('Location: experiences.php'); exit;
}
if (isset($_GET['hapus'])) {
    $pdo->prepare("DELETE FROM experiences WHERE id=?")->execute([$_GET['hapus']]);
    header('Location: experiences.php'); exit;
}
$rows = $pdo->query("SELECT * FROM experiences ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Experiences — Admin</title>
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
      <a href="experiences.php" class="active">Experiences</a>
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
      <div><h2>Experiences</h2><div class="sub">Traveler stories displayed on the site.</div></div>
    </div>

    <div class="panel">
      <h4>Add Story</h4>
      <form method="post" enctype="multipart/form-data">
        <div class="row g-2">
          <div class="col-md-4"><label>Traveler Name</label><input name="nama" class="form-control" required></div>
          <div class="col-md-4"><label>Country</label><input name="negara" class="form-control"></div>
          <div class="col-md-4"><label>Photo</label><input type="file" name="foto" class="form-control"></div>
          <div class="col-12 mt-2"><label>Story</label><textarea name="cerita" class="form-control" rows="3"></textarea></div>
          <div class="col-12 mt-2"><button name="tambah" class="btn-aik">Add Story</button></div>
        </div>
      </form>
    </div>

    <div class="panel">
      <h4>All Stories</h4>
      <table class="table-aik">
        <thead><tr><th>Photo</th><th>Name</th><th>Country</th><th>Story</th><th>Action</th></tr></thead>
        <tbody>
          <?php foreach ($rows as $r): ?>
          <tr>
            <td><?php if ($r['foto']): ?><img src="../uploads/<?= htmlspecialchars($r['foto']) ?>"><?php else: ?>—<?php endif; ?></td>
            <td><?= htmlspecialchars($r['nama']) ?></td>
            <td><?= htmlspecialchars($r['negara']) ?></td>
            <td style="max-width:300px;"><?= htmlspecialchars(substr($r['cerita'],0,120)) ?>...</td>
            <td><a href="?hapus=<?= $r['id'] ?>" class="btn-danger-sm" onclick="return confirm('Delete this story?')">Delete</a></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </main>
</div>
</body>
</html>