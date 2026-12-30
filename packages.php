<?php
$pageTitle = 'Tour Packages — Visit Aikbukak';
require __DIR__ . '/includes/header.php';
$rows = $pdo->query("SELECT * FROM packages WHERE status='aktif' ORDER BY id DESC")->fetchAll();
?>
<section class="collection-section package-page">
  <div class="container">
    <div class="collection-heading">
      <div>
        <div class="section-label"><?= $lang === 'id' ? 'Paket wisata' : 'Tour packages' ?></div>
        <h1 class="section-title"><?= $lang === 'id' ? 'Semua paket wisata' : 'All tour packages' ?></h1>
        <p class="section-desc"><?= $lang === 'id' ? 'Pilih paket untuk melihat informasi lengkap dan melakukan pemesanan.' : 'Select a package for full details and booking.' ?></p>
      </div>
      <?php if (count($rows) > 1): ?>
        <div class="collection-actions">
          <?php $railId = 'all-packages'; require __DIR__ . '/includes/rail_controls.php'; ?>
        </div>
      <?php endif; ?>
    </div>
    <?php if (!$rows): ?>
      <p class="collection-empty"><?= $lang === 'id' ? 'Belum ada paket wisata.' : 'No tours available yet.' ?></p>
    <?php else: ?>
      <div class="collection-grid package-collection" id="all-packages" tabindex="0" aria-label="<?= e(ui("Tour packages")) ?>">
        <?php foreach ($rows as $p) require __DIR__ . '/includes/package_card.php'; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
