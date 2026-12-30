<?php
$slug = $_GET['slug'] ?? '';
require __DIR__ . '/config/db.php';
$stmt = $pdo->prepare("SELECT * FROM articles WHERE slug=?");
$stmt->execute([$slug]);
$a = $stmt->fetch();

if (!$a) {
    http_response_code(404);
    $pageTitle = 'Article not found';
    require __DIR__ . '/includes/header.php';
    ?>
    <section class="section package-detail"><div class="container text-center">
      <h1><?= e(ui('Article not found')) ?></h1>
      <a href="articles.php" class="btn-aik"><?= e(ui('Back to Articles')) ?></a>
    </div></section>
    <?php
    require __DIR__ . '/includes/footer.php';
    exit;
}

require_once __DIR__ . '/includes/lang.php';
require_once __DIR__ . '/includes/content_text.php';
require_once __DIR__ . '/includes/editor_details.php';
$details = editor_details($pdo, 'articles', (int)$a['id']);
$seo = editor_detail_text($details, 'seo', $lang);
$summary = editor_detail_text($details, 'summary', $lang);
$tags = editor_detail_text($details, 'tags', $lang);
$pageTitle = content_text('articles', $a, 'judul') . ' — Visit Aikbukak';
$metaDesc  = $seo !== '' ? $seo : substr(strip_tags(content_text('articles', $a, 'konten')), 0, 160);
$ogImage   = $a['gambar'] ? ('/visit-aikbukak/uploads/' . $a['gambar']) : '/visit-aikbukak/assets/img/og-default.jpg';
require __DIR__ . '/includes/header.php';
?>
<section class="section" style="padding-top:3rem;">
  <div class="container" style="max-width:820px;">
    <div class="mb-3"><a href="articles.php" style="color:var(--moss);text-decoration:none;">&larr; <?= e(ui('Back to articles')) ?></a></div>
    <h1 class="section-title"><?= e(content_text('articles', $a, 'judul')) ?></h1>
    <div class="meta mb-4" style="color:var(--muted);font-size:0.9rem;">
      <?= e($a['penulis']) ?> • <?= ui_date($a['created_at']) ?>
    </div>
    <?php if ($a['gambar']): ?>
      <img src="uploads/<?= e($a['gambar']) ?>" class="img-fluid rounded-4 shadow-sm mb-4" style="width:100%;max-height:440px;object-fit:cover;" alt="<?= e(content_text('articles', $a, 'judul')) ?>">
    <?php endif; ?>
    <?php if ($summary !== ''): ?><p class="article-summary"><?= nl2br(e($summary)) ?></p><?php endif; ?>
    <div style="font-size:1.05rem;line-height:1.85;color:#2a2a2a;">
      <?= nl2br(e(content_text('articles', $a, 'konten'))) ?>
    </div>
    <?php if ($tags !== ''): ?><p class="article-tags"><?= e(ui('Keywords')) ?>: <?= e($tags) ?></p><?php endif; ?>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
