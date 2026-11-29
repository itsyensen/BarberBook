<?php

require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../repositories/barber-repository.php';
require_once __DIR__ . '/../../repositories/service-repository.php';
require_once __DIR__ . '/../../repositories/hairstyle-repository.php';
require_once __DIR__ . '/../../repositories/location-repository.php';
require_once __DIR__ . '/../../repositories/booking-repository.php';
require_once __DIR__ . '/../../repositories/schedule-repository.php';
require_once __DIR__ . '/../../validations/booking-validation.php';

requireAuth();
requirePost('pages/booking/create.php');
requireCsrf('pages/booking/create.php');

$customer = getAuthUser();

$input = [
  'customer_name' => requestString('customer_name'),
  'customer_phone' => requestString('customer_phone'),
  'barber_id' => requestInt('barber_id'),
  'service_id' => requestInt('service_id'),
  'hairstyle_id' => requestInt('hairstyle_id'),
  'location_id' => requestInt('location_id'),
  'booking_date' => requestString('booking_date'),
  'start_time' => requestString('start_time'),
  'notes' => requestString('notes'),
];

$errors = validateBookingInput($input);
$redirectPath = 'pages/booking/create.php?barber_id=' . $input['barber_id'];

$barber = getBarberById($input['barber_id']);
$service = getServiceById($input['service_id']);
$hairstyle = getHairstyleById($input['hairstyle_id']);
$location = getLocationById($input['location_id']);

if ($barber === null || $barber['status'] !== 'active') {
  $errors['barber_id'] = 'Barber tidak tersedia.';
}

if ($service === null || $service['status'] !== 'active') {
  $errors['service_id'] = 'Layanan tidak tersedia.';
}

if ($hairstyle === null || $hairstyle['status'] !== 'active') {
  $errors['hairstyle_id'] = 'Style rambut tidak tersedia.';
}

if ($location === null || $location['status'] !== 'active') {
  $errors['location_id'] = 'Lokasi tidak tersedia.';
}

if ($barber !== null && $service !== null && !barberOffersService((int) $barber['id'], (int) $service['id'])) {
  $errors['service_id'] = 'Barber ini tidak menyediakan layanan tersebut.';
}

if ($service !== null && $input['start_time'] !== '' && preg_match('/^\d{2}:\d{2}$/', $input['start_time'])) {
  $endTime = calculateEndTime($input['start_time'], (int) $service['duration_minutes']);
  $schedule = $barber !== null ? getScheduleByBarberAndDate((int) $barber['id'], $input['booking_date']) : null;

  if ($schedule !== null && $schedule['status'] === 'off') {
    $errors['booking_date'] = 'Barber tidak memiliki jadwal pada tanggal tersebut.';
  } else {
    $openTime = $schedule !== null ? formatTime($schedule['start_time']) : APP_BOOKING_OPEN;
    $closeTime = $schedule !== null ? formatTime($schedule['end_time']) : APP_BOOKING_CLOSE;

    if (timeToMinutes($input['start_time']) < timeToMinutes($openTime) || timeToMinutes($endTime) > timeToMinutes($closeTime)) {
      $errors['start_time'] = 'Jam yang dipilih di luar jam operasional barber.';
    }
  }

  $momentError = validateBookingMoment($input['booking_date'], $input['start_time']);
  if ($momentError !== null) {
    $errors['start_time'] = $momentError;
  }

  if ($barber !== null && isTimeSlotAvailable((int) $barber['id'], $input['booking_date'], $input['start_time'], $endTime) === false) {
    $errors['start_time'] = 'Slot waktu tersebut sudah terisi. Silakan pilih waktu lain.';
  }
}

if ($errors !== []) {
  setFormState($errors, $input);
  flash('error', 'Booking belum berhasil', 'Periksa kembali data booking kamu.');
  redirect($redirectPath);
}

try {
  $bookingId = createBooking([
    'customer_id' => (int) $customer['id'],
    'barber_id' => (int) $barber['id'],
    'service_id' => (int) $service['id'],
    'hairstyle_id' => (int) $hairstyle['id'],
    'location_id' => (int) $location['id'],
    'contact_name' => $input['customer_name'],
    'contact_phone' => $input['customer_phone'],
    'booking_date' => $input['booking_date'],
    'start_time' => $input['start_time'],
    'end_time' => calculateEndTime($input['start_time'], (int) $service['duration_minutes']),
    'price' => (int) $service['price'],
    'duration_minutes' => (int) $service['duration_minutes'],
    'notes' => $input['notes'],
  ]);

  $booking = getBookingDetails($bookingId);

  flash('success', 'Booking berhasil dibuat', 'Kode booking kamu: ' . ($booking['booking_code'] ?? ''));
  redirect('pages/booking/result.php?code=' . urlencode($booking['booking_code'] ?? ''));
} catch (Throwable $exception) {
  flash('error', 'Booking gagal', 'Terjadi kesalahan saat menyimpan booking. Silakan coba lagi.');
  redirect($redirectPath);
}
