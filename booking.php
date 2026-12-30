<?php
$pageTitle = 'Book Your Trip — Visit Aikbukak';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/chat_helper.php';

$packages = $pdo->query("SELECT * FROM packages WHERE status='aktif'")->fetchAll();
$sent = false; $tracking = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $nama = clean($_POST['nama'] ?? '');
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $tanggal = $_POST['tanggal_trip'] ?? '';

    if (!$nama) $errors[] = 'Name is required.';
    if (!$email) $errors[] = 'Valid email is required.';
    if (!$tanggal) $errors[] = 'Travel date is required.';

    if (!$errors) {
        $tracking = generate_tracking_code($pdo);
        $stmt = $pdo->prepare("INSERT INTO bookings (tracking_code,package_id,nama,email,telepon,negara,tanggal_trip,jumlah_orang,pesan) VALUES (?,?,?,?,?,?,?,?,?)");
        $stmt->execute([
            $tracking,
            $_POST['package_id'] ?: null,
            $nama, $email,
            clean($_POST['telepon'] ?? ''),
            clean($_POST['negara'] ?? ''),
            $tanggal,
            max(1, (int)($_POST['jumlah_orang'] ?? 1)),
            clean($_POST['pesan'] ?? '')
        ]);
        $sent = true;
        $_SESSION['service_tools'] = true;
        $_SESSION['latest_tracking'] = $tracking;
    }
}
require __DIR__ . '/includes/header.php';
?>
<section class="section" style="padding-top:3.5rem;">
  <div class="container" style="max-width:860px;">
    <div class="section-label"><?= e(ui("Booking")) ?></div>
    <h2 class="section-title"><?= e(ui("Reserve your spot")) ?></h2>
    <p class="section-desc"><?= e(ui("Tell us about your trip. You'll receive a tracking code to monitor your booking.")) ?></p>

    <?php if ($sent): ?>
      <div class="alert-aik" style="background:#e6f5ec;border-color:#b7e0c8;color:#1d6b46;">
        <strong><?= e(ui("Booking received!")) ?></strong><br>
        <?= e(ui('Your tracking code:')) ?> <strong style="font-size:1.1rem;letter-spacing:1px;"><?= e($tracking) ?></strong><br>
        <?= e(ui('Save this code to track your booking.')) ?><br><br>
        <a href="track.php?code=<?= urlencode($tracking) ?>" class="btn-aik" style="margin-right:0.5rem;"><?= e(ui('Track Tour')) ?> &rarr;</a>
        <a href="chat.php" class="btn-aik" style="background:#25D366;"><?= e(ui("Chat CS")) ?></a>
      </div>
    <?php endif; ?>

    <?php if ($errors): ?>
      <div class="alert-aik" style="background:#fbe8e8;border-color:#f0b7b7;color:#8e2c2c;">
        <ul class="mb-0"><?php foreach ($errors as $er): ?><li><?= e(ui($er)) ?></li><?php endforeach; ?></ul>
      </div>
    <?php endif; ?>

    <form method="post" class="form-aik">
      <?= csrf_field() ?>
      <div class="row g-3">
        <div class="col-md-6"><label><?= e(ui("Tour Package")) ?></label>
          <select name="package_id" class="form-select">
            <option value="">&mdash; <?= e(ui('Choose a package')) ?> &mdash;</option>
            <?php foreach ($packages as $p): ?>
              <option value="<?= $p['id'] ?>" <?= (($_GET['package_id']??'')==$p['id'])?'selected':'' ?>>
                <?= e(content_text('packages', $p, 'nama')) ?> — Rp <?= number_format($p['harga'],0,',','.') ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-6"><label><?= e(ui("Full Name")) ?></label><input name="nama" class="form-control" required></div>
        <div class="col-md-6"><label>Email</label><input type="email" name="email" class="form-control" required></div>
        <div class="col-md-6"><label><?= e(ui("Phone / WhatsApp")) ?></label><input name="telepon" class="form-control"></div>
        <div class="col-md-6"><label><?= e(ui("Country")) ?></label><input name="negara" class="form-control"></div>
        <div class="col-md-6"><label><?= e(ui("Travel Date")) ?></label><input type="date" name="tanggal_trip" class="form-control" required></div>
        <div class="col-md-6"><label><?= e(ui("Number of Travelers")) ?></label><input type="number" name="jumlah_orang" class="form-control" value="1" min="1"></div>
        <div class="col-12"><label><?= e(ui("Special Requests")) ?></label><textarea name="pesan" class="form-control" rows="3"></textarea></div>
        <div class="col-12">
          <button class="btn-aik"><?= e(ui("Send Booking Request")) ?></button>
          <a href="https://wa.me/6281234567890" target="_blank" class="btn-aik" style="background:#25D366;margin-left:0.5rem;">WhatsApp CS</a>
        </div>
      </div>
    </form>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
