<?php

require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../repositories/customer-repository.php';
require_once __DIR__ . '/../../repositories/admin-repository.php';
require_once __DIR__ . '/../../validations/profile-validation.php';

requireAuth();

$authUser = getAuthUser();
$customer = getCustomerById((int) $authUser['id']);

if ($customer === null) {
  logoutUser();
  redirect('pages/auth/login.php');
}

$adminAccount = findAdminByCustomerId((int) $customer['id']);
$adminSessionActive = isset($_SESSION['admin']['id']);
$errors = pullErrors();
$oldInput = pullOldInput();
$passwordErrorKeys = ['current_password', 'new_password', 'confirm_password'];
$autoOpenPassword = count(array_intersect_key($errors, array_flip($passwordErrorKeys))) > 0;
$activeNav = 'profile';
$sidebarActive = 'settings';
$bannerEyebrow = 'Account';
$bannerTitle = 'Settings';
$bannerText = 'Atur informasi akun, notifikasi, privasi, dan akses admin.';
$pageScript = 'profile.js';
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Settings - BarberBook Rusdi</title>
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
      <div class="panel-head">
        <div>
          <span class="eyebrow">Preferences</span>
          <h2>Pengaturan akun</h2>
          <p>Perubahan akan langsung diterapkan ke akun kamu.</p>
        </div>
        <button type="button" class="btn-line" data-open="password-modal"><?= icon('shield') ?> Change Password</button>
      </div>

      <form method="post" action="<?= url('actions/profile/settings.php') ?>" class="settings-form" novalidate>
        <?= csrfField() ?>
        <h3 class="block-title">Account Information</h3>
        <div class="account-box">
          <span class="avatar avatar-small"><?= e(initials($customer['name'])) ?></span>
          <div class="form-list narrow">
            <label>
              <span>Nama lengkap</span>
              <input type="text" name="name" required maxlength="80" value="<?= e(oldValue($oldInput, 'name', $customer['name'])) ?>">
              <?php if (isset($errors['name'])): ?><small class="field-error"><?= e($errors['name']) ?></small><?php endif; ?>
            </label>
            <label>
              <span>Email</span>
              <input type="email" name="email" required value="<?= e(oldValue($oldInput, 'email', $customer['email'])) ?>">
              <?php if (isset($errors['email'])): ?><small class="field-error"><?= e($errors['email']) ?></small><?php endif; ?>
            </label>
            <label>
              <span>Nomor HP</span>
              <input type="tel" name="phone_number" required value="<?= e(oldValue($oldInput, 'phone_number', $customer['phone_number'])) ?>">
              <?php if (isset($errors['phone_number'])): ?><small class="field-error"><?= e($errors['phone_number']) ?></small><?php endif; ?>
            </label>
          </div>
        </div>

        <h3 class="block-title">Notifications</h3>
        <p class="muted">Pilih informasi yang ingin kamu terima.</p>
        <div class="setting-row">
          <span class="setting-icon"><?= icon('mail') ?></span>
          <div>
            <strong>Offers & promo</strong>
            <span>Dapatkan penawaran khusus dari Rusdii BarberShop.</span>
          </div>
          <label class="switch">
            <input type="checkbox" name="notif_offers" <?= oldValue($oldInput, 'notif_offers', (bool) $customer['notif_offers']) ? 'checked' : '' ?>>
            <i></i>
          </label>
        </div>

        <h3 class="block-title">Privacy</h3>
        <p class="muted">Kontrol siapa yang bisa melihat profil kamu.</p>
        <div class="setting-row">
          <span class="setting-icon"><?= icon('user') ?></span>
          <div>
            <strong>Profile visibility</strong>
            <span>Izinkan orang lain melihat profil publikmu.</span>
          </div>
          <select name="visibility" class="btn-pill-select">
            <option value="Everyone" <?= oldValue($oldInput, 'visibility', $customer['visibility']) === 'Everyone' ? 'selected' : '' ?>>Everyone</option>
            <option value="Only me" <?= oldValue($oldInput, 'visibility', $customer['visibility']) === 'Only me' ? 'selected' : '' ?>>Only me</option>
          </select>
        </div>

        <div class="setting-row danger-row">
          <span class="setting-icon"><?= icon('trash') ?></span>
          <div>
            <strong>Delete Account</strong>
            <span>Hapus akun dan seluruh data booking secara permanen.</span>
          </div>
          <button type="button" class="btn-ghost btn-small" data-open="delete-modal">Delete</button>
        </div>

        <button type="submit" class="btn-gold save-btn">Save Changes <?= icon('arrow-right') ?></button>
      </form>

      <?php if ($adminAccount !== null): ?>
        <section class="admin-access-card">
          <div class="admin-access-icon"><?= icon('shield') ?></div>
          <div>
            <span class="eyebrow">Restricted area</span>
            <h3>Admin Access</h3>
            <p>Akun ini terdaftar sebagai administrator. Masuk dengan email/username dan admin code untuk mengelola operasional barbershop.</p>
            <div class="admin-access-meta">
              <span><?= icon('user') ?> <?= e($adminAccount['username']) ?></span>
              <span><?= icon('mail') ?> <?= e($adminAccount['email']) ?></span>
            </div>
          </div>
          <a class="btn-gold" href="<?= $adminSessionActive ? url('pages/admin/dashboard.php') : url('pages/admin/login.php') ?>">
            <?= $adminSessionActive ? 'Open Dashboard' : 'Masuk Admin Panel' ?>
            <?= icon('arrow-right') ?>
          </a>
        </section>
      <?php endif; ?>

      <dialog class="modal" id="password-modal" <?= $autoOpenPassword ? 'data-autoopen' : '' ?>>
        <div class="modal-head">
          <span class="modal-icon"><?= icon('shield') ?></span>
          <h2>Change Password</h2>
          <p>Gunakan password baru minimal 8 karakter.</p>
        </div>
        <form method="post" action="<?= url('actions/profile/password.php') ?>" class="modal-form" id="password-form" novalidate>
          <?= csrfField() ?>
          <label>
            <span>Password lama</span>
            <input type="password" name="current_password" required autocomplete="current-password">
            <?php if (isset($errors['current_password'])): ?><small class="field-error"><?= e($errors['current_password']) ?></small><?php endif; ?>
          </label>
          <label>
            <span>Password baru</span>
            <input type="password" name="new_password" required minlength="8" autocomplete="new-password">
            <?php if (isset($errors['new_password'])): ?><small class="field-error"><?= e($errors['new_password']) ?></small><?php endif; ?>
          </label>
          <label>
            <span>Konfirmasi password baru</span>
            <input type="password" name="confirm_password" required minlength="8" autocomplete="new-password">
            <?php if (isset($errors['confirm_password'])): ?><small class="field-error"><?= e($errors['confirm_password']) ?></small><?php endif; ?>
          </label>
          <p class="form-error" id="password-error" hidden>Konfirmasi password tidak sama.</p>
          <div class="modal-actions">
            <button type="submit" class="btn-gold">Save Password</button>
            <button type="button" class="btn-ghost" data-close-modal>Batal</button>
          </div>
        </form>
      </dialog>

      <dialog class="modal" id="delete-modal">
        <div class="modal-head">
          <span class="modal-icon danger"><?= icon('trash') ?></span>
          <h2>Delete Account?</h2>
          <p>Akun dan seluruh data booking akan dihapus permanen. Tindakan ini tidak bisa dibatalkan.</p>
        </div>
        <form method="post" action="<?= url('actions/profile/delete.php') ?>" class="modal-actions">
          <?= csrfField() ?>
          <button type="submit" class="btn-danger">Ya, hapus akun</button>
          <button type="button" class="btn-ghost" data-close-modal>Batal</button>
        </form>
      </dialog>
    </section>
  </div>

  <?php require __DIR__ . '/../../components/landing/footer.php'; ?>
