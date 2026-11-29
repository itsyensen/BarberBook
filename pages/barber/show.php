<?php

require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../repositories/barber-repository.php';
require_once __DIR__ . '/../../repositories/service-repository.php';

$barberId = requestInt('id');
$barber = getBarberById($barberId);

if ($barber === null || $barber['status'] !== 'active') {
  flash('error', 'Barber tidak ditemukan', 'Profil barber yang kamu cari tidak tersedia.');
  redirect('index.php#barber-choice');
}

$monthlyStats = getBarberMonthlyStats($barberId);
$ratings = getBarberRatings($barberId);
$barberServiceIds = getBarberServiceIds($barberId);
$services = [];

foreach (getActiveServices() as $service) {
  if (in_array((int) $service['id'], $barberServiceIds, true)) {
    $services[] = $service;
  }
}

$chartValues = [];

foreach ($monthlyStats as $row) {
  $chartValues[] = (int) $row['total'];
}
$chartMax = max($chartValues ?: [1]);
$chartMax = max(4, (int) (ceil($chartMax / 4) * 4));
$chartWidth = 760;
$chartHeight = 300;
$padLeft = 54;
$padRight = 18;
$padTop = 18;
$padBottom = 42;
$plotWidth = $chartWidth - $padLeft - $padRight;
$plotHeight = $chartHeight - $padTop - $padBottom;
$pointCount = max(1, count($chartValues));
$points = [];

foreach ($chartValues as $index => $value) {
  $x = $padLeft + ($pointCount === 1 ? $plotWidth / 2 : ($plotWidth / ($pointCount - 1)) * $index);
  $y = $padTop + $plotHeight - (($value / $chartMax) * $plotHeight);
  $points[] = ['x' => round($x, 1), 'y' => round($y, 1), 'value' => $value, 'label' => $monthlyStats[$index]['label']];
}

$polylineParts = [];

foreach ($points as $point) {
  $polylineParts[] = $point['x'] . ',' . $point['y'];
}

$polyline = implode(' ', $polylineParts);
$latestRating = $ratings[0] ?? null;
$activeNav = 'barber-choice';
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($barber['name']) ?> - Barber's Statistics | Rusdii BarberShop</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= url('styles/base.css') ?>">
  <link rel="stylesheet" href="<?= url('styles/barber.css') ?>">
</head>

