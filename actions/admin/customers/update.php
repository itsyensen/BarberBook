<?php

require_once __DIR__ . '/../../../middleware/admin.php';
require_once __DIR__ . '/../../../repositories/customer-repository.php';
require_once __DIR__ . '/../../../validations/admin-validation.php';

requireAdmin();
requirePost('pages/admin/customers.php');
requireCsrf('pages/admin/customers.php');

$customerId = requestInt('id');
$customer = getCustomerById($customerId);

if ($customer === null) {
  flash('error', 'Customer tidak ditemukan', 'Data customer tidak tersedia.');
  redirect('pages/admin/customers.php');
}

$input = [
  'name' => requestString('name'),
  'email' => strtolower(requestString('email')),
  'phone_number' => requestString('phone_number'),
  'member' => requestString('member', 'Regular Member'),
  'role' => requestString('role', 'customer'),
];

$errors = validateCustomerAdminInput($input);

if ($errors === [] && isEmailTaken($input['email'], $customerId)) {
  $errors['email'] = 'Email sudah dipakai customer lain.';
}

if ($errors !== []) {
  setFormState($errors, $input);
  flash('error', 'Customer belum diperbarui', 'Periksa kembali data customer.');
  redirect('pages/admin/customers.php');
}

updateCustomerByAdmin($customerId, $input);

flash('success', 'Customer diperbarui', 'Data ' . $input['name'] . ' berhasil disimpan.');
redirect('pages/admin/customers.php');
