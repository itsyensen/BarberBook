<?php

require_once __DIR__ . '/../../middleware/admin.php';
require_once __DIR__ . '/../../repositories/service-repository.php';
require_once __DIR__ . '/../../repositories/hairstyle-repository.php';

requireAdmin();

$services = getAllServices();
$hairstyles = getAllHairstyles();
$errors = pullErrors();
$oldInput = pullOldInput();
$categoryLabels = [
  'haircut' => 'Haircut',
  'treatment' => 'Treatment',
  'beard' => 'Beard',
  'package' => 'Package',
];
$adminTitle = 'Service';
$adminSubtitle = 'Kelola layanan, harga, durasi, dan style rambut.';
$adminActive = 'services';
?>
<?php require __DIR__ . '/../../components/admin/header.php'; ?>

<section class="admin-page-head">
  <div>
    <h1>Service Management</h1>
    <p>Manage your service and prices.</p>
  </div>
  <div class="admin-head-actions">
    <button class="btn-gold" type="button" data-open="service-create-modal"><?= icon('plus') ?> Tambah Layanan</button>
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
        <th>Service Name</th>
        <th>Price</th>
        <th>Duration</th>
        <th>Status</th>
        <th class="align-right">Action</th>
      </tr>
    </thead>
    <tbody>
      <?php $rowNumber = 0; ?>
      <?php foreach ($services as $service): ?>
        <?php $rowNumber++; ?>
        <tr>
          <td><?= $rowNumber ?></td>
          <td>
            <strong><?= e($service['name']) ?></strong>
            <small>
              <?= e($categoryLabels[$service['category']] ?? $service['category']) ?>
              <?php if ($service['description'] !== ''): ?> • <?= e($service['description']) ?><?php endif; ?>
            </small>
          </td>
          <td><?= formatRupiah((int) $service['price']) ?></td>
          <td><?= formatDuration((int) $service['duration_minutes']) ?></td>
          <td>
            <span class="badge <?= $service['status'] === 'active' ? 'badge-success' : 'badge-danger' ?>"><?= $service['status'] === 'active' ? 'Active' : 'Inactive' ?></span>
          </td>
          <td class="align-right">
            <details class="row-menu">
              <summary aria-label="Aksi layanan <?= e($service['name']) ?>">...</summary>
              <div class="row-menu-panel">
                <button type="button" data-open="service-edit-modal-<?= (int) $service['id'] ?>"><?= icon('edit') ?> Edit layanan</button>
                <form method="post" action="<?= url('actions/admin/services/destroy.php') ?>" data-confirm="Hapus layanan <?= e($service['name']) ?>?">
                  <?= csrfField() ?>
                  <input type="hidden" name="id" value="<?= (int) $service['id'] ?>">
                  <button type="submit" class="danger"><?= icon('trash') ?> Hapus</button>
                </form>
              </div>
            </details>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if ($services === []): ?>
        <tr><td colspan="6" class="table-empty">Belum ada layanan.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<details class="admin-card hairstyle-details" id="hairstyles">
  <summary>
    <h2>Style rambut</h2>
    <span class="admin-tag"><?= count($hairstyles) ?> style</span>
  </summary>

  <div class="hairstyle-toolbar">
    <button class="btn-line btn-small" type="button" data-open="hairstyle-create-modal"><?= icon('plus') ?> Tambah style</button>
  </div>

  <div class="hairstyle-grid">
    <?php foreach ($hairstyles as $hairstyle): ?>
      <article class="hairstyle-card">
        <div>
          <strong><?= e($hairstyle['name']) ?></strong>
          <span><?= e($hairstyle['description'] !== '' ? $hairstyle['description'] : 'Tanpa deskripsi') ?></span>
        </div>
        <span class="badge <?= $hairstyle['status'] === 'active' ? 'badge-success' : 'badge-danger' ?>"><?= $hairstyle['status'] === 'active' ? 'Aktif' : 'Nonaktif' ?></span>
        <div class="table-actions">
          <button class="icon-btn" type="button" data-open="hairstyle-edit-modal-<?= (int) $hairstyle['id'] ?>" title="Edit style"><?= icon('edit') ?></button>
          <form method="post" action="<?= url('actions/admin/hairstyles/destroy.php') ?>" data-confirm="Hapus style <?= e($hairstyle['name']) ?>?">
            <?= csrfField() ?>
            <input type="hidden" name="id" value="<?= (int) $hairstyle['id'] ?>">
            <button class="icon-btn danger" type="submit" title="Hapus style"><?= icon('trash') ?></button>
          </form>
        </div>
      </article>
    <?php endforeach; ?>
    <?php if ($hairstyles === []): ?>
      <p class="table-empty">Belum ada style rambut.</p>
    <?php endif; ?>
  </div>
