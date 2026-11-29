<?php

require_once __DIR__ . '/middleware/auth.php';
require_once __DIR__ . '/repositories/barber-repository.php';
require_once __DIR__ . '/repositories/location-repository.php';

$activeNav = 'home';
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Rusdii BarberShop - Finer Cut, Premium Finish</title>
  <meta name="description" content="Rusdii BarberShop - classic barbering with a modern touch. Book your chair, pilih barber, dan nikmati pengalaman grooming premium di Pontianak.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= url('styles/base.css') ?>">
  <link rel="stylesheet" href="<?= url('styles/index.css') ?>">
</head>

<body>
  <?php require __DIR__ . '/components/landing/header.php'; ?>

  <main class="one-page">
    <?php require __DIR__ . '/pages/sections/home.php'; ?>
    <?php require __DIR__ . '/pages/sections/our-story.php'; ?>
    <?php require __DIR__ . '/pages/sections/barber-choice.php'; ?>
    <?php require __DIR__ . '/pages/sections/location.php'; ?>
    <?php require __DIR__ . '/pages/sections/contact.php'; ?>
  </main>

  <?php require __DIR__ . '/components/landing/footer.php'; ?>
</body>

</html>
