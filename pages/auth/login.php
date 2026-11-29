<?php

require_once __DIR__ . '/../../middleware/auth.php';

requireGuest();

$errors = pullErrors();
$oldInput = pullOldInput();
$hasIntended = !empty($_SESSION['intended_url']);
$activeNav = 'profile';
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - BarberBook Rusdi</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= url('styles/base.css') ?>">
  <link rel="stylesheet" href="<?= url('styles/auth.css') ?>">
</head>

<body>
  <?php require __DIR__ . '/../../components/landing/header.php'; ?>

  <main class="auth-shell">
    <section class="auth-visual">
      <span class="eyebrow">Member Area</span>
      <h1>Your chair<br>is waiting.</h1>
      <p>Masuk untuk melihat appointment, riwayat kunjungan, dan mengatur profil barber favoritmu.</p>
      <div class="auth-visual-quote">
        <?= icon('quote') ?>
        <span>Good hair, better days.</span>
      </div>
    </section>

    <section class="auth-panel">
      <form class="auth-card" method="post" action="<?= url('actions/auth/login.php') ?>" novalidate>
        <?= csrfField() ?>
        <div class="auth-card-head">
          <span class="eyebrow">Welcome back</span>
          <h2>Login ke akunmu</h2>
          <p><?= $hasIntended ? 'Masuk untuk melanjutkan booking yang sedang kamu pilih.' : 'Gunakan email dan password yang sudah terdaftar.' ?></p>
        </div>

        <label class="field-wrap">
          <span>Email</span>
          <input type="email" name="email" value="<?= e(oldValue($oldInput, 'email')) ?>" required autocomplete="email" placeholder="nama@email.com">
          <?php if (isset($errors['email'])): ?><span class="field-error"><?= e($errors['email']) ?></span><?php endif; ?>
        </label>

        <label class="field-wrap">
          <span>Password</span>
          <input type="password" name="password" required autocomplete="current-password" placeholder="Masukkan password">
          <?php if (isset($errors['password'])): ?><span class="field-error"><?= e($errors['password']) ?></span><?php endif; ?>
        </label>

        <button type="submit" class="btn-gold btn-block">
          Login <?= icon('arrow-right') ?>
        </button>

        <p class="auth-alt">Belum punya akun? <a href="<?= url('pages/auth/register.php') ?>">Daftar sekarang</a></p>
      </form>

      <details class="demo-credentials">
        <summary>Akun demo untuk pengujian</summary>
        <div>
          <p><strong>Customer:</strong> yensen@example.com / Customer123!</p>
          <p><strong>Admin:</strong> admin@rusdii.id / Admin123! (admin code: RUSDII2026)</p>
        </div>
      </details>
    </section>
  </main>

  <?php require __DIR__ . '/../../components/landing/footer.php'; ?>
