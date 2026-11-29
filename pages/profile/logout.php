<?php

require_once __DIR__ . '/../../middleware/auth.php';

requireAuth();

$activeNav = 'profile';
$sidebarActive = 'logout';
$bannerEyebrow = 'Session';
$bannerTitle = 'Log Out';
$bannerText = 'Akhiri sesi akun kamu dengan aman.';
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Log Out - BarberBook Rusdi</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= url('styles/base.css') ?>">
  <link rel="stylesheet" href="<?= url('styles/profile.css') ?>">
</head>

<body>
  <?php require __DIR__ . '/../../components/landing/header.php'; ?>
  <?php require __DIR__ . '/../../components/profile/banner.php'; ?>

  <div class="dashboard">
    <?php require __DIR__ . '/../../components/profile/sidebar.php'; ?>

    <section class="dashboard-panel">
      <div class="logout-box">
        <span class="logout-icon"><?= icon('logout') ?></span>
        <span class="eyebrow">See you soon</span>
        <h2>Yakin ingin keluar?</h2>
        <p>Kamu perlu login kembali untuk melihat appointment dan mengelola profil.</p>
        <form method="post" action="<?= url('actions/auth/logout.php') ?>" class="logout-actions">
          <?= csrfField() ?>
          <a class="btn-line" href="<?= url('pages/profile/index.php') ?>">Cancel</a>
          <button type="submit" class="btn-gold">Log Out <?= icon('logout') ?></button>
        </form>
      </div>
    </section>
  </div>

  <?php require __DIR__ . '/../../components/landing/footer.php'; ?>
