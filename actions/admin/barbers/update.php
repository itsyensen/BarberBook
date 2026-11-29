<?php

require_once __DIR__ . '/../../../middleware/admin.php';
require_once __DIR__ . '/../../../repositories/barber-repository.php';
require_once __DIR__ . '/../../../validations/admin-validation.php';

requireAdmin();
requirePost('pages/admin/barbers.php');
requireCsrf('pages/admin/barbers.php');

$barberId = requestInt('id');
$barber = getBarberById($barberId);

if ($barber === null) {
  flash('error', 'Barber tidak ditemukan', 'Data barber tidak tersedia.');
  redirect('pages/admin/barbers.php');
}

$input = [
  'name' => requestString('name'),
  'role' => requestString('role', 'Barber'),
  'specialty' => requestString('specialty'),
  'experience_years' => requestInt('experience_years'),
  'bio' => requestString('bio'),
  'photo' => requestString('photo', 'assets/img/barbers/placeholder.jpg'),
  'phone_number' => requestString('phone_number'),
  'email' => strtolower(requestString('email')),
  'instagram' => requestString('instagram'),
  'status' => requestString('status', 'active'),
  'sort_order' => requestInt('sort_order'),
];

$errors = validateBarberInput($input);

if ($errors !== []) {
  setFormState($errors, $input);
  flash('error', 'Barber belum diperbarui', 'Periksa kembali data barber.');
  redirect('pages/admin/barbers.php');
}

updateBarber($barberId, $input);
syncBarberServices($barberId, $_POST['service_ids'] ?? []);

flash('success', 'Barber diperbarui', $input['name'] . ' berhasil disimpan.');
redirect('pages/admin/barbers.php');
