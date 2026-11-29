<?php

require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../repositories/booking-repository.php';

requireAuth();
requirePost('pages/profile/appointments.php');
requireCsrf('pages/profile/appointments.php');

$customer = getAuthUser();
$bookingId = requestInt('booking_id');

if ($bookingId <= 0) {
  flash('error', 'Booking tidak ditemukan', 'Data booking tidak valid.');
  redirect('pages/profile/appointments.php');
}

$cancelled = cancelCustomerBooking($bookingId, (int) $customer['id']);

if ($cancelled) {
  flash('success', 'Booking dibatalkan', 'Jadwal kamu sudah dibatalkan. Silakan buat booking baru jika diperlukan.');
} else {
  flash('error', 'Tidak bisa membatalkan', 'Booking sudah lewat, sudah selesai, atau bukan milik akun kamu.');
}

redirect('pages/profile/appointments.php');
