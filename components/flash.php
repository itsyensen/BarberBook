<?php

$flash = pullFlash();

if ($flash === null) {
  return;
}

$type = $flash['type'] ?? 'success';
$title = $flash['title'] ?? '';
$message = $flash['message'] ?? '';
?>
<div class="toast toast-<?= e($type) ?>" role="status" data-toast>
  <span class="toast-icon"><?= icon($type === 'error' ? 'x' : ($type === 'info' ? 'sparkles' : 'check')) ?></span>
  <div class="toast-body">
    <strong><?= e($title) ?></strong>
    <?php if ($message !== ''): ?>
      <span><?= e($message) ?></span>
    <?php endif; ?>
  </div>
  <button class="toast-close" type="button" aria-label="Tutup notifikasi" data-toast-close><?= icon('close') ?></button>
</div>
