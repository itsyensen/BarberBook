<?php

$activeNav = $activeNav ?? '';
$homeUrl = url('index.php');
$profileUrl = isLoggedIn() ? url('pages/profile/index.php') : url('pages/auth/login.php');
$bookUrl = url('pages/booking/create.php');

$navItems = [
  'home' => ['label' => 'Home', 'hash' => '#home'],
  'our-story' => ['label' => 'Our story', 'hash' => '#our-story'],
  'barber-choice' => ['label' => 'Barber Choice', 'hash' => '#barber-choice'],
  'location' => ['label' => 'Location', 'hash' => '#location'],
  'contact' => ['label' => 'Contact', 'hash' => '#contact'],
];
?>
<header class="site-header" id="site-header">
  <a class="brand" href="<?= $homeUrl ?>#home" aria-label="Rusdii BarberShop - Home">
    <span class="brand-title">Rusdii</span>
    <span class="brand-sub">BarberShop</span>
  </a>

  <button class="nav-toggle" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="main-nav">
    <?= icon('menu') ?>
  </button>

  <nav class="main-nav" id="main-nav" aria-label="Navigasi utama">
    <?php foreach ($navItems as $key => $item): ?>
      <a href="<?= $homeUrl . $item['hash'] ?>"
         data-section="<?= e($key) ?>"
         class="<?= $activeNav === $key ? 'active' : '' ?>">
        <?= e($item['label']) ?>
      </a>
    <?php endforeach; ?>
    <a href="<?= $profileUrl ?>" data-section="profile" class="<?= $activeNav === 'profile' ? 'active' : '' ?>">
      Profile
    </a>
    <a class="btn-book" href="<?= $bookUrl ?>">
      Book now
      <span class="icon"><?= icon('arrow-right') ?></span>
    </a>
  </nav>
</header>
