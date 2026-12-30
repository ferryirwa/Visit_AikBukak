<?php
$pageTitle = 'Gallery — Visit Aikbukak';
require __DIR__ . '/includes/header.php';
$rows = $pdo->query("SELECT * FROM gallery ORDER BY id DESC")->fetchAll();
?>
<section class="collection-section gallery-page">
  <div class="container">
    <div class="section-label"><?= e(ui("Gallery")) ?></div>
    <h2 class="section-title"><?= e(ui("Moments from Aikbukak")) ?></h2>
    <p class="section-desc"><?= e(ui("A visual journey through forests, rivers, and the people who call this place home.")) ?></p>
    <?php if (!$rows): ?>
      <p class="text-muted"><?= e(ui("No photos yet.")) ?></p>
    <?php else: ?>
    <div class="gallery-showcase">
      <?php foreach ($rows as $r): ?>
        <a class="browse-card photo-tile" id="photo-<?= (int)$r['id'] ?>" href="uploads/<?= e($r['gambar']) ?>" target="_blank" rel="noopener" aria-label="<?= e(content_text('gallery', $r, 'judul') ?: ui('Open photo')) ?>">
          <img src="uploads/<?= e($r['gambar']) ?>" alt="" loading="lazy" decoding="async">
          <?php if ($r['judul']): ?><span><?= e(content_text('gallery', $r, 'judul')) ?></span><?php endif; ?>
        </a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
