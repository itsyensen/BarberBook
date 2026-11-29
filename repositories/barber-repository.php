<?php

require_once __DIR__ . '/../config/database.php';

function getActiveBarbers(): array
{
  global $pdo;

  $statement = $pdo->query(
    'SELECT b.*,
            (SELECT COUNT(*) FROM booking bk WHERE bk.barber_id = b.id) AS total_bookings,
            (SELECT COUNT(*) FROM booking bk WHERE bk.barber_id = b.id AND bk.status = \'completed\') AS completed_bookings,
            COALESCE((SELECT ROUND(AVG(r.stars), 1) FROM rating r WHERE r.barber_id = b.id), 0) AS average_rating
     FROM barber b
     WHERE b.status = \'active\'
     ORDER BY b.sort_order ASC, b.id ASC'
  );

  return $statement->fetchAll();
}

function getAllBarbers(): array
{
  global $pdo;

  $statement = $pdo->query(
    'SELECT b.*,
            (SELECT COUNT(*) FROM booking bk WHERE bk.barber_id = b.id) AS total_bookings,
            (SELECT COUNT(*) FROM booking bk WHERE bk.barber_id = b.id AND bk.status = \'completed\') AS completed_bookings,
            COALESCE((SELECT ROUND(AVG(r.stars), 1) FROM rating r WHERE r.barber_id = b.id), 0) AS average_rating
     FROM barber b
     ORDER BY b.sort_order ASC, b.id ASC'
  );

  return $statement->fetchAll();
}

function getBarberById(int $id): ?array
{
  global $pdo;

  $statement = $pdo->prepare(
    'SELECT b.*,
            (SELECT COUNT(*) FROM booking bk WHERE bk.barber_id = b.id) AS total_bookings,
            (SELECT COUNT(*) FROM booking bk WHERE bk.barber_id = b.id AND bk.status = \'completed\') AS completed_bookings,
            (SELECT COUNT(*) FROM booking bk WHERE bk.barber_id = b.id AND bk.status = \'cancelled\') AS cancelled_bookings,
            COALESCE((SELECT ROUND(AVG(r.stars), 1) FROM rating r WHERE r.barber_id = b.id), 0) AS average_rating,
            (SELECT COUNT(*) FROM rating r WHERE r.barber_id = b.id) AS total_ratings
     FROM barber b
     WHERE b.id = :id
     LIMIT 1'
  );
  $statement->execute(['id' => $id]);

  $barber = $statement->fetch();

  return $barber ?: null;
}

function getBarberMonthlyStats(int $barberId): array
{
  global $pdo;

  $start = new DateTime('first day of -11 months');
  $start->setTime(0, 0);

  $statement = $pdo->prepare(
    'SELECT DATE_FORMAT(booking_date, \'%Y-%m\') AS month_key, COUNT(*) AS total
     FROM booking
     WHERE barber_id = :barber_id AND booking_date >= :start_date
     GROUP BY month_key'
  );
  $statement->execute([
    'barber_id' => $barberId,
    'start_date' => $start->format('Y-m-d'),
  ]);

  $totals = [];
  foreach ($statement->fetchAll() as $row) {
    $totals[$row['month_key']] = (int) $row['total'];
  }

  $months = [];
  $cursor = clone $start;
  for ($i = 0; $i < 12; $i++) {
    $key = $cursor->format('Y-m');
    $months[] = [
      'label' => $cursor->format('M'),
      'total' => $totals[$key] ?? 0,
    ];
    $cursor->modify('+1 month');
  }

  return $months;
}

function getBarberRatings(int $barberId, int $limit = 6): array
{
  global $pdo;

  $statement = $pdo->prepare(
    'SELECT r.*, c.name AS customer_name
     FROM rating r
     INNER JOIN customer c ON c.id = r.customer_id
     WHERE r.barber_id = :barber_id
     ORDER BY r.created_at DESC
     LIMIT :limit'
  );
  $statement->bindValue(':barber_id', $barberId, PDO::PARAM_INT);
  $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
  $statement->execute();

  return $statement->fetchAll();
}

function getBarberServiceIds(int $barberId): array
{
  global $pdo;

  $statement = $pdo->prepare('SELECT service_id FROM barber_service WHERE barber_id = :barber_id');
  $statement->execute(['barber_id' => $barberId]);

  return array_map('intval', $statement->fetchAll(PDO::FETCH_COLUMN));
}

function syncBarberServices(int $barberId, array $serviceIds): void
{
  global $pdo;

  $pdo->beginTransaction();

  try {
    $delete = $pdo->prepare('DELETE FROM barber_service WHERE barber_id = :barber_id');
    $delete->execute(['barber_id' => $barberId]);

    $insert = $pdo->prepare('INSERT INTO barber_service (barber_id, service_id) VALUES (:barber_id, :service_id)');
    foreach (array_unique(array_map('intval', $serviceIds)) as $serviceId) {
      if ($serviceId > 0) {
        $insert->execute([
          'barber_id' => $barberId,
          'service_id' => $serviceId,
        ]);
      }
    }

    $pdo->commit();
  } catch (Throwable $exception) {
    $pdo->rollBack();
    throw $exception;
  }
}

function barberOffersService(int $barberId, int $serviceId): bool
{
  global $pdo;

  $statement = $pdo->prepare(
    'SELECT COUNT(*) FROM barber_service WHERE barber_id = :barber_id AND service_id = :service_id'
  );
  $statement->execute([
    'barber_id' => $barberId,
    'service_id' => $serviceId,
  ]);

  return (int) $statement->fetchColumn() > 0;
}

function getActiveServiceIds(): array
{
  global $pdo;

  $statement = $pdo->query('SELECT id FROM service WHERE status = \'active\' ORDER BY id ASC');

  return array_map('intval', $statement->fetchAll(PDO::FETCH_COLUMN));
}

function assignServiceToAllBarbers(int $serviceId): void
{
  global $pdo;

  $statement = $pdo->prepare(
    'INSERT IGNORE INTO barber_service (barber_id, service_id)
     SELECT id, :service_id FROM barber WHERE status = \'active\''
  );
  $statement->execute(['service_id' => $serviceId]);
}

function createBarber(array $data): int
{
  global $pdo;

  $statement = $pdo->prepare(
    'INSERT INTO barber
      (name, role, specialty, experience_years, bio, photo, phone_number, email, instagram, status, sort_order)
     VALUES
      (:name, :role, :specialty, :experience_years, :bio, :photo, :phone_number, :email, :instagram, :status, :sort_order)'
  );
  $statement->execute($data);

  return (int) $pdo->lastInsertId();
}

function updateBarber(int $id, array $data): void
{
  global $pdo;

  $data['id'] = $id;

  $statement = $pdo->prepare(
    'UPDATE barber
     SET name = :name,
         role = :role,
         specialty = :specialty,
         experience_years = :experience_years,
         bio = :bio,
         photo = :photo,
         phone_number = :phone_number,
         email = :email,
         instagram = :instagram,
         status = :status,
         sort_order = :sort_order
     WHERE id = :id'
  );
  $statement->execute($data);
}

function deleteBarber(int $id): void
{
  global $pdo;

  $statement = $pdo->prepare('DELETE FROM barber WHERE id = :id');
  $statement->execute(['id' => $id]);
}

function getBarberPerformance(int $limit = 5): array
{
  global $pdo;

  $statement = $pdo->prepare(
    'SELECT b.id, b.name, b.photo,
            COUNT(bk.id) AS total_bookings,
            COALESCE(SUM(CASE WHEN bk.status = \'completed\' THEN bk.price ELSE 0 END), 0) AS revenue,
            COALESCE((SELECT ROUND(AVG(r.stars), 1) FROM rating r WHERE r.barber_id = b.id), 0) AS average_rating
     FROM barber b
     LEFT JOIN booking bk ON bk.barber_id = b.id
     WHERE b.status = \'active\'
     GROUP BY b.id
     ORDER BY total_bookings DESC, b.sort_order ASC
     LIMIT :limit'
  );
  $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
  $statement->execute();

  return $statement->fetchAll();
}
