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
    $slug = strtolower(trim(preg_replace('/[^a-z0-9]+/i','-', $_POST['judul']), '-'));
    $pdo->prepare("INSERT INTO articles (judul,slug,konten,gambar,penulis) VALUES (?,?,?,?,?)")
        ->execute([$_POST['judul'],$slug,$_POST['konten'],$gambar,$_POST['penulis']]);
    header('Location: articles.php'); exit;
}
if (isset($_GET['hapus'])) {
    $pdo->prepare("DELETE FROM articles WHERE id=?")->execute([(int)$_GET['hapus']]);
    header('Location: articles.php'); exit;
}
$rows = $pdo->query("SELECT * FROM articles ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Articles — Admin</title>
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
      <a href="articles.php" class="active">Articles</a>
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
      <div><h2>Articles</h2><div class="sub">Publish travel stories and guides.</div></div>
    </div>

    <div class="panel">
      <h4>New Article</h4>
      <form method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="row g-2">
          <div class="col-md-6"><label>Title</label><input name="judul" class="form-control" required></div>
          <div class="col-md-3"><label>Author</label><input name="penulis" class="form-control"></div>
          <div class="col-md-3"><label>Cover Image</label><input type="file" name="gambar" class="form-control"></div>
          <div class="col-12 mt-2"><label>Content</label><textarea name="konten" class="form-control" rows="5"></textarea></div>
          <div class="col-12 mt-2"><button name="tambah" class="btn-aik">Publish</button></div>
        </div>
      </form>
    </div>

    <div class="panel">
      <h4>All Articles</h4>
      <table class="table-aik">
        <thead><tr><th>Image</th><th>Title</th><th>Author</th><th>Date</th><th>Action</th></tr></thead>
        <tbody>
          <?php foreach ($rows as $r): ?>
          <tr>
            <td><?php if ($r['gambar']): ?><img src="../uploads/<?= e($r['gambar']) ?>"><?php else: ?>—<?php endif; ?></td>
            <td>
              <?= e($r['judul']) ?><br>
              <a href="../article.php?slug=<?= e($r['slug']) ?>" target="_blank" style="font-size:0.75rem;color:#2f7d5b;">View ↗</a>
            </td>
            <td><?= e($r['penulis']) ?></td>
            <td><?= date('M d, Y', strtotime($r['created_at'])) ?></td>
            <td><a href="?hapus=<?= $r['id'] ?>" class="btn-danger-sm" onclick="return confirm('Delete this article?')">Delete</a></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </main>
</div>
</body>
</html>