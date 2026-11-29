<?php

require_once __DIR__ . '/../config/database.php';

function getActiveServices(): array
{
  global $pdo;

  $statement = $pdo->query(
    'SELECT * FROM service WHERE status = \'active\' ORDER BY price ASC, id ASC'
  );

  return $statement->fetchAll();
}

function getAllServices(): array
{
  global $pdo;

  $statement = $pdo->query('SELECT * FROM service ORDER BY category ASC, price ASC, id ASC');

  return $statement->fetchAll();
}

function getServiceById(int $id): ?array
{
  global $pdo;

  $statement = $pdo->prepare('SELECT * FROM service WHERE id = :id LIMIT 1');
  $statement->execute(['id' => $id]);

  $service = $statement->fetch();

  return $service ?: null;
}

function createService(array $data): int
{
  global $pdo;

  $statement = $pdo->prepare(
    'INSERT INTO service (name, description, price, duration_minutes, category, status)
     VALUES (:name, :description, :price, :duration_minutes, :category, :status)'
  );
  $statement->execute($data);

  return (int) $pdo->lastInsertId();
}

function updateService(int $id, array $data): void
{
  global $pdo;

  $data['id'] = $id;

  $statement = $pdo->prepare(
    'UPDATE service
     SET name = :name,
         description = :description,
         price = :price,
         duration_minutes = :duration_minutes,
         category = :category,
         status = :status
     WHERE id = :id'
  );
  $statement->execute($data);
}

function deleteService(int $id): void
{
  global $pdo;

  $statement = $pdo->prepare('DELETE FROM service WHERE id = :id');
  $statement->execute(['id' => $id]);
}

function getPopularServices(int $limit = 5): array
{
  global $pdo;

  $statement = $pdo->prepare(
    'SELECT s.id, s.name, s.price, s.category,
            COUNT(b.id) AS total_bookings,
            COALESCE(SUM(CASE WHEN b.status = \'completed\' THEN b.price ELSE 0 END), 0) AS revenue
     FROM service s
     LEFT JOIN booking b ON b.service_id = s.id
     GROUP BY s.id
     ORDER BY total_bookings DESC, s.name ASC
     LIMIT :limit'
  );
  $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
  $statement->execute();

  return $statement->fetchAll();
}
