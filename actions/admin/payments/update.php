<?php

require_once __DIR__ . '/../../../middleware/admin.php';
require_once __DIR__ . '/../../../repositories/payment-repository.php';
require_once __DIR__ . '/../../../validations/admin-validation.php';

requireAdmin();
requirePost('pages/admin/payments.php');
requireCsrf('pages/admin/payments.php');

$paymentId = requestInt('id');
$payment = getPaymentById($paymentId);

if ($payment === null) {
  flash('error', 'Pembayaran tidak ditemukan', 'Data pembayaran tidak tersedia.');
  redirect('pages/admin/payments.php');
}

$paidAt = str_replace('T', ' ', requestString('paid_at'));

$input = [
  'booking_id' => (int) $payment['booking_id'],
  'amount' => requestInt('amount'),
  'method' => requestString('method', 'cash'),
  'status' => requestString('status', 'unpaid'),
  'paid_at' => $paidAt,
];

$errors = validatePaymentInput($input);

if ($errors !== []) {
  setFormState($errors, $input);
  flash('error', 'Pembayaran belum diperbarui', 'Periksa kembali data pembayaran.');
  redirect('pages/admin/payments.php');
}

if ($input['status'] === 'paid' && $input['paid_at'] === '') {
  $input['paid_at'] = date('Y-m-d H:i:s');
}

updatePayment($paymentId, $input);

flash('success', 'Pembayaran diperbarui', 'Status pembayaran berhasil disimpan.');
redirect('pages/admin/payments.php');
