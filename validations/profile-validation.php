<?php

require_once __DIR__ . '/../repositories/customer-repository.php';

function validateProfileInput(array $input, int $customerId): array
{
  $errors = [];

  if ($input['name'] === '') {
    $errors['name'] = 'Nama lengkap wajib diisi.';
  } elseif (mb_strlen($input['name']) < 3 || mb_strlen($input['name']) > 80) {
    $errors['name'] = 'Nama harus 3 sampai 80 karakter.';
  }

  if ($input['email'] === '' || !filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Format email tidak valid.';
  } elseif (isEmailTaken($input['email'], $customerId)) {
    $errors['email'] = 'Email sudah dipakai akun lain.';
  }

  if (!isValidPhone($input['phone_number'])) {
    $errors['phone_number'] = 'Nomor HP tidak valid.';
  }

  if ($input['gender'] !== '' && !in_array($input['gender'], ['Male', 'Female'], true)) {
    $errors['gender'] = 'Jenis kelamin tidak valid.';
  }

  if ($input['dob'] !== '' && !isValidDate($input['dob'])) {
    $errors['dob'] = 'Tanggal lahir tidak valid.';
  }

  if (mb_strlen($input['address']) > 160) {
    $errors['address'] = 'Alamat maksimal 160 karakter.';
  }

  return $errors;
}

function validateSettingsInput(array $input, int $customerId): array
{
  $errors = [];

  if ($input['name'] === '') {
    $errors['name'] = 'Nama lengkap wajib diisi.';
  } elseif (mb_strlen($input['name']) > 80) {
    $errors['name'] = 'Nama maksimal 80 karakter.';
  }

  if ($input['email'] === '' || !filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Format email tidak valid.';
  } elseif (isEmailTaken($input['email'], $customerId)) {
    $errors['email'] = 'Email sudah dipakai akun lain.';
  }

  if (!isValidPhone($input['phone_number'])) {
    $errors['phone_number'] = 'Nomor HP tidak valid.';
  }

  if (!in_array($input['visibility'], ['Everyone', 'Only me'], true)) {
    $errors['visibility'] = 'Pengaturan privasi tidak valid.';
  }

  return $errors;
}

function validatePasswordChange(string $currentPassword, string $newPassword, string $confirmPassword, array $customer): array
{
  $errors = [];

  if ($currentPassword === '') {
    $errors['current_password'] = 'Password lama wajib diisi.';
  } elseif (!password_verify($currentPassword, $customer['password_hash'])) {
    $errors['current_password'] = 'Password lama tidak sesuai.';
  }

  if (mb_strlen($newPassword) < 8) {
    $errors['new_password'] = 'Password baru minimal 8 karakter.';
  }

  if ($newPassword !== $confirmPassword) {
    $errors['confirm_password'] = 'Konfirmasi password tidak sama.';
  }

  return $errors;
}
