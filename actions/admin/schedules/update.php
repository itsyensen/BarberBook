<?php

require_once __DIR__ . '/../../../middleware/admin.php';
require_once __DIR__ . '/../../../repositories/schedule-repository.php';
require_once __DIR__ . '/../../../validations/admin-validation.php';

requireAdmin();
requirePost('pages/admin/schedules.php');
requireCsrf('pages/admin/schedules.php');

$scheduleId = requestInt('id');
$schedule = getScheduleById($scheduleId);

if ($schedule === null) {
  flash('error', 'Jadwal tidak ditemukan', 'Data jadwal tidak tersedia.');
  redirect('pages/admin/schedules.php');
}

$input = [
  'barber_id' => requestInt('barber_id'),
  'work_date' => requestString('work_date'),
  'start_time' => requestString('start_time'),
  'end_time' => requestString('end_time'),
  'status' => requestString('status', 'available'),
  'notes' => requestString('notes'),
];

$errors = validateScheduleInput($input);

if ($errors === [] && scheduleExists($input['barber_id'], $input['work_date'], $scheduleId)) {
  $errors['work_date'] = 'Jadwal barber pada tanggal tersebut sudah ada.';
}

if ($errors !== []) {
  setFormState($errors, $input);
  flash('error', 'Jadwal belum diperbarui', 'Periksa kembali data jadwal.');
  redirect('pages/admin/schedules.php');
}

updateSchedule($scheduleId, $input);

flash('success', 'Jadwal diperbarui', 'Perubahan jadwal berhasil disimpan.');
redirect('pages/admin/schedules.php');
