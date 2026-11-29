<?php

require_once __DIR__ . '/../../../middleware/admin.php';
require_once __DIR__ . '/../../../repositories/contact-repository.php';

requireAdmin();
requirePost('pages/admin/dashboard.php');
requireCsrf('pages/admin/dashboard.php');

$messageId = requestInt('id');

if ($messageId > 0) {
  deleteContactMessage($messageId);
  flash('success', 'Pesan dihapus', 'Pesan customer sudah dihapus.');
}

redirect('pages/admin/dashboard.php#messages');
