<?php
require __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';
require __DIR__ . '/../includes/security.php';

if (isset($_POST['tambah'])) {
    csrf_check();
    $pdo->prepare("INSERT INTO tripod (nama,platform,url,deskripsi) VALUES (?,?,?,?)")
        ->execute([$_POST['nama'],$_POST['platform'],$_POST['url'],$_POST['deskripsi']]);
    header('Location: tripod.php'); exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus'])) {
    csrf_check();
    $pdo->prepare("DELETE FROM tripod WHERE id=?")->execute([$_POST['hapus']]);
    header('Location: tripod.php'); exit;
}
require_once __DIR__ . '/../includes/admin_pagination.php';
[$rows, $pagination] = admin_paginate($pdo, "SELECT * FROM tripod ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<link rel="icon" href="../favicon.ico" sizes="any">
<link rel="icon" type="image/svg+xml" href="../assets/img/visit-aikbukak-logo.svg">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tripod & Google — Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<div class="admin-wrap">
  <?php require __DIR__ . '/../includes/admin_sidebar.php'; ?>
  <main class="admin-main">
    <div class="admin-head">
      <div><h2>Tripod & Google</h2><div class="sub">External listings shown on the public site.</div></div>
    </div>

    <div class="panel">
      <h4>Add Listing</h4>
      <form method="post">
        <?= csrf_field() ?>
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
