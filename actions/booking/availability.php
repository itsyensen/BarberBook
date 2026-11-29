<?php

require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../repositories/booking-repository.php';
require_once __DIR__ . '/../../repositories/service-repository.php';
require_once __DIR__ . '/../../repositories/schedule-repository.php';
require_once __DIR__ . '/../../validations/booking-validation.php';

header('Content-Type: application/json; charset=utf-8');

if (!isLoggedIn()) {
  http_response_code(401);
  echo json_encode(['message' => 'Silakan masuk terlebih dahulu.']);
  exit;
}

$barberId = requestInt('barber_id');
$serviceId = requestInt('service_id');
$date = requestString('date');

if ($barberId <= 0 || $serviceId <= 0 || !isValidDate($date)) {
  http_response_code(422);
  echo json_encode(['message' => 'Parameter ketersediaan tidak lengkap.']);
  exit;
}

$service = getServiceById($serviceId);

if ($service === null || $service['status'] !== 'active') {
  http_response_code(422);
  echo json_encode(['message' => 'Layanan tidak ditemukan.']);
  exit;
}

$schedule = getScheduleByBarberAndDate($barberId, $date);
$bookedSlots = getBookedSlots($barberId, $date);
$slots = buildTimeSlots((int) $service['duration_minutes'], $bookedSlots, $schedule, $date);

echo json_encode([
  'slots' => $slots,
  'schedule_status' => $schedule['status'] ?? 'available',
  'date' => $date,
]);
