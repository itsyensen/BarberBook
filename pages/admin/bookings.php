<?php

require_once __DIR__ . '/../../middleware/admin.php';
require_once __DIR__ . '/../../repositories/booking-repository.php';

requireAdmin();

$filters = [
  'status' => requestString('status'),
  'date' => requestString('date'),
  'search' => requestString('search'),
];

$bookings = getAllBookings($filters);
$errors = pullErrors();
$oldInput = pullOldInput();
$statusOptions = [
  'pending' => 'Menunggu',
  'confirmed' => 'Terkonfirmasi',
  'ongoing' => 'Berlangsung',
  'completed' => 'Selesai',
  'cancelled' => 'Dibatalkan',
];
$adminTitle = 'Booking';
$adminSubtitle = 'Kelola seluruh jadwal dan status booking customer.';
$adminActive = 'bookings';
?>
<?php require __DIR__ . '/../../components/admin/header.php'; ?>

<section class="admin-page-head">
  <div>
    <h1>Booking Management</h1>
    <p>Manage all customer bookings.</p>
  </div>
</section>

  <form class="admin-filter-bar admin-filter-bar--flat" method="get" action="<?= url('pages/admin/bookings.php') ?>">
    <label class="field-wrap">
      <span>Kode / customer / barber</span>
      <input type="search" name="search" value="<?= e($filters['search']) ?>" placeholder="Cari booking...">
    </label>
    <label class="field-wrap">
      <span>Status</span>
      <select name="status">
        <option value="">Semua status</option>
        <?php foreach ($statusOptions as $value => $label): ?>
          <option value="<?= e($value) ?>" <?= $filters['status'] === $value ? 'selected' : '' ?>><?= e($label) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label class="field-wrap">
      <span>Tanggal</span>
      <input type="date" name="date" value="<?= e($filters['date']) ?>">
    </label>
    <div class="filter-actions">
      <button class="btn-gold" type="submit"><?= icon('search') ?> Terapkan</button>
      <a class="btn-ghost" href="<?= url('pages/admin/bookings.php') ?>">Reset</a>
    </div>
  </form>

<?php if ($errors !== []): ?>
  <div class="inline-alert">
    <?= icon('x') ?>
    <span><?= e(implode(' ', $errors)) ?></span>
  </div>
<?php endif; ?>

<div class="table-wrap">
  <table class="admin-table">
    <thead>
      <tr>
        <th>No</th>
        <th>Customer</th>
        <th>Service</th>
        <th>Barber</th>
        <th>Date &amp; Time</th>
        <th>Status</th>
        <th class="align-right">Action</th>
      </tr>
    </thead>
    <tbody>
      <?php $rowNumber = 0; ?>
      <?php foreach ($bookings as $booking): ?>
        <?php $rowNumber++; ?>
        <tr>
          <td><?= $rowNumber ?></td>
          <td>
            <strong><?= e($booking['customer_name']) ?></strong>
            <small><?= e($booking['customer_phone']) ?></small>
          </td>
          <td>
            <strong><?= e($booking['service_name']) ?></strong>
            <small><?= e($booking['hairstyle_name'] ?? '-') ?> • <?= formatRupiah((int) $booking['price']) ?></small>
          </td>
          <td>
            <strong><?= e($booking['barber_name']) ?></strong>
            <small><?= e($booking['branch_name']) ?></small>
          </td>
          <td>
            <strong><?= formatDateId($booking['booking_date'], false) ?></strong>
            <small><?= formatTime($booking['start_time']) ?> - <?= formatTime($booking['end_time']) ?></small>
          </td>
          <td>
            <span class="<?= bookingStatusClass($booking['status']) ?>"><?= bookingStatusLabel($booking['status']) ?></span>
            <small><?= paymentStatusLabel($booking['payment_status'] ?? 'unpaid') ?> • <?= e(strtoupper($booking['payment_method'] ?? 'cash')) ?></small>
          </td>
          <td class="align-right">
            <details class="row-menu">
              <summary aria-label="Aksi booking <?= e($booking['booking_code']) ?>">...</summary>
              <div class="row-menu-panel">
                <button type="button" data-open="booking-modal-<?= (int) $booking['id'] ?>"><?= icon('edit') ?> Kelola booking</button>
                <form method="post" action="<?= url('actions/admin/bookings/destroy.php') ?>" data-confirm="Hapus booking <?= e($booking['booking_code']) ?>?">
                  <?= csrfField() ?>
                  <input type="hidden" name="id" value="<?= (int) $booking['id'] ?>">
                  <button type="submit" class="danger"><?= icon('trash') ?> Hapus</button>
                </form>
              </div>
            </details>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if ($bookings === []): ?>
        <tr><td colspan="7" class="table-empty">Tidak ada booking yang cocok dengan filter.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php foreach ($bookings as $booking): ?>
  <dialog class="admin-modal" id="booking-modal-<?= (int) $booking['id'] ?>">
    <div class="admin-modal-head">
      <div>
        <span class="eyebrow">Booking detail</span>
        <h2><?= e($booking['booking_code']) ?></h2>
        <p><?= formatDateId($booking['booking_date']) ?> • <?= formatTime($booking['start_time']) ?> - <?= formatTime($booking['end_time']) ?></p>
      </div>
      <button class="icon-btn" type="button" data-close-modal aria-label="Tutup"><?= icon('close') ?></button>
    </div>

    <div class="modal-detail-grid">
      <div><span>Customer</span><strong><?= e($booking['customer_name']) ?></strong></div>
      <div><span>Nomor HP</span><strong><?= e($booking['customer_phone']) ?></strong></div>
      <div><span>Barber</span><strong><?= e($booking['barber_name']) ?></strong></div>
      <div><span>Layanan</span><strong><?= e($booking['service_name']) ?></strong></div>
      <div><span>Style</span><strong><?= e($booking['hairstyle_name'] ?? '-') ?></strong></div>
      <div><span>Lokasi</span><strong><?= e($booking['branch_name']) ?></strong></div>
      <div><span>Durasi</span><strong><?= formatDuration((int) $booking['duration_minutes']) ?></strong></div>
      <div><span>Harga</span><strong><?= formatRupiah((int) $booking['price']) ?></strong></div>
    </div>

    <form class="admin-modal-form" method="post" action="<?= url('actions/admin/bookings/update.php') ?>">
      <?= csrfField() ?>
      <input type="hidden" name="id" value="<?= (int) $booking['id'] ?>">
      <div class="form-row">
        <label class="field-wrap">
          <span>Status booking</span>
          <select name="status" required>
            <?php foreach ($statusOptions as $value => $label): ?>
              <option value="<?= e($value) ?>" <?= $booking['status'] === $value ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <label class="field-wrap">
          <span>Pembayaran</span>
          <input type="text" value="<?= paymentStatusLabel($booking['payment_status'] ?? 'unpaid') ?> (<?= e(strtoupper($booking['payment_method'] ?? 'cash')) ?>)" disabled>
        </label>
      </div>
      <label class="field-wrap">
        <span>Catatan internal</span>
        <textarea name="notes" rows="3" maxlength="500" placeholder="Catatan untuk barber atau customer..."><?= e($booking['notes'] ?? '') ?></textarea>
      </label>
      <div class="modal-actions">
        <button class="btn-gold" type="submit">Simpan perubahan <?= icon('check') ?></button>
        <button class="btn-ghost" type="button" data-close-modal>Batal</button>
      </div>
    </form>
  </dialog>
<?php endforeach; ?>

<?php require __DIR__ . '/../../components/admin/footer.php'; ?>
