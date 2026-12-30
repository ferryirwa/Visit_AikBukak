<?php
require __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';
require __DIR__ . '/../includes/security.php';

$edit = null;
$msg  = '';

// ===== UPDATE REVIEW =====
if (isset($_POST['update'])) {
    csrf_check();
    $nilai = (int)$_POST['nilai'];
    if ($nilai < 1) $nilai = 1;
    if ($nilai > 5) $nilai = 5;
    $pdo->prepare("UPDATE ratings SET nama=?, email=?, nilai=?, komentar=? WHERE id=?")
        ->execute([clean($_POST['nama']), clean($_POST['email']), $nilai, clean($_POST['komentar']), (int)$_POST['id']]);
    $msg = 'Review berhasil diperbarui.';
}

// ===== TAMBAH REVIEW (dari admin) =====
if (isset($_POST['tambah'])) {
    csrf_check();
    $nilai = (int)$_POST['nilai'];
    if ($nilai < 1) $nilai = 1;
    if ($nilai > 5) $nilai = 5;
    $pdo->prepare("INSERT INTO ratings (nama,email,nilai,komentar) VALUES (?,?,?,?)")
        ->execute([clean($_POST['nama']), clean($_POST['email']), $nilai, clean($_POST['komentar'])]);
    $msg = 'Review baru ditambahkan.';
}

// ===== HAPUS REVIEW =====
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus'])) {
    csrf_check();
    $pdo->prepare("DELETE FROM ratings WHERE id=?")->execute([(int)$_POST['hapus']]);
    header('Location: ratings.php'); exit;
}

// ===== AMBIL DATA EDIT =====
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM ratings WHERE id=?");
    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch();
}

require_once __DIR__ . '/../includes/admin_pagination.php';
[$rows, $pagination] = admin_paginate($pdo, "SELECT * FROM ratings ORDER BY id DESC");
$avg  = $pdo->query("SELECT AVG(nilai) FROM ratings")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<link rel="icon" href="../favicon.ico" sizes="any">
<link rel="icon" type="image/svg+xml" href="../assets/img/visit-aikbukak-logo.svg">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Ratings — Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<div class="admin-wrap">
  <?php require __DIR__ . '/../includes/admin_sidebar.php'; ?>

  <main class="admin-main">
    <div class="admin-head">
      <div>
        <h2>Ratings & Reviews</h2>
        <div class="sub">Kelola ulasan wisatawan yang tampil di beranda.</div>
      </div>
    </div>

    <?php if ($msg): ?>
      <div class="alert-ok"><?= e($msg) ?></div>
    <?php endif; ?>

    <div class="stat-grid" style="grid-template-columns:repeat(2,1fr);max-width:430px;">
      <div class="stat">
        <div class="n"><?= $avg ? number_format($avg,1) : '—' ?></div>
        <div class="l">Average Rating</div>
      </div>
      <div class="stat">
        <div class="n"><?= count($rows) ?></div>
        <div class="l">Total Reviews</div>
      </div>
    </div>

    <!-- FORM TAMBAH / UPDATE -->
    <div class="panel">
      <h4><?= $edit ? '✏️ Edit Review' : '➕ Tambah Review Baru' ?></h4>
      <form method="post">
        <?= csrf_field() ?>
        <?php if ($edit): ?>
          <input type="hidden" name="id" value="<?= $edit['id'] ?>">
        <?php endif; ?>

        <div class="form-grid">
          <div>
            <label>Nama Wisatawan</label>
            <input name="nama" class="form-control" required
                   value="<?= $edit ? e($edit['nama']) : '' ?>"
                   placeholder="Contoh: Sarah M.">
          </div>

          <div>
            <label>Email (opsional)</label>
            <input type="email" name="email" class="form-control"
                   value="<?= $edit ? e($edit['email']) : '' ?>"
                   placeholder="sarah@email.com">
          </div>

          <div>
            <label>Rating</label>
            <select name="nilai" class="form-select" required>
              <?php for ($i = 5; $i >= 1; $i--): ?>
                <option value="<?= $i ?>" <?= ($edit && (int)$edit['nilai'] === $i) ? 'selected' : '' ?>>
                  <?= str_repeat('★', $i) ?> <?= $i ?> / 5
                </option>
              <?php endfor; ?>
            </select>
          </div>

          <div class="full">
            <label>Komentar / Review</label>
            <textarea name="komentar" class="form-control" rows="3"
                      placeholder="Tulis pengalaman wisatawan..."><?= $edit ? e($edit['komentar']) : '' ?></textarea>
          </div>
        </div>

        <div style="display:flex;gap:0.6rem;margin-top:1.1rem;flex-wrap:wrap;">
          <?php if ($edit): ?>
            <button name="update" class="btn-update">💾 Update Review</button>
            <a href="ratings.php" class="btn-aik" style="background:#94a3b8;">Cancel</a>
          <?php else: ?>
            <button name="tambah" class="btn-update">＋ Simpan Review</button>
          <?php endif; ?>
        </div>
      </form>
    </div>

    <!-- DAFTAR REVIEW -->
    <div class="panel">
      <h4>📝 Semua Review (<?= count($rows) ?>)</h4>

      <?php if (!$rows): ?>
        <p style="color:#6c7f96;font-size:0.9rem;">Belum ada review.</p>
      <?php endif; ?>

      <?php foreach ($rows as $r): ?>
        <div class="review-row">
          <div class="rv-main">
            <div class="rv-top">
              <span class="rv-name"><?= e($r['nama']) ?></span>
              <span class="rate-pill">
                <span class="stars-rate"><?= str_repeat('★', (int)$r['nilai']) ?></span>
                <?= (int)$r['nilai'] ?>/5
              </span>
              <span class="rv-date"><?= date('M d, Y', strtotime($r['created_at'])) ?></span>
            </div>
            <p class="rv-text"><?= nl2br(e($r['komentar'])) ?></p>
            <?php if (!empty($r['email'])): ?>
              <div class="rv-date" style="margin-top:0.25rem;">✉ <?= e($r['email']) ?></div>
            <?php endif; ?>
          </div>

          <div class="rv-actions">
            <a href="?edit=<?= $r['id'] ?>" class="btn-edit-sm">✏ Edit</a>
            <?= admin_action_button('hapus', (int)$r['id'], 'Hapus') ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php admin_page_links($pagination); ?>
  </main>
</div>
</body>
</html>