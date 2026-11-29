<?php

require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../repositories/booking-repository.php';

requireAuth();

$customer = getAuthUser();
$bookings = getCustomerBookings((int) $customer['id'], 'history');
$activeNav = 'profile';
$sidebarActive = 'history';
$bannerEyebrow = 'History';
$bannerTitle = 'Visit History';
$bannerText = 'Lihat kunjungan sebelumnya dan beri rating untuk barber favoritmu.';
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>History - BarberBook Rusdi</title>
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
          <span class="eyebrow">Past visits</span>
          <h2>Riwayat kunjungan</h2>
          <p>Semua booking yang sudah selesai atau dibatalkan.</p>
        </div>
        <a class="btn-line" href="<?= url('pages/profile/appointments.php') ?>"><?= icon('calendar') ?> Appointments</a>
      </div>

      <?php if ($bookings === []): ?>
        <div class="empty-panel">
          <span><?= icon('clock') ?></span>
          <h3>Belum ada riwayat</h3>
          <p>Setelah kunjungan pertama, riwayat akan muncul di sini.</p>
          <a class="btn-gold" href="<?= url('pages/booking/create.php') ?>">Book sekarang <?= icon('arrow-right') ?></a>
        </div>
      <?php else: ?>
        <div class="history-list">
          <?php foreach ($bookings as $booking): ?>
            <article class="history-card">
              <div class="history-main">
                <div class="history-head">
                  <div>
                    <span class="booking-code"><?= e($booking['booking_code']) ?></span>
                    <h3><?= e($booking['service_name']) ?></h3>
                  </div>
                  <span class="<?= bookingStatusClass($booking['status']) ?>"><?= bookingStatusLabel($booking['status']) ?></span>
                </div>
                <div class="history-meta">
                  <span><?= icon('calendar') ?> <?= formatDateId($booking['booking_date']) ?></span>
                  <span><?= icon('clock') ?> <?= formatTime($booking['start_time']) ?></span>
                  <span><?= icon('user') ?> <?= e($booking['barber_name']) ?></span>
                  <span><?= icon('map-pin') ?> <?= e($booking['branch_name']) ?></span>
                </div>
                <div class="history-foot">
                  <strong><?= formatRupiah((int) $booking['price']) ?></strong>
                  <span class="<?= paymentStatusClass($booking['payment_status'] ?? 'unpaid') ?>"><?= paymentStatusLabel($booking['payment_status'] ?? 'unpaid') ?></span>
                </div>
              </div>

              <div class="history-side">
                <?php if ($booking['status'] === 'completed'): ?>
                  <?php if ($booking['rating_stars'] !== null): ?>
                    <div class="given-rating">
                      <span class="stars"><?= str_repeat('★', (int) $booking['rating_stars']) ?><em><?= str_repeat('★', 5 - (int) $booking['rating_stars']) ?></em></span>
                      <?php if ($booking['rating_comment'] !== null && $booking['rating_comment'] !== ''): ?>
                        <p><?= e($booking['rating_comment']) ?></p>
                      <?php endif; ?>
                    </div>
                  <?php else: ?>
                    <form class="rating-form" method="post" action="<?= url('actions/booking/rate.php') ?>">
                      <?= csrfField() ?>
                      <input type="hidden" name="booking_id" value="<?= (int) $booking['id'] ?>">
                      <label>
                        <span>Beri rating</span>
                        <select name="stars" required>
                          <option value="5">★★★★★ (5)</option>
                          <option value="4">★★★★ (4)</option>
                          <option value="3">★★★ (3)</option>
                          <option value="2">★★ (2)</option>
                          <option value="1">★ (1)</option>
                        </select>
                      </label>
                      <label>
                        <span>Komentar</span>
                        <textarea name="comment" rows="2" maxlength="500" placeholder="Ceritakan pengalamanmu..."></textarea>
                      </label>
                      <button type="submit" class="btn-gold btn-small">Kirim Rating</button>
                    </form>
                  <?php endif; ?>
                <?php else: ?>
                  <a class="btn-line btn-small" href="<?= url('pages/booking/create.php?barber_id=' . $booking['barber_id']) ?>">Book lagi</a>
                <?php endif; ?>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>
  </div>

  <?php require __DIR__ . '/../../components/landing/footer.php'; ?>