<body>
  <?php require __DIR__ . '/../../components/landing/header.php'; ?>

  <main class="barber-page">
    <div class="section-title"><span>Barber's Statistics</span></div>

    <section class="statistics-panel">
      <h2 class="chart-title">Yearly Bookings</h2>
      <div class="line-chart">
        <svg viewBox="0 0 <?= $chartWidth ?> <?= $chartHeight ?>" role="img" aria-label="Grafik booking bulanan <?= e($barber['name']) ?>">
          <?php for ($i = 0; $i <= 4; $i++): ?>
            <?php
              $value = (int) round(($chartMax / 4) * $i);
              $y = $padTop + $plotHeight - (($value / $chartMax) * $plotHeight);
            ?>
            <line x1="<?= $padLeft ?>" y1="<?= round($y, 1) ?>" x2="<?= $chartWidth - $padRight ?>" y2="<?= round($y, 1) ?>" class="chart-grid" />
            <text x="<?= $padLeft - 12 ?>" y="<?= round($y + 4, 1) ?>" text-anchor="end" class="chart-axis"><?= $value ?></text>
          <?php endfor; ?>

          <line x1="<?= $padLeft ?>" y1="<?= $padTop ?>" x2="<?= $padLeft ?>" y2="<?= $chartHeight - $padBottom ?>" class="chart-axis-line" />
          <line x1="<?= $padLeft ?>" y1="<?= $chartHeight - $padBottom ?>" x2="<?= $chartWidth - $padRight ?>" y2="<?= $chartHeight - $padBottom ?>" class="chart-axis-line" />

          <text x="18" y="<?= $padTop + ($plotHeight / 2) ?>" class="chart-axis-label" transform="rotate(-90 18 <?= $padTop + ($plotHeight / 2) ?>)" text-anchor="middle">Orders</text>
          <text x="<?= $padLeft + ($plotWidth / 2) ?>" y="<?= $chartHeight - 8 ?>" class="chart-axis-label" text-anchor="middle">Months</text>

          <?php if ($points !== []): ?>
            <polyline points="<?= $polyline ?>" class="chart-line" />
            <?php foreach ($points as $point): ?>
              <circle cx="<?= $point['x'] ?>" cy="<?= $point['y'] ?>" r="3" class="chart-dot" />
              <text x="<?= $point['x'] ?>" y="<?= $chartHeight - $padBottom + 22 ?>" text-anchor="middle" class="chart-axis"><?= e($point['label']) ?></text>
            <?php endforeach; ?>
          <?php endif; ?>
        </svg>
      </div>
    </section>

    <div class="section-title"><span>Barber's Information</span></div>

    <section class="barber-info">
      <div class="barber-info-photo">
        <img src="<?= asset($barber['photo']) ?>" alt="<?= e($barber['name']) ?>">
      </div>

      <div class="barber-info-body">
        <h1><?= e($barber['name']) ?></h1>
        <p class="barber-info-role"><?= e($barber['role']) ?></p>

        <dl class="barber-facts">
          <div><dt>Specialty</dt><dd><?= e($barber['specialty']) ?></dd></div>
          <div><dt>Experience</dt><dd><?= (int) $barber['experience_years'] ?> years</dd></div>
          <div><dt>Time</dt><dd>All day, every day</dd></div>
          <div><dt>Preorder</dt><dd>Allowed</dd></div>
          <div><dt>Rating</dt><dd><?= number_format((float) $barber['average_rating'] * 2, 1) ?>/10</dd></div>
        </dl>

        <p class="barber-bio"><?= e($barber['bio']) ?></p>

        <?php if ($services !== []): ?>
          <ul class="barber-service-tags">
            <?php foreach ($services as $service): ?>
              <li><?= e($service['name']) ?> <span><?= formatRupiah((int) $service['price']) ?></span></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>

        <div class="barber-info-actions">
          <a class="btn-gold" href="<?= url('pages/booking/create.php?barber_id=' . $barber['id']) ?>">
            Book now <?= icon('chevron-right') ?>
          </a>
          <a class="btn-line" href="<?= url('index.php') ?>#barber-choice">Back to barbers</a>
        </div>
      </div>

      <aside class="barber-review">
        <div class="barber-review-head">
          <h2>Rating</h2>
          <strong><?= number_format((float) $barber['average_rating'] * 2, 1) ?><span>/10</span></strong>
        </div>
        <div class="barber-review-stars" aria-label="Rating <?= number_format((float) $barber['average_rating'], 1) ?> dari 5">
          <?= str_repeat('★', (int) round((float) $barber['average_rating'])) ?><em><?= str_repeat('★', 5 - (int) round((float) $barber['average_rating'])) ?></em>
        </div>
        <p class="barber-review-count"><?= (int) $barber['total_ratings'] ?> ulasan dari customer</p>

        <div class="barber-review-quote">
          <?php if ($latestRating !== null): ?>
            <p>“<?= e($latestRating['comment'] !== null && $latestRating['comment'] !== '' ? $latestRating['comment'] : 'Pelayanan rapi dan ramah.') ?>”</p>
            <span>— <?= e($latestRating['customer_name']) ?></span>
          <?php else: ?>
            <p>“Belum ada ulasan. Jadilah yang pertama setelah potong rambutmu.”</p>
            <span>— Rusdii BarberShop</span>
          <?php endif; ?>
        </div>

        <a class="btn-line btn-block" href="<?= url('pages/booking/create.php?barber_id=' . $barber['id']) ?>">
          Book &amp; rate your cut
        </a>
      </aside>
    </section>

    <?php if ($ratings !== []): ?>
      <section class="barber-reviews-list">
        <div class="section-title"><span>What Customers Say</span></div>
        <div class="review-grid">
          <?php foreach ($ratings as $rating): ?>
            <article class="review-card">
              <div class="review-head">
                <span class="avatar avatar-small"><?= e(initials($rating['customer_name'])) ?></span>
                <div>
                  <strong><?= e($rating['customer_name']) ?></strong>
                  <span><?= formatDateId(substr($rating['created_at'], 0, 10)) ?></span>
                </div>
                <span class="review-stars"><?= str_repeat('★', (int) $rating['stars']) ?><em><?= str_repeat('★', 5 - (int) $rating['stars']) ?></em></span>
              </div>
              <?php if ($rating['comment'] !== null && $rating['comment'] !== ''): ?>
                <p><?= e($rating['comment']) ?></p>
              <?php endif; ?>
            </article>
          <?php endforeach; ?>
        </div>
      </section>
    <?php endif; ?>

    <div class="page-strip">
      <span>Good hair, better days.</span>
      <i class="strip-line"></i>
      <em class="strip-marks">///</em>
    </div>
  </main>

  <?php require __DIR__ . '/../../components/landing/footer.php'; ?>
