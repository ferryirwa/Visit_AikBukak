<?php
$pageTitle = 'Travel Articles — Visit Aikbukak';
require __DIR__ . '/includes/header.php';
$rows = $pdo->query("SELECT * FROM articles ORDER BY id DESC")->fetchAll();
?>
<section class="section" style="padding-top:3.5rem;">
  <div class="container">
    <div class="section-label">Journal</div>
    <h2 class="section-title">Stories from the field</h2>
    <p class="section-desc">Guides, tips, and reflections to help you travel deeper and smarter.</p>
    <div class="row g-4">
      <?php if (!$rows): ?>
        <div class="col-12"><p class="text-muted">No articles yet.</p></div>
      <?php endif; ?>
      <?php foreach ($rows as $r): ?>
      <div class="col-md-6">
        <div class="card-aik">
          <?php if ($r['gambar']): ?>
            <img src="uploads/<?= e($r['gambar']) ?>" class="thumb" alt="<?= e($r['judul']) ?>">
          <?php else: ?>
            <div class="thumb-empty">No image</div>
          <?php endif; ?>
          <div class="body">
            <h5><a href="article.php?slug=<?= e($r['slug']) ?>" style="text-decoration:none;color:inherit;"><?= e($r['judul']) ?></a></h5>
            <div class="meta"><?= e($r['penulis']) ?> • <?= date('M d, Y', strtotime($r['created_at'])) ?></div>
            <p class="desc"><?= nl2br(e(substr($r['konten'],0,220))) ?>...</p>
            <a href="article.php?slug=<?= e($r['slug']) ?>" class="btn-card">Read more</a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>