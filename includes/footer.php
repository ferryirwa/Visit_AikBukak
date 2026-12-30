</main>
<footer class="footer-editorial">
  <div class="footer-overlay"></div>
  <div class="container footer-content">
    <div class="footer-top">
      <div class="footer-left">
        <div class="footer-headline-row">
          <h3 class="footer-headline"><?= e(ui('Luxury Lombok vacations, affordable prices!')) ?></h3>
          <a href="<?= $base ?>/packages.php" class="footer-top-arrow" aria-label="<?= e(ui('Packages')) ?>">&nearr;</a>
        </div>
        <p class="footer-promo-text"><?= e(ui('Join us for comfortable accommodation, transportation, and tours to Gili Trawangan, Kuta Beach, and Sendang Gile Waterfall. Plan your next holiday with Visit Aikbukak.')) ?></p>
        <div class="footer-contact-block">
          <div class="footer-contact-title"><?= e(ui('Contact Us')) ?></div>
          <div class="footer-contact-item">
            <span class="fc-icon" aria-hidden="true">&#127760;</span>
            <a href="<?= $base ?>/index.php">www.visitaikbukak.com</a>
          </div>
          <div class="footer-contact-item">
            <span class="fc-icon" aria-hidden="true">&#128222;</span>
            <a href="tel:+6281234567890">087799130382</a>
          </div>
          <div class="footer-contact-item fc-address">
            <span class="fc-icon" aria-hidden="true">&#128205;</span>
            <div><strong>AIKBUKAK TRAVEL HQ</strong><br>Jl. Pariwisata No. 88, Aikbukak, Nusa Tenggara Barat, Indonesia</div>
          </div>
        </div>
      </div>
      <div class="footer-right">
        <div class="footer-join-text"><?= e(ui("Let's join")) ?><br><?= e(ui('Our trip!')) ?></div>
      </div>
    </div>
    <div class="footer-bottom-line">
      <span>&copy; <?= date('Y') ?> Visit Aikbukak. <?= e(ui('All rights reserved.')) ?></span>
      <span><?= e(ui('Local & International Traveler Friendly')) ?></span>
    </div>
  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= $base ?>/assets/js/main.js"></script>
</body>
</html>
