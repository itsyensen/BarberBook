<?php

$bannerEyebrow = $bannerEyebrow ?? 'Profile';
$bannerTitle = $bannerTitle ?? 'My Profile';
$bannerText = $bannerText ?? 'Kelola informasi pribadi, appointment, dan preferensi akunmu.';
?>
<section class="page-banner">
  <div class="banner-text">
    <span class="eyebrow"><?= e($bannerEyebrow) ?></span>
    <h1><?= e($bannerTitle) ?></h1>
    <p><?= e($bannerText) ?></p>
  </div>
  <div class="banner-photo" role="presentation"></div>
</section>
