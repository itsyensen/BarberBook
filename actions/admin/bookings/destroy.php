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

deleteBooking($bookingId);

flash('success', 'Booking dihapus', 'Booking ' . $booking['booking_code'] . ' sudah dihapus.');
redirect('pages/admin/bookings.php');
