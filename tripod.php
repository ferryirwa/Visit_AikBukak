<?php
$pageTitle = 'Tripod & Google — Visit Aikbukak';
require __DIR__ . '/includes/header.php';
$rows = $pdo->query("SELECT * FROM tripod ORDER BY id DESC")->fetchAll();
?>
<section class="section" style="padding-top:3.5rem;">
  <div class="container">
    <div class="section-label"><?= e(ui("Featured On")) ?></div>
    <h2 class="section-title"><?= e(ui("Find us on Tripod & Google")) ?></h2>
    <p class="section-desc"><?= e(ui("External listings, maps, and reviews from trusted platforms.")) ?></p>
    <div class="row g-4">
      <?php if (!$rows): ?>
        <div class="col-12"><p class="text-muted"><?= e(ui("No listings yet.")) ?></p></div>
      <?php endif; ?>
      <?php foreach ($rows as $r): ?>
      <div class="col-md-6">
        <div class="card-aik">
          <div class="body">
            <span class="badge-aik"><?= htmlspecialchars($r['platform']) ?></span>
            <h5 class="mt-2"><?= e(content_text('tripod', $r, 'nama')) ?></h5>
            <p class="desc"><?= nl2br(e(content_text('tripod', $r, 'deskripsi'))) ?></p>
            <a href="<?= htmlspecialchars($r['url']) ?>" target="_blank" rel="noopener" class="btn-card"><?= e(ui('Open Listing')) ?> &nearr;</a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
