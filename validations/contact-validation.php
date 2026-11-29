<?php

function validateContactInput(array $input): array
{
  $errors = [];

  if ($input['name'] === '') {
    $errors['name'] = 'Nama wajib diisi.';
  } elseif (mb_strlen($input['name']) > 80) {
    $errors['name'] = 'Nama maksimal 80 karakter.';
  }

  if ($input['email'] === '' || !filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Format email tidak valid.';
  }

  if (!isValidPhone($input['phone'])) {
    $errors['phone'] = 'Nomor HP tidak valid.';
  }

  if (mb_strlen($input['subject']) > 120) {
    $errors['subject'] = 'Subjek maksimal 120 karakter.';
  }

  if ($input['message'] === '') {
    $errors['message'] = 'Pesan wajib diisi.';
  } elseif (mb_strlen($input['message']) > 1000) {
    $errors['message'] = 'Pesan maksimal 1000 karakter.';
  }

  return $errors;
}
