<?php

require_once __DIR__ . '/../../../middleware/admin.php';
require_once __DIR__ . '/../../../repositories/service-repository.php';

requireAdmin();
requirePost('pages/admin/services.php');
requireCsrf('pages/admin/services.php');

$serviceId = requestInt('id');
$service = getServiceById($serviceId);

if ($service === null) {
  flash('error', 'Layanan tidak ditemukan', 'Data layanan tidak tersedia.');
  redirect('pages/admin/services.php');
}

try {
  deleteService($serviceId);
  flash('success', 'Layanan dihapus', $service['name'] . ' sudah dihapus.');
} catch (Throwable $exception) {
  flash('error', 'Layanan tidak bisa dihapus', 'Layanan sudah dipakai pada booking. Nonaktifkan layanan sebagai gantinya.');
}

redirect('pages/admin/services.php');
