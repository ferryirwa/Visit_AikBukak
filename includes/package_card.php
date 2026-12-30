<a class="browse-card package-tile" href="package.php?id=<?= (int)$p['id'] ?>">
  <div class="package-tile-image">
    <?php if (!empty($p['gambar'])): ?>
      <img src="uploads/<?= e($p['gambar']) ?>" alt="" loading="lazy" decoding="async">
    <?php else: ?>
      <span class="tile-placeholder">Visit Aikbukak</span>
    <?php endif; ?>
    <?php if (!empty($p['kategori'])): ?>
      <span class="tile-category"><?= e(ui($p['kategori'] === 'lokal' ? 'Local' : 'International')) ?></span>
    <?php endif; ?>
  </div>
  <div class="package-tile-body">
    <h3><?= e(content_text('packages', $p, 'nama')) ?></h3>
    <?php if (!empty($p['durasi'])): ?><p class="tile-duration"><?= e(content_text('packages', $p, 'durasi')) ?></p><?php endif; ?>
    <div class="tile-price-row">
      <strong>Rp <?= number_format($p['harga'], 0, ',', '.') ?></strong>
      <span class="tile-arrow" aria-hidden="true">↗</span>
    </div>
    <span class="tile-detail"><?= $lang === 'id' ? 'Lihat detail' : 'View details' ?></span>
  </div>
</a>
