<?php

require_once __DIR__ . '/../../middleware/admin.php';
require_once __DIR__ . '/../../repositories/schedule-repository.php';
require_once __DIR__ . '/../../repositories/barber-repository.php';

requireAdmin();

$today = date('Y-m-d');
$date = requestString('date', $today);

if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
  $date = $today;
}

$month = requestString('month');

if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
  $month = substr($date, 0, 7);
}

$monthStart = DateTime::createFromFormat('!Y-m-d', $month . '-01');

if ($monthStart === false) {
  $monthStart = new DateTime('first day of this month');
  $month = $monthStart->format('Y-m');
}

$monthKey = $monthStart->format('Y-m');
$monthLabel = $monthStart->format('F Y');
$daysInMonth = (int) $monthStart->format('t');
$startWeekday = (int) $monthStart->format('w');
$monthSummary = getScheduleMonthSummary($monthKey);
$previousMonth = (clone $monthStart)->modify('-1 month');
$nextMonth = (clone $monthStart)->modify('+1 month');

$barberId = requestInt('barber_id');
$barbers = getAllBarbers();
$schedules = getSchedules($date, $barberId > 0 ? $barberId : null);
$errors = pullErrors();
$oldInput = pullOldInput();
$availableCount = 0;

foreach ($schedules as $schedule) {
  if ($schedule['status'] === 'available') {
    $availableCount++;
  }
}

$operatingHours = [
  'Monday' => '08:00 - 21:00',
  'Tuesday' => '09:00 - 21:00',
  'Wednesday' => '09:00 - 21:00',
  'Thursday' => '09:00 - 21:30',
  'Friday' => '09:00 - 22:00',
  'Saturday' => '09:00 - 22:00',
  'Sunday' => '19:00 - 22:00',
];

$holidays = [
  ['date' => '10 Oct 2026', 'name' => 'Halloween'],
  ['date' => '25 Dec 2026', 'name' => 'Christmas Day'],
  ['date' => '10 Feb 2027', 'name' => 'Imlek'],
  ['date' => '24 Feb 2027', 'name' => 'Cap Go Meh'],
];

$adminTitle = 'Schedule';
$adminSubtitle = 'Atur ketersediaan barber per tanggal.';
$adminActive = 'schedules';
?>
<?php require __DIR__ . '/../../components/admin/header.php'; ?>

<section class="admin-page-head">
  <div>
    <h1>Schedule Management</h1>
    <p>Manage booking schedule and operating hours.</p>
  </div>
</section>

<?php if ($errors !== []): ?>
  <div class="inline-alert">
    <?= icon('x') ?>
    <span><?= e(implode(' ', $errors)) ?></span>
  </div>
<?php endif; ?>

<div class="schedule-layout">
  <section class="admin-card schedule-calendar">
    <div class="calendar-head">
      <strong><?= e($monthLabel) ?></strong>
      <div class="calendar-nav">
        <a href="?month=<?= e($previousMonth->format('Y-m')) ?>&date=<?= e($previousMonth->format('Y-m-01')) ?>" aria-label="Bulan sebelumnya">&lsaquo;</a>
        <a class="calendar-today" href="?month=<?= e(date('Y-m')) ?>&date=<?= e($today) ?>">Today</a>
        <a href="?month=<?= e($nextMonth->format('Y-m')) ?>&date=<?= e($nextMonth->format('Y-m-01')) ?>" aria-label="Bulan berikutnya">&rsaquo;</a>
      </div>
    </div>

    <div class="schedule-calendar-grid">
      <?php foreach (['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'] as $weekday): ?>
        <span class="calendar-weekday"><?= e($weekday) ?></span>
      <?php endforeach; ?>

      <?php for ($blank = 0; $blank < $startWeekday; $blank++): ?>
        <span class="calendar-day is-empty" aria-hidden="true"></span>
      <?php endfor; ?>

      <?php for ($day = 1; $day <= $daysInMonth; $day++): ?>
        <?php
        $dateKey = $monthKey . '-' . str_pad((string) $day, 2, '0', STR_PAD_LEFT);
        $daySummary = $monthSummary[$dateKey] ?? null;
        $dayClasses = 'calendar-day';

        if ($dateKey === $today) {
          $dayClasses .= ' is-today';
        }

        if ($dateKey === $date) {
          $dayClasses .= ' is-selected';
        }
        ?>
        <a class="<?= $dayClasses ?>" href="?month=<?= e($monthKey) ?>&date=<?= e($dateKey) ?>"<?= $dateKey === $today ? ' aria-current="date"' : '' ?>>
          <span><?= $day ?></span>
          <?php if ($daySummary !== null): ?>
            <i class="calendar-dot <?= $daySummary['available'] > 0 ? '' : 'is-off' ?>" aria-hidden="true"></i>
          <?php endif; ?>
        </a>
      <?php endfor; ?>
    </div>
  </section>

  <section class="admin-card schedule-hours">
    <h2>Operating Hours</h2>
    <dl>
      <?php foreach ($operatingHours as $dayName => $hours): ?>
        <div>
          <dt><?= e($dayName) ?></dt>
          <dd><?= e($hours) ?></dd>
        </div>
      <?php endforeach; ?>
    </dl>
  </section>
