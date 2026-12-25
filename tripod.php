<?php
$pageTitle = 'Tripod & Google — Visit Aikbukak';
require __DIR__ . '/includes/header.php';
$rows = $pdo->query("SELECT * FROM tripod ORDER BY id DESC")->fetchAll();
?>
<section class="section" style="padding-top:3.5rem;">
  <div class="container">
    <div class="section-label">Featured On</div>
    <h2 class="section-title">Find us on Tripod & Google</h2>
    <p class="section-desc">External listings, maps, and reviews from trusted platforms.</p>
    <div class="row g-4">
      <?php if (!$rows): ?>
        <div class="col-12"><p class="text-muted">No listings yet.</p></div>
      <?php endif; ?>
      <?php foreach ($rows as $r): ?>
      <div class="col-md-6">
        <div class="card-aik">
          <div class="body">
            <span class="badge-aik"><?= htmlspecialchars($r['platform']) ?></span>
            <h5 class="mt-2"><?= htmlspecialchars($r['nama']) ?></h5>
            <p class="desc"><?= nl2br(htmlspecialchars($r['deskripsi'])) ?></p>
            <a href="<?= htmlspecialchars($r['url']) ?>" target="_blank" class="btn-card">Open Listing ↗</a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>