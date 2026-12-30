<?php
$pageTitle = 'Visit Aikbukak — Travel Beyond Limits';
$showDestinationMap = true;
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
foreach (['kicker', 'title', 'subtitle', 'btn_text'] as $key) {
    $hero[$key] = ui($hero[$key]);
}
try {
    $row = $pdo->query("SELECT * FROM hero_settings WHERE id=1")->fetch();
    if ($row) {
        foreach (['kicker','title','subtitle','btn_text','btn_link','bg_image'] as $k) {
            if (isset($row[$k]) && trim($row[$k]) !== '') {
                $hero[$k] = in_array($k, ['kicker', 'title', 'subtitle', 'btn_text'], true)
                    ? content_text('hero_settings', $row, $k) : $row[$k];
            }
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
$packages = $pdo->query("SELECT * FROM packages WHERE status='aktif' ORDER BY id DESC")->fetchAll();
$gallery  = $pdo->query("SELECT * FROM gallery ORDER BY id DESC LIMIT 8")->fetchAll();
$ratings  = $pdo->query("SELECT * FROM ratings ORDER BY id DESC LIMIT 6")->fetchAll();
$avgRate  = $pdo->query("SELECT AVG(nilai) FROM ratings")->fetchColumn();
$guides   = $pdo->query("SELECT * FROM guides ORDER BY id DESC")->fetchAll();
?>

<!-- ============ HERO LANGIT + 5 KARTU DESTINASI 3D ============ -->
<section class="hero-sky home-hero"
  style="background:
    linear-gradient(180deg, rgba(20,84,130,0.55) 0%, rgba(37,114,164,0.30) 45%, rgba(240,247,252,0.92) 100%),
    url('<?= $heroBg ?>') center/cover no-repeat;">

  <div class="hero-center">
    <div class="hero-kicker"><?= e($hero['kicker']) ?></div>
    <h1 class="hero-title"><?= nl2br(e($hero['title'])) ?></h1>
    <p class="hero-sub"><?= e($hero['subtitle']) ?></p>
    <a href="<?= e($hero['btn_link']) ?>" class="btn-hero-white"><?= e($hero['btn_text']) ?></a>
  </div>

  <?php if ($slides || $packages): ?>
  <div class="hero-cards-stage">
    <div class="hero-cards-track">
      <?php if ($slides): ?>
        <?php foreach ($slides as $s): ?>
          <a href="packages.php" class="travel-card">
            <img src="uploads/<?= e($s['gambar']) ?>" alt="" decoding="async">
            <div class="tc-info">
              <div class="tc-country"><?= e(content_text('homepage_slides', $s, 'judul')) ?></div>
              <div class="tc-city"><?= e(content_text('homepage_slides', $s, 'subjudul') ?: 'Aikbukak') ?></div>
            </div>
            <span class="tc-arrow" aria-hidden="true">&nearr;</span>
          </a>
        <?php endforeach; ?>
      <?php else: ?>
        <?php foreach (array_slice($packages, 0, 5) as $p): ?>
          <a href="package.php?id=<?= (int)$p['id'] ?>" class="travel-card">
            <?php if ($p['gambar']): ?><img src="uploads/<?= e($p['gambar']) ?>" alt="" decoding="async"><?php endif; ?>
            <div class="tc-info">
              <div class="tc-country"><?= e(content_text('packages', $p, 'nama')) ?></div>
              <div class="tc-city">Aikbukak</div>
            </div>
            <span class="tc-arrow" aria-hidden="true">&nearr;</span>
          </a>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
  <?php endif; ?>
</section>

<!-- Tour packages -->
<section class="collection-section" id="packages">
  <div class="container">
    <div class="collection-heading">
      <div>
        <div class="section-label"><?= $lang === 'id' ? 'Paket wisata' : 'Tour packages' ?></div>
        <h2 class="section-title"><?= $lang === 'id' ? 'Jelajahi paket wisata' : 'Explore our tours' ?></h2>
        <p class="section-desc"><?= $lang === 'id' ? 'Pilih perjalanan yang sesuai dengan rencana Anda.' : 'Find a journey that fits your plans.' ?></p>
      </div>
      <div class="collection-actions">
        <a href="packages.php" class="collection-link"><?= $lang === 'id' ? 'Semua paket' : 'All packages' ?> &rarr;</a>
        <?php if (count($packages) > 1): $railId = 'home-packages'; require __DIR__ . '/includes/rail_controls.php'; endif; ?>
      </div>
    </div>
    <?php if (!$packages): ?>
      <p class="collection-empty"><?= $lang === 'id' ? 'Belum ada paket wisata.' : 'No tours available yet.' ?></p>
    <?php else: ?>
      <div class="collection-grid package-collection" id="home-packages" tabindex="0" aria-label="<?= e(ui("Tour packages")) ?>">
        <?php foreach ($packages as $p) require __DIR__ . '/includes/package_card.php'; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- Photo gallery -->
<section class="collection-section" id="gallery">
  <div class="container">
    <div class="collection-heading">
      <div>
        <div class="section-label"><?= $lang === 'id' ? 'Galeri' : 'Gallery' ?></div>
        <h2 class="section-title"><?= $lang === 'id' ? 'Potret Aikbukak' : 'Moments from Aikbukak' ?></h2>
        <p class="section-desc"><?= $lang === 'id' ? 'Lihat foto tempat dan cerita perjalanan kami.' : 'A look at the places and moments along the way.' ?></p>
      </div>
      <div class="collection-actions">
        <a href="gallery.php" class="collection-link"><?= $lang === 'id' ? 'Semua foto' : 'Full gallery' ?> &rarr;</a>
      </div>
    </div>
    <?php if (!$gallery): ?>
      <p class="collection-empty"><?= $lang === 'id' ? 'Belum ada foto.' : 'No photos yet.' ?></p>
    <?php else: ?>
      <div class="gallery-showcase" id="home-gallery" aria-label="<?= e(ui("Photo gallery")) ?>">
        <?php foreach ($gallery as $g): ?>
          <a class="browse-card photo-tile" href="gallery.php#photo-<?= (int)$g['id'] ?>" aria-label="<?= e(content_text('gallery', $g, 'judul') ?: ui('View photo')) ?>">
            <img src="uploads/<?= e($g['gambar']) ?>" alt="" loading="lazy" decoding="async">
            <?php if ($g['judul']): ?><span><?= e(content_text('gallery', $g, 'judul')) ?></span><?php endif; ?>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- Destination map -->
<?php $destinations = require __DIR__ . '/includes/destinations.php'; ?>
<section class="collection-section destination-section" id="destinations">
  <div class="container">
    <div class="section-label"><?= e(ui('Explore Lombok')) ?></div>
    <h2 class="section-title"><?= e(ui('Lombok destination map')) ?></h2>
    <p class="section-desc"><?= e(ui('Select a marker to explore destinations around Lombok.')) ?></p>
    <div id="destinationMap" class="destination-map" role="region" aria-label="<?= e(ui('Lombok destination map')) ?>">
      <span class="map-placeholder"><?= e(ui('Map unavailable. Check your internet connection.')) ?></span>
    </div>
    <p class="map-note"><?= e(ui('Map locations are approximate. An internet connection is required for map tiles.')) ?></p>
    <script type="application/json" id="destinationData"><?= json_encode($destinations, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?></script>
  </div>
</section>

<!-- About us -->
<section class="about-section" id="about">
  <div class="container">
    <div class="about-layout">
      <div class="about-copy">
        <div class="section-label"><?= $lang === 'id' ? 'Tentang kami' : 'About us' ?></div>
        <h2 class="section-title"><?= $lang === 'id' ? 'Kenali Visit Aikbukak' : 'Get to know Visit Aikbukak' ?></h2>
        <?php if ($lang === 'id'): ?>
          <p>Visit Aikbukak membantu wisatawan menjelajahi keindahan alam dan budaya Lombok melalui pilihan paket wisata yang menampilkan pesona Aikbukak dan sekitarnya.</p>
          <p>Temukan inspirasi dari galeri kami, kenali pemandu lokal, dan hubungi tim kami untuk membantu merencanakan perjalanan Anda.</p>
        <?php else: ?>
          <p>Visit Aikbukak helps travelers explore the nature and culture of Lombok through tour packages showcasing Aikbukak and its surroundings.</p>
          <p>Browse our gallery, meet local guides, and contact our team for help planning your journey.</p>
        <?php endif; ?>
        <div class="about-actions">
          <a class="btn-aik" href="packages.php"><?= $lang === 'id' ? 'Jelajahi paket' : 'Explore packages' ?> &rarr;</a>
          <a class="collection-link" href="contact.php"><?= $lang === 'id' ? 'Hubungi kami' : 'Contact us' ?></a>
        </div>
      </div>
      <div class="about-visual">
        <?php if (!empty($gallery[0]['gambar'])): ?>
          <img src="uploads/<?= e($gallery[0]['gambar']) ?>" alt="<?= e($gallery[0]['judul'] ?: 'Aikbukak') ?>" loading="lazy" decoding="async">
        <?php else: ?>
          <div class="about-visual-fallback" aria-hidden="true">Visit<br>Aikbukak</div>
        <?php endif; ?>
        <div class="about-visual-label">Lombok, Indonesia</div>
      </div>
    </div>
  </div>
</section>

<!-- ============ RATING DARI ADMIN ============ -->
<section class="section">
  <div class="container">
    <div class="section-label"><?= e(ui("Reviews")) ?></div>
    <h2 class="section-title"><?= e(ui("What Travelers Say")) ?></h2>
    <p class="section-desc">
      <?= e(ui("Honest ratings from visitors around the world.")) ?>
      <?php if ($avgRate): ?>
        <br><span class="stars"><?= str_repeat('★', round($avgRate)) ?></span>
        <strong><?= number_format($avgRate,1) ?>/5</strong>
      <?php endif; ?>
    </p>
    <a class="collection-link review-more" href="ratings.php"><?= e(ui('Read and write reviews')) ?> →</a>
    <div class="row g-3">
      <?php if (!$ratings): ?>
        <div class="col-12"><p class="collection-empty"><?= e(ui('No reviews yet.')) ?></p></div>
      <?php endif; ?>
      <?php foreach ($ratings as $r): ?>
        <div class="col-md-4">
          <div class="review-card reveal">
            <div class="stars" aria-label="<?= (int)$r['nilai'] ?>/5"><?= str_repeat('★', (int)$r['nilai']) ?></div>
            <p class="rv-text">“<?= nl2br(e(content_text('ratings', $r, 'komentar'))) ?>”</p>
            <div class="review-author-line">
              <span class="review-avatar" aria-hidden="true"><?= e(strtoupper(function_exists('mb_substr') ? mb_substr($r['nama'], 0, 1) : substr($r['nama'], 0, 1))) ?></span>
              <div><div class="rv-author"><?= e($r['nama']) ?></div><div class="rv-date"><?= e(ui_date($r['created_at'])) ?></div></div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Local guides -->
<section class="collection-section" id="guides">
  <div class="container">
    <div class="collection-heading">
      <div>
        <div class="section-label"><?= $lang === 'id' ? 'Pemandu' : 'Local guides' ?></div>
        <h2 class="section-title"><?= $lang === 'id' ? 'Kenali pemandu kami' : 'Meet our local guides' ?></h2>
        <p class="section-desc"><?= $lang === 'id' ? 'Kenali orang yang menemani perjalanan Anda.' : 'Get to know the people guiding your journey.' ?></p>
      </div>
      <div class="collection-actions">
      </div>
    </div>
    <?php if (!$guides): ?>
      <p class="collection-empty"><?= $lang === 'id' ? 'Belum ada pemandu.' : 'No guides listed yet.' ?></p>
    <?php else: ?>
      <div class="collection-grid guide-collection" id="home-guides" style="--guide-count: <?= count($guides) ?>;" aria-label="<?= e(ui("Local guides")) ?>">
        <?php foreach ($guides as $g): ?>
          <article class="browse-card guide-tile">
            <?php if ($g['foto']): ?>
              <img src="uploads/<?= e($g['foto']) ?>" alt="" loading="lazy" decoding="async">
            <?php else: ?>
              <div class="guide-placeholder" aria-hidden="true"><?= e(substr($g['nama'], 0, 1)) ?></div>
            <?php endif; ?>
            <div class="guide-tile-body">
              <h3><?= e($g['nama']) ?></h3>
              <?php if ($g['peran']): ?><p class="guide-role"><?= e(content_text('guides', $g, 'peran')) ?></p><?php endif; ?>
              <?php if ($g['bahasa']): ?><p class="guide-languages"><?= e(content_text('guides', $g, 'bahasa')) ?></p><?php endif; ?>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
