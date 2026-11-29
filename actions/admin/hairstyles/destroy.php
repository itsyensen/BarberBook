<?php

require_once __DIR__ . '/../../../middleware/admin.php';
require_once __DIR__ . '/../../../repositories/hairstyle-repository.php';

requireAdmin();
requirePost('pages/admin/services.php');
requireCsrf('pages/admin/services.php');

$hairstyleId = requestInt('id');
$hairstyle = getHairstyleById($hairstyleId);

if ($hairstyle === null) {
  flash('error', 'Style tidak ditemukan', 'Data style rambut tidak tersedia.');
  redirect('pages/admin/services.php#hairstyles');
}

try {
  deleteHairstyle($hairstyleId);
  flash('success', 'Style dihapus', $hairstyle['name'] . ' sudah dihapus.');
} catch (Throwable $exception) {
  flash('error', 'Style tidak bisa dihapus', 'Style sudah dipakai pada booking. Nonaktifkan style sebagai gantinya.');
}

redirect('pages/admin/services.php#hairstyles');
