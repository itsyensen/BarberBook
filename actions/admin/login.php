<?php

require_once __DIR__ . '/../../middleware/admin.php';
require_once __DIR__ . '/../../repositories/admin-repository.php';
require_once __DIR__ . '/../../validations/auth-validation.php';

if (isAdminLoggedIn()) {
  redirect('pages/admin/loading.php');
}

requirePost('pages/admin/login.php');
requireCsrf('pages/admin/login.php');

$input = [
  'login' => requestString('login'),
  'admin_code' => requestString('admin_code'),
];

$errors = validateAdminLoginInput($input);

if ($errors !== []) {
  setFormState($errors, ['login' => $input['login']]);
  flash('error', 'Login admin gagal', 'Lengkapi email/username dan admin code.');
  redirect('pages/admin/login.php');
}

$admin = findAdminByLogin($input['login']);

if ($admin === null || !password_verify($input['admin_code'], $admin['admin_code_hash'])) {
  setFormState(['login' => 'Email/username atau admin code salah.'], ['login' => $input['login']]);
  flash('error', 'Login admin gagal', 'Kredensial admin tidak cocok.');
  redirect('pages/admin/login.php');
}

loginAdmin($admin);
updateAdminLastLogin((int) $admin['id']);

flash('success', 'Akses admin diterima', 'Menyiapkan dashboard...');
redirect('pages/admin/loading.php');
