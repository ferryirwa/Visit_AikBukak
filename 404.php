<?php
http_response_code(404);
$pageTitle = 'Page not found — Visit Aikbukak';
require __DIR__ . '/includes/header.php';
?>
<section class="section" style="padding-top:5rem;padding-bottom:5rem;">
  <div class="container text-center">
    <div style="font-size:5rem;font-weight:800;color:var(--forest);line-height:1;">404</div>
    <h1 class="section-title mt-2"><?= e(ui("Lost in the forest?")) ?></h1>
    <p class="section-desc mx-auto"><?= e(ui("The page you are looking for doesn't exist — but plenty of trails do.")) ?></p>
    <a href="index.php" class="btn-aik"><?= e(ui("Back to Home")) ?></a>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>