</details>

<dialog class="admin-modal" id="service-create-modal">
  <div class="admin-modal-head">
    <div>
      <span class="eyebrow">New service</span>
      <h2>Tambah layanan</h2>
      <p>Layanan baru langsung tersedia untuk booking.</p>
    </div>
    <button class="icon-btn" type="button" data-close-modal aria-label="Tutup"><?= icon('close') ?></button>
  </div>

  <form class="admin-modal-form" method="post" action="<?= url('actions/admin/services/store.php') ?>">
    <?= csrfField() ?>
    <label class="field-wrap">
      <span>Nama layanan</span>
      <input type="text" name="name" required maxlength="80" value="<?= e(oldValue($oldInput, 'name')) ?>" placeholder="Classic Haircut">
    </label>
    <label class="field-wrap">
      <span>Deskripsi</span>
      <input type="text" name="description" maxlength="255" value="<?= e(oldValue($oldInput, 'description')) ?>" placeholder="Potong rambut klasik dengan finishing rapi.">
    </label>
    <div class="form-row">
      <label class="field-wrap">
        <span>Harga (Rp)</span>
        <input type="number" name="price" min="0" max="10000000" required value="<?= e(oldValue($oldInput, 'price', '50000')) ?>">
      </label>
      <label class="field-wrap">
        <span>Durasi (menit)</span>
        <input type="number" name="duration_minutes" min="10" max="480" required value="<?= e(oldValue($oldInput, 'duration_minutes', '30')) ?>">
      </label>
    </div>
    <div class="form-row">
      <label class="field-wrap">
        <span>Kategori</span>
        <select name="category" required>
          <?php foreach ($categoryLabels as $value => $label): ?>
            <option value="<?= e($value) ?>" <?= oldValue($oldInput, 'category', 'haircut') === $value ? 'selected' : '' ?>><?= e($label) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label class="field-wrap">
        <span>Status</span>
        <select name="status" required>
          <option value="active" <?= oldValue($oldInput, 'status', 'active') === 'active' ? 'selected' : '' ?>>Aktif</option>
          <option value="inactive" <?= oldValue($oldInput, 'status', 'active') === 'inactive' ? 'selected' : '' ?>>Nonaktif</option>
        </select>
      </label>
    </div>
    <div class="modal-actions">
      <button class="btn-gold" type="submit">Simpan layanan <?= icon('arrow-right') ?></button>
      <button class="btn-ghost" type="button" data-close-modal>Batal</button>
    </div>
  </form>
</dialog>

<?php foreach ($services as $service): ?>
  <dialog class="admin-modal" id="service-edit-modal-<?= (int) $service['id'] ?>">
    <div class="admin-modal-head">
      <div>
        <span class="eyebrow">Edit service</span>
        <h2><?= e($service['name']) ?></h2>
        <p>Perbarui detail layanan.</p>
      </div>
      <button class="icon-btn" type="button" data-close-modal aria-label="Tutup"><?= icon('close') ?></button>
    </div>

    <form class="admin-modal-form" method="post" action="<?= url('actions/admin/services/update.php') ?>">
      <?= csrfField() ?>
      <input type="hidden" name="id" value="<?= (int) $service['id'] ?>">
      <label class="field-wrap">
        <span>Nama layanan</span>
        <input type="text" name="name" required maxlength="80" value="<?= e($service['name']) ?>">
      </label>
      <label class="field-wrap">
        <span>Deskripsi</span>
        <input type="text" name="description" maxlength="255" value="<?= e($service['description']) ?>">
      </label>
      <div class="form-row">
        <label class="field-wrap">
          <span>Harga (Rp)</span>
          <input type="number" name="price" min="0" max="10000000" required value="<?= (int) $service['price'] ?>">
        </label>
        <label class="field-wrap">
          <span>Durasi (menit)</span>
          <input type="number" name="duration_minutes" min="10" max="480" required value="<?= (int) $service['duration_minutes'] ?>">
        </label>
      </div>
      <div class="form-row">
        <label class="field-wrap">
          <span>Kategori</span>
          <select name="category" required>
            <?php foreach ($categoryLabels as $value => $label): ?>
              <option value="<?= e($value) ?>" <?= $service['category'] === $value ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <label class="field-wrap">
          <span>Status</span>
          <select name="status" required>
            <option value="active" <?= $service['status'] === 'active' ? 'selected' : '' ?>>Aktif</option>
            <option value="inactive" <?= $service['status'] === 'inactive' ? 'selected' : '' ?>>Nonaktif</option>
          </select>
        </label>
      </div>
      <div class="modal-actions">
        <button class="btn-gold" type="submit">Simpan perubahan <?= icon('check') ?></button>
        <button class="btn-ghost" type="button" data-close-modal>Batal</button>
      </div>
    </form>
  </dialog>
