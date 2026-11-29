<?php

require_once __DIR__ . '/../../middleware/admin.php';
require_once __DIR__ . '/../../repositories/dashboard-repository.php';
require_once __DIR__ . '/../../repositories/booking-repository.php';
require_once __DIR__ . '/../../repositories/contact-repository.php';

requireAdmin();

$summary = getDashboardSummary();
$recentBookings = getRecentBookings(6);
$revenue = getRevenueLast6Months();
$messages = getAllContactMessages(4);

$chartWidth = 760;
$chartHeight = 300;
$chartPadLeft = 58;
$chartPadRight = 24;
$chartPadTop = 20;
$chartPadBottom = 42;
$chartPlotWidth = $chartWidth - $chartPadLeft - $chartPadRight;
$chartPlotHeight = $chartHeight - $chartPadTop - $chartPadBottom;
$chartPeak = 0;

foreach ($revenue as $month) {
  if ((int) $month['total'] > $chartPeak) {
    $chartPeak = (int) $month['total'];
  }
}

$chartMax = $chartPeak > 0 ? (int) (ceil($chartPeak / 50000) * 50000) : 50000;
$chartCount = count($revenue);
$chartPoints = [];

foreach ($revenue as $index => $month) {
  $x = $chartCount > 1
    ? $chartPadLeft + (($index / ($chartCount - 1)) * $chartPlotWidth)
    : $chartPadLeft + ($chartPlotWidth / 2);
  $y = $chartPadTop + $chartPlotHeight - (((int) $month['total'] / $chartMax) * $chartPlotHeight);
  $chartPoints[] = [
    'x' => round($x, 1),
    'y' => round($y, 1),
    'label' => $month['label'],
    'total' => (int) $month['total'],
  ];
}

$chartPolylineParts = [];

foreach ($chartPoints as $point) {
  $chartPolylineParts[] = $point['x'] . ',' . $point['y'];
}

$chartPolyline = implode(' ', $chartPolylineParts);

$adminTitle = 'Dashboard';
$adminSubtitle = 'Ringkasan performa barbershop hari ini.';
$adminActive = 'dashboard';
?>
<?php require __DIR__ . '/../../components/admin/header.php'; ?>

<section class="admin-page-head">
  <div>
    <h1>Overview Dashboard</h1>
  </div>
</section>

<section class="admin-stats">
  <article class="admin-stat">
    <div>
      <small>Total Bookings</small>
      <strong><?= (int) ($summary['total_bookings'] ?? 0) ?></strong>
    </div>
  </article>
  <article class="admin-stat">
    <div>
      <small>Total Customer</small>
      <strong><?= (int) ($summary['total_customers'] ?? 0) ?></strong>
    </div>
  </article>
  <article class="admin-stat">
    <div>
      <small>Active Barbers</small>
      <strong><?= (int) ($summary['active_barbers'] ?? 0) ?></strong>
    </div>
  </article>
  <article class="admin-stat">
    <div>
      <small>Total Income</small>
      <strong><?= formatRupiah((int) ($summary['total_revenue'] ?? 0)) ?></strong>
    </div>
  </article>
</section>

<section class="admin-card dashboard-chart">
  <div class="admin-card-head">
    <div>
      <h2>Booking &amp; Revenue Overview</h2>
    </div>
  </div>

  <div class="dashboard-chart-frame">
    <h3>Monthly Revenue</h3>
    <svg class="admin-line-chart" viewBox="0 0 <?= $chartWidth ?> <?= $chartHeight ?>" role="img" aria-label="Grafik pendapatan enam bulan terakhir">
      <?php for ($line = 0; $line <= 4; $line++): ?>
        <?php
        $lineY = $chartPadTop + $chartPlotHeight - (($line / 4) * $chartPlotHeight);
        $lineValue = (int) round(($chartMax / 4) * $line);

        if ($lineValue >= 1000000) {
          $lineLabel = rtrim(rtrim(number_format($lineValue / 1000000, 1, ',', '.'), '0'), ',') . 'jt';
        } elseif ($lineValue >= 1000) {
          $lineLabel = rtrim(rtrim(number_format($lineValue / 1000, 1, ',', '.'), '0'), ',') . 'k';
        } else {
          $lineLabel = (string) $lineValue;
        }
        ?>
        <line class="chart-grid" x1="<?= $chartPadLeft ?>" y1="<?= $lineY ?>" x2="<?= $chartWidth - $chartPadRight ?>" y2="<?= $lineY ?>" />
        <text x="<?= $chartPadLeft - 10 ?>" y="<?= $lineY + 4 ?>" text-anchor="end"><?= e($lineLabel) ?></text>
      <?php endfor; ?>

      <line class="chart-axis" x1="<?= $chartPadLeft ?>" y1="<?= $chartPadTop ?>" x2="<?= $chartPadLeft ?>" y2="<?= $chartPadTop + $chartPlotHeight ?>" />
      <line class="chart-axis" x1="<?= $chartPadLeft ?>" y1="<?= $chartPadTop + $chartPlotHeight ?>" x2="<?= $chartWidth - $chartPadRight ?>" y2="<?= $chartPadTop + $chartPlotHeight ?>" />

      <polyline class="chart-line" points="<?= $chartPolyline ?>" />

      <?php foreach ($chartPoints as $point): ?>
        <circle class="chart-dot" cx="<?= $point['x'] ?>" cy="<?= $point['y'] ?>" r="3" />
        <text x="<?= $point['x'] ?>" y="<?= $chartPadTop + $chartPlotHeight + 20 ?>" text-anchor="middle"><?= e($point['label']) ?></text>
      <?php endforeach; ?>

      <text class="chart-axis-label" x="16" y="<?= $chartPadTop + ($chartPlotHeight / 2) ?>" transform="rotate(-90 16 <?= $chartPadTop + ($chartPlotHeight / 2) ?>)" text-anchor="middle">Revenue</text>
      <text class="chart-axis-label" x="<?= $chartPadLeft + ($chartPlotWidth / 2) ?>" y="<?= $chartHeight - 6 ?>" text-anchor="middle">Months</text>
    </svg>
  </div>
