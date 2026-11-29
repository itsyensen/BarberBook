<?php

require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../validations/auth-validation.php';

requireGuest();
requirePost('pages/auth/register.php');
requireCsrf('pages/auth/register.php');

$input = [
  'name' => requestString('name'),
  'email' => strtolower(requestString('email')),
  'phone_number' => requestString('phone_number'),
  'password' => requestString('password'),
  'password_confirm' => requestString('password_confirm'),
];

$errors = validateRegisterInput($input);

if ($errors !== []) {
  setFormState($errors, [
    'name' => $input['name'],
    'email' => $input['email'],
    'phone_number' => $input['phone_number'],
  ]);
  flash('error', 'Pendaftaran gagal', 'Periksa kembali data yang kamu isi.');
  redirect('pages/auth/register.php');
}

$customerId = createCustomer($input);
$customer = getCustomerById($customerId);

if ($customer === null) {
  flash('error', 'Pendaftaran gagal', 'Akun tidak dapat dibuat. Silakan coba lagi.');
  redirect('pages/auth/register.php');
}

loginUser($customer);

$intendedUrl = $_SESSION['intended_url'] ?? '';
unset($_SESSION['intended_url']);

if (is_string($intendedUrl) && $intendedUrl !== '') {
  redirect($intendedUrl);
}

flash('success', 'Akun berhasil dibuat', 'Selamat datang, ' . $customer['name'] . '.');
redirect('pages/profile/index.php');
