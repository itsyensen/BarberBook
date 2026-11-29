<?php

require_once __DIR__ . '/../../../middleware/admin.php';
require_once __DIR__ . '/../../../repositories/schedule-repository.php';

requireAdmin();
requirePost('pages/admin/schedules.php');
requireCsrf('pages/admin/schedules.php');

$scheduleId = requestInt('id');
$schedule = getScheduleById($scheduleId);

if ($schedule === null) {
  flash('error', 'Jadwal tidak ditemukan', 'Data jadwal tidak tersedia.');
  redirect('pages/admin/schedules.php');
}

deleteSchedule($scheduleId);

flash('success', 'Jadwal dihapus', 'Jadwal barber sudah dihapus.');
redirect('pages/admin/schedules.php');
