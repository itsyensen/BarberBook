<?php

require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../repositories/customer-repository.php';

requireAuth();
requirePost('pages/profile/settings.php');
requireCsrf('pages/profile/settings.php');

$customer = getAuthUser();

deleteCustomer((int) $customer['id']);
logoutUser();

flash('success', 'Akun dihapus', 'Akun dan data booking kamu sudah dihapus.');
redirect('index.php');
