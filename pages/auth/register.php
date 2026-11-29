<?php

require_once __DIR__ . '/../../middleware/auth.php';

requireGuest();

$errors = pullErrors();
$oldInput = pullOldInput();
$activeNav = 'profile';
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register - BarberBook Rusdi</title>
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
      <span class="eyebrow">Join the club</span>
      <h1>Look sharp.<br>Book smart.</h1>
      <p>Buat akun untuk booking lebih cepat, menyimpan riwayat, dan mendapatkan penawaran khusus member.</p>
      <div class="auth-visual-quote">
        <?= icon('sparkles') ?>
        <span>More than just a haircut, it's a lifestyle.</span>
      </div>
    </section>

    <section class="auth-panel">
      <form class="auth-card" method="post" action="<?= url('actions/auth/register.php') ?>" novalidate>
        <?= csrfField() ?>
        <div class="auth-card-head">
          <span class="eyebrow">Create account</span>
          <h2>Daftar sebagai member</h2>
          <p>Isi data di bawah untuk membuat akun BarberBook.</p>
        </div>

        <label class="field-wrap">
          <span>Nama lengkap</span>
          <input type="text" name="name" value="<?= e(oldValue($oldInput, 'name')) ?>" required maxlength="80" autocomplete="name" placeholder="Nama lengkap">
          <?php if (isset($errors['name'])): ?><span class="field-error"><?= e($errors['name']) ?></span><?php endif; ?>
        </label>

        <label class="field-wrap">
          <span>Email</span>
          <input type="email" name="email" value="<?= e(oldValue($oldInput, 'email')) ?>" required autocomplete="email" placeholder="nama@email.com">
          <?php if (isset($errors['email'])): ?><span class="field-error"><?= e($errors['email']) ?></span><?php endif; ?>
        </label>

        <label class="field-wrap">
          <span>Nomor HP</span>
          <input type="tel" name="phone_number" value="<?= e(oldValue($oldInput, 'phone_number')) ?>" required autocomplete="tel" placeholder="081234567890">
          <?php if (isset($errors['phone_number'])): ?><span class="field-error"><?= e($errors['phone_number']) ?></span><?php endif; ?>
        </label>

        <div class="form-row">
          <label class="field-wrap">
            <span>Password</span>
            <input type="password" name="password" required minlength="8" autocomplete="new-password" placeholder="Min. 8 karakter">
            <?php if (isset($errors['password'])): ?><span class="field-error"><?= e($errors['password']) ?></span><?php endif; ?>
          </label>
          <label class="field-wrap">
            <span>Konfirmasi password</span>
            <input type="password" name="password_confirm" required minlength="8" autocomplete="new-password" placeholder="Ulangi password">
            <?php if (isset($errors['password_confirm'])): ?><span class="field-error"><?= e($errors['password_confirm']) ?></span><?php endif; ?>
          </label>
        </div>

        <button type="submit" class="btn-gold btn-block">
          Create Account <?= icon('arrow-right') ?>
        </button>

        <p class="auth-alt">Sudah punya akun? <a href="<?= url('pages/auth/login.php') ?>">Login di sini</a></p>
      </form>
    </section>
  </main>

  <?php require __DIR__ . '/../../components/landing/footer.php'; ?>
