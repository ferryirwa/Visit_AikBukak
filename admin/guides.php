<?php
require __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';
require __DIR__ . '/../includes/security.php';

$edit = null;
$msg  = '';

if (isset($_POST['update'])) {
    csrf_check();
    $id = (int)$_POST['id'];
    $fotoLama = $_POST['foto_lama'] ?? '';
    $foto = $fotoLama;
    $foto = save_uploaded_image('foto', $foto);
    $pdo->prepare("UPDATE guides SET nama=?, peran=?, bahasa=?, bio=?, foto=? WHERE id=?")
        ->execute([clean($_POST['nama']), clean($_POST['peran']), clean($_POST['bahasa']), clean($_POST['bio']), $foto, $id]);
    $msg = 'Guide berhasil diperbarui.';
}

if (isset($_POST['tambah'])) {
    csrf_check();
    $foto = '';
    $foto = save_uploaded_image('foto', $foto);
    $pdo->prepare("INSERT INTO guides (nama,peran,bahasa,bio,foto) VALUES (?,?,?,?,?)")
        ->execute([clean($_POST['nama']), clean($_POST['peran']), clean($_POST['bahasa']), clean($_POST['bio']), $foto]);
    $msg = 'Guide baru ditambahkan.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus'])) {
    csrf_check();
    $pdo->prepare("DELETE FROM guides WHERE id=?")->execute([(int)$_POST['hapus']]);
    header('Location: guides.php'); exit;
}

if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM guides WHERE id=?");
    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch();
}

require_once __DIR__ . '/../includes/admin_pagination.php';
[$rows, $pagination] = admin_paginate($pdo, "SELECT * FROM guides ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<link rel="icon" href="../favicon.ico" sizes="any">
<link rel="icon" type="image/svg+xml" href="../assets/img/visit-aikbukak-logo.svg">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Guides — Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<div class="admin-wrap">
  <?php require __DIR__ . '/../includes/admin_sidebar.php'; ?>

  <main class="admin-main">
    <div class="admin-head">
      <div>
        <h2>Local Guides</h2>
        <div class="sub">Tampil di bagian "Meet Our Local Guides" beranda.</div>
      </div>
    </div>

    <?php if ($msg): ?><div class="alert-ok"><?= e($msg) ?></div><?php endif; ?>

    <div class="panel">
      <h4><?= $edit ? '✏️ Edit Guide' : '➕ Tambah Guide Baru' ?></h4>
      <form method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <?php if ($edit): ?>
          <input type="hidden" name="id" value="<?= $edit['id'] ?>">
          <input type="hidden" name="foto_lama" value="<?= e($edit['foto']) ?>">
        <?php endif; ?>

        <div class="form-grid">
          <div>
            <label>Nama</label>
            <input name="nama" class="form-control" required value="<?= $edit ? e($edit['nama']) : '' ?>">
          </div>
          <div>
            <label>Peran / Role</label>
            <input name="peran" class="form-control" placeholder="Lead Guide" value="<?= $edit ? e($edit['peran']) : '' ?>">
          </div>
          <div>
            <label>Bahasa</label>
            <input name="bahasa" class="form-control" placeholder="Indonesia, English" value="<?= $edit ? e($edit['bahasa']) : '' ?>">
          </div>
          <div>
            <label>Foto <?= $edit ? '(kosongkan jika tidak ganti)' : '' ?></label>
            <input type="file" name="foto" class="form-control">
          </div>
          <div class="full">
            <label>Bio Singkat</label>
            <textarea name="bio" class="form-control" rows="2"><?= $edit ? e($edit['bio']) : '' ?></textarea>
          </div>
        </div>

        <div style="display:flex;gap:0.6rem;margin-top:1.1rem;flex-wrap:wrap;">
          <?php if ($edit): ?>
            <button name="update" class="btn-update">💾 Update Guide</button>
            <a href="guides.php" class="btn-aik" style="background:#94a3b8;">Cancel</a>
          <?php else: ?>
            <button name="tambah" class="btn-update">＋ Simpan Guide</button>
          <?php endif; ?>
        </div>
      </form>
    </div>

    <div class="panel">
      <h4>Semua Guides (<?= count($rows) ?>)</h4>
      <table class="table-aik">
        <thead><tr><th>Foto</th><th>Nama</th><th>Peran</th><th>Bahasa</th><th>Aksi</th></tr></thead>
        <tbody>
          <?php foreach ($rows as $r): ?>
          <tr>
            <td><?php if ($r['foto']): ?><img src="../uploads/<?= e($r['foto']) ?>"><?php else: ?>—<?php endif; ?></td>
            <td><?= e($r['nama']) ?></td>
            <td><?= e($r['peran']) ?></td>
            <td><?= e($r['bahasa']) ?></td>
            <td class="actions-cell">
              <a href="?edit=<?= $r['id'] ?>" class="btn-edit-sm">✏ Edit</a>
              <?= admin_action_button('hapus', (int)$r['id'], 'Hapus') ?>
            </td>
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