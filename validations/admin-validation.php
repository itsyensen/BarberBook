<?php

function isValidTimeValue(string $time): bool
{
  return (bool) preg_match('/^([01][0-9]|2[0-3]):[0-5][0-9]$/', $time);
}

function validateBarberInput(array $input): array
{
  $errors = [];

  if ($input['name'] === '') {
    $errors['name'] = 'Nama barber wajib diisi.';
  } elseif (mb_strlen($input['name']) > 80) {
    $errors['name'] = 'Nama maksimal 80 karakter.';
  }

  if ($input['role'] === '') {
    $errors['role'] = 'Role wajib diisi.';
  }

  if ($input['specialty'] === '') {
    $errors['specialty'] = 'Spesialisasi wajib diisi.';
  }

  if ($input['experience_years'] < 0 || $input['experience_years'] > 60) {
    $errors['experience_years'] = 'Pengalaman harus 0 sampai 60 tahun.';
  }

  if (mb_strlen($input['bio']) > 1000) {
    $errors['bio'] = 'Bio maksimal 1000 karakter.';
  }

  if ($input['photo'] === '') {
    $errors['photo'] = 'Path foto wajib diisi.';
  }

  if ($input['phone_number'] !== '' && !isValidPhone($input['phone_number'])) {
    $errors['phone_number'] = 'Nomor HP barber tidak valid.';
  }

  if ($input['email'] !== '' && !filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Email barber tidak valid.';
  }

  if (mb_strlen($input['instagram']) > 80) {
    $errors['instagram'] = 'Instagram maksimal 80 karakter.';
  }

  if (!in_array($input['status'], ['active', 'inactive'], true)) {
    $errors['status'] = 'Status barber tidak valid.';
  }

  return $errors;
}

function validateServiceInput(array $input): array
{
  $errors = [];

  if ($input['name'] === '') {
    $errors['name'] = 'Nama layanan wajib diisi.';
  } elseif (mb_strlen($input['name']) > 80) {
    $errors['name'] = 'Nama layanan maksimal 80 karakter.';
  }

  if (mb_strlen($input['description']) > 255) {
    $errors['description'] = 'Deskripsi maksimal 255 karakter.';
  }

  if ($input['price'] < 0 || $input['price'] > 10000000) {
    $errors['price'] = 'Harga harus antara 0 dan 10.000.000.';
  }

  if ($input['duration_minutes'] < 10 || $input['duration_minutes'] > 480) {
    $errors['duration_minutes'] = 'Durasi harus 10 sampai 480 menit.';
  }

  if (!in_array($input['category'], ['haircut', 'treatment', 'beard', 'package'], true)) {
    $errors['category'] = 'Kategori layanan tidak valid.';
  }

  if (!in_array($input['status'], ['active', 'inactive'], true)) {
    $errors['status'] = 'Status layanan tidak valid.';
  }

  return $errors;
}

function validateHairstyleInput(array $input): array
{
  $errors = [];

  if ($input['name'] === '') {
    $errors['name'] = 'Nama style wajib diisi.';
  } elseif (mb_strlen($input['name']) > 80) {
    $errors['name'] = 'Nama style maksimal 80 karakter.';
  }

  if (mb_strlen($input['description']) > 255) {
    $errors['description'] = 'Deskripsi maksimal 255 karakter.';
  }

  if (!in_array($input['status'], ['active', 'inactive'], true)) {
    $errors['status'] = 'Status style tidak valid.';
  }

  return $errors;
}

function validateScheduleInput(array $input): array
{
  $errors = [];

  if ($input['barber_id'] <= 0) {
    $errors['barber_id'] = 'Pilih barber.';
  }

  if ($input['work_date'] === '' || !isValidDate($input['work_date'])) {
    $errors['work_date'] = 'Tanggal jadwal tidak valid.';
  }

  if (!isValidTimeValue($input['start_time'])) {
    $errors['start_time'] = 'Jam mulai tidak valid.';
  }

  if (!isValidTimeValue($input['end_time'])) {
    $errors['end_time'] = 'Jam selesai tidak valid.';
  }

  if (isValidTimeValue($input['start_time']) && isValidTimeValue($input['end_time'])) {
    if (timeToMinutes($input['end_time']) <= timeToMinutes($input['start_time'])) {
      $errors['end_time'] = 'Jam selesai harus lebih besar dari jam mulai.';
    }
  }

  if (!in_array($input['status'], ['available', 'off'], true)) {
    $errors['status'] = 'Status jadwal tidak valid.';
  }

  if (mb_strlen($input['notes']) > 160) {
    $errors['notes'] = 'Catatan maksimal 160 karakter.';
  }

  return $errors;
}

function validatePaymentInput(array $input): array
{
  $errors = [];

  if ($input['booking_id'] <= 0) {
    $errors['booking_id'] = 'Pilih booking.';
  }

  if ($input['amount'] < 0 || $input['amount'] > 10000000) {
    $errors['amount'] = 'Nominal pembayaran tidak valid.';
  }

  if (!in_array($input['method'], ['cash', 'transfer', 'qris'], true)) {
    $errors['method'] = 'Metode pembayaran tidak valid.';
  }

  if (!in_array($input['status'], ['unpaid', 'paid', 'refunded'], true)) {
    $errors['status'] = 'Status pembayaran tidak valid.';
  }

  if ($input['paid_at'] !== '') {
    $timestamp = strtotime($input['paid_at']);
    if ($timestamp === false) {
      $errors['paid_at'] = 'Tanggal pembayaran tidak valid.';
    }
  }

  return $errors;
}

function validateCustomerAdminInput(array $input): array
{
  $errors = [];

  if ($input['name'] === '') {
    $errors['name'] = 'Nama customer wajib diisi.';
  } elseif (mb_strlen($input['name']) > 80) {
    $errors['name'] = 'Nama maksimal 80 karakter.';
  }

  if ($input['email'] === '' || !filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Email customer tidak valid.';
  }

  if (!isValidPhone($input['phone_number'])) {
    $errors['phone_number'] = 'Nomor HP customer tidak valid.';
  }

  if (mb_strlen($input['member']) > 40) {
    $errors['member'] = 'Membership maksimal 40 karakter.';
  }

  if (!in_array($input['role'], ['customer', 'admin'], true)) {
    $errors['role'] = 'Role customer tidak valid.';
  }

  return $errors;
}
