<?php

require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../repositories/customer-repository.php';
require_once __DIR__ . '/../../repositories/booking-repository.php';

requireAuth();

$authUser = getAuthUser();
$customer = getCustomerById((int) $authUser['id']);

if ($customer === null) {
  logoutUser();
  redirect('pages/auth/login.php');
}

$stats = getCustomerBookingStats((int) $customer['id']);
$upcoming = array_slice(getCustomerBookings((int) $customer['id'], 'upcoming'), 0, 3);
$memberSince = formatDateId(substr($customer['created_at'], 0, 10), false);
$activeNav = 'profile';
$sidebarActive = 'profile';
$bannerEyebrow = 'Member Area';
$bannerTitle = 'My Profile';
$bannerText = 'Kelola informasi pribadi, appointment, dan preferensi akunmu.';
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Profile - BarberBook Rusdi</title>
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
          <span class="eyebrow">Overview</span>
          <h2>Halo, <?= e(explode(' ', $customer['name'])[0]) ?>.</h2>
          <p>Ini ringkasan akun dan appointment kamu.</p>
        </div>
        <a class="btn-line" href="<?= url('pages/profile/edit.php') ?>"><?= icon('edit') ?> Edit Profile</a>
      </div>

      <div class="profile-card">
        <span class="avatar"><?= e(initials($customer['name'])) ?></span>
        <div class="profile-card-body">
          <h3><?= e($customer['name']) ?></h3>
          <ul class="contact-list">
            <li><?= icon('mail') ?> <?= e($customer['email']) ?></li>
            <li><?= icon('phone') ?> <?= e($customer['phone_number']) ?></li>
            <li><?= icon('calendar') ?> Member sejak <?= e($memberSince) ?></li>
          </ul>
        </div>
        <span class="member-pill"><?= e($customer['member']) ?></span>
      </div>

      <div class="profile-stats">
        <div class="profile-stat">
          <span><?= icon('calendar') ?></span>
          <strong><?= (int) $stats['total'] ?></strong>
          <small>Total booking</small>
        </div>
        <div class="profile-stat">
          <span><?= icon('clock') ?></span>
          <strong><?= (int) $stats['upcoming'] ?></strong>
          <small>Upcoming</small>
        </div>
        <div class="profile-stat">
          <span><?= icon('check') ?></span>
          <strong><?= (int) $stats['completed'] ?></strong>
          <small>Selesai</small>
        </div>
        <div class="profile-stat">
          <span><?= icon('credit-card') ?></span>
          <strong><?= formatRupiah((int) $stats['total_spent']) ?></strong>
          <small>Total transaksi</small>
        </div>
      </div>

      <div class="profile-content-grid">
        <section class="panel">
          <div class="panel-head compact">
            <h3>Personal Information</h3>
            <a href="<?= url('pages/profile/edit.php') ?>">Ubah</a>
          </div>
          <dl class="info-list">
            <div><dt>Nama lengkap</dt><dd><?= e($customer['name']) ?></dd></div>
            <div><dt>Email</dt><dd><?= e($customer['email']) ?></dd></div>
            <div><dt>Nomor HP</dt><dd><?= e($customer['phone_number']) ?></dd></div>
            <div><dt>Gender</dt><dd><?= e($customer['gender'] !== '' ? $customer['gender'] : '-') ?></dd></div>
            <div><dt>Tanggal lahir</dt><dd><?= $customer['dob'] !== null ? e(formatDateId($customer['dob'], false)) : '-' ?></dd></div>
            <div><dt>Alamat</dt><dd><?= e($customer['address'] !== '' ? $customer['address'] : '-') ?></dd></div>
          </dl>
        </section>

        <section class="panel">
          <div class="panel-head compact">
            <h3>Upcoming Appointment</h3>
            <a href="<?= url('pages/profile/appointments.php') ?>">Lihat semua</a>
          </div>
          <div class="mini-appointments">
            <?php foreach ($upcoming as $booking): ?>
              <a class="mini-appointment" href="<?= url('pages/booking/result.php?code=' . urlencode($booking['booking_code'])) ?>">
                <img src="<?= asset($booking['barber_photo']) ?>" alt="">
                <div>
                  <strong><?= e($booking['service_name']) ?></strong>
                  <span><?= e($booking['barber_name']) ?> • <?= formatDateId($booking['booking_date'], false) ?></span>
                  <small><?= formatTime($booking['start_time']) ?> • <?= bookingStatusLabel($booking['status']) ?></small>
                </div>
                <?= icon('arrow-right') ?>
              </a>
            <?php endforeach; ?>
            <?php if ($upcoming === []): ?>
              <div class="empty-mini">
                <span><?= icon('calendar') ?></span>
                <p>Belum ada appointment mendatang.</p>
                <a class="btn-gold btn-small" href="<?= url('pages/booking/create.php') ?>">Book sekarang</a>
              </div>
            <?php endif; ?>
          </div>
        </section>
      </div>

      <section class="member-card">
        <span class="member-icon"><?= icon('star') ?></span>
        <div>
          <strong><?= e($customer['member']) ?></strong>
          <span>Dapatkan penawaran khusus dan prioritas jadwal sebagai member.</span>
        </div>
        <a class="btn-line btn-small" href="<?= url('pages/profile/settings.php') ?>">Atur preferensi</a>
      </section>
    </section>
  </div>

  <?php require __DIR__ . '/../../components/landing/footer.php'; ?>
