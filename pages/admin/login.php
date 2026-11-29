<?php

require_once __DIR__ . '/../../middleware/admin.php';

if (isAdminLoggedIn()) {
  redirect('pages/admin/loading.php');
}

$errors = pullErrors();
$oldInput = pullOldInput();
$activeNav = 'profile';
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login - Rusdii BarberShop</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= url('styles/base.css') ?>">
  <link rel="stylesheet" href="<?= url('styles/admin.css') ?>">
</head>

<body class="admin-login-body">
  <?php require __DIR__ . '/../../components/landing/header.php'; ?>

  <main class="admin-login-shell">
    <div class="admin-login-brand">
      <strong>Rusdii</strong>
      <em>BarberShop</em>
      <small>BarberShop Admin Rusdii</small>
    </div>

    <form class="admin-login-card" method="post" action="<?= url('actions/admin/login.php') ?>" novalidate>
      <?= csrfField() ?>

      <div class="admin-login-head">
        <h2>Welcome Back</h2>
        <p>Please login to your admin account</p>
      </div>

      <label class="field-wrap">
        <span>Username Atau Email</span>
        <input type="text" name="login" id="admin-login-input" value="<?= e(oldValue($oldInput, 'login')) ?>" required autocomplete="username" placeholder="Enter Your Email">
        <?php if (isset($errors['login'])): ?><span class="field-error"><?= e($errors['login']) ?></span><?php endif; ?>
      </label>

      <label class="field-wrap">
        <span>Kode Admin</span>
        <input type="password" name="admin_code" required autocomplete="off" placeholder="Enter Admin Code">
        <?php if (isset($errors['admin_code'])): ?><span class="field-error"><?= e($errors['admin_code']) ?></span><?php endif; ?>
      </label>

      <label class="admin-remember">
        <input type="checkbox" id="admin-remember-device">
        <span>Save diperangkat ini</span>
      </label>

      <button type="submit" class="btn-gold btn-block">Masuk Sekarang <?= icon('arrow-right') ?></button>

      <div class="admin-login-links">
        <span>System Terenkripsi &amp; Aman . V2.0</span>
      </div>
    </form>

    <details class="demo-credentials">
      <summary>Kredensial demo</summary>
      <div>
        <p><strong>Login:</strong> admin</p>
        <p><strong>Admin code:</strong> RUSDII2026</p>
      </div>
    </details>
  </main>

  <?php require __DIR__ . '/../../components/flash.php'; ?>
  <script src="<?= url('scripts/admin-login.js') ?>" defer></script>
</body>

</html>
