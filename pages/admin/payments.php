<?php

require_once __DIR__ . '/../../middleware/admin.php';
require_once __DIR__ . '/../../repositories/payment-repository.php';

requireAdmin();

$filters = [
  'status' => requestString('status'),
  'search' => requestString('search'),
];

$payments = getAllPayments($filters);
$stats = getPaymentStats();
$unpaidBookings = getBookingsWithoutPayment();
$errors = pullErrors();
$oldInput = pullOldInput();
$methodLabels = [
  'cash' => 'Cash',
  'transfer' => 'Transfer',
  'qris' => 'QRIS',
];
$adminTitle = 'Payment';
$adminSubtitle = 'Pantau pembayaran dan status transaksi.';
$adminActive = 'payments';
?>
<?php require __DIR__ . '/../../components/admin/header.php'; ?>

<section class="admin-page-head">
  <div>
    <h1>Payment Management</h1>
    <p>Monitor all transactions and payments.</p>
  </div>
  <div class="admin-head-actions">
    <button class="btn-gold" type="button" data-open="payment-create-modal"><?= icon('plus') ?> Tambah Pembayaran</button>
  </div>
</section>

<section class="admin-payment-stats">
  <article class="payment-stat">
    <span class="payment-stat-icon"><?= icon('credit-card') ?></span>
    <div>
      <small>Total Revenue</small>
      <strong><?= formatRupiah((int) ($stats['revenue'] ?? 0)) ?></strong>
      <span>Dari pembayaran lunas</span>
    </div>
  </article>
  <article class="payment-stat">
    <span class="payment-stat-icon"><?= icon('check') ?></span>
    <div>
      <small>Completed</small>
      <strong><?= (int) ($stats['paid'] ?? 0) ?></strong>
      <span>Transaksi selesai</span>
    </div>
  </article>
  <article class="payment-stat">
    <span class="payment-stat-icon"><?= icon('clock') ?></span>
    <div>
      <small>Pending</small>
      <strong><?= (int) ($stats['unpaid'] ?? 0) ?></strong>
      <span>Perlu ditagih</span>
    </div>
  </article>
  <article class="payment-stat">
    <span class="payment-stat-icon"><?= icon('x') ?></span>
    <div>
      <small>Refunded</small>
      <strong><?= (int) ($stats['refunded'] ?? 0) ?></strong>
      <span>Dana dikembalikan</span>
    </div>
  </article>
</section>

<?php if ($errors !== []): ?>
  <div class="inline-alert">
    <?= icon('x') ?>
    <span><?= e(implode(' ', $errors)) ?></span>
  </div>
<?php endif; ?>

  <form class="admin-filter-bar admin-filter-bar--flat" method="get" action="<?= url('pages/admin/payments.php') ?>">
    <label class="field-wrap">
      <span>Kode booking / customer</span>
      <input type="search" name="search" value="<?= e($filters['search']) ?>" placeholder="Cari transaksi...">
    </label>
    <label class="field-wrap">
      <span>Status</span>
      <select name="status">
        <option value="">Semua status</option>
        <option value="paid" <?= $filters['status'] === 'paid' ? 'selected' : '' ?>>Lunas</option>
        <option value="unpaid" <?= $filters['status'] === 'unpaid' ? 'selected' : '' ?>>Belum dibayar</option>
        <option value="refunded" <?= $filters['status'] === 'refunded' ? 'selected' : '' ?>>Refund</option>
      </select>
    </label>
    <div class="filter-actions">
      <button class="btn-gold" type="submit"><?= icon('search') ?> Terapkan</button>
      <a class="btn-ghost" href="<?= url('pages/admin/payments.php') ?>">Reset</a>
    </div>
  </form>

