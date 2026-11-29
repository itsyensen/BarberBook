<?php

require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../repositories/booking-repository.php';

requireAuth();

$code = requestString('code');
$booking = $code !== '' ? getBookingByCodeForCustomer($code, (int) getAuthUser()['id']) : null;

if ($booking === null) {
  flash('error', 'Booking tidak ditemukan', 'Kode booking tidak cocok dengan akun kamu.');
  redirect('pages/profile/appointments.php');
}

$statusSteps = [
  'pending' => 'Menunggu konfirmasi',
  'confirmed' => 'Terkonfirmasi',
  'ongoing' => 'Sedang berlangsung',
  'completed' => 'Selesai',
];
$statusOrder = array_keys($statusSteps);
$currentIndex = array_search($booking['status'], $statusOrder, true);
$activeNav = 'profile';
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Booking <?= e($booking['booking_code']) ?> - Rusdii BarberShop</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Great+Vibes&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= url('styles/base.css') ?>">
  <link rel="stylesheet" href="<?= url('styles/booking.css') ?>">
</head>

<body>
  <?php require __DIR__ . '/../../components/landing/header.php'; ?>

  <main class="result-page">
    <section class="result-panel">
      <div class="result-summary">
        <span class="eyebrow">Payment</span>
        <h1>Booking Summary</h1>

        <div class="result-meta">
          <span>Kode booking</span>
          <strong><?= e($booking['booking_code']) ?></strong>
        </div>

        <dl class="summary-lines">
          <div>
            <dt>Service</dt>
            <dd><?= e($booking['service_name']) ?></dd>
          </div>
          <div>
            <dt>Date</dt>
            <dd><?= formatDateId($booking['booking_date'], false) ?></dd>
          </div>
          <div>
            <dt>Time</dt>
            <dd><?= formatTime($booking['start_time']) ?> - <?= formatTime($booking['end_time']) ?></dd>
          </div>
          <div>
            <dt>Duration</dt>
            <dd><?= formatDuration((int) $booking['duration_minutes']) ?></dd>
          </div>
          <div>
            <dt>Barber</dt>
            <dd><?= e($booking['barber_name']) ?></dd>
          </div>
          <div>
            <dt>Style</dt>
            <dd><?= e($booking['hairstyle_name'] ?? '-') ?></dd>
          </div>
          <div>
            <dt>Location</dt>
            <dd><?= e($booking['branch_name']) ?></dd>
          </div>
          <div>
            <dt>Customer</dt>
            <dd><?= e($booking['customer_name']) ?> · <?= e($booking['customer_phone']) ?></dd>
          </div>
        </dl>

        <div class="summary-total">
          <span>Total Payment</span>
          <strong><?= formatRupiah((int) ($booking['payment_amount'] ?? $booking['price'])) ?></strong>
        </div>

        <div class="result-badges">
          <span class="<?= bookingStatusClass($booking['status']) ?>"><?= bookingStatusLabel($booking['status']) ?></span>
          <span class="<?= paymentStatusClass($booking['payment_status'] ?? 'unpaid') ?>"><?= paymentStatusLabel($booking['payment_status'] ?? 'unpaid') ?></span>
        </div>

        <div class="result-actions">
          <a class="btn-gold" href="<?= url('pages/profile/appointments.php') ?>">My appointments <?= icon('arrow-right') ?></a>
          <a class="btn-line" href="<?= url('pages/booking/create.php?barber_id=' . $booking['barber_id']) ?>">Book again</a>
          <?php if (in_array($booking['status'], ['pending', 'confirmed'], true) && strtotime($booking['booking_date'] . ' ' . $booking['start_time']) > time()): ?>
            <form method="post" action="<?= url('actions/booking/cancel.php') ?>" data-confirm="Batalkan booking ini?">
              <?= csrfField() ?>
              <input type="hidden" name="booking_id" value="<?= (int) $booking['id'] ?>">
              <button class="btn-ghost" type="submit">Batalkan</button>
            </form>
          <?php endif; ?>
        </div>
      </div>

      <aside class="result-aside">
        <div class="reservation-fact">
          <span class="reservation-fact-icon"><?= icon('clock') ?></span>
          <div>
            <strong>Open daily</strong>
            <p>08.00 AM - 10.00 PM</p>
          </div>
        </div>

        <span class="reservation-divider"></span>

        <div class="reservation-fact">
          <span class="reservation-fact-icon"><?= icon('map-pin') ?></span>
          <div>
            <strong>Our location</strong>
            <p><?= e($booking['location_address']) ?><br><?= e($booking['branch_name']) ?>, Kalimantan Barat</p>
          </div>
        </div>

        <span class="reservation-divider"></span>

        <div class="result-status">
          <?php if ($booking['status'] === 'cancelled'): ?>
            <strong>Booking dibatalkan</strong>
            <p>Kamu bisa membuat booking baru kapan saja.</p>
          <?php else: ?>
            <strong>Status booking</strong>
            <ol class="status-timeline">
              <?php foreach ($statusSteps as $key => $label): ?>
                <?php $index = array_search($key, $statusOrder, true); ?>
                <li class="<?= $currentIndex !== false && $index <= $currentIndex ? 'done' : '' ?> <?= $currentIndex === $index ? 'current' : '' ?>">
                  <span><?= $index < $currentIndex ? icon('check') : $index + 1 ?></span>
                  <div>
                    <strong><?= e($label) ?></strong>
                  </div>
                </li>
              <?php endforeach; ?>
            </ol>
          <?php endif; ?>
        </div>

        <p class="reservation-script">Good Hair<br>Better Days</p>
      </aside>
    </section>

    <div class="page-strip">
      <span>Good hair, better days.</span>
      <i class="strip-line"></i>
      <em class="strip-marks">///</em>
    </div>
  </main>

  <?php require __DIR__ . '/../../components/landing/footer.php'; ?>
