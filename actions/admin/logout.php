<?php

require_once __DIR__ . '/../../middleware/admin.php';

requirePost('pages/admin/login.php');
requireCsrf('pages/admin/login.php');

logoutAdmin();

flash('success', 'Keluar dari admin', 'Sesi admin sudah diakhiri.');

if (isLoggedIn()) {
  redirect('pages/profile/settings.php');
}

redirect('pages/admin/login.php');
