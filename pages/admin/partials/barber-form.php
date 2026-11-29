<?php

$fieldName = oldValue($oldInput, 'name', $formBarber['name'] ?? '');
$fieldRole = oldValue($oldInput, 'role', $formBarber['role'] ?? 'Barber');
$fieldSpecialty = oldValue($oldInput, 'specialty', $formBarber['specialty'] ?? '');
$fieldExperience = oldValue($oldInput, 'experience_years', $formBarber['experience_years'] ?? '1');
$fieldBio = oldValue($oldInput, 'bio', $formBarber['bio'] ?? '');
$fieldPhoto = oldValue($oldInput, 'photo', $formBarber['photo'] ?? 'assets/img/barbers/placeholder.jpg');
$fieldStatus = oldValue($oldInput, 'status', $formBarber['status'] ?? 'active');
$fieldPhone = oldValue($oldInput, 'phone_number', $formBarber['phone_number'] ?? '');
$fieldEmail = oldValue($oldInput, 'email', $formBarber['email'] ?? '');
$fieldInstagram = oldValue($oldInput, 'instagram', $formBarber['instagram'] ?? '');
$fieldSortOrder = oldValue($oldInput, 'sort_order', $formBarber['sort_order'] ?? '0');

$selectedPhoto = $fieldPhoto;
?>
<div class="form-row">
  <label class="field-wrap">
    <span>Nama barber</span>
    <input type="text" name="name" required maxlength="80" value="<?= e($fieldName) ?>" placeholder="Nama barber">
  </label>
  <label class="field-wrap">
    <span>Role</span>
    <input type="text" name="role" required maxlength="80" value="<?= e($fieldRole) ?>" placeholder="Senior Barber">
  </label>
</div>

<div class="form-row">
  <label class="field-wrap">
    <span>Spesialisasi</span>
    <input type="text" name="specialty" required maxlength="120" value="<?= e($fieldSpecialty) ?>" placeholder="Classic Cut & Scissor Work">
  </label>
  <label class="field-wrap">
    <span>Pengalaman (tahun)</span>
    <input type="number" name="experience_years" min="0" max="60" required value="<?= e($fieldExperience) ?>">
  </label>
</div>

<label class="field-wrap">
  <span>Bio singkat</span>
  <textarea name="bio" rows="3" maxlength="1000" placeholder="Ceritakan keahlian dan gaya barber ini..."><?= e($fieldBio) ?></textarea>
</label>

<div class="form-row">
  <label class="field-wrap">
    <span>Foto barber</span>
    <select name="photo" required>
      <?php foreach ($photoOptions as $photo): ?>
        <option value="<?= e($photo) ?>" <?= $selectedPhoto === $photo ? 'selected' : '' ?>><?= e(basename($photo)) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <label class="field-wrap">
    <span>Status</span>
    <select name="status" required>
      <option value="active" <?= $fieldStatus === 'active' ? 'selected' : '' ?>>Aktif</option>
      <option value="inactive" <?= $fieldStatus === 'inactive' ? 'selected' : '' ?>>Nonaktif</option>
    </select>
  </label>
</div>

<div class="form-row">
  <label class="field-wrap">
    <span>Nomor HP</span>
    <input type="tel" name="phone_number" value="<?= e($fieldPhone) ?>" placeholder="081234567890">
  </label>
  <label class="field-wrap">
    <span>Email</span>
    <input type="email" name="email" value="<?= e($fieldEmail) ?>" placeholder="barber@rusdii.id">
  </label>
</div>

<div class="form-row">
  <label class="field-wrap">
    <span>Instagram</span>
    <input type="text" name="instagram" maxlength="80" value="<?= e($fieldInstagram) ?>" placeholder="@username">
  </label>
  <label class="field-wrap">
    <span>Urutan tampil</span>
    <input type="number" name="sort_order" min="0" value="<?= e($fieldSortOrder) ?>">
  </label>
</div>

<fieldset class="checkbox-group">
  <legend>Layanan yang dikerjakan</legend>
  <div class="checkbox-grid">
    <?php foreach ($services as $service): ?>
      <label class="checkbox-item">
        <input type="checkbox" name="service_ids[]" value="<?= (int) $service['id'] ?>" <?= in_array((int) $service['id'], array_map('intval', $formServiceIds), true) ? 'checked' : '' ?>>
        <span>
          <strong><?= e($service['name']) ?></strong>
          <small><?= formatRupiah((int) $service['price']) ?> • <?= formatDuration((int) $service['duration_minutes']) ?></small>
        </span>
      </label>
    <?php endforeach; ?>
  </div>
</fieldset>
