<?php
require __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';
require __DIR__ . '/../includes/security.php';

if (isset($_POST['tambah'])) {
    csrf_check();
    $gambar = '';
    $gambar = save_uploaded_image('gambar', $gambar);
    $pdo->prepare("INSERT INTO homepage_slides (judul,subjudul,gambar,urutan) VALUES (?,?,?,?)")
        ->execute([clean($_POST['judul']), clean($_POST['subjudul']), $gambar, (int)$_POST['urutan']]);
    header('Location: slides.php'); exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus'])) {
    csrf_check();
    $pdo->prepare("DELETE FROM homepage_slides WHERE id=?")->execute([(int)$_POST['hapus']]);
    header('Location: slides.php'); exit;
}
require_once __DIR__ . '/../includes/admin_pagination.php';
[$rows, $pagination] = admin_paginate($pdo, "SELECT * FROM homepage_slides ORDER BY urutan ASC, id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<link rel="icon" href="../favicon.ico" sizes="any">
<link rel="icon" type="image/svg+xml" href="../assets/img/visit-aikbukak-logo.svg">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Homepage Slides — Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<div class="admin-wrap">
  <?php require __DIR__ . '/../includes/admin_sidebar.php'; ?>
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
            <td><?= admin_action_button('hapus', (int)$r['id'], 'Hapus') ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php admin_page_links($pagination); ?>
  </main>
</div>
</body>
</html>