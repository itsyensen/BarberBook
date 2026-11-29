<?php

require_once __DIR__ . '/auth.php';

function isAdminLoggedIn(): bool
{
  return isset($_SESSION['admin']['id']);
}

function getAdminAuth(): ?array
{
  return isset($_SESSION['admin']) && is_array($_SESSION['admin']) ? $_SESSION['admin'] : null;
}

function requireAdmin(): void
{
  if (!isAdminLoggedIn()) {
    flash('error', 'Akses ditolak', 'Silakan masuk sebagai admin terlebih dahulu.');
    redirect('pages/admin/login.php');
  }
}

function loginAdmin(array $admin): void
{
  session_regenerate_id(true);

  $_SESSION['admin'] = [
    'id' => (int) $admin['id'],
    'name' => $admin['name'],
    'username' => $admin['username'],
    'email' => $admin['email'],
  ];
}

function logoutAdmin(): void
{
  unset($_SESSION['admin']);
  session_regenerate_id(true);
}
