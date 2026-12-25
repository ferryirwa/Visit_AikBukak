<?php
$pageTitle = 'Gallery — Visit Aikbukak';
require __DIR__ . '/includes/header.php';
$rows = $pdo->query("SELECT * FROM gallery ORDER BY id DESC")->fetchAll();
?>
<section class="section" style="padding-top:3.5rem;">
  <div class="container">
    <div class="section-label">Gallery</div>
    <h2 class="section-title">Moments from Aikbukak</h2>
    <p class="section-desc">A visual journey through forests, rivers, and the people who call this place home.</p>
    <?php if (!$rows): ?>
      <p class="text-muted">No photos yet.</p>
    <?php else: ?>
    <div class="gallery-grid">
      <?php foreach ($rows as $r): ?>
        <div class="gallery-item">
          <img src="uploads/<?= htmlspecialchars($r['gambar']) ?>" alt="<?= htmlspecialchars($r['judul']) ?>">
          <?php if ($r['judul']): ?><div class="cap"><?= htmlspecialchars($r['judul']) ?></div><?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>