</section>

<section class="dashboard-recent">
  <div class="admin-card-head">
    <div>
      <h2>Recent Bookings</h2>
    </div>
    <a class="admin-link" href="<?= url('pages/admin/bookings.php') ?>">Lihat semua <?= icon('arrow-right') ?></a>
  </div>

  <div class="table-wrap">
    <table class="admin-table admin-table--plain">
      <thead>
        <tr>
          <th>Customer</th>
          <th>Service</th>
          <th>Barber</th>
          <th>Date &amp; Time</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($recentBookings as $booking): ?>
          <tr>
            <td><?= e($booking['customer_name']) ?></td>
            <td><?= e($booking['service_name']) ?></td>
            <td><?= e($booking['barber_name']) ?></td>
            <td>
              <strong><?= formatDateId($booking['booking_date'], false) ?></strong>
              <small><?= formatTime($booking['start_time']) ?></small>
            </td>
            <td><span class="<?= bookingStatusClass($booking['status']) ?>"><?= bookingStatusLabel($booking['status']) ?></span></td>
          </tr>
        <?php endforeach; ?>
        <?php if ($recentBookings === []): ?>
          <tr><td colspan="5" class="table-empty">Belum ada booking.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <div class="dashboard-refresh">
    <a class="btn-gold" href="<?= url('pages/admin/dashboard.php') ?>">PERBARUI</a>
  </div>
</section>

<details class="admin-card admin-inbox" id="messages">
  <summary>
    <h2>Pesan customer</h2>
    <span class="admin-tag"><?= (int) ($summary['new_messages'] ?? 0) ?> baru</span>
  </summary>

  <div class="message-list">
    <?php foreach ($messages as $message): ?>
      <article class="message-item <?= $message['status'] === 'new' ? 'new' : '' ?>">
        <div class="message-head">
          <div>
            <strong><?= e($message['name']) ?></strong>
            <span><?= e($message['email']) ?> • <?= formatDateTimeId($message['created_at']) ?></span>
          </div>
          <span class="badge <?= $message['status'] === 'new' ? 'badge-warning' : 'badge-info' ?>"><?= e($message['status']) ?></span>
        </div>
        <?php if ($message['subject'] !== ''): ?><strong class="message-subject"><?= e($message['subject']) ?></strong><?php endif; ?>
        <p><?= e($message['message']) ?></p>
        <div class="message-actions">
          <?php if ($message['status'] === 'new'): ?>
            <form method="post" action="<?= url('actions/admin/contact/read.php') ?>">
              <?= csrfField() ?>
              <input type="hidden" name="id" value="<?= (int) $message['id'] ?>">
              <button class="admin-link" type="submit"><?= icon('check') ?> Tandai dibaca</button>
            </form>
          <?php endif; ?>
          <form method="post" action="<?= url('actions/admin/contact/delete.php') ?>" data-confirm="Hapus pesan ini?">
            <?= csrfField() ?>
            <input type="hidden" name="id" value="<?= (int) $message['id'] ?>">
            <button class="admin-link danger" type="submit"><?= icon('trash') ?> Hapus</button>
          </form>
        </div>
      </article>
    <?php endforeach; ?>
    <?php if ($messages === []): ?>
      <p class="table-empty">Belum ada pesan masuk.</p>
    <?php endif; ?>
  </div>
</details>

<?php require __DIR__ . '/../../components/admin/footer.php'; ?>
