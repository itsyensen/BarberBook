<?php

require_once __DIR__ . '/../config/database.php';

function isLoggedIn(): bool
{
  return isset($_SESSION['user']['id']);
}

function getAuthUser(): ?array
{
  return isset($_SESSION['user']) && is_array($_SESSION['user']) ? $_SESSION['user'] : null;
}

function requireAuth(): void
{
  if (!isLoggedIn()) {
    redirectToLogin($_SERVER['REQUEST_URI'] ?? '');
  }
}

function requireGuest(): void
{
  if (isLoggedIn()) {
    redirect('pages/profile/index.php');
  }
}

function loginUser(array $user): void
{
  session_regenerate_id(true);

  $_SESSION['user'] = [
    'id' => (int) $user['id'],
    'name' => $user['name'],
    'email' => $user['email'],
    'role' => $user['role'] ?? 'customer',
  ];
}

function refreshAuthUser(array $user): void
{
  if (isLoggedIn()) {
    $_SESSION['user']['name'] = $user['name'];
    $_SESSION['user']['email'] = $user['email'];
    $_SESSION['user']['role'] = $user['role'] ?? 'customer';
  }
}

function logoutUser(): void
{
  unset($_SESSION['user'], $_SESSION['admin'], $_SESSION['intended_url']);
  session_regenerate_id(true);
}
