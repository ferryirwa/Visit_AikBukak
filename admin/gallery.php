<?php
require __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';
require __DIR__ . '/../includes/security.php';

if (isset($_POST['tambah'])) {
    csrf_check();
    $gambar = '';
    $gambar = save_uploaded_image('gambar', $gambar);
    $pdo->prepare("INSERT INTO gallery (judul,gambar,deskripsi) VALUES (?,?,?)")
        ->execute([$_POST['judul'],$gambar,$_POST['deskripsi']]);
    header('Location: gallery.php'); exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus'])) {
    csrf_check();
    $pdo->prepare("DELETE FROM gallery WHERE id=?")->execute([$_POST['hapus']]);
    header('Location: gallery.php'); exit;
}
require_once __DIR__ . '/../includes/admin_pagination.php';
[$rows, $pagination] = admin_paginate($pdo, "SELECT * FROM gallery ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<link rel="icon" href="../favicon.ico" sizes="any">
<link rel="icon" type="image/svg+xml" href="../assets/img/visit-aikbukak-logo.svg">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Gallery — Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<div class="admin-wrap">
  <?php require __DIR__ . '/../includes/admin_sidebar.php'; ?>
  <main class="admin-main">
    <div class="admin-head">
      <div><h2>Gallery</h2><div class="sub">Upload and manage photos.</div></div>
    </div>

    <div class="panel">
      <h4>Add Photo</h4>
      <form method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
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
              <?= admin_action_button('hapus', (int)$r['id'], 'Hapus') ?>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  <?php admin_page_links($pagination); ?>
  </main>
</div>
</body>
</html>
