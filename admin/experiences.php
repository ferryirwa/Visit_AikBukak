<?php
require __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';
require __DIR__ . '/../includes/security.php';

if (isset($_POST['tambah'])) {
    csrf_check();
    $foto = '';
    $foto = save_uploaded_image('foto', $foto);
    $pdo->prepare("INSERT INTO experiences (nama,negara,cerita,foto) VALUES (?,?,?,?)")
        ->execute([$_POST['nama'],$_POST['negara'],$_POST['cerita'],$foto]);
    header('Location: experiences.php'); exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus'])) {
    csrf_check();
    $pdo->prepare("DELETE FROM experiences WHERE id=?")->execute([$_POST['hapus']]);
    header('Location: experiences.php'); exit;
}
require_once __DIR__ . '/../includes/admin_pagination.php';
[$rows, $pagination] = admin_paginate($pdo, "SELECT * FROM experiences ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<link rel="icon" href="../favicon.ico" sizes="any">
<link rel="icon" type="image/svg+xml" href="../assets/img/visit-aikbukak-logo.svg">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Experiences — Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<div class="admin-wrap">
  <?php require __DIR__ . '/../includes/admin_sidebar.php'; ?>
  <main class="admin-main">
    <div class="admin-head">
      <div><h2>Experiences</h2><div class="sub">Traveler stories displayed on the site.</div></div>
    </div>

    <div class="panel">
      <h4>Add Story</h4>
      <form method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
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
