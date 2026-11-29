<?php

$sidebarActive = $sidebarActive ?? 'profile';
?>
<aside class="dashboard-side">
  <nav aria-label="Menu profil">
    <a href="<?= url('pages/profile/index.php') ?>" class="side-link <?= activeNav($sidebarActive, 'profile') ?>">
      <?= icon('user') ?>
      <span>Profile</span>
    </a>
    <a href="<?= url('pages/profile/appointments.php') ?>" class="side-link <?= activeNav($sidebarActive, 'appointments') ?>">
      <?= icon('calendar') ?>
      <span>My Appointments</span>
    </a>
    <a href="<?= url('pages/profile/history.php') ?>" class="side-link <?= activeNav($sidebarActive, 'history') ?>">
      <?= icon('clock') ?>
      <span>History</span>
    </a>
    <a href="<?= url('pages/profile/settings.php') ?>" class="side-link <?= activeNav($sidebarActive, 'settings') ?>">
      <?= icon('settings') ?>
      <span>Settings</span>
    </a>
    <a href="<?= url('pages/profile/logout.php') ?>" class="side-link <?= activeNav($sidebarActive, 'logout') ?>">
      <?= icon('logout') ?>
      <span>Logout</span>
    </a>
  </nav>
</aside>
