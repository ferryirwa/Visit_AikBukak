<?php
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/security.php';
$q = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
$country = is_string($_GET['country'] ?? null) ? trim($_GET['country']) : '';
$countries = $pdo->query("SELECT DISTINCT negara FROM bookings WHERE negara IS NOT NULL AND negara<>'' ORDER BY negara")->fetchAll(PDO::FETCH_COLUMN);
if (!in_array($country, $countries, true)) $country = '';
// Prefer email, then phone. Records without contact details remain separate.
$identity = "CASE WHEN COALESCE(TRIM(email),'')<>'' THEN CONCAT('e:',LOWER(TRIM(email))) WHEN COALESCE(TRIM(telepon),'')<>'' THEN CONCAT('p:',TRIM(telepon)) ELSE CONCAT('i:',id) END";
$sql = "SELECT b.id,b.nama,b.email,b.telepon,b.negara,g.total
    FROM bookings b JOIN (
      SELECT MAX(id) AS last_id, COUNT(*) AS total FROM bookings GROUP BY $identity
    ) g ON b.id=g.last_id";
$params = []; $conditions = [];
if ($q !== '') {
    $conditions[] = "(b.nama LIKE ? OR b.email LIKE ? OR b.telepon LIKE ? OR b.negara LIKE ?)";
    $params = array_fill(0, 4, '%' . $q . '%');
}
if ($country !== '') { $conditions[] = 'b.negara=?'; $params[] = $country; }
if ($conditions) $sql .= ' WHERE ' . implode(' AND ', $conditions);
require_once __DIR__ . '/../includes/admin_pagination.php';
[$customers, $pagination] = admin_paginate($pdo, $sql . ' ORDER BY b.id DESC', $params);
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8">
<link rel="icon" href="../favicon.ico" sizes="any">
<link rel="icon" type="image/svg+xml" href="../assets/img/visit-aikbukak-logo.svg">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Pelanggan — Admin</title><link rel="stylesheet" href="../assets/css/admin.css">
</head><body><div class="admin-wrap">
<?php require __DIR__ . '/../includes/admin_sidebar.php'; ?>
<main class="admin-main">
  <div class="admin-head"><div><h2>Pelanggan</h2><div class="sub">Kontak dari riwayat pemesanan.</div></div></div>
  <section class="panel">
    <h4>Daftar pelanggan</h4>
    <form method="get" class="filter-bar">
      <input name="q" class="form-control" placeholder="Cari nama, email, telepon, atau negara" value="<?= e($q) ?>">
      <select name="country" class="form-select" aria-label="Filter negara">
        <option value="">Semua negara</option>
        <?php foreach ($countries as $c): ?><option value="<?= e($c) ?>" <?= $country===$c?'selected':'' ?>><?= e($c) ?></option><?php endforeach; ?>
      </select>
      <button class="btn-aik">Cari</button><a href="customers.php">Reset</a>
    </form>
    <?php if (!$customers): ?><p>Tidak ada pelanggan yang cocok.</p><?php endif; ?>
    <?php foreach ($customers as $c): ?>
      <article class="booking-list-item">
        <div><strong><?= e((string)$c['nama']) ?></strong>
          <small><?= e((string)$c['email']) ?> · <?= e((string)$c['telepon']) ?></small>
          <small><?= e((string)$c['negara']) ?> · <?= (int)$c['total'] ?> pemesanan</small>
        </div>
        <a class="btn-edit-sm" href="bookings.php?detail=<?= (int)$c['id'] ?>">Pemesanan terakhir</a>
      </article>
    <?php endforeach; ?>
    <?php admin_page_links($pagination); ?>
  </section>
</main></div></body></html>
