<?php

require_once __DIR__ . '/../../../middleware/admin.php';
require_once __DIR__ . '/../../../repositories/hairstyle-repository.php';
require_once __DIR__ . '/../../../validations/admin-validation.php';

requireAdmin();
requirePost('pages/admin/services.php');
requireCsrf('pages/admin/services.php');

$input = [
  'name' => requestString('name'),
  'description' => requestString('description'),
  'status' => requestString('status', 'active'),
];

$errors = validateHairstyleInput($input);

if ($errors !== []) {
  setFormState($errors, $input);
  flash('error', 'Style belum ditambahkan', 'Periksa kembali data style rambut.');
  redirect('pages/admin/services.php#hairstyles');
}

createHairstyle($input);

flash('success', 'Style ditambahkan', $input['name'] . ' sudah tersedia di form booking.');
redirect('pages/admin/services.php#hairstyles');
