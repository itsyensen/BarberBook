<?php

require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../repositories/customer-repository.php';
require_once __DIR__ . '/../../validations/profile-validation.php';

requireAuth();
requirePost('pages/profile/edit.php');
requireCsrf('pages/profile/edit.php');

$customer = getAuthUser();
$input = [
  'name' => requestString('name'),
  'email' => strtolower(requestString('email')),
  'phone_number' => requestString('phone_number'),
  'gender' => requestString('gender'),
  'dob' => requestString('dob'),
  'address' => requestString('address'),
];

$errors = validateProfileInput($input, (int) $customer['id']);

if ($errors !== []) {
  setFormState($errors, $input);
  flash('error', 'Profil belum tersimpan', 'Periksa kembali data profil kamu.');
  redirect('pages/profile/edit.php');
}

updateCustomerProfile((int) $customer['id'], $input);
$updatedCustomer = getCustomerById((int) $customer['id']);

if ($updatedCustomer !== null) {
  refreshAuthUser($updatedCustomer);
}

flash('success', 'Profil berhasil disimpan', 'Data profil kamu sudah diperbarui.');
redirect('pages/profile/index.php');
