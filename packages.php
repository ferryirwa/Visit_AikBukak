<?php
$pageTitle = 'Tour Packages — Visit Aikbukak';
require __DIR__ . '/includes/header.php';
$rows = $pdo->query("SELECT * FROM packages WHERE status='aktif' ORDER BY id DESC")->fetchAll();
?>
<section class="hero-wrap" style="padding-bottom:1rem;">
  <div class="container">
    <div class="section-label">Packages</div>
    <h2 class="section-title">Find your perfect journey</h2>
    <p class="section-desc">From short day hikes to multi-day immersions — choose the experience that fits your pace.</p>
  </div>
</section>

<!-- BENTUK KARTU MELENGKUNG -->
<section class="fan-section" style="padding-top:3rem;">
  <div class="container fan-inner">
    <div class="fan-head">
      <div>
        <div class="section-label" style="color:var(--mint);">Curated Trips</div>
        <h2>Our Signature Packages</h2>
      </div>
      <p>Hover a card to see it lift. Click to open details and book instantly.</p>
    </div>

    <div class="fan-row">
      <?php if (!$rows): ?>
        <?php
        $defaultFan = [
          ['Alpine Lakes', 'from $799', 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=600&q=80'],
          ['Desert Trails', 'from $999', 'https://images.unsplash.com/photo-1509316785289-025f5b846b35?w=600&q=80'],
          ['Golden Dunes', 'from $849', 'https://images.unsplash.com/photo-1547234935-80c7145ec969?w=600&q=80'],
          ['Mountain Hike', 'from $699', 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=600&q=80'],
          ['Coastal Village','from $749', 'https://images.unsplash.com/photo-1516483638261-f4dbaf036963?w=600&q=80'],
        ];
        foreach ($defaultFan as [$title, $sub, $img]): ?>
          <a href="booking.php" class="fan-card" style="text-decoration:none;">
            <img src="<?= $img ?>" alt="<?= e($title) ?>">
            <div class="fan-cap">
              <strong><?= e($title) ?></strong>
              <span><?= e($sub) ?></span>
            </div>
          </a>
        <?php endforeach; ?>
      <?php else: ?>
        <?php foreach (array_slice($rows, 0, 5) as $r): ?>
          <a href="package.php?id=<?= $r['id'] ?>" class="fan-card" style="text-decoration:none;">
            <?php if ($r['gambar']): ?>
              <img src="uploads/<?= e($r['gambar']) ?>" alt="<?= e($r['nama']) ?>">
            <?php else: ?>
              <img src="https://images.unsplash.com/photo-1501785888041-af3ef285b470?w=600&q=80" alt="<?= e($r['nama']) ?>">
            <?php endif; ?>
            <div class="fan-cap">
              <strong><?= e($r['nama']) ?></strong>
              <span>Rp <?= number_format($r['harga'],0,',','.') ?> · ≈ $<?= number_format($r['harga']/15500,0) ?></span>
            </div>
          </a>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- DETAIL GRID SEMUA PAKET -->
<section class="section">
  <div class="container">
    <div class="section-label">All Packages</div>
    <h2 class="section-title">Browse every tour</h2>
    <p class="section-desc">Complete list with details, duration, and instant booking.</p>

    <div class="row g-4">
      <?php if (!$rows): ?>
        <div class="col-12"><p class="text-muted">No packages available yet.</p></div>
      <?php endif; ?>
      <?php foreach ($rows as $r): ?>
      <div class="col-md-6 col-lg-4">
        <div class="card-aik">
          <?php if ($r['gambar']): ?>
            <img src="uploads/<?= e($r['gambar']) ?>" class="thumb" alt="<?= e($r['nama']) ?>">
          <?php else: ?>
            <div class="thumb-empty">No image</div>
          <?php endif; ?>
          <div class="body">
            <span class="badge-aik"><?= e($r['kategori']) ?></span>
            <h5 class="mt-2"><?= e($r['nama']) ?></h5>
            <div class="meta"><?= e($r['durasi']) ?></div>
            <p class="desc"><?= nl2br(e($r['deskripsi'])) ?></p>
            <div class="price">
              Rp <?= number_format($r['harga'],0,',','.') ?>
              <small>≈ $<?= number_format($r['harga']/15500,0) ?> USD</small>
            </div>
            <div class="d-flex gap-2 mt-2">
              <a href="package.php?id=<?= $r['id'] ?>" class="btn-card" style="flex:1;background:#134074;">Details</a>
              <a href="booking.php?package_id=<?= $r['id'] ?>" class="btn-card" style="flex:1;">Book</a>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>