<?php endforeach; ?>

<dialog class="admin-modal" id="hairstyle-create-modal">
  <div class="admin-modal-head">
    <div>
      <span class="eyebrow">New style</span>
      <h2>Tambah style rambut</h2>
      <p>Style baru muncul di form booking.</p>
    </div>
    <button class="icon-btn" type="button" data-close-modal aria-label="Tutup"><?= icon('close') ?></button>
  </div>

  <form class="admin-modal-form" method="post" action="<?= url('actions/admin/hairstyles/store.php') ?>">
    <?= csrfField() ?>
    <label class="field-wrap">
      <span>Nama style</span>
      <input type="text" name="name" required maxlength="80" value="<?= e(oldValue($oldInput, 'name')) ?>" placeholder="Textured Crop">
    </label>
    <label class="field-wrap">
      <span>Deskripsi</span>
      <input type="text" name="description" maxlength="255" value="<?= e(oldValue($oldInput, 'description')) ?>" placeholder="Potongan bertekstur dengan volume natural.">
    </label>
    <label class="field-wrap">
      <span>Status</span>
      <select name="status" required>
        <option value="active" <?= oldValue($oldInput, 'status', 'active') === 'active' ? 'selected' : '' ?>>Aktif</option>
        <option value="inactive" <?= oldValue($oldInput, 'status', 'active') === 'inactive' ? 'selected' : '' ?>>Nonaktif</option>
      </select>
    </label>
    <div class="modal-actions">
      <button class="btn-gold" type="submit">Simpan style <?= icon('arrow-right') ?></button>
      <button class="btn-ghost" type="button" data-close-modal>Batal</button>
    </div>
  </form>
</dialog>

<?php foreach ($hairstyles as $hairstyle): ?>
  <dialog class="admin-modal" id="hairstyle-edit-modal-<?= (int) $hairstyle['id'] ?>">
    <div class="admin-modal-head">
      <div>
        <span class="eyebrow">Edit style</span>
        <h2><?= e($hairstyle['name']) ?></h2>
      </div>
      <button class="icon-btn" type="button" data-close-modal aria-label="Tutup"><?= icon('close') ?></button>
    </div>

    <form class="admin-modal-form" method="post" action="<?= url('actions/admin/hairstyles/update.php') ?>">
      <?= csrfField() ?>
      <input type="hidden" name="id" value="<?= (int) $hairstyle['id'] ?>">
      <label class="field-wrap">
        <span>Nama style</span>
        <input type="text" name="name" required maxlength="80" value="<?= e($hairstyle['name']) ?>">
      </label>
      <label class="field-wrap">
        <span>Deskripsi</span>
        <input type="text" name="description" maxlength="255" value="<?= e($hairstyle['description']) ?>">
      </label>
      <label class="field-wrap">
        <span>Status</span>
        <select name="status" required>
          <option value="active" <?= $hairstyle['status'] === 'active' ? 'selected' : '' ?>>Aktif</option>
          <option value="inactive" <?= $hairstyle['status'] === 'inactive' ? 'selected' : '' ?>>Nonaktif</option>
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
