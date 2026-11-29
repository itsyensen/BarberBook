<?php

require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../repositories/customer-repository.php';
require_once __DIR__ . '/../../validations/profile-validation.php';

requireAuth();
requirePost('pages/profile/settings.php');
requireCsrf('pages/profile/settings.php');

$customer = getAuthUser();
$input = [
  'name' => requestString('name'),
  'email' => strtolower(requestString('email')),
  'phone_number' => requestString('phone_number'),
  'notif_offers' => isset($_POST['notif_offers']),
  'visibility' => requestString('visibility', 'Everyone'),
];

$errors = validateSettingsInput($input, (int) $customer['id']);

if ($errors !== []) {
  setFormState($errors, $input);
  flash('error', 'Pengaturan belum tersimpan', 'Periksa kembali data pengaturan kamu.');
  redirect('pages/profile/settings.php');
}

updateCustomerSettings((int) $customer['id'], $input);
$updatedCustomer = getCustomerById((int) $customer['id']);

if ($updatedCustomer !== null) {
  refreshAuthUser($updatedCustomer);
}

flash('success', 'Pengaturan disimpan', 'Preferensi akun kamu sudah diperbarui.');
redirect('pages/profile/settings.php');