<div class="table-wrap">
  <table class="admin-table">
    <thead>
      <tr>
        <th>No</th>
        <th>Customer</th>
        <th>Service</th>
        <th>Method</th>
        <th>Date &amp; Time</th>
        <th>Status</th>
        <th>Amount</th>
        <th class="align-right">Action</th>
      </tr>
    </thead>
    <tbody>
      <?php $rowNumber = 0; ?>
      <?php foreach ($payments as $payment): ?>
        <?php $rowNumber++; ?>
        <tr>
          <td><?= $rowNumber ?></td>
          <td>
            <strong><?= e($payment['customer_name']) ?></strong>
            <small><?= e($payment['booking_code']) ?></small>
          </td>
          <td>
            <?= e($payment['service_name']) ?>
            <small><?= e($payment['barber_name']) ?></small>
          </td>
          <td><?= e($methodLabels[$payment['method']] ?? $payment['method']) ?></td>
          <td>
            <strong><?= formatDateId($payment['booking_date'], false) ?></strong>
            <small><?= formatTime($payment['start_time']) ?></small>
          </td>
          <td><span class="<?= paymentStatusClass($payment['status']) ?>"><?= paymentStatusLabel($payment['status']) ?></span></td>
          <td class="table-nowrap"><?= formatRupiah((int) $payment['amount']) ?></td>
          <td class="align-right">
            <details class="row-menu">
              <summary aria-label="Aksi pembayaran <?= e($payment['booking_code']) ?>">...</summary>
              <div class="row-menu-panel">
                <button type="button" data-open="payment-edit-modal-<?= (int) $payment['id'] ?>"><?= icon('edit') ?> Edit pembayaran</button>
                <form method="post" action="<?= url('actions/admin/payments/destroy.php') ?>" data-confirm="Hapus data pembayaran <?= e($payment['booking_code']) ?>?">
                  <?= csrfField() ?>
                  <input type="hidden" name="id" value="<?= (int) $payment['id'] ?>">
                  <button type="submit" class="danger"><?= icon('trash') ?> Hapus</button>
                </form>
              </div>
            </details>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if ($payments === []): ?>
        <tr><td colspan="8" class="table-empty">Tidak ada pembayaran yang cocok.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<dialog class="admin-modal" id="payment-create-modal">
  <div class="admin-modal-head">
    <div>
      <span class="eyebrow">New payment</span>
      <h2>Tambah pembayaran</h2>
      <p>Pilih booking yang belum memiliki data pembayaran.</p>
    </div>
    <button class="icon-btn" type="button" data-close-modal aria-label="Tutup"><?= icon('close') ?></button>
  </div>

  <form class="admin-modal-form" method="post" action="<?= url('actions/admin/payments/store.php') ?>">
    <?= csrfField() ?>
    <label class="field-wrap">
      <span>Booking</span>
      <select name="booking_id" id="payment-booking-select" required>
        <option value="">Pilih booking</option>
        <?php foreach ($unpaidBookings as $booking): ?>
          <option value="<?= (int) $booking['id'] ?>" data-amount="<?= (int) $booking['price'] ?>">
            <?= e($booking['booking_code']) ?> — <?= e($booking['customer_name']) ?> (<?= formatRupiah((int) $booking['price']) ?>)
          </option>
        <?php endforeach; ?>
      </select>
      <?php if ($unpaidBookings === []): ?>
        <small class="field-hint">Semua booking sudah memiliki data pembayaran.</small>
      <?php endif; ?>
    </label>
    <div class="form-row">
      <label class="field-wrap">
        <span>Nominal (Rp)</span>
        <input type="number" name="amount" id="payment-amount" min="0" max="10000000" required value="<?= e(oldValue($oldInput, 'amount', '0')) ?>">
      </label>
      <label class="field-wrap">
        <span>Metode</span>
        <select name="method" required>
          <?php foreach ($methodLabels as $value => $label): ?>
            <option value="<?= e($value) ?>" <?= oldValue($oldInput, 'method', 'cash') === $value ? 'selected' : '' ?>><?= e($label) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
    </div>
    <div class="form-row">
      <label class="field-wrap">
        <span>Status</span>
        <select name="status" required>
          <option value="unpaid" <?= oldValue($oldInput, 'status', 'unpaid') === 'unpaid' ? 'selected' : '' ?>>Belum dibayar</option>
          <option value="paid" <?= oldValue($oldInput, 'status', 'unpaid') === 'paid' ? 'selected' : '' ?>>Lunas</option>
          <option value="refunded" <?= oldValue($oldInput, 'status', 'unpaid') === 'refunded' ? 'selected' : '' ?>>Refund</option>
        </select>
      </label>
      <label class="field-wrap">
        <span>Waktu bayar (opsional)</span>
        <input type="datetime-local" name="paid_at" value="<?= e(oldValue($oldInput, 'paid_at')) ?>">
      </label>
    </div>
    <div class="modal-actions">
      <button class="btn-gold" type="submit" <?= $unpaidBookings === [] ? 'disabled' : '' ?>>Simpan pembayaran <?= icon('arrow-right') ?></button>
      <button class="btn-ghost" type="button" data-close-modal>Batal</button>
    </div>
  </form>
</dialog>

<?php foreach ($payments as $payment): ?>
  <dialog class="admin-modal" id="payment-edit-modal-<?= (int) $payment['id'] ?>">
    <div class="admin-modal-head">
      <div>
        <span class="eyebrow">Edit payment</span>
        <h2><?= e($payment['booking_code']) ?></h2>
        <p><?= e($payment['customer_name']) ?> • <?= e($payment['service_name']) ?></p>
      </div>
      <button class="icon-btn" type="button" data-close-modal aria-label="Tutup"><?= icon('close') ?></button>
    </div>

    <form class="admin-modal-form" method="post" action="<?= url('actions/admin/payments/update.php') ?>">
      <?= csrfField() ?>
      <input type="hidden" name="id" value="<?= (int) $payment['id'] ?>">
      <div class="form-row">
        <label class="field-wrap">
          <span>Nominal (Rp)</span>
          <input type="number" name="amount" min="0" max="10000000" required value="<?= (int) $payment['amount'] ?>">
        </label>
        <label class="field-wrap">
          <span>Metode</span>
          <select name="method" required>
            <?php foreach ($methodLabels as $value => $label): ?>
              <option value="<?= e($value) ?>" <?= $payment['method'] === $value ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
      </div>
      <div class="form-row">
        <label class="field-wrap">
          <span>Status</span>
          <select name="status" required>
            <option value="unpaid" <?= $payment['status'] === 'unpaid' ? 'selected' : '' ?>>Belum dibayar</option>
            <option value="paid" <?= $payment['status'] === 'paid' ? 'selected' : '' ?>>Lunas</option>
            <option value="refunded" <?= $payment['status'] === 'refunded' ? 'selected' : '' ?>>Refund</option>
          </select>
        </label>
        <label class="field-wrap">
          <span>Waktu bayar</span>
          <input type="datetime-local" name="paid_at" value="<?= $payment['paid_at'] !== null ? e(date('Y-m-d\TH:i', strtotime($payment['paid_at']))) : '' ?>">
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
