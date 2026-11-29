<?php

require_once __DIR__ . '/../../../middleware/admin.php';
require_once __DIR__ . '/../../../repositories/customer-repository.php';

requireAdmin();
requirePost('pages/admin/customers.php');
requireCsrf('pages/admin/customers.php');

$customerId = requestInt('id');
$customer = getCustomerById($customerId);
$authCustomer = getAuthUser();

if ($customer === null) {
  flash('error', 'Customer tidak ditemukan', 'Data customer tidak tersedia.');
  redirect('pages/admin/customers.php');
}

if ($authCustomer !== null && (int) $authCustomer['id'] === $customerId) {
  flash('error', 'Tidak bisa menghapus akun sendiri', 'Keluar dari akun ini terlebih dahulu jika ingin menghapusnya.');
  redirect('pages/admin/customers.php');
}

deleteCustomer($customerId);

flash('success', 'Customer dihapus', $customer['name'] . ' dan data booking terkait sudah dihapus.');
redirect('pages/admin/customers.php');
