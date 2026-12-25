<?php
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../includes/security.php';

$edit = null;
$msg  = '';

if (isset($_POST['update'])) {
    csrf_check();
    $id = (int)$_POST['id'];
    $gambar = $_POST['gambar_lama'] ?? '';
    if (!empty($_FILES['gambar']['name'])) {
        $gambar = time() . '_' . basename($_FILES['gambar']['name']);
        move_uploaded_file($_FILES['gambar']['tmp_name'], __DIR__ . '/../uploads/' . $gambar);
    }
    $pdo->prepare("UPDATE packages SET nama=?, deskripsi=?, harga=?, durasi=?, gambar=?, kategori=?, status=? WHERE id=?")
        ->execute([clean($_POST['nama']), clean($_POST['deskripsi']), (float)$_POST['harga'], clean($_POST['durasi']), $gambar, $_POST['kategori'], $_POST['status'], $id]);
    $msg = 'Paket berhasil diperbarui.';
}

if (isset($_POST['tambah'])) {
    csrf_check();
    $gambar = '';
    if (!empty($_FILES['gambar']['name'])) {
        $gambar = time() . '_' . basename($_FILES['gambar']['name']);
        move_uploaded_file($_FILES['gambar']['tmp_name'], __DIR__ . '/../uploads/' . $gambar);
    }
    $pdo->prepare("INSERT INTO packages (nama,deskripsi,harga,durasi,gambar,kategori,status) VALUES (?,?,?,?,?,?,?)")
        ->execute([clean($_POST['nama']), clean($_POST['deskripsi']), (float)$_POST['harga'], clean($_POST['durasi']), $gambar, $_POST['kategori'], $_POST['status']]);
    $msg = 'Paket baru ditambahkan.';
}

if (isset($_GET['hapus'])) {
    $pdo->prepare("DELETE FROM packages WHERE id=?")->execute([(int)$_GET['hapus']]);
    header('Location: packages.php'); exit;
}

if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM packages WHERE id=?");
    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch();
}

$rows = $pdo->query("SELECT * FROM packages ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Packages — Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<div class="admin-wrap">
  <aside class="admin-side">
    <div class="brand">Visit <span>Aikbukak</span></div>
    <nav>
      <a href="index.php">Dashboard</a>
      <a href="hero.php">Hero <a href="index.php">Dashboard</a> Banner</a>
      <a href="packages.php" class="active">Packages</a>
      <a href="slides.php">Homepage Slides</a>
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
      <div><h2>Packages</h2><div class="sub">Kelola paket wisata Aikbukak.</div></div>
    </div>

    <?php if ($msg): ?><div class="alert-ok"><?= e($msg) ?></div><?php endif; ?>

    <div class="panel">
      <h4><?= $edit ? '✏️ Edit Paket' : '➕ Tambah Paket Baru' ?></h4>
      <form method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <?php if ($edit): ?>
          <input type="hidden" name="id" value="<?= $edit['id'] ?>">
          <input type="hidden" name="gambar_lama" value="<?= e($edit['gambar']) ?>">
        <?php endif; ?>

        <div class="form-grid">
          <div class="full">
            <label>Nama Paket</label>
            <input name="nama" class="form-control" required value="<?= $edit ? e($edit['nama']) : '' ?>">
          </div>
          <div>
            <label>Harga (Rp)</label>
            <input name="harga" type="number" class="form-control" required value="<?= $edit ? (int)$edit['harga'] : '' ?>">
          </div>
          <div>
            <label>Durasi</label>
            <input name="durasi" class="form-control" placeholder="2D1N" value="<?= $edit ? e($edit['durasi']) : '' ?>">
          </div>
          <div>
            <label>Kategori</label>
            <select name="kategori" class="form-select">
              <option value="lokal" <?= ($edit && $edit['kategori']==='lokal') ? 'selected':'' ?>>Lokal</option>
              <option value="mancanegara" <?= ($edit && $edit['kategori']==='mancanegara') ? 'selected':'' ?>>Mancanegara</option>
            </select>
          </div>
          <div>
            <label>Status</label>
            <select name="status" class="form-select">
              <option value="aktif" <?= ($edit && $edit['status']==='aktif') ? 'selected':'' ?>>Aktif</option>
              <option value="nonaktif" <?= ($edit && $edit['status']==='nonaktif') ? 'selected':'' ?>>Nonaktif</option>
            </select>
          </div>
          <div class="full">
            <label>Gambar <?= $edit ? '(kosongkan jika tidak ganti)' : '' ?></label>
            <input type="file" name="gambar" class="form-control">
            <?php if ($edit && $edit['gambar']): ?>
              <img src="../uploads/<?= e($edit['gambar']) ?>" style="margin-top:0.5rem;height:80px;border-radius:10px;">
            <?php endif; ?>
          </div>
          <div class="full">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="3"><?= $edit ? e($edit['deskripsi']) : '' ?></textarea>
          </div>
        </div>

        <div style="display:flex;gap:0.6rem;margin-top:1.1rem;flex-wrap:wrap;">
          <?php if ($edit): ?>
            <button name="update" class="btn-update">💾 Update Paket</button>
            <a href="packages.php" class="btn-aik" style="background:#94a3b8;">Cancel</a>
          <?php else: ?>
            <button name="tambah" class="btn-update">＋ Simpan Paket</button>
          <?php endif; ?>
        </div>
      </form>
    </div>

    <div class="panel">
      <h4>Semua Paket (<?= count($rows) ?>)</h4>
      <table class="table-aik">
        <thead><tr><th>Gambar</th><th>Nama</th><th>Harga</th><th>Durasi</th><th>Kategori</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
          <?php foreach ($rows as $r): ?>
          <tr>
            <td><?php if ($r['gambar']): ?><img src="../uploads/<?= e($r['gambar']) ?>"><?php else: ?>—<?php endif; ?></td>
            <td><?= e($r['nama']) ?></td>
            <td>Rp <?= number_format($r['harga'],0,',','.') ?></td>
            <td><?= e($r['durasi']) ?></td>
            <td><?= e($r['kategori']) ?></td>
            <td><?= e($r['status']) ?></td>
            <td class="actions-cell">
              <a href="?edit=<?= $r['id'] ?>" class="btn-edit-sm">✏ Edit</a>
              <a href="?hapus=<?= $r['id'] ?>" class="btn-danger-sm" onclick="return confirm('Hapus paket ini?')">🗑 Hapus</a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </main>
</div>
</body>
</html>