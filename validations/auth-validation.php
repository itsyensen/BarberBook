<?php

require_once __DIR__ . '/../repositories/customer-repository.php';

function validateLoginInput(array $input): array
{
  $errors = [];

  if ($input['email'] === '') {
    $errors['email'] = 'Email wajib diisi.';
  } elseif (!filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Format email tidak valid.';
  }

  if ($input['password'] === '') {
    $errors['password'] = 'Password wajib diisi.';
  }

  return $errors;
}

function validateRegisterInput(array $input): array
{
  $errors = [];

  if ($input['name'] === '') {
    $errors['name'] = 'Nama lengkap wajib diisi.';
  } elseif (mb_strlen($input['name']) < 3 || mb_strlen($input['name']) > 80) {
    $errors['name'] = 'Nama harus 3 sampai 80 karakter.';
  }

  if ($input['email'] === '') {
    $errors['email'] = 'Email wajib diisi.';
  } elseif (!filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Format email tidak valid.';
  } elseif (isEmailTaken($input['email'])) {
    $errors['email'] = 'Email sudah terdaftar. Silakan masuk.';
  }

  if (!isValidPhone($input['phone_number'])) {
    $errors['phone_number'] = 'Nomor HP tidak valid. Contoh: 081234567890.';
  }

  if (mb_strlen($input['password']) < 8) {
    $errors['password'] = 'Password minimal 8 karakter.';
  }

  if ($input['password'] !== $input['password_confirm']) {
    $errors['password_confirm'] = 'Konfirmasi password tidak sama.';
  }

  return $errors;
}

function validateAdminLoginInput(array $input): array
{
  $errors = [];

  if ($input['login'] === '') {
    $errors['login'] = 'Email atau username admin wajib diisi.';
  }

  if ($input['admin_code'] === '') {
    $errors['admin_code'] = 'Admin code wajib diisi.';
  }

  return $errors;
}
