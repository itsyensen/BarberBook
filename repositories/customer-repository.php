<?php

require_once __DIR__ . '/../config/database.php';

function getCustomerByEmail(string $email): ?array
{
  global $pdo;

  $statement = $pdo->prepare(
    'SELECT id, name, email, phone_number, password_hash, gender, dob, address,
            member, notif_offers, visibility, role, created_at
     FROM customer
     WHERE email = :email
     LIMIT 1'
  );
  $statement->execute(['email' => $email]);

  $customer = $statement->fetch();

  return $customer ?: null;
}

function getCustomerById(int $id): ?array
{
  global $pdo;

  $statement = $pdo->prepare(
    'SELECT id, name, email, phone_number, password_hash, gender, dob, address,
            member, notif_offers, visibility, role, created_at
     FROM customer
     WHERE id = :id
     LIMIT 1'
  );
  $statement->execute(['id' => $id]);

  $customer = $statement->fetch();

  return $customer ?: null;
}

function isEmailTaken(string $email, int $ignoreCustomerId = 0): bool
{
  global $pdo;

  $statement = $pdo->prepare(
    'SELECT COUNT(*) FROM customer WHERE email = :email AND id <> :id'
  );
  $statement->execute([
    'email' => $email,
    'id' => $ignoreCustomerId,
  ]);

  return (int) $statement->fetchColumn() > 0;
}

function createCustomer(array $data): int
{
  global $pdo;

  $statement = $pdo->prepare(
    'INSERT INTO customer (name, email, phone_number, password_hash, member, role)
     VALUES (:name, :email, :phone_number, :password_hash, :member, :role)'
  );
  $statement->execute([
    'name' => $data['name'],
    'email' => $data['email'],
    'phone_number' => $data['phone_number'],
    'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
    'member' => 'Regular Member',
    'role' => 'customer',
  ]);

  return (int) $pdo->lastInsertId();
}

function updateCustomerProfile(int $id, array $data): void
{
  global $pdo;

  $statement = $pdo->prepare(
    'UPDATE customer
     SET name = :name,
         email = :email,
         phone_number = :phone_number,
         gender = :gender,
         dob = :dob,
         address = :address
     WHERE id = :id'
  );
  $statement->execute([
    'name' => $data['name'],
    'email' => $data['email'],
    'phone_number' => $data['phone_number'],
    'gender' => $data['gender'],
    'dob' => $data['dob'] !== '' ? $data['dob'] : null,
    'address' => $data['address'],
    'id' => $id,
  ]);
}

function updateCustomerSettings(int $id, array $data): void
{
  global $pdo;

  $statement = $pdo->prepare(
    'UPDATE customer
     SET name = :name,
         email = :email,
         phone_number = :phone_number,
         notif_offers = :notif_offers,
         visibility = :visibility
     WHERE id = :id'
  );
  $statement->execute([
    'name' => $data['name'],
    'email' => $data['email'],
    'phone_number' => $data['phone_number'],
    'notif_offers' => $data['notif_offers'] ? 1 : 0,
    'visibility' => $data['visibility'],
    'id' => $id,
  ]);
}

function updateCustomerPassword(int $id, string $password): void
{
  global $pdo;

  $statement = $pdo->prepare(
    'UPDATE customer SET password_hash = :password_hash WHERE id = :id'
  );
  $statement->execute([
    'password_hash' => password_hash($password, PASSWORD_DEFAULT),
    'id' => $id,
  ]);
}

function deleteCustomer(int $id): void
{
  global $pdo;

  $statement = $pdo->prepare('DELETE FROM customer WHERE id = :id');
  $statement->execute(['id' => $id]);
}

function getAllCustomers(): array
{
  global $pdo;

  $statement = $pdo->query(
    'SELECT c.id, c.name, c.email, c.phone_number, c.member, c.role, c.created_at,
            COUNT(b.id) AS total_bookings,
            COALESCE(SUM(CASE WHEN b.status = \'completed\' THEN b.price ELSE 0 END), 0) AS total_spent
     FROM customer c
     LEFT JOIN booking b ON b.customer_id = c.id
     GROUP BY c.id
     ORDER BY c.created_at DESC'
  );

  return $statement->fetchAll();
}

function updateCustomerByAdmin(int $id, array $data): void
{
  global $pdo;

  $statement = $pdo->prepare(
    'UPDATE customer
     SET name = :name,
         email = :email,
         phone_number = :phone_number,
         member = :member,
         role = :role
     WHERE id = :id'
  );
  $statement->execute([
    'name' => $data['name'],
    'email' => $data['email'],
    'phone_number' => $data['phone_number'],
    'member' => $data['member'],
    'role' => $data['role'],
    'id' => $id,
  ]);
}

function countCustomers(): int
{
  global $pdo;

  return (int) $pdo->query('SELECT COUNT(*) FROM customer')->fetchColumn();
}
