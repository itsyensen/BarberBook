<?php

require_once __DIR__ . '/../../../middleware/admin.php';
require_once __DIR__ . '/../../../repositories/service-repository.php';
require_once __DIR__ . '/../../../validations/admin-validation.php';

requireAdmin();
requirePost('pages/admin/services.php');
requireCsrf('pages/admin/services.php');

$serviceId = requestInt('id');
$service = getServiceById($serviceId);

if ($service === null) {
  flash('error', 'Layanan tidak ditemukan', 'Data layanan tidak tersedia.');
  redirect('pages/admin/services.php');
}

$input = [
  'name' => requestString('name'),
  'description' => requestString('description'),
  'price' => requestInt('price'),
  'duration_minutes' => requestInt('duration_minutes'),
  'category' => requestString('category', 'haircut'),
  'status' => requestString('status', 'active'),
];

$errors = validateServiceInput($input);

if ($errors !== []) {
  setFormState($errors, $input);
  flash('error', 'Layanan belum diperbarui', 'Periksa kembali data layanan.');
  redirect('pages/admin/services.php');
}

updateService($serviceId, $input);

flash('success', 'Layanan diperbarui', $input['name'] . ' berhasil disimpan.');
redirect('pages/admin/services.php');
