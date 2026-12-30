<?php
$id = (int)($_GET['id'] ?? 0);
require __DIR__ . '/config/db.php';
$stmt = $pdo->prepare("SELECT * FROM packages WHERE id=? AND status='aktif'");
$stmt->execute([$id]);
$p = $stmt->fetch();

if (!$p) {
    http_response_code(404);
    $pageTitle = 'Package not found';
    require __DIR__ . '/includes/header.php';
    ?>
    <section class="section package-detail"><div class="container text-center">
      <h1><?= e(ui('Package not found')) ?></h1>
      <p><?= e(ui('The tour you are looking for is not available.')) ?></p>
      <a href="packages.php" class="btn-aik"><?= e(ui('Back to Packages')) ?></a>
    </div></section>
    <?php
    require __DIR__ . '/includes/footer.php';
    exit;
}

require_once __DIR__ . '/includes/lang.php';
require_once __DIR__ . '/includes/content_text.php';
require_once __DIR__ . '/includes/editor_details.php';
$details = editor_details($pdo, 'packages', (int)$p['id']);
$pageTitle = content_text('packages', $p, 'nama') . ' — Visit Aikbukak';
$metaDesc  = substr(strip_tags(content_text('packages', $p, 'deskripsi')), 0, 160);
$ogImage   = $p['gambar'] ? ('/visit-aikbukak/uploads/' . $p['gambar']) : '/visit-aikbukak/assets/img/og-default.jpg';
require __DIR__ . '/includes/header.php';
?>
<section class="section package-detail">
  <div class="container">
    <div class="mb-3"><a href="packages.php" style="color:var(--moss);text-decoration:none;">&larr; <?= e(ui('Back to packages')) ?></a></div>
    <div class="row g-4">
      <div class="col-lg-7">
        <?php if ($p['gambar']): ?>
          <img src="uploads/<?= e($p['gambar']) ?>" class="img-fluid rounded-4 shadow-sm" style="width:100%;max-height:460px;object-fit:cover;" alt="<?= e(content_text('packages', $p, 'nama')) ?>">
        <?php else: ?>
          <div class="thumb-empty" style="height:340px;border-radius:16px;"><?= e(ui("No image")) ?></div>
        <?php endif; ?>
      </div>
      <div class="col-lg-5">
        <span class="badge-aik"><?= e(ui($p['kategori'] === 'lokal' ? 'Local' : 'International')) ?></span>
        <h1 class="section-title" style="margin-top:0.8rem;"><?= e(content_text('packages', $p, 'nama')) ?></h1>
        <div class="meta mb-3" style="color:var(--muted);"><?= e(content_text('packages', $p, 'durasi')) ?></div>
        <div class="price" style="font-size:1.7rem;font-weight:800;color:var(--forest);margin:1rem 0;">
          Rp <?= number_format($p['harga'],0,',','.') ?>
          <small style="display:block;font-size:0.9rem;color:var(--muted);font-weight:500;">
            ≈ $<?= number_format($p['harga']/15500,0) ?> <?= e(ui("USD per person")) ?>
          </small>
        </div>
        <p style="color:#444;"><?= nl2br(e(content_text('packages', $p, 'deskripsi'))) ?></p>
        <div class="mt-4 d-flex gap-2 flex-wrap">
          <a href="booking.php?package_id=<?= $p['id'] ?>" class="btn-aik"><?= t('book_this') ?></a>
          <a href="https://wa.me/6281234567890?text=<?= urlencode(($lang === 'id' ? 'Halo, saya tertarik dengan: ' : 'Hi, I am interested in: ') . content_text('packages', $p, 'nama')) ?>" target="_blank" rel="noopener" class="btn-aik" style="background:#25D366;"><?= e(ui("Ask on WhatsApp")) ?></a>
        </div>
      </div>
    </div>
    <?php foreach (['meeting'=>'Meeting point','itinerary'=>'Itinerary','includes'=>'Included','excludes'=>'Not included','requirements'=>'Requirements','cancellation'=>'Cancellation policy'] as $field=>$label):
      $value = editor_detail_text($details, $field, $lang);
      if ($value === '') continue;
    ?>
      <section class="package-information">
        <h2><?= e(ui($label)) ?></h2><p><?= nl2br(e($value)) ?></p>
      </section>
    <?php endforeach; ?>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
