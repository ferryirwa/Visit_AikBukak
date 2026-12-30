<?php
$pageTitle = 'Reviews — Visit Aikbukak';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/lang.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name = is_string($_POST['nama'] ?? null) ? clean($_POST['nama']) : '';
    $email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
    $comment = is_string($_POST['komentar'] ?? null) ? clean($_POST['komentar']) : '';
    $rating = (int)($_POST['nilai'] ?? 0);
    if ($name === '' || strlen($name) > 100) $errors[] = ui('Enter a name up to 100 characters.');
    if ($email !== '' && (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150)) $errors[] = ui('Enter a valid email address.');
    if ($rating < 1 || $rating > 5) $errors[] = ui('Choose a rating from 1 to 5.');
    if ($comment === '' || strlen($comment) > 3000) $errors[] = ui('Enter a review up to 3000 characters.');
    if (!$errors) {
        $pdo->prepare("INSERT INTO ratings (nama,email,nilai,komentar) VALUES (?,?,?,?)")->execute([$name,$email,$rating,$comment]);
        header('Location: ratings.php?sent=1'); exit;
    }
}
$distribution = array_fill(1, 5, 0);
foreach ($pdo->query("SELECT nilai, COUNT(*) AS total FROM ratings GROUP BY nilai")->fetchAll() as $r) {
    if (isset($distribution[(int)$r['nilai']])) $distribution[(int)$r['nilai']] = (int)$r['total'];
}
$total = array_sum($distribution); $sum = 0;
foreach ($distribution as $star=>$count) $sum += $star * $count;
$average = $total ? $sum / $total : 0;
$pages = max(1, (int)ceil($total / 9));
$page = min($pages, max(1, (int)($_GET['page'] ?? 1)));
$offset = ($page - 1) * 9;
$rows = $pdo->query("SELECT * FROM ratings ORDER BY id DESC LIMIT 9 OFFSET $offset")->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<section class="section reviews-page">
  <div class="container">
    <div class="section-label"><?= e(ui('Reviews')) ?></div>
    <h1 class="section-title"><?= e(ui('What travelers say')) ?></h1>
    <p class="section-desc"><?= e(ui('Honest ratings from visitors around the world.')) ?></p>
    <?php if (!empty($_GET['sent'])): ?><div class="alert-aik"><?= e(ui('Thank you! Your review has been submitted.')) ?></div><?php endif; ?>
    <?php foreach ($errors as $error): ?><div class="alert-aik"><?= e($error) ?></div><?php endforeach; ?>
    <div class="reviews-layout">
      <div>
        <div class="review-summary">
          <div class="review-score">
            <strong><?= $total ? number_format($average, 1) : '—' ?></strong>
            <span class="stars" aria-hidden="true">★★★★★</span>
            <small><?= $total ?> <?= e(ui('Reviews')) ?></small>
          </div>
          <div class="review-distribution">
            <?php for ($star=5; $star>=1; $star--): ?>
              <div class="rating-bar"><span><?= $star ?> ★</span>
                <div class="rating-bar-track"><i style="width:<?= $total ? 100 * $distribution[$star] / $total : 0 ?>%"></i></div>
                <small><?= $distribution[$star] ?></small>
              </div>
            <?php endfor; ?>
          </div>
        </div>
        <?php if (!$rows): ?><p class="map-note"><?= e(ui('No reviews yet.')) ?></p><?php endif; ?>
        <?php foreach ($rows as $r): ?>
          <article class="visitor-review">
            <div class="visitor-review-head">
              <span class="review-avatar" aria-hidden="true"><?= e(strtoupper(function_exists('mb_substr') ? mb_substr($r['nama'], 0, 1) : substr($r['nama'], 0, 1))) ?></span>
              <div><strong><?= e($r['nama']) ?></strong><small><?= e(ui_date($r['created_at'])) ?></small></div>
            </div>
            <div class="stars" aria-label="<?= (int)$r['nilai'] ?>/5"><?= str_repeat('★', (int)$r['nilai']) ?><span class="empty-stars"><?= str_repeat('★', 5-(int)$r['nilai']) ?></span></div>
            <p><?= nl2br(e(content_text('ratings', $r, 'komentar'))) ?></p>
          </article>
        <?php endforeach; ?>
        <?php if ($pages > 1): ?><nav class="review-pagination" aria-label="<?= e(ui('Reviews')) ?>">
          <?php for ($i=1; $i<=$pages; $i++): ?><a href="?page=<?= $i ?>" <?= $i===$page?'aria-current="page"':'' ?>><?= $i ?></a><?php endfor; ?>
        </nav><?php endif; ?>
      </div>
      <form method="post" class="form-aik review-form">
        <?= csrf_field() ?>
        <h2><?= e(ui('Share your experience')) ?></h2>
        <label for="reviewName"><?= e(ui('Name')) ?></label>
        <input id="reviewName" name="nama" class="form-control" maxlength="100" required value="<?= e(is_string($_POST['nama'] ?? null) ? $_POST['nama'] : '') ?>">
        <label for="reviewEmail"><?= e(ui('Email (optional)')) ?></label>
        <input id="reviewEmail" type="email" name="email" maxlength="150" class="form-control" value="<?= e(is_string($_POST['email'] ?? null) ? $_POST['email'] : '') ?>">
        <fieldset><legend><?= e(ui('Rating')) ?></legend>
          <div class="star-choices">
            <?php for ($i=1; $i<=5; $i++): ?><label>
              <input type="radio" name="nilai" value="<?= $i ?>" required <?= (int)($_POST['nilai'] ?? 0)===$i?'checked':'' ?>>
              <span aria-hidden="true">★</span><small><?= $i ?></small>
            </label><?php endfor; ?>
          </div>
        </fieldset>
        <label for="reviewComment"><?= e(ui('Your review')) ?></label>
        <textarea id="reviewComment" name="komentar" class="form-control" rows="5" maxlength="3000" required><?= e(is_string($_POST['komentar'] ?? null) ? $_POST['komentar'] : '') ?></textarea>
        <button class="btn-aik"><?= e(ui('Submit Review')) ?></button>
      </form>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
