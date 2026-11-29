<?php

require_once __DIR__ . '/../../../middleware/admin.php';
require_once __DIR__ . '/../../../repositories/contact-repository.php';

requireAdmin();
requirePost('pages/admin/dashboard.php');
requireCsrf('pages/admin/dashboard.php');

$messageId = requestInt('id');

if ($messageId > 0) {
  markContactMessageRead($messageId);
  flash('success', 'Pesan ditandai', 'Pesan customer sudah ditandai sebagai dibaca.');
}

redirect('pages/admin/dashboard.php#messages');
