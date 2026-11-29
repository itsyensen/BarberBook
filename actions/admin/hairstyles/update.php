<?php

require_once __DIR__ . '/../../../middleware/admin.php';
require_once __DIR__ . '/../../../repositories/hairstyle-repository.php';
require_once __DIR__ . '/../../../validations/admin-validation.php';

requireAdmin();
requirePost('pages/admin/services.php');
requireCsrf('pages/admin/services.php');

$hairstyleId = requestInt('id');
$hairstyle = getHairstyleById($hairstyleId);

if ($hairstyle === null) {
  flash('error', 'Style tidak ditemukan', 'Data style rambut tidak tersedia.');
  redirect('pages/admin/services.php#hairstyles');
}

$input = [
  'name' => requestString('name'),
  'description' => requestString('description'),
  'status' => requestString('status', 'active'),
];

$errors = validateHairstyleInput($input);

if ($errors !== []) {
  setFormState($errors, $input);
  flash('error', 'Style belum diperbarui', 'Periksa kembali data style rambut.');
  redirect('pages/admin/services.php#hairstyles');
}

updateHairstyle($hairstyleId, $input);

flash('success', 'Style diperbarui', $input['name'] . ' berhasil disimpan.');
redirect('pages/admin/services.php#hairstyles');
