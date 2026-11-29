<?php

require_once __DIR__ . '/../config/database.php';

function getSchedules(?string $date = null, ?int $barberId = null): array
{
  global $pdo;

  $query = 'SELECT bs.*, b.name AS barber_name, b.photo AS barber_photo
            FROM barber_schedule bs
            INNER JOIN barber b ON b.id = bs.barber_id
            WHERE 1 = 1';
  $parameters = [];

  if ($date !== null && $date !== '') {
    $query .= ' AND bs.work_date = :work_date';
    $parameters['work_date'] = $date;
  }

  if ($barberId !== null && $barberId > 0) {
    $query .= ' AND bs.barber_id = :barber_id';
    $parameters['barber_id'] = $barberId;
  }

  $query .= ' ORDER BY bs.work_date ASC, bs.start_time ASC, b.name ASC';

  $statement = $pdo->prepare($query);
  $statement->execute($parameters);

  return $statement->fetchAll();
}

function getScheduleMonthSummary(string $month): array
{
  global $pdo;

  $start = new DateTime($month . '-01');
  $end = (clone $start)->modify('last day of this month');

  $statement = $pdo->prepare(
    'SELECT work_date,
            COUNT(*) AS total,
            SUM(CASE WHEN status = \'available\' THEN 1 ELSE 0 END) AS available
     FROM barber_schedule
     WHERE work_date BETWEEN :start_date AND :end_date
     GROUP BY work_date'
  );
  $statement->execute([
    'start_date' => $start->format('Y-m-d'),
    'end_date' => $end->format('Y-m-d'),
  ]);

  $summary = [];

  foreach ($statement->fetchAll() as $row) {
    $summary[$row['work_date']] = [
      'total' => (int) $row['total'],
      'available' => (int) $row['available'],
    ];
  }

  return $summary;
}

function getScheduleById(int $id): ?array
{
  global $pdo;

  $statement = $pdo->prepare('SELECT * FROM barber_schedule WHERE id = :id LIMIT 1');
  $statement->execute(['id' => $id]);

  $schedule = $statement->fetch();

  return $schedule ?: null;
}

function getScheduleByBarberAndDate(int $barberId, string $date): ?array
{
  global $pdo;

  $statement = $pdo->prepare(
    'SELECT * FROM barber_schedule
     WHERE barber_id = :barber_id AND work_date = :work_date
     LIMIT 1'
  );
  $statement->execute([
    'barber_id' => $barberId,
    'work_date' => $date,
  ]);

  $schedule = $statement->fetch();

  return $schedule ?: null;
}

function createSchedule(array $data): int
{
  global $pdo;

  $statement = $pdo->prepare(
    'INSERT INTO barber_schedule (barber_id, work_date, start_time, end_time, status, notes)
     VALUES (:barber_id, :work_date, :start_time, :end_time, :status, :notes)'
  );
  $statement->execute($data);

  return (int) $pdo->lastInsertId();
}

function updateSchedule(int $id, array $data): void
{
  global $pdo;

  $data['id'] = $id;

  $statement = $pdo->prepare(
    'UPDATE barber_schedule
     SET barber_id = :barber_id,
         work_date = :work_date,
         start_time = :start_time,
         end_time = :end_time,
         status = :status,
         notes = :notes
     WHERE id = :id'
  );
  $statement->execute($data);
}

function deleteSchedule(int $id): void
{
  global $pdo;

  $statement = $pdo->prepare('DELETE FROM barber_schedule WHERE id = :id');
  $statement->execute(['id' => $id]);
}

function scheduleExists(int $barberId, string $date, int $ignoreId = 0): bool
{
  global $pdo;

  $statement = $pdo->prepare(
    'SELECT COUNT(*) FROM barber_schedule
     WHERE barber_id = :barber_id AND work_date = :work_date AND id <> :id'
  );
  $statement->execute([
    'barber_id' => $barberId,
    'work_date' => $date,
    'id' => $ignoreId,
  ]);

  return (int) $statement->fetchColumn() > 0;
}
