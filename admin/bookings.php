<?php
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/security.php';
$labels = ['baru'=>'Baru', 'diproses'=>'Diproses', 'selesai'=>'Selesai', 'batal'=>'Dibatalkan'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (isset($_POST['status'], $_POST['id']) && is_string($_POST['status']) && isset($labels[$_POST['status']])) {
        $id = (int)$_POST['id'];
        $pdo->prepare("UPDATE bookings SET status=? WHERE id=?")->execute([$_POST['status'], $id]);
        header('Location: bookings.php?detail=' . $id . '&saved=1'); exit;
    }
    if (isset($_POST['hapus'])) {
        $pdo->prepare("DELETE FROM bookings WHERE id=?")->execute([(int)$_POST['hapus']]);
    }
    header('Location: bookings.php'); exit;
}
$q = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
$status = is_string($_GET['status'] ?? null) && isset($labels[$_GET['status']]) ? $_GET['status'] : '';
$where = []; $params = [];
if ($q !== '') {
    $where[] = "(b.nama LIKE ? OR b.email LIKE ? OR b.telepon LIKE ? OR b.tracking_code LIKE ? OR p.nama LIKE ?)";
    $params = array_fill(0, 5, '%' . $q . '%');
}
if ($status !== '') { $where[] = 'b.status=?'; $params[] = $status; }
$package = max(0, (int)($_GET['package'] ?? 0));
$from = is_string($_GET['from'] ?? null) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET['from']) ? $_GET['from'] : '';
$to = is_string($_GET['to'] ?? null) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET['to']) ? $_GET['to'] : '';
if ($package) { $where[] = 'b.package_id=?'; $params[] = $package; }
if ($from !== '') { $where[] = 'b.tanggal_trip>=?'; $params[] = $from; }
if ($to !== '') { $where[] = 'b.tanggal_trip<=?'; $params[] = $to; }
$packages = $pdo->query("SELECT id,nama FROM packages ORDER BY nama")->fetchAll();
$sql = "SELECT b.*, p.nama AS paket FROM bookings b LEFT JOIN packages p ON p.id=b.package_id";
if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
require_once __DIR__ . '/../includes/admin_pagination.php';
[$rows, $pagination] = admin_paginate($pdo, $sql . ' ORDER BY b.id DESC', $params);
$detail = null;
if (isset($_GET['detail'])) {
    $stmt = $pdo->prepare("SELECT b.*, p.nama AS paket FROM bookings b LEFT JOIN packages p ON p.id=b.package_id WHERE b.id=?");
    $stmt->execute([(int)$_GET['detail']]);
    $detail = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="id"><head>
<meta charset="UTF-8">
<link rel="icon" href="../favicon.ico" sizes="any">
<link rel="icon" type="image/svg+xml" href="../assets/img/visit-aikbukak-logo.svg"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Pemesanan — Admin</title><link rel="stylesheet" href="../assets/css/admin.css">
</head><body><div class="admin-wrap">
<?php require __DIR__ . '/../includes/admin_sidebar.php'; ?>
<main class="admin-main">
  <div class="admin-head"><div><h2>Pemesanan</h2><div class="sub">Kelola permintaan perjalanan dan statusnya.</div></div></div>
  <?php if (!empty($_GET['saved'])): ?><div class="alert-ok">Status berhasil diperbarui.</div><?php endif; ?>
  <?php if (isset($_GET['detail']) && !$detail): ?><div class="alert-ok">Pemesanan tidak ditemukan.</div><?php endif; ?>
  <?php if ($detail): ?>
    <section class="panel">
      <div class="dashboard-panel-head"><h4>Detail pemesanan</h4><a href="bookings.php">Kembali ke daftar</a></div>
      <dl class="detail-grid">
        <?php foreach (['Kode tracking'=>'tracking_code','Pelanggan'=>'nama','Email'=>'email','Telepon'=>'telepon','Negara'=>'negara','Paket'=>'paket','Tanggal perjalanan'=>'tanggal_trip','Jumlah wisatawan'=>'jumlah_orang','Permintaan khusus'=>'pesan','Tanggal pemesanan'=>'created_at'] as $label=>$field): ?>
          <?php $value = $detail[$field] ?? '—'; ?>
          <div><dt><?= e($label) ?></dt><dd><?= nl2br(e((string)$value)) ?></dd></div>
        <?php endforeach; ?>
      </dl>
      <form method="post" class="filter-bar">
        <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$detail['id'] ?>">
        <label for="detailStatus">Status</label>
        <select id="detailStatus" name="status" class="form-select">
          <?php foreach ($labels as $key=>$label): ?><option value="<?= e($key) ?>" <?= $detail['status']===$key?'selected':'' ?>><?= e($label) ?></option><?php endforeach; ?>
        </select>
        <button class="btn-aik">Simpan status</button>
      </form>
      <?php if ($detail['telepon']): ?><a class="btn-edit-sm" target="_blank" rel="noopener" href="https://wa.me/<?= e(preg_replace('/\D/', '', $detail['telepon'])) ?>">Hubungi via WhatsApp ↗</a><?php endif; ?>
    </section>
  <?php endif; ?>
  <section class="panel">
    <h4>Daftar pemesanan</h4>
    <form method="get" class="filter-bar">
      <input name="q" class="form-control" placeholder="Cari nama, kontak, kode, atau paket" value="<?= e($q) ?>">
      <select name="status" class="form-select" aria-label="Filter status">
        <option value="">Semua status</option>
        <?php foreach ($labels as $key=>$label): ?><option value="<?= e($key) ?>" <?= $status===$key?'selected':'' ?>><?= e($label) ?></option><?php endforeach; ?>
      </select>
      <select name="package" class="form-select" aria-label="Filter paket">
        <option value="">Semua paket</option>
        <?php foreach ($packages as $p): ?><option value="<?= (int)$p['id'] ?>" <?= $package===(int)$p['id']?'selected':'' ?>><?= e($p['nama']) ?></option><?php endforeach; ?>
      </select>
      <label>Tanggal dari <input type="date" name="from" class="form-control" value="<?= e($from) ?>"></label>
      <label>Sampai <input type="date" name="to" class="form-control" value="<?= e($to) ?>"></label>
      <button class="btn-aik">Cari</button><a href="bookings.php">Reset</a>
    </form>
    <?php if (!$rows): ?><p>Tidak ada pemesanan yang cocok.</p><?php endif; ?>
    <?php foreach ($rows as $r): ?>
      <article class="booking-list-item">
        <div><strong><?= e($r['nama']) ?></strong><small><?= e($r['paket'] ?? 'Paket khusus') ?> · <?= e((string)$r['tanggal_trip']) ?></small><small><?= e((string)$r['tracking_code']) ?></small></div>
        <div class="booking-actions"><span class="status-pill status-<?= e($r['status']) ?>"><?= e($labels[$r['status']] ?? $r['status']) ?></span>
          <a class="btn-edit-sm" href="?detail=<?= (int)$r['id'] ?>">Detail</a>
          <?= admin_action_button('hapus', (int)$r['id'], 'Hapus') ?>
        </div>
      </article>
    <?php endforeach; ?>
    <?php admin_page_links($pagination); ?>
  </section>
</main></div></body></html>
