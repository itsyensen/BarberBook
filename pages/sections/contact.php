<?php

$contactErrors = pullErrors();
$contactOld = pullOldInput();

$nameError = isset($contactErrors['name']) ? '<span class="field-error">' . e($contactErrors['name']) . '</span>' : '';
$emailError = isset($contactErrors['email']) ? '<span class="field-error">' . e($contactErrors['email']) . '</span>' : '';
$phoneError = isset($contactErrors['phone']) ? '<span class="field-error">' . e($contactErrors['phone']) . '</span>' : '';
$subjectError = isset($contactErrors['subject']) ? '<span class="field-error">' . e($contactErrors['subject']) . '</span>' : '';
$messageError = isset($contactErrors['message']) ? '<span class="field-error">' . e($contactErrors['message']) . '</span>' : '';
?>
<section class="contact-page" id="contact">
  <section class="contact-hero">
    <img src="<?= asset('img/booking-banner.jpg') ?>" alt="" aria-hidden="true">
    <div class="contact-hero-overlay"></div>
    <div class="contact-hero-copy">
      <span class="eyebrow">Contact</span>
      <h1>Contact Us</h1>
      <p class="breadcrumb"><a href="<?= url('index.php') ?>#home">Home</a> &gt;&gt; <span>Contact Us</span></p>
    </div>
  </section>

  <section class="contact-channels">
    <div class="contact-channel">
      <?= icon('phone') ?>
      <div>
        <h2>Customer Service</h2>
        <p>Bantuan untuk reservasi dan layanan</p>
      </div>
    </div>
    <div class="contact-channel">
      <?= icon('sparkles') ?>
      <div>
        <h2>Kolaborasi Brand</h2>
        <p>Mari bekerja sama dengan kami</p>
      </div>
    </div>
    <div class="contact-channel">
      <?= icon('mail') ?>
      <div>
        <h2>Layanan Pelanggan</h2>
        <p>Kami siap membantu Anda</p>
      </div>
    </div>
    <div class="contact-channel">
      <?= icon('map-pin') ?>
      <div>
        <h2>Head Office</h2>
        <p>Pontianak, Kalimantan Barat</p>
      </div>
    </div>
  </section>

  <section class="contact-body">
    <div class="contact-intro">
      <span class="contact-rule"></span>
      <h2>Ada yang bisa<br>kami bantu?</h2>
      <p>Punya pertanyaan atau masukan? Kirim pesan kepada kami dan tim Rusdii akan membalas pada jam operasional.</p>
    </div>

    <form class="contact-form" method="post" action="<?= url('actions/contact/store.php') ?>" novalidate>
      <?= csrfField() ?>
      <div class="contact-form-head">
        <p class="form-title">Send a message to staff</p>
        <p class="form-hint">Email Anda tidak akan dipublikasikan. Kolom bertanda * wajib diisi.</p>
      </div>

      <div class="form-row">
        <label class="field-wrap contact-field">
          <?= icon('user') ?>
          <span class="visually-hidden">Nama lengkap</span>
          <input type="text" name="name" required maxlength="80" value="<?= e(oldValue($contactOld, 'name')) ?>" placeholder="Full Name*">
          <?= $nameError ?>
        </label>
        <label class="field-wrap contact-field">
          <?= icon('mail') ?>
          <span class="visually-hidden">Email</span>
          <input type="email" name="email" required value="<?= e(oldValue($contactOld, 'email')) ?>" placeholder="Your Email*">
          <?= $emailError ?>
        </label>
      </div>

      <div class="form-row">
        <label class="field-wrap contact-field">
          <?= icon('phone') ?>
          <span class="visually-hidden">Nomor HP</span>
          <input type="tel" name="phone" required value="<?= e(oldValue($contactOld, 'phone')) ?>" placeholder="Phone*">
          <?= $phoneError ?>
        </label>
        <label class="field-wrap contact-field">
          <?= icon('grid') ?>
          <span class="visually-hidden">Subjek</span>
          <input type="text" name="subject" maxlength="120" value="<?= e(oldValue($contactOld, 'subject')) ?>" placeholder="Subject">
          <?= $subjectError ?>
        </label>
      </div>

      <label class="field-wrap contact-field contact-field-message">
        <?= icon('quote') ?>
        <span class="visually-hidden">Pesan</span>
        <textarea name="message" rows="5" required maxlength="1000" placeholder="Comment*"><?= e(oldValue($contactOld, 'message')) ?></textarea>
        <?= $messageError ?>
      </label>

      <button type="submit" class="btn-gold contact-submit">
        Send message
        <?= icon('arrow-right') ?>
      </button>
    </form>
  </section>

  <div class="page-strip">
    <span>Good hair, better days.</span>
    <i class="strip-line"></i>
    <em class="strip-marks">///</em>
  </div>
</section>
