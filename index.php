<?php
$pageTitle = 'Visit Aikbukak — Travel Beyond Limits';
require __DIR__ . '/includes/header.php';

/* =========================================================
   HERO DINAMIS DARI ADMIN (hero_settings)
   ========================================================= */
$hero = [
    'kicker'   => 'COMFORT • CONNECTION • CALM',
    'title'    => 'Travel beyond limits and discover yourself',
    'subtitle' => 'Visit Aikbukak curates stays and journeys for modern travelers — comfort, connectivity, and calm, wherever you go.',
    'btn_text' => 'Explore Destinations →',
    'btn_link' => 'packages.php',
    'bg_image' => ''
];
try {
    $row = $pdo->query("SELECT * FROM hero_settings WHERE id=1")->fetch();
    if ($row) {
        foreach (['kicker','title','subtitle','btn_text','btn_link','bg_image'] as $k) {
            if (isset($row[$k]) && trim($row[$k]) !== '') $hero[$k] = $row[$k];
        }
    }
} catch (Exception $e) {
    // tabel belum ada → pakai default
}

$heroBg = $hero['bg_image'] && file_exists(__DIR__ . '/uploads/' . $hero['bg_image'])
    ? 'uploads/' . e($hero['bg_image'])
    : 'https://images.unsplash.com/photo-1500534623283-312aade485b7?w=1920&q=85';

/* =========================================================
   DATA DARI ADMIN
   ========================================================= */
$slides   = $pdo->query("SELECT * FROM homepage_slides ORDER BY urutan ASC, id DESC LIMIT 5")->fetchAll();
$packages = $pdo->query("SELECT * FROM packages WHERE status='aktif' ORDER BY id DESC LIMIT 6")->fetchAll();
$gallery  = $pdo->query("SELECT * FROM gallery ORDER BY id DESC LIMIT 8")->fetchAll();
$ratings  = $pdo->query("SELECT * FROM ratings ORDER BY id DESC LIMIT 6")->fetchAll();
$avgRate  = $pdo->query("SELECT AVG(nilai) FROM ratings")->fetchColumn();
$guides   = $pdo->query("SELECT * FROM guides ORDER BY id DESC LIMIT 4")->fetchAll();
?>

