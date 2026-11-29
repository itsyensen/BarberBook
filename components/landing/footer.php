<?php

$pageScript = $pageScript ?? '';
?>
<footer class="site-footer">
  <div class="footer-grid">
    <div class="footer-brand">
      <a class="footer-logo" href="<?= url('index.php') ?>">RUSDI</a>
      <p class="footer-tagline">Classic barbering. Modern ease. Always a warm welcome.</p>
      <p class="footer-note">More than just a haircut, it's a lifestyle.</p>
    </div>

    <div>
      <h4>Explore</h4>
      <ul>
        <li><a href="<?= url('index.php') ?>#our-story">Our story</a></li>
        <li><a href="<?= url('index.php') ?>#barber-choice">Barbers</a></li>
        <li><a href="<?= url('index.php') ?>#location">Location</a></li>
        <li><a href="<?= url('index.php') ?>#contact">Contact</a></li>
        <li><a href="<?= url('pages/booking/create.php') ?>">Book now</a></li>
      </ul>
    </div>

    <div>
      <h4>Contact</h4>
      <ul>
        <li>Jl. Ahmad Yani No. 88</li>
        <li>Pontianak, Kalimantan Barat</li>
        <li><a href="tel:+625615550198">+62 561 555 0198</a></li>
        <li><a href="mailto:hello@rusdii.id">hello@rusdii.id</a></li>
      </ul>
    </div>

    <div>
      <h4>Follow</h4>
      <ul>
        <li><a href="https://instagram.com" target="_blank" rel="noopener">Instagram</a></li>
        <li><a href="https://tiktok.com" target="_blank" rel="noopener">TikTok</a></li>
        <li><a href="https://wa.me/625615550198" target="_blank" rel="noopener">WhatsApp</a></li>
      </ul>
    </div>
  </div>

  <div class="footer-bottom">
    <p>&copy; <?= date('Y') ?> Rusdii Barbershop. All rights reserved.</p>
    <p><a href="<?= url('index.php') ?>#contact">Privacy</a> &nbsp;·&nbsp; <a href="<?= url('index.php') ?>#contact">Terms</a></p>
  </div>
</footer>

<?php require __DIR__ . '/../flash.php'; ?>

<script src="<?= url('scripts/main.js') ?>" defer></script>
<?php if ($pageScript !== ''): ?>
  <script src="<?= url('scripts/' . $pageScript) ?>" defer></script>
<?php endif; ?>
</body>
</html>
