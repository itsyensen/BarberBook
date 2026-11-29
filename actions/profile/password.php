<?php

require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../repositories/customer-repository.php';
require_once __DIR__ . '/../../validations/profile-validation.php';

requireAuth();
requirePost('pages/profile/settings.php');
requireCsrf('pages/profile/settings.php');

$authCustomer = getAuthUser();
$customer = getCustomerById((int) $authCustomer['id']);

if ($customer === null) {
  logoutUser();
  redirect('pages/auth/login.php');
}

$currentPassword = requestString('current_password');
$newPassword = requestString('new_password');
$confirmPassword = requestString('confirm_password');

$errors = validatePasswordChange($currentPassword, $newPassword, $confirmPassword, $customer);

if ($errors !== []) {
  setFormState($errors, []);
  flash('error', 'Password belum diganti', 'Periksa kembali password yang kamu masukkan.');
  redirect('pages/profile/settings.php');
}

updateCustomerPassword((int) $customer['id'], $newPassword);

flash('success', 'Password berhasil diganti', 'Gunakan password baru saat login berikutnya.');
redirect('pages/profile/settings.php');
