<?php

require_once __DIR__ . '/../../middleware/auth.php';

requirePost('pages/profile/index.php');
requireCsrf('pages/profile/logout.php');

logoutUser();

flash('success', 'Berhasil keluar', 'Sampai jumpa lagi di BarberBook Rusdi.');
redirect('index.php');