<!-- ============ HERO LANGIT + 5 KARTU DESTINASI 3D ============ -->
<section class="hero-sky"
  style="background:
    linear-gradient(180deg, rgba(20,84,130,0.55) 0%, rgba(37,114,164,0.30) 45%, rgba(240,247,252,0.92) 100%),
    url('<?= $heroBg ?>') center/cover no-repeat;">

  <div class="hero-center">
    <div class="hero-kicker"><?= e($hero['kicker']) ?></div>
    <h1 class="hero-title"><?= nl2br(e($hero['title'])) ?></h1>
    <p class="hero-sub"><?= e($hero['subtitle']) ?></p>
    <a href="<?= e($hero['btn_link']) ?>" class="btn-hero-white"><?= e($hero['btn_text']) ?></a>
  </div>

  <div class="hero-cards-stage">
    <div class="hero-cards-track">
      <?php if ($slides): ?>
        <?php foreach ($slides as $s): ?>
          <a href="packages.php" class="travel-card">
            <img src="uploads/<?= e($s['gambar']) ?>" alt="<?= e($s['judul']) ?>">
            <div class="tc-info">
              <div class="tc-country"><?= e($s['judul']) ?></div>
              <div class="tc-city"><?= e($s['subjudul'] ?: 'Aikbukak') ?></div>
            </div>
            <span class="tc-arrow">↗</span>
          </a>
        <?php endforeach; ?>
      <?php else: ?>
        <?php
        $fallback = [
          ['Indonesia', 'Bali', 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=600&q=80'],
          ['United States', 'New York', 'https://images.unsplash.com/photo-1496442226666-8d4d0e62e6e9?w=600&q=80'],
          ['Japan', 'Tokyo', 'https://images.unsplash.com/photo-1540959733332-eab4deabeeaf?w=600&q=80'],
          ['France', 'Paris', 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?w=600&q=80'],
          ['China', 'Shanghai', 'https://images.unsplash.com/photo-1548919973-5cef591cdbc9?w=600&q=80'],
        ];
        foreach ($fallback as [$country, $city, $img]): ?>
          <a href="packages.php" class="travel-card">
            <img src="<?= $img ?>" alt="<?= e($country) ?>">
            <div class="tc-info">
              <div class="tc-country"><?= e($country) ?></div>
              <div class="tc-city"><?= e($city) ?></div>
            </div>
            <span class="tc-arrow">↗</span>
          </a>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- ============ TRENDING DEALS ============ -->
<section class="section">
  <div class="container">
    <div class="deals-head">
      <h2 class="deals-title">Trending <span class="pill-white">deals</span></h2>
      <p class="deals-desc">Handpicked stays and tours you'll love. Limited-time offers, unforgettable landscapes.</p>
    </div>

    <div class="deals-grid">
      <?php if (!$packages): ?>
        <div class="col-12"><p class="text-muted">Belum ada paket. Tambahkan dari admin.</p></div>
      <?php endif; ?>
      <?php foreach ($packages as $p): ?>
        <a href="package.php?id=<?= $p['id'] ?>" class="deal-card reveal">
          <?php if ($p['gambar']): ?>
            <img src="uploads/<?= e($p['gambar']) ?>" alt="<?= e($p['nama']) ?>">
          <?php else: ?>
            <img src="https://images.unsplash.com/photo-1501785888041-af3ef285b470?w=700&q=80" alt="<?= e($p['nama']) ?>">
          <?php endif; ?>
          <div class="deal-top">
            <div class="place"><?= e($p['nama']) ?></div>
            <div class="from">Rp <?= number_format($p['harga'],0,',','.') ?> · ≈ $<?= number_format($p['harga']/15500,0) ?></div>
          </div>
          <div class="deal-bottom" style="display:flex;justify-content:flex-end;">
            <span class="deal-arrow">↗</span>
          </div>
        </a>
      <?php endforeach; ?>
    </div>

    <div class="deals-pager">
      <a href="packages.php" class="pager-btn">←</a>
      <a href="packages.php" class="pager-btn active">→</a>
    </div>
  </div>
</section>

<!-- ============ GALERI DARI ADMIN ============ -->
<?php if ($gallery): ?>
<section class="section" style="background:var(--sand);">
  <div class="container">
    <div class="section-label">Gallery</div>
    <h2 class="section-title">Moments from Aikbukak</h2>
    <p class="section-desc">Real photos uploaded by our team.</p>
    <div class="gallery-masonry">
      <?php foreach ($gallery as $i => $g):
        $cls = ($i === 0) ? 'tall wide' : (($i === 3) ? 'tall' : (($i === 5) ? 'wide' : ''));
      ?>
        <div class="g-item <?= $cls ?> reveal">
          <img src="uploads/<?= e($g['gambar']) ?>" alt="<?= e($g['judul']) ?>">
          <?php if ($g['judul']): ?><div class="g-cap"><?= e($g['judul']) ?></div><?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-4">
      <a href="gallery.php" class="btn-aik">View Full Gallery</a>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ============ RATING DARI ADMIN ============ -->
<section class="section">
  <div class="container">
    <div class="section-label">Reviews</div>
    <h2 class="section-title">What Travelers Say</h2>
    <p class="section-desc">
      Honest ratings from visitors around the world.
      <?php if ($avgRate): ?>
        <br><span class="stars"><?= str_repeat('★', round($avgRate)) ?></span>
        <strong><?= number_format($avgRate,1) ?>/5</strong>
      <?php endif; ?>
    </p>
    <div class="row g-3">
      <?php if (!$ratings): ?>
        <div class="col-md-4">
          <div class="review-card reveal">
            <div class="stars">★★★★★</div>
            <p class="rv-text">“An unforgettable trip with friendly local guides.”</p>
            <div class="rv-author">Sarah M. — Australia</div>
            <div class="rv-date">Sample</div>
          </div>
        </div>
      <?php endif; ?>
      <?php foreach ($ratings as $r): ?>
        <div class="col-md-4">
          <div class="review-card reveal">
            <div class="stars"><?= str_repeat('★', (int)$r['nilai']) ?></div>
            <p class="rv-text">“<?= nl2br(e($r['komentar'])) ?>”</p>
            <div class="rv-author"><?= e($r['nama']) ?></div>
            <div class="rv-date"><?= date('M d, Y', strtotime($r['created_at'])) ?></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ GUIDE DARI ADMIN ============ -->
<section class="section" style="background:var(--sand);">
  <div class="container">
    <div class="section-label">Guides</div>
    <h2 class="section-title">Meet Our Local Guides</h2>
    <p class="section-desc">Friendly experts who make every trip safe, fun, and meaningful.</p>
    <div class="row g-4">
      <?php if (!$guides): ?>
        <div class="col-12"><p class="text-muted">Belum ada guide. Tambahkan dari admin.</p></div>
      <?php endif; ?>
      <?php foreach ($guides as $g): ?>
        <div class="col-md-6 col-lg-3">
          <div class="guide-card reveal">
            <?php if ($g['foto']): ?>
              <img src="uploads/<?= e($g['foto']) ?>" alt="<?= e($g['nama']) ?>">
            <?php else: ?>
              <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=600&q=80" alt="<?= e($g['nama']) ?>">
            <?php endif; ?>
            <div class="g-body">
              <h6><?= e($g['nama']) ?></h6>
              <div class="role"><?= e($g['peran']) ?></div>
              <div class="lang">🌐 <?= e($g['bahasa']) ?></div>
              <p><?= e($g['bio']) ?></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>