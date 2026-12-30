<?php
require __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';
require __DIR__ . '/../includes/security.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $bg = $_POST['bg_lama'] ?? '';
    $bg = save_uploaded_image('bg_image', $bg);
    $pdo->prepare("UPDATE hero_settings SET kicker=?, title=?, subtitle=?, btn_text=?, btn_link=?, bg_image=? WHERE id=1")
        ->execute([
            clean($_POST['kicker']),
            clean($_POST['title']),
            clean($_POST['subtitle']),
            clean($_POST['btn_text']),
            clean($_POST['btn_link']),
            $bg
        ]);
    $msg = 'Hero berhasil diupdate.';
}

$h = $pdo->query("SELECT * FROM hero_settings WHERE id=1")->fetch();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<link rel="icon" href="../favicon.ico" sizes="any">
<link rel="icon" type="image/svg+xml" href="../assets/img/visit-aikbukak-logo.svg">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Hero Settings — Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<div class="admin-wrap">
  <?php require __DIR__ . '/../includes/admin_sidebar.php'; ?>

  <main class="admin-main">
    <div class="admin-head">
      <div>
        <h2>Hero & Banner Utama</h2>
        <div class="sub">Atur teks & background bagian paling atas beranda.</div>
      </div>
    </div>

    <?php if ($msg): ?><div class="alert-ok"><?= e($msg) ?></div><?php endif; ?>

    <div class="panel">
      <h4>Pengaturan Hero</h4>
      <form method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="bg_lama" value="<?= e($h['bg_image']) ?>">

        <div class="form-grid">
          <div class="full">
            <label>Kicker (teks kecil di atas judul)</label>
            <input name="kicker" class="form-control" value="<?= e($h['kicker']) ?>">
          </div>
          <div class="full">
            <label>Judul Utama</label>
            <input name="title" class="form-control" value="<?= e($h['title']) ?>">
          </div>
          <div class="full">
            <label>Subjudul</label>
            <textarea name="subtitle" class="form-control" rows="2"><?= e($h['subtitle']) ?></textarea>
          </div>
          <div>
            <label>Teks Tombol</label>
            <input name="btn_text" class="form-control" value="<?= e($h['btn_text']) ?>">
          </div>
          <div>
            <label>Link Tombol</label>
            <input name="btn_link" class="form-control" value="<?= e($h['btn_link']) ?>">
          </div>
          <div class="full">
            <label>Ganti Background Langit (opsional)</label>
            <input type="file" name="bg_image" class="form-control">
            <?php if ($h['bg_image']): ?>
              <img src="../uploads/<?= e($h['bg_image']) ?>" style="margin-top:0.6rem;height:110px;border-radius:12px;">
            <?php endif; ?>
          </div>
        </div>

        <div style="margin-top:1.2rem;">
          <button class="btn-update">💾 Update Hero</button>
        </div>
      </form>
    </div>
  </main>
</div>
</body>
</html>