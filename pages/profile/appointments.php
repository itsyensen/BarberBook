<?php

require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../repositories/booking-repository.php';

requireAuth();

$customer = getAuthUser();
$bookings = getCustomerBookings((int) $customer['id'], 'upcoming');
$activeNav = 'profile';
$sidebarActive = 'appointments';
$bannerEyebrow = 'Appointments';
$bannerTitle = 'My Appointments';
$bannerText = 'Lihat jadwal yang akan datang dan kelola booking kamu.';
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Appointments - BarberBook Rusdi</title>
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
          <span class="eyebrow">Upcoming</span>
          <h2>Jadwal mendatang</h2>
          <p>Datang 5-10 menit sebelum jadwal agar tidak terburu-buru.</p>
        </div>
        <a class="btn-gold" href="<?= url('pages/booking/create.php') ?>"><?= icon('plus') ?> New Booking</a>
      </div>

      <?php if ($bookings === []): ?>
        <div class="empty-panel">
          <span><?= icon('calendar') ?></span>
          <h3>Belum ada appointment</h3>
          <p>Pilih barber favoritmu dan buat jadwal pertama.</p>
          <a class="btn-gold" href="<?= url('pages/booking/create.php') ?>">Book sekarang <?= icon('arrow-right') ?></a>
        </div>
      <?php else: ?>
        <div class="appointment-list">
          <?php foreach ($bookings as $booking): ?>
            <?php $canCancel = in_array($booking['status'], ['pending', 'confirmed'], true) && strtotime($booking['booking_date'] . ' ' . $booking['start_time']) > time(); ?>
            <article class="appointment-card">
              <div class="appointment-date">
                <strong><?= date('d', strtotime($booking['booking_date'])) ?></strong>
                <span><?= date('M', strtotime($booking['booking_date'])) ?></span>
                <small><?= date('Y', strtotime($booking['booking_date'])) ?></small>
              </div>

              <img class="appointment-photo" src="<?= asset($booking['barber_photo']) ?>" alt="<?= e($booking['barber_name']) ?>">

              <div class="appointment-main">
                <div class="appointment-head">
                  <div>
                    <span class="booking-code"><?= e($booking['booking_code']) ?></span>
                    <h3><?= e($booking['service_name']) ?></h3>
                  </div>
                  <span class="<?= bookingStatusClass($booking['status']) ?>"><?= bookingStatusLabel($booking['status']) ?></span>
                </div>
                <div class="appointment-meta">
                  <span><?= icon('user') ?> <?= e($booking['barber_name']) ?></span>
                  <span><?= icon('clock') ?> <?= formatTime($booking['start_time']) ?> - <?= formatTime($booking['end_time']) ?></span>
                  <span><?= icon('sparkles') ?> <?= e($booking['hairstyle_name'] ?? '-') ?></span>
                  <span><?= icon('map-pin') ?> <?= e($booking['branch_name']) ?></span>
                </div>
                <div class="appointment-foot">
                  <strong><?= formatRupiah((int) $booking['price']) ?></strong>
                  <span class="<?= paymentStatusClass($booking['payment_status'] ?? 'unpaid') ?>"><?= paymentStatusLabel($booking['payment_status'] ?? 'unpaid') ?></span>
                </div>
              </div>

              <div class="appointment-actions">
                <a class="btn-line btn-small" href="<?= url('pages/booking/result.php?code=' . urlencode($booking['booking_code'])) ?>">Detail</a>
                <?php if ($canCancel): ?>
                  <form method="post" action="<?= url('actions/booking/cancel.php') ?>" data-confirm="Batalkan booking <?= e($booking['booking_code']) ?>?">
                    <?= csrfField() ?>
                    <input type="hidden" name="booking_id" value="<?= (int) $booking['id'] ?>">
                    <button class="btn-ghost btn-small" type="submit">Batalkan</button>
                  </form>
                <?php endif; ?>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>
  </div>

  <?php require __DIR__ . '/../../components/landing/footer.php'; ?>