</div>

<section class="admin-card schedule-holidays">
  <div class="holiday-head">
    <h2>Holidays</h2>
    <span>Description</span>
  </div>
  <?php foreach ($holidays as $holiday): ?>
    <div class="holiday-row">
      <strong><?= e($holiday['date']) ?></strong>
      <span><?= e($holiday['name']) ?></span>
    </div>
  <?php endforeach; ?>
</section>

<section class="schedule-list">
  <div class="schedule-list-head">
    <div>
      <h2>Jadwal barber</h2>
      <span class="admin-tag"><?= count($schedules) ?> jadwal • <?= $availableCount ?> tersedia</span>
    </div>
    <button class="btn-gold" type="button" data-open="schedule-create-modal"><?= icon('plus') ?> Tambah Jadwal</button>
  </div>

  <form class="admin-filter-bar admin-filter-bar--flat" method="get" action="<?= url('pages/admin/schedules.php') ?>">
    <label class="field-wrap">
      <span>Tanggal</span>
      <input type="date" name="date" value="<?= e($date) ?>">
    </label>
    <label class="field-wrap">
      <span>Barber</span>
      <select name="barber_id">
        <option value="0">Semua barber</option>
        <?php foreach ($barbers as $barber): ?>
          <option value="<?= (int) $barber['id'] ?>" <?= $barberId === (int) $barber['id'] ? 'selected' : '' ?>><?= e($barber['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <div class="filter-actions">
      <button class="btn-gold" type="submit"><?= icon('search') ?> Tampilkan</button>
      <a class="btn-ghost" href="?month=<?= e(date('Y-m')) ?>&date=<?= e($today) ?>">Hari ini</a>
    </div>
  </form>

  <div class="table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th>No</th>
          <th>Barber</th>
          <th>Date</th>
          <th>Working Hours</th>
          <th>Status</th>
          <th>Notes</th>
          <th class="align-right">Action</th>
        </tr>
      </thead>
      <tbody>
        <?php $rowNumber = 0; ?>
        <?php foreach ($schedules as $schedule): ?>
          <?php $rowNumber++; ?>
          <tr>
            <td><?= $rowNumber ?></td>
            <td>
              <strong><?= e($schedule['barber_name']) ?></strong>
              <small>Barber</small>
            </td>
            <td>
              <strong><?= formatDateId($schedule['work_date'], false) ?></strong>
              <small><?= date('l', strtotime($schedule['work_date'])) ?></small>
            </td>
            <td><?= formatTime($schedule['start_time']) ?> - <?= formatTime($schedule['end_time']) ?></td>
            <td><span class="badge <?= $schedule['status'] === 'available' ? 'badge-success' : 'badge-danger' ?>"><?= $schedule['status'] === 'available' ? 'Available' : 'Off' ?></span></td>
            <td><?= e($schedule['notes'] !== '' ? $schedule['notes'] : '-') ?></td>
            <td class="align-right">
              <details class="row-menu">
                <summary aria-label="Aksi jadwal <?= e($schedule['barber_name']) ?>">...</summary>
                <div class="row-menu-panel">
                  <button type="button" data-open="schedule-edit-modal-<?= (int) $schedule['id'] ?>"><?= icon('edit') ?> Edit jadwal</button>
                  <form method="post" action="<?= url('actions/admin/schedules/destroy.php') ?>" data-confirm="Hapus jadwal <?= e($schedule['barber_name']) ?> pada <?= e($schedule['work_date']) ?>?">
                    <?= csrfField() ?>
                    <input type="hidden" name="id" value="<?= (int) $schedule['id'] ?>">
                    <button type="submit" class="danger"><?= icon('trash') ?> Hapus</button>
                  </form>
                </div>
              </details>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if ($schedules === []): ?>
          <tr><td colspan="7" class="table-empty">Belum ada jadwal pada tanggal ini.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</section>

<dialog class="admin-modal" id="schedule-create-modal">
  <div class="admin-modal-head">
    <div>
      <span class="eyebrow">New schedule</span>
      <h2>Tambah jadwal</h2>
      <p>Satu barber hanya boleh punya satu jadwal per tanggal.</p>
    </div>
    <button class="icon-btn" type="button" data-close-modal aria-label="Tutup"><?= icon('close') ?></button>
  </div>

  <form class="admin-modal-form" method="post" action="<?= url('actions/admin/schedules/store.php') ?>">
    <?= csrfField() ?>
    <div class="form-row">
      <label class="field-wrap">
        <span>Barber</span>
        <select name="barber_id" required>
          <?php foreach ($barbers as $barber): ?>
            <option value="<?= (int) $barber['id'] ?>" <?= oldValue($oldInput, 'barber_id', (string) $barberId) === (string) $barber['id'] ? 'selected' : '' ?>><?= e($barber['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label class="field-wrap">
        <span>Tanggal</span>
        <input type="date" name="work_date" required value="<?= e(oldValue($oldInput, 'work_date', $date)) ?>">
      </label>
    </div>
    <div class="form-row">
      <label class="field-wrap">
        <span>Jam mulai</span>
        <input type="time" name="start_time" required value="<?= e(oldValue($oldInput, 'start_time', '10:00')) ?>">
      </label>
      <label class="field-wrap">
        <span>Jam selesai</span>
        <input type="time" name="end_time" required value="<?= e(oldValue($oldInput, 'end_time', '20:00')) ?>">
      </label>
    </div>
    <div class="form-row">
      <label class="field-wrap">
        <span>Status</span>
        <select name="status" required>
          <option value="available" <?= oldValue($oldInput, 'status', 'available') === 'available' ? 'selected' : '' ?>>Tersedia</option>
          <option value="off" <?= oldValue($oldInput, 'status', 'available') === 'off' ? 'selected' : '' ?>>Libur</option>
        </select>
      </label>
      <label class="field-wrap">
        <span>Catatan</span>
        <input type="text" name="notes" maxlength="160" value="<?= e(oldValue($oldInput, 'notes')) ?>" placeholder="Contoh: shift pagi">
      </label>
    </div>
    <div class="modal-actions">
      <button class="btn-gold" type="submit">Simpan jadwal <?= icon('arrow-right') ?></button>
      <button class="btn-ghost" type="button" data-close-modal>Batal</button>
    </div>
  </form>
</dialog>

<?php foreach ($schedules as $schedule): ?>
  <dialog class="admin-modal" id="schedule-edit-modal-<?= (int) $schedule['id'] ?>">
    <div class="admin-modal-head">
      <div>
        <span class="eyebrow">Edit schedule</span>
        <h2><?= e($schedule['barber_name']) ?></h2>
        <p><?= formatDateId($schedule['work_date']) ?></p>
      </div>
      <button class="icon-btn" type="button" data-close-modal aria-label="Tutup"><?= icon('close') ?></button>
    </div>

    <form class="admin-modal-form" method="post" action="<?= url('actions/admin/schedules/update.php') ?>">
      <?= csrfField() ?>
      <input type="hidden" name="id" value="<?= (int) $schedule['id'] ?>">
      <div class="form-row">
        <label class="field-wrap">
          <span>Barber</span>
          <select name="barber_id" required>
            <?php foreach ($barbers as $barber): ?>
              <option value="<?= (int) $barber['id'] ?>" <?= (int) $schedule['barber_id'] === (int) $barber['id'] ? 'selected' : '' ?>><?= e($barber['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <label class="field-wrap">
          <span>Tanggal</span>
          <input type="date" name="work_date" required value="<?= e($schedule['work_date']) ?>">
        </label>
      </div>
      <div class="form-row">
        <label class="field-wrap">
          <span>Jam mulai</span>
          <input type="time" name="start_time" required value="<?= formatTime($schedule['start_time']) ?>">
        </label>
        <label class="field-wrap">
          <span>Jam selesai</span>
          <input type="time" name="end_time" required value="<?= formatTime($schedule['end_time']) ?>">
        </label>
      </div>
      <div class="form-row">
        <label class="field-wrap">
          <span>Status</span>
          <select name="status" required>
            <option value="available" <?= $schedule['status'] === 'available' ? 'selected' : '' ?>>Tersedia</option>
            <option value="off" <?= $schedule['status'] === 'off' ? 'selected' : '' ?>>Libur</option>
          </select>
        </label>
        <label class="field-wrap">
          <span>Catatan</span>
          <input type="text" name="notes" maxlength="160" value="<?= e($schedule['notes']) ?>">
        </label>
      </div>
      <div class="modal-actions">
        <button class="btn-gold" type="submit">Simpan perubahan <?= icon('check') ?></button>
        <button class="btn-ghost" type="button" data-close-modal>Batal</button>
      </div>
    </form>
  </dialog>
<?php endforeach; ?>

<?php require __DIR__ . '/../../components/admin/footer.php'; ?>
