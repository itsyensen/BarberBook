<?php

require_once __DIR__ . '/../config/database.php';

function getPaymentByBookingId(int $bookingId): ?array
{
  global $pdo;

  $statement = $pdo->prepare('SELECT * FROM payment WHERE booking_id = :booking_id LIMIT 1');
  $statement->execute(['booking_id' => $bookingId]);

  $payment = $statement->fetch();

  return $payment ?: null;
}

function getPaymentById(int $id): ?array
{
  global $pdo;

  $statement = $pdo->prepare('SELECT * FROM payment WHERE id = :id LIMIT 1');
  $statement->execute(['id' => $id]);

  $payment = $statement->fetch();

  return $payment ?: null;
}

function getAllPayments(array $filters = []): array
{
  global $pdo;

  $query = 'SELECT p.*, b.booking_code, b.booking_date, b.start_time,
                   c.name AS customer_name, br.name AS barber_name, s.name AS service_name
            FROM payment p
            INNER JOIN booking b ON b.id = p.booking_id
            INNER JOIN customer c ON c.id = b.customer_id
            INNER JOIN barber br ON br.id = b.barber_id
            INNER JOIN service s ON s.id = b.service_id
            WHERE 1 = 1';
  $parameters = [];

  if (!empty($filters['status'])) {
    $query .= ' AND p.status = :status';
    $parameters['status'] = $filters['status'];
  }

  if (!empty($filters['search'])) {
    $query .= ' AND (b.booking_code LIKE :search OR c.name LIKE :search)';
    $parameters['search'] = '%' . $filters['search'] . '%';
  }

  $query .= ' ORDER BY p.created_at DESC, p.id DESC';

  $statement = $pdo->prepare($query);
  $statement->execute($parameters);

  return $statement->fetchAll();
}

function createPayment(array $data): int
{
  global $pdo;

  $statement = $pdo->prepare(
    'INSERT INTO payment (booking_id, amount, method, status, paid_at)
     VALUES (:booking_id, :amount, :method, :status, :paid_at)'
  );
  $statement->execute([
    'booking_id' => $data['booking_id'],
    'amount' => $data['amount'],
    'method' => $data['method'],
    'status' => $data['status'],
    'paid_at' => $data['paid_at'] !== '' ? $data['paid_at'] : null,
  ]);

  return (int) $pdo->lastInsertId();
}

function updatePayment(int $id, array $data): void
{
  global $pdo;

  $statement = $pdo->prepare(
    'UPDATE payment
     SET amount = :amount,
         method = :method,
         status = :status,
         paid_at = :paid_at
     WHERE id = :id'
  );
  $statement->execute([
    'id' => $id,
    'amount' => $data['amount'],
    'method' => $data['method'],
    'status' => $data['status'],
    'paid_at' => $data['paid_at'] !== '' ? $data['paid_at'] : null,
  ]);
}

function deletePayment(int $id): void
{
  global $pdo;

  $statement = $pdo->prepare('DELETE FROM payment WHERE id = :id');
  $statement->execute(['id' => $id]);
}

function getBookingsWithoutPayment(): array
{
  global $pdo;

  $statement = $pdo->query(
    'SELECT b.id, b.booking_code, b.booking_date, b.start_time, b.price, c.name AS customer_name
     FROM booking b
     INNER JOIN customer c ON c.id = b.customer_id
     LEFT JOIN payment p ON p.booking_id = b.id
     WHERE p.id IS NULL
     ORDER BY b.booking_date DESC'
  );

  return $statement->fetchAll();
}

function getPaymentStats(): array
{
  global $pdo;

  $stats = $pdo->query(
    'SELECT
        COUNT(*) AS total,
        SUM(CASE WHEN status = \'paid\' THEN 1 ELSE 0 END) AS paid,
        SUM(CASE WHEN status = \'unpaid\' THEN 1 ELSE 0 END) AS unpaid,
        SUM(CASE WHEN status = \'refunded\' THEN 1 ELSE 0 END) AS refunded,
        COALESCE(SUM(CASE WHEN status = \'paid\' THEN amount ELSE 0 END), 0) AS revenue
     FROM payment'
  )->fetch();

  return $stats ?: [];
}
