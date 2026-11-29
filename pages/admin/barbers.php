<?php

require_once __DIR__ . '/../../middleware/admin.php';
require_once __DIR__ . '/../../repositories/barber-repository.php';
require_once __DIR__ . '/../../repositories/service-repository.php';

requireAdmin();

$barbers = getAllBarbers();
$services = getAllServices();
$errors = pullErrors();
$oldInput = pullOldInput();
$photoOptions = [
  'assets/img/barbers/alexander.jpeg',
  'assets/img/barbers/yensen.jpg',
  'assets/img/barbers/claresta.jpeg',
  'assets/img/barbers/christian.jpeg',
  'assets/img/barbers/placeholder.jpg',
];
$adminTitle = 'Barbers';
$adminSubtitle = 'Kelola profil, status, dan layanan setiap barber.';
$adminActive = 'barbers';
?>
<?php require __DIR__ . '/../../components/admin/header.php'; ?>

<section class="admin-page-head">
  <div>
    <h1>Barber Management</h1>
    <p>Manage your barbers.</p>
  </div>
  <div class="admin-head-actions">
    <button class="btn-gold" type="button" data-open="barber-create-modal"><?= icon('plus') ?> Tambah Barber</button>
  </div>
</section>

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
        <th>Name</th>
        <th>Specification</th>
        <th>Status</th>
        <th class="align-right">Action</th>
      </tr>
    </thead>
    <tbody>
      <?php $rowNumber = 0; ?>
      <?php foreach ($barbers as $barber): ?>
        <?php $rowNumber++; ?>
        <tr>
          <td><?= $rowNumber ?></td>
          <td>
            <strong><?= e($barber['name']) ?></strong>
            <small><?= e($barber['role']) ?></small>
          </td>
          <td>
            <?= e($barber['specialty']) ?>
            <small><?= (int) $barber['experience_years'] ?> tahun • <?= (int) $barber['total_bookings'] ?> booking • <?= number_format((float) $barber['average_rating'], 1) ?> rating</small>
          </td>
          <td>
            <span class="badge <?= $barber['status'] === 'active' ? 'badge-success' : 'badge-danger' ?>"><?= $barber['status'] === 'active' ? 'Available' : 'Off' ?></span>
          </td>
          <td class="align-right">
            <details class="row-menu">
              <summary aria-label="Aksi barber <?= e($barber['name']) ?>">...</summary>
              <div class="row-menu-panel">
                <button type="button" data-open="barber-edit-modal-<?= (int) $barber['id'] ?>"><?= icon('edit') ?> Edit barber</button>
                <form method="post" action="<?= url('actions/admin/barbers/destroy.php') ?>" data-confirm="Hapus barber <?= e($barber['name']) ?>?">
                  <?= csrfField() ?>
                  <input type="hidden" name="id" value="<?= (int) $barber['id'] ?>">
                  <button type="submit" class="danger"><?= icon('trash') ?> Hapus</button>
                </form>
              </div>
            </details>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if ($barbers === []): ?>
        <tr><td colspan="5" class="table-empty">Belum ada barber. Tambahkan barber pertama.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<dialog class="admin-modal wide" id="barber-create-modal">
  <div class="admin-modal-head">
    <div>
      <span class="eyebrow">New barber</span>
      <h2>Tambah barber</h2>
      <p>Lengkapi profil barber baru.</p>
    </div>
    <button class="icon-btn" type="button" data-close-modal aria-label="Tutup"><?= icon('close') ?></button>
  </div>

  <form class="admin-modal-form" method="post" action="<?= url('actions/admin/barbers/store.php') ?>">
    <?= csrfField() ?>
    <?php $formBarber = null; $formServiceIds = []; require __DIR__ . '/partials/barber-form.php'; ?>
    <div class="modal-actions">
      <button class="btn-gold" type="submit">Simpan barber <?= icon('arrow-right') ?></button>
      <button class="btn-ghost" type="button" data-close-modal>Batal</button>
    </div>
  </form>
</dialog>

<?php foreach ($barbers as $barber): ?>
  <?php
  $barberServiceIds = getBarberServiceIds((int) $barber['id']);
  $formBarber = $barber;
  $formServiceIds = $barberServiceIds;
  ?>
  <dialog class="admin-modal wide" id="barber-edit-modal-<?= (int) $barber['id'] ?>">
    <div class="admin-modal-head">
      <div>
        <span class="eyebrow">Edit barber</span>
        <h2><?= e($barber['name']) ?></h2>
        <p>Perbarui profil dan layanan barber.</p>
      </div>
      <button class="icon-btn" type="button" data-close-modal aria-label="Tutup"><?= icon('close') ?></button>
    </div>

    <form class="admin-modal-form" method="post" action="<?= url('actions/admin/barbers/update.php') ?>">
      <?= csrfField() ?>
      <input type="hidden" name="id" value="<?= (int) $barber['id'] ?>">
      <?php require __DIR__ . '/partials/barber-form.php'; ?>
      <div class="modal-actions">
        <button class="btn-gold" type="submit">Simpan perubahan <?= icon('check') ?></button>
        <button class="btn-ghost" type="button" data-close-modal>Batal</button>
      </div>
    </form>
  </dialog>
<?php endforeach; ?>

<?php require __DIR__ . '/../../components/admin/footer.php'; ?>
