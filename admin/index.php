<?php
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/security.php';
$stats = [
    ['Pemesanan', "SELECT COUNT(*) FROM bookings", 'bookings.php'],
    ['Paket aktif', "SELECT COUNT(*) FROM packages WHERE status='aktif'", 'packages.php?status=aktif'],
    ['Pesan baru', "SELECT COUNT(*) FROM contacts WHERE dibaca=0", 'contact.php'],
    ['Chat belum dibaca', "SELECT COUNT(*) FROM chats WHERE pengirim='user' AND dibaca=0", 'chats.php'],
];
foreach ($stats as &$stat) $stat[] = (int)$pdo->query($stat[1])->fetchColumn();
unset($stat);
$recent = $pdo->query("SELECT b.*, p.nama AS paket FROM bookings b LEFT JOIN packages p ON p.id=b.package_id ORDER BY b.id DESC LIMIT 5")->fetchAll();
$period = ($_GET['period'] ?? '') === 'monthly' ? 'monthly' : 'daily';
$today = new DateTimeImmutable('today');
$daily = $period === 'daily';
$start = $daily ? $today->modify('-13 days') : $today->modify('first day of this month')->modify('-11 months');
$format = $daily ? '%Y-%m-%d' : '%Y-%m';
$stmt = $pdo->prepare("SELECT DATE_FORMAT(created_at, '$format') AS bucket, COUNT(*) AS total FROM bookings WHERE created_at >= ? AND created_at < ? GROUP BY bucket");
$end = $daily ? $today->modify('+1 day') : $today->modify('first day of next month');
$stmt->execute([$start->format('Y-m-d'), $end->format('Y-m-d')]);
$totals = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
$bars = [];
for ($i = 0; $i < ($daily ? 14 : 12); $i++) {
    $date = $start->modify('+' . $i . ($daily ? ' days' : ' months'));
    $key = $date->format($daily ? 'Y-m-d' : 'Y-m');
    $bars[] = [$date->format($daily ? 'd/m' : 'm/Y'), (int)($totals[$key] ?? 0)];
}
$max = max(1, ...array_column($bars, 1));
$statusLabels = ['baru'=>'Baru', 'diproses'=>'Diproses', 'selesai'=>'Selesai', 'batal'=>'Dibatalkan'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<link rel="icon" href="../favicon.ico" sizes="any">
<link rel="icon" type="image/svg+xml" href="../assets/img/visit-aikbukak-logo.svg">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard — Visit Aikbukak</title>
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<div class="admin-wrap">
  <?php require __DIR__ . '/../includes/admin_sidebar.php'; ?>
  <main class="admin-main" data-live-dashboard>
    <div class="admin-head"><div><h2>Dashboard</h2><div class="sub">Ringkasan aktivitas Visit Aikbukak.</div></div></div>
    <div class="stat-grid dashboard-stats">
      <?php foreach ($stats as [$label, $sql, $url, $count]): ?>
        <a class="stat" href="<?= e($url) ?>"><div class="n"><?= $count ?></div><div class="l"><?= e($label) ?></div></a>
      <?php endforeach; ?>
    </div>
    <section class="panel" data-dashboard-chart>
      <div class="dashboard-panel-head">
        <h4>Grafik pemesanan</h4>
        <div class="period-links">
          <a class="<?= $daily ? 'selected' : '' ?>" href="?period=daily">Harian</a>
          <a class="<?= !$daily ? 'selected' : '' ?>" href="?period=monthly">Bulanan</a>
        </div>
      </div>
      <p class="chart-caption"><?= $daily ? '14 hari terakhir' : '12 bulan terakhir' ?> · berdasarkan tanggal pemesanan</p>
      <div class="booking-chart" role="img" aria-label="Grafik jumlah pemesanan per periode">
        <?php foreach ($bars as [$label, $count]): ?>
          <div class="chart-column" title="<?= e($label) ?> · <?= $count ?> pemesanan">
            <span class="chart-value"><?= $count ?></span>
            <div class="chart-track"><div class="chart-bar" style="height:<?= $count / $max * 100 ?>%"></div></div>
            <span class="chart-label"><?= e($label) ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    </section>
    <section class="panel" data-dashboard-recent>
      <div class="dashboard-panel-head"><h4>Pemesanan terbaru</h4><a href="bookings.php">Semua pemesanan →</a></div>
      <?php if (!$recent): ?><p>Belum ada pemesanan.</p><?php endif; ?>
      <?php foreach ($recent as $r): ?>
        <a class="recent-booking" href="bookings.php?detail=<?= (int)$r['id'] ?>">
          <span><strong><?= e($r['nama']) ?></strong><small><?= e($r['paket'] ?? 'Paket khusus') ?> · <?= e($r['tanggal_trip'] ?? '—') ?></small></span>
          <span class="status-pill status-<?= e($r['status']) ?>"><?= e($statusLabels[$r['status']] ?? $r['status']) ?></span>
        </a>
      <?php endforeach; ?>
    </section>
  </main>
</div>
</body>
</html>
