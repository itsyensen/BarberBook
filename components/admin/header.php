<?php

$adminActive = $adminActive ?? 'dashboard';
$adminTitle = $adminTitle ?? 'Dashboard';
$adminSubtitle = $adminSubtitle ?? 'Ringkasan operasional Rusdii BarberShop.';
$adminPageScript = $adminPageScript ?? '';
$activeNav = $adminActive === 'profile' ? 'profile' : '';
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($adminTitle) ?> - Admin Rusdii BarberShop</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= url('styles/base.css') ?>">
  <link rel="stylesheet" href="<?= url('styles/admin.css') ?>">
</head>

<body class="admin-body">
  <?php require __DIR__ . '/../landing/header.php'; ?>

  <div class="admin-shell">
    <aside class="admin-sidebar" id="admin-sidebar">
      <nav class="admin-nav" aria-label="Navigasi admin">
        <a href="<?= url('pages/admin/dashboard.php') ?>" class="<?= activeNav($adminActive, 'dashboard') ?>">
          <?= icon('home') ?><span>Dashboard</span>
        </a>
        <a href="<?= url('pages/admin/bookings.php') ?>" class="<?= activeNav($adminActive, 'bookings') ?>">
          <?= icon('calendar') ?><span>Booking</span>
        </a>
        <a href="<?= url('pages/admin/barbers.php') ?>" class="<?= activeNav($adminActive, 'barbers') ?>">
          <?= icon('users') ?><span>Barbers</span>
        </a>
        <a href="<?= url('pages/admin/services.php') ?>" class="<?= activeNav($adminActive, 'services') ?>">
          <?= icon('scissors') ?><span>Services</span>
        </a>
        <a href="<?= url('pages/admin/customers.php') ?>" class="<?= activeNav($adminActive, 'customers') ?>">
          <?= icon('users') ?><span>Customers</span>
        </a>
        <a href="<?= url('pages/admin/schedules.php') ?>" class="<?= activeNav($adminActive, 'schedules') ?>">
          <?= icon('clock') ?><span>Schedule</span>
        </a>
        <a href="<?= url('pages/admin/payments.php') ?>" class="<?= activeNav($adminActive, 'payments') ?>">
          <?= icon('credit-card') ?><span>Payment</span>
        </a>
      </nav>

      <div class="admin-sidebar-foot">
        <a href="<?= url('index.php') ?>" class="admin-side-link">
          <?= icon('home') ?><span>Lihat Website</span>
        </a>
        <form method="post" action="<?= url('actions/admin/logout.php') ?>">
          <?= csrfField() ?>
          <button type="submit" class="admin-side-link">
            <?= icon('logout') ?><span>Keluar Admin</span>
          </button>
        </form>
      </div>
    </aside>

    <div class="admin-main">
      <div class="admin-topbar">
        <button class="admin-menu-toggle" type="button" aria-label="Buka menu admin" aria-expanded="false" aria-controls="admin-sidebar">
          <?= icon('menu') ?>
        </button>
        <label class="admin-search">
          <input type="search" placeholder="Search...." aria-label="Cari data" data-admin-search>
        </label>
      </div>

      <main class="admin-content">
