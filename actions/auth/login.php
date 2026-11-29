<?php

require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../validations/auth-validation.php';

requireGuest();
requirePost('pages/auth/login.php');
requireCsrf('pages/auth/login.php');

$input = [
  'email' => strtolower(requestString('email')),
  'password' => requestString('password'),
];

$errors = validateLoginInput($input);

if ($errors !== []) {
  setFormState($errors, ['email' => $input['email']]);
  flash('error', 'Login gagal', 'Periksa kembali email dan password kamu.');
  redirect('pages/auth/login.php');
}

$customer = getCustomerByEmail($input['email']);

if ($customer === null || !password_verify($input['password'], $customer['password_hash'])) {
  setFormState(['email' => 'Email atau password salah.'], ['email' => $input['email']]);
  flash('error', 'Login gagal', 'Email atau password tidak cocok.');
  redirect('pages/auth/login.php');
}

loginUser($customer);

$intendedUrl = $_SESSION['intended_url'] ?? '';
unset($_SESSION['intended_url']);

if (is_string($intendedUrl) && $intendedUrl !== '') {
  redirect($intendedUrl);
}

flash('success', 'Selamat datang kembali', 'Halo, ' . $customer['name'] . '.');
redirect('pages/profile/index.php');
