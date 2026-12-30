<?php
$pageTitle = 'Contact — Visit Aikbukak';
require __DIR__ . '/includes/header.php';

$sent = false;
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $nama = clean($_POST['nama'] ?? '');
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $pesan = clean($_POST['pesan'] ?? '');
    if (!$nama) $errors[] = 'Name is required.';
    if (!$email) $errors[] = 'Valid email is required.';
    if (!$pesan) $errors[] = 'Message is required.';
    if (!$errors) {
        $stmt = $pdo->prepare("INSERT INTO contacts (nama,email,subjek,pesan) VALUES (?,?,?,?)");
        $stmt->execute([$nama, $email, clean($_POST['subjek'] ?? ''), $pesan]);
        $sent = true;
    }
}
?>
<section class="section" style="padding-top:3.5rem;">
  <div class="container">
    <div class="section-label"><?= e(ui("Contact")) ?></div>
    <h2 class="section-title"><?= e(ui("Let's plan your trip")) ?></h2>
    <p class="section-desc"><?= e(ui("Questions about tours, accessibility, or custom itineraries? We usually reply within 24 hours.")) ?></p>

    <?php if ($sent): ?><div class="alert-aik"><?= e(ui("Message sent! We'll get back to you shortly.")) ?></div><?php endif; ?>
    <?php if ($errors): ?>
      <div class="alert-aik" style="background:#fbe8e8;border-color:#f0b7b7;color:#8e2c2c;">
        <ul class="mb-0"><?php foreach ($errors as $er): ?><li><?= e(ui($er)) ?></li><?php endforeach; ?></ul>
      </div>
    <?php endif; ?>

    <div class="row g-4">
      <div class="col-lg-7">
        <form method="post" class="form-aik">
          <?= csrf_field() ?>
          <div class="row g-3">
            <div class="col-md-6"><label><?= e(ui("Name")) ?></label><input name="nama" class="form-control" required></div>
            <div class="col-md-6"><label>Email</label><input type="email" name="email" class="form-control" required></div>
            <div class="col-12"><label><?= e(ui("Subject")) ?></label><input name="subjek" class="form-control"></div>
            <div class="col-12"><label><?= e(ui("Message")) ?></label><textarea name="pesan" class="form-control" rows="5" required></textarea></div>
            <div class="col-12"><button class="btn-aik"><?= e(ui("Send Message")) ?></button></div>
          </div>
        </form>
      </div>
      <div class="col-lg-5">
        <div class="form-aik">
          <h5 class="mb-3"><?= e(ui("Other ways to reach us")) ?></h5>
          <p class="mb-2"><strong>WhatsApp</strong><br><a href="https://wa.me/6281234567890" target="_blank">+62 812 3456 7890</a></p>
          <p class="mb-2"><strong>Email</strong><br><a href="mailto:hello@visitaikbukak.com">hello@visitaikbukak.com</a></p>
          <p class="mb-0"><strong><?= e(ui("Office hours")) ?></strong><br><?= e(ui("Mon–Sat, 08:00–18:00 (GMT+7)")) ?></p>
        </div>
      </div>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
