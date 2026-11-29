<?php

require_once __DIR__ . '/../../../middleware/admin.php';
require_once __DIR__ . '/../../../repositories/barber-repository.php';

requireAdmin();
requirePost('pages/admin/barbers.php');
requireCsrf('pages/admin/barbers.php');

$barberId = requestInt('id');
$barber = getBarberById($barberId);

if ($barber === null) {
  flash('error', 'Barber tidak ditemukan', 'Data barber tidak tersedia.');
  redirect('pages/admin/barbers.php');
}

try {
  deleteBarber($barberId);
  flash('success', 'Barber dihapus', $barber['name'] . ' sudah dihapus dari daftar.');
} catch (Throwable $exception) {
  flash('error', 'Barber tidak bisa dihapus', 'Barber masih memiliki booking. Nonaktifkan status barber sebagai gantinya.');
}

redirect('pages/admin/barbers.php');
