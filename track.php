<?php
$pageTitle = 'Track Tour — Visit Aikbukak';
require __DIR__ . '/includes/header.php';

$code = trim($_GET['code'] ?? ($_POST['code'] ?? ''));
$row = null;
if ($code) {
    $stmt = $pdo->prepare("SELECT b.*, p.nama AS paket, p.harga FROM bookings b LEFT JOIN packages p ON p.id=b.package_id WHERE b.tracking_code=?");
    $stmt->execute([$code]);
    $row = $stmt->fetch();
}
?>
<section class="section" style="padding-top:3.5rem;">
  <div class="container" style="max-width:820px;">
    <div class="section-label"><?= e(ui("Tracking")) ?></div>
    <h2 class="section-title"><?= e(ui("Track your tour")) ?></h2>
    <p class="section-desc"><?= e(ui("Enter the booking code you received when booking.")) ?></p>

    <form method="get" class="form-aik mb-4">
      <div class="d-flex gap-2 flex-wrap">
        <input name="code" class="form-control" style="flex:1;min-width:220px;" placeholder="<?= e(ui('Example: Aik-261225-AB12')) ?>" value="<?= e($code) ?>" required>
        <button class="btn-aik"><?= e(ui("Track")) ?></button>
      </div>
    </form>

    <?php if ($code && !$row): ?>
      <div class="alert-aik" style="background:#fbe8e8;border-color:#f0b7b7;color:#8e2c2c;">
        <?= e(ui('Booking code not found. Check the code and try again.')) ?>
      </div>
    <?php endif; ?>

    <?php if ($row): ?>
      <?php
        $steps = ['baru' => 1, 'diproses' => 2, 'selesai' => 3, 'batal' => 0];
        $current = $steps[$row['status']] ?? 1;
      ?>
      <div class="card-aik" style="padding:1.6rem;">
        <div class="d-flex justify-content-between flex-wrap gap-2 mb-3">
          <div>
            <span class="badge-aik"><?= e(booking_status($row['status'])) ?></span>
            <h4 style="margin:0.6rem 0 0.2rem;font-family:var(--font-serif);color:var(--ocean);">
              <?= e($row['package_id'] && $row['paket'] ? content_text('packages', ['id' => $row['package_id'], 'nama' => $row['paket']], 'nama') : ui('Custom package')) ?>
            </h4>
            <div class="meta"><?= e(ui('Code:')) ?> <strong><?= e($row['tracking_code']) ?></strong></div>
          </div>
          <a href="chat.php?ref=<?= e($row['tracking_code']) ?>" class="btn-aik" style="background:#25D366;">💬 Chat CS</a>
        </div>

        <table class="table table-borderless" style="font-size:0.9rem;">
          <tr><td style="color:var(--muted);"><?= e(ui("Name")) ?></td><td><strong><?= e($row['nama']) ?></strong></td></tr>
          <tr><td style="color:var(--muted);"><?= e(ui("Trip date")) ?></td><td><?= e($row['tanggal_trip']) ?></td></tr>
          <tr><td style="color:var(--muted);"><?= e(ui("Travelers")) ?></td><td><?= (int)$row['jumlah_orang'] ?></td></tr>
          <tr><td style="color:var(--muted);"><?= e(ui("Country")) ?></td><td><?= e($row['negara']) ?></td></tr>
          <?php if ($row['harga']): ?>
          <tr><td style="color:var(--muted);"><?= e(ui("Estimated total")) ?></td><td><strong>Rp <?= number_format($row['harga'] * $row['jumlah_orang'], 0, ',', '.') ?></strong></td></tr>
          <?php endif; ?>
        </table>

        <?php if ($row['status'] === 'batal'): ?>
          <div class="alert-aik" style="background:#fbe8e8;border-color:#f0b7b7;color:#8e2c2c;"><?= e(ui('Booking cancelled. Contact support for more information.')) ?></div>
        <?php else: ?>
          <div style="margin-top:1.2rem;">
            <strong style="font-size:0.86rem;color:var(--ocean);"><?= e(ui("Trip progress")) ?></strong>
            <div style="display:flex;gap:0.5rem;margin-top:0.8rem;flex-wrap:wrap;">
              <?php
                $labels = [1 => ui('Booked'), 2 => ui('Processing'), 3 => ui('Completed')];
                foreach ($labels as $num => $lbl):
                  $done = $current >= $num;
              ?>
                <div style="flex:1;min-width:110px;text-align:center;padding:0.7rem;border-radius:12px;border:1.5px solid <?= $done ? '#2f7eb3' : '#dbe3ee' ?>;background:<?= $done ? '#eaf4fd' : '#f8fafc' ?>;color:<?= $done ? '#0b2545' : '#94a3b8' ?>;font-weight:700;font-size:0.82rem;">
                  <?= $done ? '✓ ' : '' ?><?= $lbl ?>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
