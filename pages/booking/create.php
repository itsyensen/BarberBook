<?php

require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../repositories/customer-repository.php';
require_once __DIR__ . '/../../repositories/barber-repository.php';
require_once __DIR__ . '/../../repositories/service-repository.php';
require_once __DIR__ . '/../../repositories/hairstyle-repository.php';
require_once __DIR__ . '/../../repositories/location-repository.php';
require_once __DIR__ . '/../../repositories/booking-repository.php';
require_once __DIR__ . '/../../repositories/schedule-repository.php';
require_once __DIR__ . '/../../validations/booking-validation.php';

requireAuth();

$customer = getCustomerById((int) getAuthUser()['id']);

if ($customer === null) {
  logoutUser();
  redirect('pages/auth/login.php');
}

$errors = pullErrors();
$oldInput = pullOldInput();

$barbers = getActiveBarbers();
$services = getActiveServices();
$hairstyles = getActiveHairstyles();
$locations = getActiveLocations();

$selectedBarberId = (int) oldValue($oldInput, 'barber_id', requestInt('barber_id', (int) ($barbers[0]['id'] ?? 0)));
$selectedServiceId = (int) oldValue($oldInput, 'service_id', requestInt('service_id', (int) ($services[0]['id'] ?? 0)));
$selectedHairstyleId = (int) oldValue($oldInput, 'hairstyle_id', (int) ($hairstyles[0]['id'] ?? 0));
$selectedLocationId = (int) oldValue($oldInput, 'location_id', (int) ($locations[0]['id'] ?? 0));
$selectedDate = (string) oldValue($oldInput, 'booking_date', date('Y-m-d'));
$selectedTime = (string) oldValue($oldInput, 'start_time');
$selectedBarber = null;

foreach ($barbers as $barber) {
  if ((int) $barber['id'] === $selectedBarberId) {
    $selectedBarber = $barber;
    break;
  }
}

if ($selectedBarber === null && $barbers !== []) {
  $selectedBarber = $barbers[0];
  $selectedBarberId = (int) $selectedBarber['id'];
}

$barberServiceMap = [];
foreach ($barbers as $barber) {
  $barberServiceMap[(int) $barber['id']] = getBarberServiceIds((int) $barber['id']);
}

$serviceBarberMap = [];
foreach ($barberServiceMap as $barberId => $serviceIds) {
  foreach ($serviceIds as $serviceId) {
    $serviceBarberMap[$serviceId][] = $barberId;
  }
}

$offeredServiceIds = $barberServiceMap[$selectedBarberId] ?? [];
$servicesForBarber = [];

foreach ($services as $service) {
  if (in_array((int) $service['id'], $offeredServiceIds, true)) {
    $servicesForBarber[] = $service;
  }
}

$selectedService = null;
foreach ($services as $service) {
  if ((int) $service['id'] === $selectedServiceId) {
    $selectedService = $service;
    break;
  }
}

if ($selectedService === null || !in_array($selectedServiceId, $offeredServiceIds, true)) {
  $selectedService = $servicesForBarber[0] ?? $services[0] ?? null;
  $selectedServiceId = $selectedService !== null ? (int) $selectedService['id'] : 0;
}

$selectedHairstyle = null;
foreach ($hairstyles as $hairstyle) {
  if ((int) $hairstyle['id'] === $selectedHairstyleId) {
    $selectedHairstyle = $hairstyle;
    break;
  }
}

if ($selectedHairstyle === null && $hairstyles !== []) {
  $selectedHairstyle = $hairstyles[0];
  $selectedHairstyleId = (int) $selectedHairstyle['id'];
}

$selectedLocation = null;
foreach ($locations as $location) {
  if ((int) $location['id'] === $selectedLocationId) {
    $selectedLocation = $location;
    break;
  }
}

if ($selectedLocation === null && $locations !== []) {
  $selectedLocation = $locations[0];
  $selectedLocationId = (int) $selectedLocation['id'];
}

$schedule = getScheduleByBarberAndDate($selectedBarberId, $selectedDate);
$bookedSlots = getBookedSlots($selectedBarberId, $selectedDate);
$timeSlots = $selectedService !== null
  ? buildTimeSlots((int) $selectedService['duration_minutes'], $bookedSlots, $schedule, $selectedDate)
  : [];

