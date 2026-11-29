<?php

$locations = getActiveLocations();
?>
<section class="location-page" id="location">
  <section class="location-hero">
    <div class="location-hero-copy">
      <span class="eyebrow">Location</span>
      <h1>Our Location</h1>
      <p>Visit our barbershop at the nearest location. We look forward to seeing you!</p>
    </div>
    <div class="location-hero-media">
      <img src="<?= asset('img/booking-banner.jpg') ?>" alt="Kursi barber Rusdii BarberShop">
    </div>
  </section>

  <section class="location-body">
    <div class="search-bars">
      <label>
        <?= icon('search') ?>
        <input type="search" id="search-street" placeholder="Cari Jalan..." aria-label="Cari jalan">
      </label>
      <label>
        <?= icon('map-pin') ?>
        <input type="search" id="search-city" placeholder="Cari Kota..." aria-label="Cari kota">
      </label>
    </div>

    <div class="location-grid" id="location-grid">
      <?php foreach ($locations as $location): ?>
        <article class="location-card" data-street="<?= e(strtolower($location['address'])) ?>" data-city="<?= e(strtolower($location['city'])) ?>">
          <img src="<?= asset($location['photo']) ?>" alt="Rusdii BarberShop <?= e($location['branch_name']) ?>" loading="lazy">
          <div class="location-info">
            <h2><?= icon('map-pin') ?><span><?= e($location['branch_name']) ?></span></h2>
            <p class="location-address"><?= icon('map-pin') ?> <span><?= e($location['address']) ?><br><?= e($location['city']) ?>, Kalimantan Barat</span></p>
            <a class="location-map-link" href="<?= e($location['map_url']) ?>" target="_blank" rel="noopener">
              <?= icon('external-link') ?>
              <span>Lihat di Maps</span>
              <?= icon('arrow-right') ?>
            </a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
    <p class="no-result" id="location-empty" hidden>Lokasi tidak ditemukan. Coba kata kunci lain.</p>
  </section>

  <div class="page-strip">
    <span>Good hair, better days.</span>
    <i class="strip-line"></i>
    <em class="strip-marks">///</em>
  </div>
</section>
