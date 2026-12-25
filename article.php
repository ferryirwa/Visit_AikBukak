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
    echo '<section class="section"><div class="container text-center"><h1>Article not found</h1><a href="articles.php" class="btn-aik">Back to Articles</a></div></section>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$pageTitle = $a['judul'] . ' — Visit Aikbukak';
$metaDesc  = substr(strip_tags($a['konten']), 0, 160);
$ogImage   = $a['gambar'] ? ('/visit-aikbukak/uploads/' . $a['gambar']) : '/visit-aikbukak/assets/img/og-default.jpg';
require __DIR__ . '/includes/header.php';
?>
<section class="section" style="padding-top:3rem;">
  <div class="container" style="max-width:820px;">
    <div class="mb-3"><a href="articles.php" style="color:var(--moss);text-decoration:none;">← Back to articles</a></div>
    <h1 class="section-title"><?= e($a['judul']) ?></h1>
    <div class="meta mb-4" style="color:var(--muted);font-size:0.9rem;">
      <?= e($a['penulis']) ?> • <?= date('M d, Y', strtotime($a['created_at'])) ?>
    </div>
    <?php if ($a['gambar']): ?>
      <img src="uploads/<?= e($a['gambar']) ?>" class="img-fluid rounded-4 shadow-sm mb-4" style="width:100%;max-height:440px;object-fit:cover;" alt="<?= e($a['judul']) ?>">
    <?php endif; ?>
    <div style="font-size:1.05rem;line-height:1.85;color:#2a2a2a;">
      <?= nl2br(e($a['konten'])) ?>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>