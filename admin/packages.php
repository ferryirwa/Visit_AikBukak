<?php
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/security.php';
require __DIR__ . '/../includes/editor_details.php';
require __DIR__ . '/../includes/admin_pagination.php';
$errors = [];
$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM packages WHERE id=?");
    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch() ?: null;
}
$form = $edit ?? ['nama'=>'','harga'=>'','durasi'=>'','kategori'=>'lokal','status'=>'aktif','deskripsi'=>'','gambar'=>''];
$details = $edit ? editor_details($pdo, 'packages', (int)$edit['id']) : [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (isset($_POST['hapus'])) {
        $id = (int)$_POST['hapus'];
        $pdo->beginTransaction();
        try {
            $pdo->prepare("DELETE FROM packages WHERE id=?")->execute([$id]);
            $pdo->prepare("DELETE FROM editor_details WHERE entity='packages' AND record_id=?")->execute([$id]);
            $pdo->commit();
        } catch (Throwable $e) { if ($pdo->inTransaction()) $pdo->rollBack(); throw $e; }
        header('Location: packages.php'); exit;
    }
    if (isset($_POST['save'])) {
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            $stmt = $pdo->prepare("SELECT * FROM packages WHERE id=?");
            $stmt->execute([$id]); $edit = $stmt->fetch() ?: null;
            if (!$edit) $errors[] = 'Paket tidak ditemukan.';
        }
        foreach (['nama','harga','durasi','kategori','status','deskripsi'] as $field)
            $form[$field] = is_string($_POST[$field] ?? null) ? trim($_POST[$field]) : '';
        $details = read_editor_details('packages');
        if ($form['nama'] === '' || strlen($form['nama']) > 150) $errors[] = 'Nama paket wajib diisi, maksimal 150 karakter.';
        if (!preg_match('/^\d{1,10}(\.\d{1,2})?$/', $form['harga']) || (float)$form['harga'] <= 0) $errors[] = 'Harga harus lebih dari nol dan maksimal dua desimal.';
        if (strlen($form['durasi']) > 50) $errors[] = 'Durasi maksimal 50 karakter.';
        if (!in_array($form['kategori'], ['lokal','mancanegara'], true)) $errors[] = 'Kategori tidak valid.';
        if (!in_array($form['status'], ['aktif','nonaktif'], true)) $errors[] = 'Status tidak valid.';
        if ($form['deskripsi'] === '') $errors[] = 'Deskripsi wajib diisi.';
        if (!$errors) {
            $image = save_uploaded_image('gambar', (string)($edit['gambar'] ?? ''));
            $pdo->beginTransaction();
            try {
                $values = [$form['nama'],$form['deskripsi'],$form['harga'],$form['durasi'],$image,$form['kategori'],$form['status']];
                if ($id) {
                    $values[] = $id;
                    $pdo->prepare("UPDATE packages SET nama=?,deskripsi=?,harga=?,durasi=?,gambar=?,kategori=?,status=? WHERE id=?")->execute($values);
                } else {
                    $pdo->prepare("INSERT INTO packages (nama,deskripsi,harga,durasi,gambar,kategori,status) VALUES (?,?,?,?,?,?,?)")->execute($values);
                    $id = (int)$pdo->lastInsertId();
                }
                save_editor_details($pdo, 'packages', $id, $details);
                $pdo->commit();
            } catch (Throwable $e) { if ($pdo->inTransaction()) $pdo->rollBack(); throw $e; }
            header('Location: packages.php?saved=1'); exit;
        }
    }
}
$q = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
$status = in_array($_GET['status'] ?? '', ['aktif','nonaktif'], true) ? $_GET['status'] : '';
$category = in_array($_GET['category'] ?? '', ['lokal','mancanegara'], true) ? $_GET['category'] : '';
$where = []; $params = [];
if ($q !== '') { $where[] = '(nama LIKE ? OR deskripsi LIKE ?)'; $params[] = '%' . $q . '%'; $params[] = '%' . $q . '%'; }
if ($status !== '') { $where[] = 'status=?'; $params[] = $status; }
if ($category !== '') { $where[] = 'kategori=?'; $params[] = $category; }
$sql = 'SELECT * FROM packages' . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY id DESC';
[$rows, $pagination] = admin_paginate($pdo, $sql, $params);
$entity = 'packages';
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8">
<link rel="icon" href="../favicon.ico" sizes="any">
<link rel="icon" type="image/svg+xml" href="../assets/img/visit-aikbukak-logo.svg"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Paket wisata — Admin</title><link rel="stylesheet" href="../assets/css/admin.css"></head>
<body><div class="admin-wrap">
<?php require __DIR__ . '/../includes/admin_sidebar.php'; ?>
<main class="admin-main">
  <div class="admin-head"><div><h2>Paket wisata</h2><div class="sub">Kelola harga, informasi, dan detail perjalanan.</div></div></div>
  <?php if (isset($_GET['saved'])): ?><div class="alert-ok">Paket berhasil disimpan.</div><?php endif; ?>
  <?php foreach ($errors as $error): ?><div class="alert-error"><?= e($error) ?></div><?php endforeach; ?>
  <section class="panel">
    <h4><?= $edit ? 'Edit paket' : 'Tambah paket' ?></h4>
    <form method="post" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <?php if ($edit): ?><input type="hidden" name="id" value="<?= (int)$edit['id'] ?>"><?php endif; ?>
      <div class="form-grid">
        <div class="full"><label>Nama paket</label><input name="nama" maxlength="150" class="form-control" required value="<?= e((string)$form['nama']) ?>"></div>
        <div><label>Harga per orang (Rp)</label><input name="harga" type="number" min="0.01" max="9999999999.99" step="0.01" class="form-control" required value="<?= e((string)$form['harga']) ?>"></div>
        <div><label>Durasi</label><input name="durasi" maxlength="50" placeholder="2 hari 1 malam" class="form-control" value="<?= e((string)$form['durasi']) ?>"></div>
        <div><label>Kategori</label><select name="kategori" class="form-select">
          <?php foreach (['lokal'=>'Lokal','mancanegara'=>'Mancanegara'] as $key=>$label): ?><option value="<?= $key ?>" <?= $form['kategori']===$key?'selected':'' ?>><?= $label ?></option><?php endforeach; ?>
        </select></div>
        <div><label>Status</label><select name="status" class="form-select">
          <?php foreach (['aktif'=>'Aktif','nonaktif'=>'Nonaktif'] as $key=>$label): ?><option value="<?= $key ?>" <?= $form['status']===$key?'selected':'' ?>><?= $label ?></option><?php endforeach; ?>
        </select></div>
        <div class="full"><label>Foto sampul</label><input type="file" name="gambar" accept="image/jpeg,image/png,image/gif,image/webp" class="form-control">
          <small>JPEG, PNG, GIF, WebP · maksimal 5 MB. Kosongkan untuk mempertahankan foto lama.</small>
          <?php if ($edit && $edit['gambar']): ?><img class="existing-preview" src="../uploads/<?= e($edit['gambar']) ?>" alt="Foto saat ini"><?php endif; ?>
        </div>
        <div class="full"><label>Deskripsi lengkap</label><textarea name="deskripsi" class="form-control" rows="5" required><?= e((string)$form['deskripsi']) ?></textarea></div>
      </div>
      <?php require __DIR__ . '/../includes/editor_form.php'; ?>
      <div class="filter-bar"><button name="save" class="btn-aik">Simpan paket</button><?php if ($edit): ?><a href="packages.php">Batal</a><?php endif; ?></div>
    </form>
  </section>
  <section class="panel">
    <h4>Daftar paket · <?= $pagination['total'] ?></h4>
    <form method="get" class="filter-bar">
      <input name="q" class="form-control" placeholder="Cari paket" value="<?= e($q) ?>">
      <select name="status" class="form-select" aria-label="Status"><option value="">Semua status</option>
        <?php foreach (['aktif','nonaktif'] as $s): ?><option value="<?= $s ?>" <?= $status===$s?'selected':'' ?>><?= ucfirst($s) ?></option><?php endforeach; ?>
      </select>
      <select name="category" class="form-select" aria-label="Kategori"><option value="">Semua kategori</option>
        <?php foreach (['lokal','mancanegara'] as $s): ?><option value="<?= $s ?>" <?= $category===$s?'selected':'' ?>><?= ucfirst($s) ?></option><?php endforeach; ?>
      </select>
      <button class="btn-aik">Cari</button><a href="packages.php">Reset</a>
    </form>
    <?php if (!$rows): ?><p>Tidak ada paket yang cocok.</p><?php endif; ?>
    <div class="admin-records">
    <?php foreach ($rows as $r): ?>
      <article class="admin-record">
        <?php if ($r['gambar']): ?><img src="../uploads/<?= e($r['gambar']) ?>" alt=""><?php endif; ?>
        <div class="record-info"><strong><?= e($r['nama']) ?></strong><small>Rp <?= number_format($r['harga'],0,',','.') ?> · <?= e((string)$r['durasi']) ?> · <?= e($r['kategori']) ?></small><small><?= e($r['status']) ?></small></div>
        <div class="actions-cell"><a class="btn-edit-sm" href="?edit=<?= (int)$r['id'] ?>">Edit</a>
          <?= admin_action_button('hapus', (int)$r['id'], 'Hapus') ?></div>
      </article>
    <?php endforeach; ?>
    </div>
    <?php admin_page_links($pagination); ?>
  </section>
</main></div></body></html>
