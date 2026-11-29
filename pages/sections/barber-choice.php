<?php

$barbers = getActiveBarbers();
$defaultBarber = $barbers[0] ?? null;
?>
<section class="choice-page" id="barber-choice">
  <div class="section-title"><span>Barbers of Our Choice</span></div>

  <?php if ($defaultBarber === null): ?>
    <p class="empty-state">Belum ada barber yang tersedia.</p>
  <?php else: ?>
    <section class="barber-showcase">
      <div class="barber-stage">
        <div class="barber-portrait">
          <img id="barber-image" src="<?= asset($defaultBarber['photo']) ?>" alt="<?= e($defaultBarber['name']) ?>">
        </div>

        <div class="barber-preview" aria-live="polite">
          <div class="barber-preview-head">
            <span class="barber-preview-number" id="barber-number">1</span>
            <div>
              <h2 id="barber-preview-name"><?= e($defaultBarber['name']) ?></h2>
              <p id="barber-preview-role"><?= e($defaultBarber['role']) ?> • <?= e($defaultBarber['specialty']) ?></p>
            </div>
          </div>

          <dl class="barber-preview-stats">
            <div>
              <dt>Rating</dt>
              <dd><?= icon('star') ?><span id="barber-preview-rating"><?= number_format((float) $defaultBarber['average_rating'], 1) ?></span></dd>
            </div>
            <div>
              <dt>Experience</dt>
              <dd><span id="barber-preview-experience"><?= (int) $defaultBarber['experience_years'] ?></span> tahun</dd>
            </div>
          </dl>

          <div class="barber-preview-actions">
            <a class="btn-gold" id="barber-preview-link" href="<?= url('pages/booking/create.php?barber_id=' . (int) $defaultBarber['id']) ?>">
              Book with <span id="barber-preview-link-name"><?= e($defaultBarber['name']) ?></span> <?= icon('arrow-right') ?>
            </a>
            <a class="barber-preview-profile" id="barber-preview-profile" href="<?= url('pages/barber/show.php?id=' . (int) $defaultBarber['id']) ?>">
              Lihat statistik
            </a>
          </div>
        </div>
      </div>

      <ul class="barber-list">
        <?php foreach ($barbers as $index => $barber): ?>
          <li>
            <a class="barber-item <?= $index === 0 ? 'active' : '' ?>"
               href="<?= url('pages/barber/show.php?id=' . (int) $barber['id']) ?>"
               data-photo="<?= asset($barber['photo']) ?>"
               data-name="<?= e($barber['name']) ?>"
               data-role="<?= e($barber['role']) ?>"
               data-specialty="<?= e($barber['specialty']) ?>"
               data-rating="<?= number_format((float) $barber['average_rating'], 1) ?>"
               data-experience="<?= (int) $barber['experience_years'] ?>"
               data-link="<?= url('pages/booking/create.php?barber_id=' . (int) $barber['id']) ?>"
               data-profile="<?= url('pages/barber/show.php?id=' . (int) $barber['id']) ?>"
               data-number="<?= (string) ($index + 1) ?>">
              <span class="barber-index"><?= $index + 1 ?></span>
              <span class="barber-name"><?= e($barber['name']) ?></span>
              <span class="barber-arrow"><?= icon('chevron-right') ?></span>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </section>
  <?php endif; ?>

  <div class="page-strip">
    <span>Good hair, better days.</span>
    <i class="strip-line"></i>
    <em class="strip-marks">///</em>
  </div>
</section>