$activeNav = 'barber-choice';
$pageScript = 'booking.js';
$minDate = date('Y-m-d');
$maxDate = date('Y-m-d', strtotime('+' . APP_BOOKING_DAYS_AHEAD . ' days'));
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Book Your Appointment - Rusdii BarberShop</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Great+Vibes&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= url('styles/base.css') ?>">
  <link rel="stylesheet" href="<?= url('styles/booking.css') ?>">
</head>

<body>
  <?php require __DIR__ . '/../../components/landing/header.php'; ?>

  <main class="booking-page">
    <section class="booking-hero">
      <div class="booking-hero-copy">
        <span class="eyebrow">Reservation</span>
        <h1>Book Your<br>Appointment</h1>
        <p>Secure your spot and get the best grooming experience. Choose your preferred date, time, and barber.</p>
      </div>
      <div class="booking-hero-media">
        <img src="<?= asset('img/booking-banner.jpg') ?>" alt="Kursi barber Rusdii BarberShop">
      </div>
    </section>

    <section class="reservation-panel">
      <form class="reservation-form" method="post" action="<?= url('actions/booking/store.php') ?>" novalidate id="booking-form" data-availability-url="<?= url('actions/booking/availability.php') ?>">
        <?= csrfField() ?>

        <div class="reservation-head">
          <span class="reservation-rule"></span>
          <span class="form-title">Reservation</span>
        </div>

        <div class="form-row">
          <label class="field-wrap">
            <span>Name</span>
            <span class="field-control">
              <?= icon('user') ?>
              <input type="text" name="customer_name" id="display-name" value="<?= e(oldValue($oldInput, 'customer_name', $customer['name'])) ?>" required maxlength="80" autocomplete="name" placeholder="Your Full Name">
            </span>
            <?php if (isset($errors['customer_name'])): ?><span class="field-error"><?= e($errors['customer_name']) ?></span><?php endif; ?>
          </label>
          <label class="field-wrap">
            <span>Phone Number</span>
            <span class="field-control">
              <?= icon('phone') ?>
              <input type="tel" name="customer_phone" id="display-phone" value="<?= e(oldValue($oldInput, 'customer_phone', $customer['phone_number'])) ?>" required autocomplete="tel" placeholder="Your Phone Number">
            </span>
            <?php if (isset($errors['customer_phone'])): ?><span class="field-error"><?= e($errors['customer_phone']) ?></span><?php endif; ?>
          </label>
        </div>

        <div class="form-row">
          <label class="field-wrap">
            <span>Date</span>
            <span class="field-control">
              <?= icon('calendar') ?>
              <input type="date" name="booking_date" id="booking-date" value="<?= e($selectedDate) ?>" min="<?= e($minDate) ?>" max="<?= e($maxDate) ?>" required>
            </span>
            <?php if (isset($errors['booking_date'])): ?><span class="field-error"><?= e($errors['booking_date']) ?></span><?php endif; ?>
          </label>

          <label class="field-wrap">
            <span>Time</span>
            <span class="field-control">
              <?= icon('clock') ?>
              <select name="start_time" id="time-select" required>
                <option value="">Select time</option>
                <?php foreach ($timeSlots as $slot): ?>
                  <option value="<?= e($slot['time']) ?>" <?= $selectedTime === $slot['time'] ? 'selected' : '' ?> <?= $slot['available'] ? '' : 'disabled' ?>>
                    <?= e($slot['time']) ?> - <?= e($slot['end']) ?><?= $slot['available'] ? '' : ' (terisi)' ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </span>
            <?php if (isset($errors['start_time'])): ?><span class="field-error"><?= e($errors['start_time']) ?></span><?php endif; ?>
          </label>
        </div>

        <div class="form-row">
          <label class="field-wrap">
            <span>Barber</span>
            <span class="field-control">
              <?= icon('scissors') ?>
              <select name="barber_id" id="barber-select" required>
                <?php foreach ($barbers as $barber): ?>
                  <option value="<?= (int) $barber['id'] ?>"
                          data-photo="<?= asset($barber['photo']) ?>"
                          data-role="<?= e($barber['role']) ?>"
                          data-name="<?= e($barber['name']) ?>"
                          <?= (int) $barber['id'] === $selectedBarberId ? 'selected' : '' ?>>
                    <?= e($barber['name']) ?> — <?= e($barber['role']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </span>
            <?php if (isset($errors['barber_id'])): ?><span class="field-error"><?= e($errors['barber_id']) ?></span><?php endif; ?>
          </label>

          <label class="field-wrap">
            <span>Style</span>
            <span class="field-control">
              <?= icon('sparkles') ?>
              <select name="hairstyle_id" id="hairstyle-select" required>
                <?php foreach ($hairstyles as $hairstyle): ?>
                  <option value="<?= (int) $hairstyle['id'] ?>" <?= (int) $hairstyle['id'] === $selectedHairstyleId ? 'selected' : '' ?>>
                    <?= e($hairstyle['name']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </span>
            <?php if (isset($errors['hairstyle_id'])): ?><span class="field-error"><?= e($errors['hairstyle_id']) ?></span><?php endif; ?>
          </label>
        </div>

        <div class="form-row">
          <label class="field-wrap">
            <span>Service</span>
            <span class="field-control">
              <?= icon('scissors') ?>
              <select name="service_id" id="service-select" required>
                <?php foreach ($services as $service): ?>
                  <option value="<?= (int) $service['id'] ?>"
                          data-price="<?= (int) $service['price'] ?>"
                          data-duration="<?= (int) $service['duration_minutes'] ?>"
                          data-name="<?= e($service['name']) ?>"
                          data-barbers="<?= e(implode(',', $serviceBarberMap[(int) $service['id']] ?? [])) ?>"
                          <?= (int) $service['id'] === $selectedServiceId ? 'selected' : '' ?>>
                    <?= e($service['name']) ?> — <?= formatRupiah((int) $service['price']) ?> (<?= formatDuration((int) $service['duration_minutes']) ?>)
                  </option>
                <?php endforeach; ?>
              </select>
            </span>
            <?php if (isset($errors['service_id'])): ?><span class="field-error"><?= e($errors['service_id']) ?></span><?php endif; ?>
          </label>

          <label class="field-wrap">
            <span>Location</span>
            <span class="field-control">
              <?= icon('map-pin') ?>
              <select name="location_id" id="location-select" required>
                <?php foreach ($locations as $location): ?>
                  <option value="<?= (int) $location['id'] ?>" <?= (int) $location['id'] === $selectedLocationId ? 'selected' : '' ?>>
                    <?= e($location['branch_name']) ?> — <?= e($location['address']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </span>
            <?php if (isset($errors['location_id'])): ?><span class="field-error"><?= e($errors['location_id']) ?></span><?php endif; ?>
          </label>
        </div>

        <label class="field-wrap">
          <span>Notes (optional)</span>
          <span class="field-control">
            <?= icon('edit') ?>
            <textarea name="notes" rows="3" maxlength="500" placeholder="Contoh: rapikan bagian samping, jangan terlalu pendek."><?= e(oldValue($oldInput, 'notes')) ?></textarea>
          </span>
          <?php if (isset($errors['notes'])): ?><span class="field-error"><?= e($errors['notes']) ?></span><?php endif; ?>
        </label>

        <div class="booking-estimate" aria-live="polite">
          <span>Estimasi</span>
          <strong id="summary-price"><?= $selectedService !== null ? formatRupiah((int) $selectedService['price']) : 'Rp 0' ?></strong>
          <span class="booking-estimate-duration" id="summary-duration"><?= $selectedService !== null ? formatDuration((int) $selectedService['duration_minutes']) : '-' ?></span>
          <span id="summary-service" class="visually-hidden"><?= e($selectedService['name'] ?? '-') ?></span>
        </div>

        <button class="btn-gold reservation-submit" type="submit">
          Book now <?= icon('arrow-right') ?>
        </button>
        <p class="form-note">Dengan booking, kamu setuju datang sesuai jadwal. Pembayaran dilakukan di barbershop.</p>
      </form>

      <aside class="reservation-aside">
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
            <p>Jl. Ahmad Yani No. 88<br>Pontianak, Kalimantan Barat</p>
          </div>
        </div>

        <span class="reservation-divider"></span>

        <div class="reservation-help">
          <span>Butuh bantuan?</span>
          <a href="tel:+625615550198">+62 561 555 0198</a>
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
