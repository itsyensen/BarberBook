<?php

require_once __DIR__ . '/../../../middleware/admin.php';
require_once __DIR__ . '/../../../repositories/booking-repository.php';

requireAdmin();
requirePost('pages/admin/bookings.php');
requireCsrf('pages/admin/bookings.php');

$bookingId = requestInt('id');
$booking = getBookingDetails($bookingId);

if ($booking === null) {
  flash('error', 'Booking tidak ditemukan', 'Data booking tidak tersedia.');
  redirect('pages/admin/bookings.php');
}

$status = requestString('status');
$notes = requestString('notes');

if (!in_array($status, ['pending', 'confirmed', 'ongoing', 'completed', 'cancelled'], true)) {
  flash('error', 'Status tidak valid', 'Pilih status booking yang tersedia.');
  redirect('pages/admin/bookings.php');
}

if (mb_strlen($notes) > 500) {
  flash('error', 'Catatan terlalu panjang', 'Catatan maksimal 500 karakter.');
  redirect('pages/admin/bookings.php');
}

updateBookingStatus($bookingId, $status);

if ($notes !== $booking['notes']) {
  global $pdo;
  $statement = $pdo->prepare('UPDATE booking SET notes = :notes WHERE id = :id');
  $statement->execute([
    'notes' => $notes !== '' ? $notes : null,
    'id' => $bookingId,
  ]);
}

flash('success', 'Booking diperbarui', 'Status booking ' . $booking['booking_code'] . ' sudah disimpan.');
redirect('pages/admin/bookings.php');
