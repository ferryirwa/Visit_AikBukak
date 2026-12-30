<?php
$pageTitle = 'Traveler Stories — Visit Aikbukak';
require __DIR__ . '/includes/header.php';
$rows = $pdo->query("SELECT * FROM experiences ORDER BY id DESC")->fetchAll();
?>
<section class="section" style="padding-top:3.5rem;">
  <div class="container">
    <div class="section-label"><?= e(ui("Traveler Stories")) ?></div>
    <h2 class="section-title"><?= e(ui("Real voices, real journeys")) ?></h2>
    <p class="section-desc"><?= e(ui("Words from travelers who walked our trails and stayed with our communities.")) ?></p>
    <div class="row g-4">
      <?php if (!$rows): ?>
        <div class="col-12"><p class="text-muted"><?= e(ui("No stories yet.")) ?></p></div>
      <?php endif; ?>
      <?php foreach ($rows as $r): ?>
      <div class="col-md-4">
        <div class="card-aik">
          <?php if ($r['foto']): ?>
            <img src="uploads/<?= htmlspecialchars($r['foto']) ?>" class="thumb" alt="<?= htmlspecialchars($r['nama']) ?>">
          <?php else: ?>
            <div class="thumb-empty"><?= e(ui("No photo")) ?></div>
          <?php endif; ?>
          <div class="body">
            <h5><?= htmlspecialchars($r['nama']) ?></h5>
            <div class="meta"><?= e(content_text('experiences', $r, 'negara')) ?></div>
            <p class="desc">“<?= nl2br(e(content_text('experiences', $r, 'cerita'))) ?>”</p>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>