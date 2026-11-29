<?php

require_once __DIR__ . '/../config/database.php';

function getRatingByBooking(int $bookingId): ?array
{
  global $pdo;

  $statement = $pdo->prepare('SELECT * FROM rating WHERE booking_id = :booking_id LIMIT 1');
  $statement->execute(['booking_id' => $bookingId]);

  $rating = $statement->fetch();

  return $rating ?: null;
}

function saveRating(int $bookingId, int $barberId, int $customerId, int $stars, string $comment): void
{
  global $pdo;

  $existing = getRatingByBooking($bookingId);

  if ($existing) {
    $statement = $pdo->prepare(
      'UPDATE rating SET stars = :stars, comment = :comment WHERE booking_id = :booking_id'
    );
    $statement->execute([
      'stars' => $stars,
      'comment' => $comment,
      'booking_id' => $bookingId,
    ]);

    return;
  }

  $statement = $pdo->prepare(
    'INSERT INTO rating (booking_id, barber_id, customer_id, stars, comment)
     VALUES (:booking_id, :barber_id, :customer_id, :stars, :comment)'
  );
  $statement->execute([
    'booking_id' => $bookingId,
    'barber_id' => $barberId,
    'customer_id' => $customerId,
    'stars' => $stars,
    'comment' => $comment,
  ]);
}
