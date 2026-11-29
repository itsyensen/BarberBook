<?php

require_once __DIR__ . '/../../middleware/admin.php';
require_once __DIR__ . '/../../repositories/customer-repository.php';

requireAdmin();

$search = mb_strtolower(requestString('search'));
$customers = getAllCustomers();

if ($search !== '') {
  $filteredCustomers = [];

  foreach ($customers as $customer) {
    $name = mb_strtolower($customer['name']);
    $email = mb_strtolower($customer['email']);
    $phone = mb_strtolower($customer['phone_number']);

    if (strpos($name, $search) !== false || strpos($email, $search) !== false || strpos($phone, $search) !== false) {
      $filteredCustomers[] = $customer;
    }
  }

  $customers = $filteredCustomers;
}

$authCustomer = getAuthUser();
$errors = pullErrors();
$oldInput = pullOldInput();
$adminTitle = 'Customers';
$adminSubtitle = 'Kelola data customer dan hak akses akun.';
$adminActive = 'customers';
?>
<?php require __DIR__ . '/../../components/admin/header.php'; ?>

<section class="admin-page-head">
  <div>
    <h1>Customers Management</h1>
    <p>Manage your customers.</p>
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
        <th>Email</th>
        <th>Phone</th>
        <th>Join Date</th>
        <th class="align-right">Action</th>
      </tr>
    </thead>
    <tbody>
      <?php $rowNumber = 0; ?>
      <?php foreach ($customers as $customer): ?>
        <?php $rowNumber++; ?>
        <tr>
          <td><?= $rowNumber ?></td>
          <td>
            <strong><?= e($customer['name']) ?></strong>
            <small><?= e(roleLabel($customer['role'])) ?> • <?= e($customer['member']) ?></small>
          </td>
          <td><?= e($customer['email']) ?></td>
          <td><?= e($customer['phone_number']) ?></td>
          <td><?= date('d M y', strtotime($customer['created_at'])) ?></td>
          <td class="align-right">
            <details class="row-menu">
              <summary aria-label="Aksi customer <?= e($customer['name']) ?>">...</summary>
              <div class="row-menu-panel">
                <button type="button" data-open="customer-edit-modal-<?= (int) $customer['id'] ?>"><?= icon('edit') ?> Edit customer</button>
                <?php if ($authCustomer === null || (int) $authCustomer['id'] !== (int) $customer['id']): ?>
                  <form method="post" action="<?= url('actions/admin/customers/destroy.php') ?>" data-confirm="Hapus akun <?= e($customer['name']) ?> beserta seluruh booking?">
                    <?= csrfField() ?>
                    <input type="hidden" name="id" value="<?= (int) $customer['id'] ?>">
                    <button type="submit" class="danger"><?= icon('trash') ?> Hapus</button>
                  </form>
                <?php endif; ?>
              </div>
            </details>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if ($customers === []): ?>
        <tr><td colspan="6" class="table-empty">Tidak ada customer yang cocok.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php foreach ($customers as $customer): ?>
  <dialog class="admin-modal" id="customer-edit-modal-<?= (int) $customer['id'] ?>">
    <div class="admin-modal-head">
      <div>
        <span class="eyebrow">Edit customer</span>
        <h2><?= e($customer['name']) ?></h2>
        <p><?= e($customer['email']) ?></p>
      </div>
      <button class="icon-btn" type="button" data-close-modal aria-label="Tutup"><?= icon('close') ?></button>
    </div>

    <form class="admin-modal-form" method="post" action="<?= url('actions/admin/customers/update.php') ?>">
      <?= csrfField() ?>
      <input type="hidden" name="id" value="<?= (int) $customer['id'] ?>">
      <div class="form-row">
        <label class="field-wrap">
          <span>Nama lengkap</span>
          <input type="text" name="name" required maxlength="80" value="<?= e($customer['name']) ?>">
        </label>
        <label class="field-wrap">
          <span>Email</span>
          <input type="email" name="email" required value="<?= e($customer['email']) ?>">
        </label>
      </div>
      <div class="form-row">
        <label class="field-wrap">
          <span>Nomor HP</span>
          <input type="tel" name="phone_number" required value="<?= e($customer['phone_number']) ?>">
        </label>
        <label class="field-wrap">
          <span>Membership</span>
          <select name="member">
            <?php foreach (['Regular Member', 'Gold Member', 'Platinum Member'] as $member): ?>
              <option value="<?= e($member) ?>" <?= $customer['member'] === $member ? 'selected' : '' ?>><?= e($member) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
      </div>
      <label class="field-wrap">
        <span>Role akun</span>
        <select name="role">
          <option value="customer" <?= $customer['role'] === 'customer' ? 'selected' : '' ?>>Customer</option>
          <option value="admin" <?= $customer['role'] === 'admin' ? 'selected' : '' ?>>Administrator</option>
        </select>
      </label>
      <div class="modal-actions">
        <button class="btn-gold" type="submit">Simpan perubahan <?= icon('check') ?></button>
        <button class="btn-ghost" type="button" data-close-modal>Batal</button>
      </div>
    </form>
  </dialog>
<?php endforeach; ?>

<?php require __DIR__ . '/../../components/admin/footer.php'; ?>
