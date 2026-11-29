<?php

require_once __DIR__ . '/../../../middleware/admin.php';
require_once __DIR__ . '/../../../repositories/payment-repository.php';

requireAdmin();
requirePost('pages/admin/payments.php');
requireCsrf('pages/admin/payments.php');

$paymentId = requestInt('id');
$payment = getPaymentById($paymentId);

if ($payment === null) {
  flash('error', 'Pembayaran tidak ditemukan', 'Data pembayaran tidak tersedia.');
  redirect('pages/admin/payments.php');
}

deletePayment($paymentId);

flash('success', 'Pembayaran dihapus', 'Data pembayaran sudah dihapus.');
redirect('pages/admin/payments.php');
