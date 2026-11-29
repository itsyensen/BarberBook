<?php

require_once __DIR__ . '/../../middleware/admin.php';

requireAdmin();

$admin = getAdminAuth();
$nextUrl = url('pages/admin/dashboard.php');
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Menyiapkan Admin - Rusdii BarberShop</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= url('styles/base.css') ?>">
  <link rel="stylesheet" href="<?= url('styles/admin.css') ?>">
  <noscript><meta http-equiv="refresh" content="2;url=<?= e($nextUrl) ?>"></noscript>
</head>

<body class="admin-loading-body">
  <main class="admin-loading" data-next-url="<?= e($nextUrl) ?>" aria-busy="true">
    <div class="loading-bar-wrap">
      <div class="loading-bar" role="progressbar" aria-label="Menyiapkan dashboard" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" id="loading-bar">
        <span id="loading-fill"></span>
      </div>
      <div class="loading-meta">
        <span id="loading-label">Menghubungkan ke database...</span>
        <strong id="loading-percent">0%</strong>
      </div>
    </div>

    <small class="loading-foot">Halo <?= e($admin['name'] ?? 'Admin') ?> — jangan tutup halaman ini.</small>
  </main>

  <script src="<?= url('scripts/admin-loading.js') ?>"></script>
</body>

</html>
