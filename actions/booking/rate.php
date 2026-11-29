<?php

require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../repositories/booking-repository.php';
require_once __DIR__ . '/../../repositories/rating-repository.php';

requireAuth();
requirePost('pages/profile/history.php');
requireCsrf('pages/profile/history.php');

$customer = getAuthUser();
$bookingId = requestInt('booking_id');
$stars = requestInt('stars');
$comment = requestString('comment');

$booking = getBookingDetails($bookingId);

if ($booking === null || (int) $booking['customer_id'] !== (int) $customer['id']) {
  flash('error', 'Rating gagal', 'Booking tidak ditemukan pada akun kamu.');
  redirect('pages/profile/history.php');
}

if ($booking['status'] !== 'completed') {
  flash('error', 'Rating gagal', 'Rating hanya bisa diberikan untuk booking yang sudah selesai.');
  redirect('pages/profile/history.php');
}

if ($stars < 1 || $stars > 5) {
  flash('error', 'Rating gagal', 'Pilih rating 1 sampai 5 bintang.');
  redirect('pages/profile/history.php');
}

if (mb_strlen($comment) > 500) {
  flash('error', 'Rating gagal', 'Komentar maksimal 500 karakter.');
  redirect('pages/profile/history.php');
}

saveRating(
  $bookingId,
  (int) $booking['barber_id'],
  (int) $customer['id'],
  $stars,
  $comment
);

flash('success', 'Rating terkirim', 'Terima kasih sudah menilai pelayanan barber kami.');
redirect('pages/profile/history.php');
