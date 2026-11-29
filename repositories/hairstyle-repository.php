<?php

require_once __DIR__ . '/../config/database.php';

function getActiveHairstyles(): array
{
  global $pdo;

  $statement = $pdo->query(
    'SELECT * FROM hairstyle WHERE status = \'active\' ORDER BY name ASC'
  );

  return $statement->fetchAll();
}

function getAllHairstyles(): array
{
  global $pdo;

  $statement = $pdo->query('SELECT * FROM hairstyle ORDER BY name ASC');

  return $statement->fetchAll();
}

function getHairstyleById(int $id): ?array
{
  global $pdo;

  $statement = $pdo->prepare('SELECT * FROM hairstyle WHERE id = :id LIMIT 1');
  $statement->execute(['id' => $id]);

  $hairstyle = $statement->fetch();

  return $hairstyle ?: null;
}

function createHairstyle(array $data): int
{
  global $pdo;

  $statement = $pdo->prepare(
    'INSERT INTO hairstyle (name, description, status)
     VALUES (:name, :description, :status)'
  );
  $statement->execute($data);

  return (int) $pdo->lastInsertId();
}

function updateHairstyle(int $id, array $data): void
{
  global $pdo;

  $data['id'] = $id;

  $statement = $pdo->prepare(
    'UPDATE hairstyle
     SET name = :name, description = :description, status = :status
     WHERE id = :id'
  );
  $statement->execute($data);
}

function deleteHairstyle(int $id): void
{
  global $pdo;

  $statement = $pdo->prepare('DELETE FROM hairstyle WHERE id = :id');
  $statement->execute(['id' => $id]);
}
