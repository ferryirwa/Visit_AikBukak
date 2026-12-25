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
    echo '<section class="section"><div class="container text-center"><h1>Package not found</h1><p>The tour you are looking for is not available.</p><a href="packages.php" class="btn-aik">Back to Packages</a></div></section>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$pageTitle = $p['nama'] . ' — Visit Aikbukak';
$metaDesc  = substr(strip_tags($p['deskripsi']), 0, 160);
$ogImage   = $p['gambar'] ? ('/visit-aikbukak/uploads/' . $p['gambar']) : '/visit-aikbukak/assets/img/og-default.jpg';
require __DIR__ . '/includes/header.php';
?>
<section class="section" style="padding-top:3rem;">
  <div class="container">
    <div class="mb-3"><a href="packages.php" style="color:var(--moss);text-decoration:none;">← Back to packages</a></div>
    <div class="row g-4">
      <div class="col-lg-7">
        <?php if ($p['gambar']): ?>
          <img src="uploads/<?= e($p['gambar']) ?>" class="img-fluid rounded-4 shadow-sm" style="width:100%;max-height:460px;object-fit:cover;" alt="<?= e($p['nama']) ?>">
        <?php else: ?>
          <div class="thumb-empty" style="height:340px;border-radius:16px;">No image</div>
        <?php endif; ?>
      </div>
      <div class="col-lg-5">
        <span class="badge-aik"><?= e($p['kategori']) ?></span>
        <h1 class="section-title" style="margin-top:0.8rem;"><?= e($p['nama']) ?></h1>
        <div class="meta mb-3" style="color:var(--muted);"><?= e($p['durasi']) ?></div>
        <div class="price" style="font-size:1.7rem;font-weight:800;color:var(--forest);margin:1rem 0;">
          Rp <?= number_format($p['harga'],0,',','.') ?>
          <small style="display:block;font-size:0.9rem;color:var(--muted);font-weight:500;">
            ≈ $<?= number_format($p['harga']/15500,0) ?> USD per person
          </small>
        </div>
        <p style="color:#444;"><?= nl2br(e($p['deskripsi'])) ?></p>
        <div class="mt-4 d-flex gap-2 flex-wrap">
          <a href="booking.php?package_id=<?= $p['id'] ?>" class="btn-aik"><?= t('book_this') ?></a>
          <a href="https://wa.me/6281234567890?text=<?= urlencode('Hi, I am interested in: ' . $p['nama']) ?>" target="_blank" class="btn-aik" style="background:#25D366;">Ask on WhatsApp</a>
        </div>
      </div>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>