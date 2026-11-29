<?php

require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../repositories/customer-repository.php';
require_once __DIR__ . '/../../validations/profile-validation.php';

requireAuth();

$authUser = getAuthUser();
$customer = getCustomerById((int) $authUser['id']);

if ($customer === null) {
  logoutUser();
  redirect('pages/auth/login.php');
}

$errors = pullErrors();
$oldInput = pullOldInput();
$activeNav = 'profile';
$sidebarActive = 'profile';
$bannerEyebrow = 'Profile';
$bannerTitle = 'Edit Profile';
$bannerText = 'Perbarui data pribadi agar appointment dan komunikasi berjalan lancar.';
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Profile - BarberBook Rusdi</title>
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
      <form method="post" action="<?= url('actions/profile/update.php') ?>" class="edit-form" novalidate>
        <?= csrfField() ?>
        <div class="panel-head">
          <div>
            <span class="eyebrow">Personal Data</span>
            <h2>Edit Profile</h2>
            <p>Data ini digunakan untuk booking dan konfirmasi jadwal.</p>
          </div>
          <a class="btn-line" href="<?= url('pages/profile/index.php') ?>"><?= icon('arrow-left') ?> Kembali</a>
        </div>

        <div class="profile-card compact">
          <span class="avatar"><?= e(initials($customer['name'])) ?></span>
          <div>
            <h3><?= e($customer['name']) ?></h3>
            <p class="muted"><?= e($customer['member']) ?> • Member sejak <?= formatDateId(substr($customer['created_at'], 0, 10), false) ?></p>
          </div>
        </div>

        <h3 class="block-title">Personal Information</h3>
        <div class="form-list">
          <label>
            <span>Nama lengkap</span>
            <input type="text" name="name" required maxlength="80" value="<?= e(oldValue($oldInput, 'name', $customer['name'])) ?>" autocomplete="name">
            <?php if (isset($errors['name'])): ?><small class="field-error"><?= e($errors['name']) ?></small><?php endif; ?>
          </label>
          <label>
            <span>Email</span>
            <input type="email" name="email" required value="<?= e(oldValue($oldInput, 'email', $customer['email'])) ?>" autocomplete="email">
            <?php if (isset($errors['email'])): ?><small class="field-error"><?= e($errors['email']) ?></small><?php endif; ?>
          </label>
          <label>
            <span>Nomor HP</span>
            <input type="tel" name="phone_number" required value="<?= e(oldValue($oldInput, 'phone_number', $customer['phone_number'])) ?>" autocomplete="tel">
            <?php if (isset($errors['phone_number'])): ?><small class="field-error"><?= e($errors['phone_number']) ?></small><?php endif; ?>
          </label>
          <label>
            <span>Gender</span>
            <select name="gender">
              <option value="">Pilih gender</option>
              <option value="Male" <?= oldValue($oldInput, 'gender', $customer['gender']) === 'Male' ? 'selected' : '' ?>>Male</option>
              <option value="Female" <?= oldValue($oldInput, 'gender', $customer['gender']) === 'Female' ? 'selected' : '' ?>>Female</option>
            </select>
            <?php if (isset($errors['gender'])): ?><small class="field-error"><?= e($errors['gender']) ?></small><?php endif; ?>
          </label>
          <label>
            <span>Tanggal lahir</span>
            <input type="date" name="dob" max="<?= date('Y-m-d') ?>" value="<?= e(oldValue($oldInput, 'dob', $customer['dob'] ?? '')) ?>">
            <?php if (isset($errors['dob'])): ?><small class="field-error"><?= e($errors['dob']) ?></small><?php endif; ?>
          </label>
          <label>
            <span>Alamat</span>
            <input type="text" name="address" maxlength="160" value="<?= e(oldValue($oldInput, 'address', $customer['address'])) ?>" autocomplete="street-address">
            <?php if (isset($errors['address'])): ?><small class="field-error"><?= e($errors['address']) ?></small><?php endif; ?>
          </label>
        </div>

        <div class="form-actions">
          <a class="btn-ghost" href="<?= url('pages/profile/index.php') ?>">Batal</a>
          <button type="submit" class="btn-gold">Save Changes <?= icon('arrow-right') ?></button>
        </div>
      </form>
    </section>
  </div>

  <?php require __DIR__ . '/../../components/landing/footer.php'; ?>
