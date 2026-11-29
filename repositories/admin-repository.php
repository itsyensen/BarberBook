<?php

require_once __DIR__ . '/../config/database.php';

function findAdminByLogin(string $login): ?array
{
  global $pdo;

  $statement = $pdo->prepare(
    'SELECT * FROM admin
     WHERE (email = :login_email OR username = :login_username)
       AND status = \'active\'
     LIMIT 1'
  );
  $statement->execute([
    'login_email' => strtolower($login),
    'login_username' => $login,
  ]);

  $admin = $statement->fetch();

  return $admin ?: null;
}

function findAdminByEmail(string $email): ?array
{
  global $pdo;

  $statement = $pdo->prepare(
    'SELECT * FROM admin WHERE email = :email AND status = \'active\' LIMIT 1'
  );
  $statement->execute(['email' => strtolower($email)]);

  $admin = $statement->fetch();

  return $admin ?: null;
}

function findAdminByCustomerId(int $customerId): ?array
{
  global $pdo;

  $statement = $pdo->prepare(
    'SELECT * FROM admin WHERE customer_id = :customer_id AND status = \'active\' LIMIT 1'
  );
  $statement->execute(['customer_id' => $customerId]);

  $admin = $statement->fetch();

  return $admin ?: null;
}

function updateAdminLastLogin(int $id): void
{
  global $pdo;

  $statement = $pdo->prepare('UPDATE admin SET last_login_at = NOW() WHERE id = :id');
  $statement->execute(['id' => $id]);
}

function countAdmins(): int
{
  global $pdo;

  return (int) $pdo->query('SELECT COUNT(*) FROM admin WHERE status = \'active\'')->fetchColumn();
}
