<?php
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/security.php';
require __DIR__ . '/../includes/editor_details.php';
require __DIR__ . '/../includes/admin_pagination.php';
$edit = null; $errors = [];
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM articles WHERE id=?");
    $stmt->execute([(int)$_GET['edit']]); $edit = $stmt->fetch() ?: null;
}
$form = $edit ?? ['judul'=>'','slug'=>'','penulis'=>'','konten'=>'','gambar'=>''];
$details = $edit ? editor_details($pdo, 'articles', (int)$edit['id']) : [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (isset($_POST['hapus'])) {
        $id = (int)$_POST['hapus'];
        $pdo->beginTransaction();
        try {
            $pdo->prepare("DELETE FROM articles WHERE id=?")->execute([$id]);
            $pdo->prepare("DELETE FROM editor_details WHERE entity='articles' AND record_id=?")->execute([$id]);
            $pdo->commit();
        } catch (Throwable $e) { if ($pdo->inTransaction()) $pdo->rollBack(); throw $e; }
        header('Location: articles.php'); exit;
    }
    if (isset($_POST['save'])) {
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            $stmt = $pdo->prepare("SELECT * FROM articles WHERE id=?");
            $stmt->execute([$id]); $edit = $stmt->fetch() ?: null;
            if (!$edit) $errors[] = 'Artikel tidak ditemukan.';
        }
        foreach (['judul','slug','penulis','konten'] as $field)
            $form[$field] = is_string($_POST[$field] ?? null) ? trim($_POST[$field]) : '';
        $details = read_editor_details('articles');
        if ($form['judul'] === '' || strlen($form['judul']) > 200) $errors[] = 'Judul wajib diisi, maksimal 200 karakter.';
        if (strlen($form['penulis']) > 100) $errors[] = 'Nama penulis maksimal 100 karakter.';
        if ($form['konten'] === '') $errors[] = 'Isi artikel wajib diisi.';
        $slug = $form['slug'] !== '' ? strtolower($form['slug']) : strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $form['judul']), '-'));
        if ($slug === '') $slug = 'artikel';
        if (strlen($slug) > 200 || !preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $slug)) $errors[] = 'Slug hanya boleh berisi huruf kecil, angka, dan tanda hubung.';
        $stmt = $pdo->prepare("SELECT id FROM articles WHERE slug=? AND id<>?");
        $stmt->execute([$slug, $id]);
        if ($stmt->fetch()) $errors[] = 'Slug sudah digunakan. Masukkan slug lain.';
        if (!$errors) {
            $image = save_uploaded_image('gambar', (string)($edit['gambar'] ?? ''));
            $pdo->beginTransaction();
            try {
                $values = [$form['judul'],$slug,$form['konten'],$image,$form['penulis']];
                if ($id) {
                    $values[] = $id;
                    $pdo->prepare("UPDATE articles SET judul=?,slug=?,konten=?,gambar=?,penulis=? WHERE id=?")->execute($values);
                } else {
                    $pdo->prepare("INSERT INTO articles (judul,slug,konten,gambar,penulis) VALUES (?,?,?,?,?)")->execute($values);
                    $id = (int)$pdo->lastInsertId();
                }
                save_editor_details($pdo, 'articles', $id, $details);
                $pdo->commit();
            } catch (Throwable $e) { if ($pdo->inTransaction()) $pdo->rollBack(); throw $e; }
            header('Location: articles.php?saved=1'); exit;
        }
    }
}
[$rows, $pagination] = admin_paginate($pdo, 'SELECT * FROM articles ORDER BY id DESC');
$entity = 'articles';
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8">
<link rel="icon" href="../favicon.ico" sizes="any">
<link rel="icon" type="image/svg+xml" href="../assets/img/visit-aikbukak-logo.svg"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Artikel — Admin</title><link rel="stylesheet" href="../assets/css/admin.css"></head>
<body><div class="admin-wrap">
<?php require __DIR__ . '/../includes/admin_sidebar.php'; ?>
<main class="admin-main">
  <div class="admin-head"><div><h2>Artikel</h2><div class="sub">Tulis dan kelola artikel wisata.</div></div></div>
  <?php if (isset($_GET['saved'])): ?><div class="alert-ok">Artikel berhasil disimpan.</div><?php endif; ?>
  <?php foreach ($errors as $error): ?><div class="alert-error"><?= e($error) ?></div><?php endforeach; ?>
  <section class="panel"><h4><?= $edit ? 'Edit artikel' : 'Artikel baru' ?></h4>
    <form method="post" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <?php if ($edit): ?><input type="hidden" name="id" value="<?= (int)$edit['id'] ?>"><?php endif; ?>
      <div class="form-grid">
        <div class="full"><label>Judul</label><input name="judul" class="form-control" maxlength="200" required value="<?= e((string)$form['judul']) ?>"></div>
        <div><label>Penulis</label><input name="penulis" class="form-control" maxlength="100" value="<?= e((string)$form['penulis']) ?>"></div>
        <div><label>Slug URL</label><input name="slug" class="form-control" maxlength="200" placeholder="Otomatis dari judul" value="<?= e((string)$form['slug']) ?>"></div>
        <div class="full"><label>Foto sampul</label><input type="file" name="gambar" accept="image/jpeg,image/png,image/gif,image/webp" class="form-control">
          <small>JPEG, PNG, GIF, WebP · maksimal 5 MB.</small>
          <?php if ($edit && $edit['gambar']): ?><img class="existing-preview" src="../uploads/<?= e($edit['gambar']) ?>" alt="Foto saat ini"><?php endif; ?>
        </div>
        <div class="full"><label>Isi lengkap artikel</label><textarea name="konten" class="form-control" rows="14" required><?= e((string)$form['konten']) ?></textarea></div>
      </div>
      <?php require __DIR__ . '/../includes/editor_form.php'; ?>
      <div class="filter-bar"><button name="save" class="btn-aik">Simpan artikel</button><?php if ($edit): ?><a href="articles.php">Batal</a><?php endif; ?></div>
    </form>
  </section>
  <section class="panel"><h4>Daftar artikel · <?= $pagination['total'] ?></h4>
    <?php if (!$rows): ?><p>Belum ada artikel.</p><?php endif; ?>
    <?php foreach ($rows as $r): ?>
      <article class="admin-record">
        <?php if ($r['gambar']): ?><img src="../uploads/<?= e($r['gambar']) ?>" alt=""><?php endif; ?>
        <div class="record-info"><strong><?= e($r['judul']) ?></strong><small><?= e((string)$r['penulis']) ?> · <?= e($r['created_at']) ?></small></div>
        <div class="actions-cell"><a class="btn-edit-sm" href="?edit=<?= (int)$r['id'] ?>">Edit</a>
          <a href="../article.php?slug=<?= rawurlencode($r['slug']) ?>" target="_blank" rel="noopener">Lihat ↗</a>
          <?= admin_action_button('hapus', (int)$r['id'], 'Hapus') ?></div>
      </article>
    <?php endforeach; ?>
    <?php admin_page_links($pagination); ?>
  </section>
</main></div></body></html>
