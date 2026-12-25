<?php
$pageTitle = 'Reviews — Visit Aikbukak';
require __DIR__ . '/includes/header.php';

$sent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $nama = clean($_POST['nama'] ?? '');
    $nilai = (int)($_POST['nilai'] ?? 0);
    if ($nama && $nilai >= 1 && $nilai <= 5) {
        $stmt = $pdo->prepare("INSERT INTO ratings (nama,email,nilai,komentar) VALUES (?,?,?,?)");
        $stmt->execute([$nama, clean($_POST['email'] ?? ''), $nilai, clean($_POST['komentar'] ?? '')]);
        $sent = true;
    }
}
$rows = $pdo->query("SELECT * FROM ratings ORDER BY id DESC LIMIT 12")->fetchAll();
$avg  = $pdo->query("SELECT AVG(nilai) FROM ratings")->fetchColumn();
?>
<section class="section" style="padding-top:3.5rem;">
  <div class="container">
    <div class="section-label">Reviews</div>
    <h2 class="section-title">What travelers say</h2>
    <p class="section-desc">
      <?php if ($avg): ?>
        Average rating: <span class="stars"><?= str_repeat('★', round($avg)) ?></span> <?= number_format($avg,1) ?>/5
      <?php else: ?>
        Be the first to share your experience.
      <?php endif; ?>
    </p>

    <?php if ($sent): ?><div class="alert-aik">Thank you! Your review has been submitted.</div><?php endif; ?>

    <div class="row g-4">
      <div class="col-lg-5">
        <form method="post" class="form-aik">
          <?= csrf_field() ?>
          <div class="mb-3"><label>Name</label><input name="nama" class="form-control" required></div>
          <div class="mb-3"><label>Email (optional)</label><input type="email" name="email" class="form-control"></div>
          <div class="mb-3"><label>Rating</label>
            <select name="nilai" class="form-select" required>
              <option value="">— Choose —</option>
              <?php for($i=5;$i>=1;$i--): ?><option value="<?= $i ?>"><?= str_repeat('★', $i) ?></option><?php endfor; ?>
            </select>
          </div>
          <div class="mb-3"><label>Your review</label><textarea name="komentar" class="form-control" rows="3"></textarea></div>
          <button class="btn-aik w-100">Submit Review</button>
        </form>
      </div>
      <div class="col-lg-7">
        <?php if (!$rows): ?><p class="text-muted">No reviews yet.</p><?php endif; ?>
        <?php foreach ($rows as $r): ?>
          <div class="card-aik mb-3">
            <div class="body">
              <strong><?= e($r['nama']) ?></strong>
              <span class="stars ms-2"><?= str_repeat('★', (int)$r['nilai']) ?></span>
              <p class="desc mb-0 mt-2"><?= nl2br(e($r['komentar'])) ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>