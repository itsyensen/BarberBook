<?php

require_once __DIR__ . '/../config/database.php';

function createContactMessage(array $data): int
{
  global $pdo;

  $statement = $pdo->prepare(
    'INSERT INTO contact_messages (name, email, phone, subject, message)
     VALUES (:name, :email, :phone, :subject, :message)'
  );
  $statement->execute([
    'name' => $data['name'],
    'email' => $data['email'],
    'phone' => $data['phone'],
    'subject' => $data['subject'],
    'message' => $data['message'],
  ]);

  return (int) $pdo->lastInsertId();
}

function getAllContactMessages(int $limit = 20): array
{
  global $pdo;

  $statement = $pdo->prepare(
    'SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT :limit'
  );
  $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
  $statement->execute();

  return $statement->fetchAll();
}

function markContactMessageRead(int $id): void
{
  global $pdo;

  $statement = $pdo->prepare(
    'UPDATE contact_messages SET status = \'read\' WHERE id = :id AND status = \'new\''
  );
  $statement->execute(['id' => $id]);
}

function deleteContactMessage(int $id): void
{
  global $pdo;

  $statement = $pdo->prepare('DELETE FROM contact_messages WHERE id = :id');
  $statement->execute(['id' => $id]);
}
