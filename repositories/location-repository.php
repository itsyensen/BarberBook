<?php

require_once __DIR__ . '/../config/database.php';

function getActiveLocations(): array
{
  global $pdo;

  $statement = $pdo->query(
    'SELECT * FROM location WHERE status = \'active\' ORDER BY id ASC'
  );

  return $statement->fetchAll();
}

function getLocationById(int $id): ?array
{
  global $pdo;

  $statement = $pdo->prepare('SELECT * FROM location WHERE id = :id LIMIT 1');
  $statement->execute(['id' => $id]);

  $location = $statement->fetch();

  return $location ?: null;
}

function getPrimaryLocation(): ?array
{
  global $pdo;

  $location = $pdo->query(
    'SELECT * FROM location WHERE status = \'active\' ORDER BY id ASC LIMIT 1'
  )->fetch();

  return $location ?: null;
}
