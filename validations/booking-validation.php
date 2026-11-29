<?php

function validateBookingInput(array $input): array
{
  $errors = [];

  if ($input['customer_name'] === '') {
    $errors['customer_name'] = 'Nama wajib diisi.';
  } elseif (mb_strlen($input['customer_name']) < 3 || mb_strlen($input['customer_name']) > 80) {
    $errors['customer_name'] = 'Nama harus 3 sampai 80 karakter.';
  }

  if (!isValidPhone($input['customer_phone'])) {
    $errors['customer_phone'] = 'Nomor HP tidak valid.';
  }

  if ($input['barber_id'] <= 0) {
    $errors['barber_id'] = 'Pilih barber terlebih dahulu.';
  }

  if ($input['service_id'] <= 0) {
    $errors['service_id'] = 'Pilih layanan terlebih dahulu.';
  }

  if ($input['hairstyle_id'] <= 0) {
    $errors['hairstyle_id'] = 'Pilih style rambut terlebih dahulu.';
  }

  if ($input['location_id'] <= 0) {
    $errors['location_id'] = 'Pilih lokasi terlebih dahulu.';
  }

  if ($input['booking_date'] === '' || !isValidDate($input['booking_date'])) {
    $errors['booking_date'] = 'Tanggal booking tidak valid.';
  } else {
    $today = new DateTime('today');
    $selectedDate = new DateTime($input['booking_date']);
    $latestDate = (clone $today)->modify('+' . APP_BOOKING_DAYS_AHEAD . ' days');

    if ($selectedDate < $today) {
      $errors['booking_date'] = 'Tanggal booking tidak boleh di masa lalu.';
    } elseif ($selectedDate > $latestDate) {
      $errors['booking_date'] = 'Booking maksimal ' . APP_BOOKING_DAYS_AHEAD . ' hari ke depan.';
    }
  }

  if ($input['start_time'] === '' || !preg_match('/^\d{2}:\d{2}$/', $input['start_time'])) {
    $errors['start_time'] = 'Pilih jam booking.';
  }

  if (mb_strlen($input['notes']) > 500) {
    $errors['notes'] = 'Catatan maksimal 500 karakter.';
  }

  return $errors;
}

function validateBookingMoment(string $date, string $startTime): ?string
{
  $selected = DateTime::createFromFormat('Y-m-d H:i', $date . ' ' . $startTime);

  if ($selected === false) {
    return 'Waktu booking tidak valid.';
  }

  if ($selected <= new DateTime('+10 minutes')) {
    return 'Pilih waktu minimal 10 menit dari sekarang.';
  }

  return null;
}

function buildTimeSlots(int $durationMinutes, array $bookedSlots, ?array $schedule, string $date): array
{
  $openTime = APP_BOOKING_OPEN;
  $closeTime = APP_BOOKING_CLOSE;

  if ($schedule !== null) {
    if ($schedule['status'] === 'off') {
      return [];
    }

    $openTime = formatTime($schedule['start_time']);
    $closeTime = formatTime($schedule['end_time']);
  }

  $openMinutes = timeToMinutes($openTime);
  $closeMinutes = timeToMinutes($closeTime);
  $slots = [];

  for ($minutes = $openMinutes; $minutes + $durationMinutes <= $closeMinutes; $minutes += 30) {
    $slotStart = minutesToTime($minutes);
    $slotEnd = minutesToTime($minutes + $durationMinutes);
    $available = true;

    foreach ($bookedSlots as $booked) {
      $bookedStart = timeToMinutes(formatTime($booked['start_time']));
      $bookedEnd = timeToMinutes(formatTime($booked['end_time']));

      if ($minutes < $bookedEnd && ($minutes + $durationMinutes) > $bookedStart) {
        $available = false;
        break;
      }
    }

    if ($date === date('Y-m-d') && $minutes <= (int) date('H') * 60 + (int) date('i') + 10) {
      $available = false;
    }

    $slots[] = [
      'time' => $slotStart,
      'end' => $slotEnd,
      'available' => $available,
    ];
  }

  return $slots;
}
