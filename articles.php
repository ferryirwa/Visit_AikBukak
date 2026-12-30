<?php
$pageTitle = 'Travel Articles — Visit Aikbukak';
require __DIR__ . '/includes/header.php';
$rows = $pdo->query("SELECT * FROM articles ORDER BY id DESC")->fetchAll();
require_once __DIR__ . '/includes/editor_details.php';
?>
<section class="section" style="padding-top:3.5rem;">
  <div class="container">
    <div class="section-label"><?= e(ui("Journal")) ?></div>
    <h2 class="section-title"><?= e(ui("Stories from the field")) ?></h2>
    <p class="section-desc"><?= e(ui("Guides, tips, and reflections to help you travel deeper and smarter.")) ?></p>
    <div class="row g-4">
      <?php if (!$rows): ?>
        <div class="col-12"><p class="text-muted"><?= e(ui("No articles yet.")) ?></p></div>
      <?php endif; ?>
      <?php foreach ($rows as $r): ?>
      <div class="col-md-6">
        <div class="card-aik">
          <?php if ($r['gambar']): ?>
            <img src="uploads/<?= e($r['gambar']) ?>" class="thumb" alt="<?= e(content_text('articles', $r, 'judul')) ?>">
          <?php else: ?>
            <div class="thumb-empty"><?= e(ui("No image")) ?></div>
          <?php endif; ?>
          <div class="body">
            <h5><a href="article.php?slug=<?= e($r['slug']) ?>" style="text-decoration:none;color:inherit;"><?= e(content_text('articles', $r, 'judul')) ?></a></h5>
            <div class="meta"><?= e($r['penulis']) ?> • <?= ui_date($r['created_at']) ?></div>
            <?php $summary = editor_detail_text(editor_details($pdo, 'articles', (int)$r['id']), 'summary', $lang); ?>
            <p class="desc"><?= nl2br(e($summary !== '' ? $summary : substr(content_text('articles', $r, 'konten'),0,220) . '...')) ?></p>
            <a href="article.php?slug=<?= e($r['slug']) ?>" class="btn-card"><?= e(ui("Read more")) ?></a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
