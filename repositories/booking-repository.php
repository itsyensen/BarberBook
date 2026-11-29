<?php

require_once __DIR__ . '/../config/database.php';

function generateBookingCode(): string
{
  global $pdo;

  do {
    $code = 'RSD-' . date('ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(2)), 0, 4));
    $statement = $pdo->prepare('SELECT COUNT(*) FROM booking WHERE booking_code = :code');
    $statement->execute(['code' => $code]);
    $exists = (int) $statement->fetchColumn() > 0;
  } while ($exists);

  return $code;
}

function createBooking(array $data): int
{
  global $pdo;

  $pdo->beginTransaction();

  try {
    $statement = $pdo->prepare(
      'INSERT INTO booking
        (booking_code, customer_id, barber_id, service_id, hairstyle_id, location_id,
         contact_name, contact_phone, booking_date, start_time, end_time, price, duration_minutes, status, notes)
       VALUES
        (:booking_code, :customer_id, :barber_id, :service_id, :hairstyle_id, :location_id,
         :contact_name, :contact_phone, :booking_date, :start_time, :end_time, :price, :duration_minutes, :status, :notes)'
    );
    $statement->execute([
      'booking_code' => generateBookingCode(),
      'customer_id' => $data['customer_id'],
      'barber_id' => $data['barber_id'],
      'service_id' => $data['service_id'],
      'hairstyle_id' => $data['hairstyle_id'] ?: null,
      'location_id' => $data['location_id'],
      'contact_name' => $data['contact_name'] ?? '',
      'contact_phone' => $data['contact_phone'] ?? '',
      'booking_date' => $data['booking_date'],
      'start_time' => $data['start_time'],
      'end_time' => $data['end_time'],
      'price' => $data['price'],
      'duration_minutes' => $data['duration_minutes'],
      'status' => 'pending',
      'notes' => $data['notes'] !== '' ? $data['notes'] : null,
    ]);

    $bookingId = (int) $pdo->lastInsertId();

    $payment = $pdo->prepare(
      'INSERT INTO payment (booking_id, amount, method, status)
       VALUES (:booking_id, :amount, :method, :status)'
    );
    $payment->execute([
      'booking_id' => $bookingId,
      'amount' => $data['price'],
      'method' => 'cash',
      'status' => 'unpaid',
    ]);

    $pdo->commit();

    return $bookingId;
  } catch (Throwable $exception) {
    $pdo->rollBack();
    throw $exception;
  }
}

function getBookingDetails(int $id): ?array
{
  global $pdo;

  $statement = $pdo->prepare(
    'SELECT b.*,
            COALESCE(NULLIF(b.contact_name, \'\'), c.name) AS customer_name,
            c.email AS customer_email,
            COALESCE(NULLIF(b.contact_phone, \'\'), c.phone_number) AS customer_phone,
            br.name AS barber_name, br.photo AS barber_photo, br.role AS barber_role,
            s.name AS service_name, s.description AS service_description,
            h.name AS hairstyle_name,
            l.branch_name, l.address AS location_address,
            p.status AS payment_status, p.method AS payment_method, p.amount AS payment_amount, p.paid_at
     FROM booking b
     INNER JOIN customer c ON c.id = b.customer_id
     INNER JOIN barber br ON br.id = b.barber_id
     INNER JOIN service s ON s.id = b.service_id
     LEFT JOIN hairstyle h ON h.id = b.hairstyle_id
     INNER JOIN location l ON l.id = b.location_id
     LEFT JOIN payment p ON p.booking_id = b.id
     WHERE b.id = :id
     LIMIT 1'
  );
  $statement->execute(['id' => $id]);

  $booking = $statement->fetch();

  return $booking ?: null;
}

function getBookingByCode(string $code): ?array
{
  global $pdo;

  $statement = $pdo->prepare(
    'SELECT b.id FROM booking b WHERE b.booking_code = :booking_code LIMIT 1'
  );
  $statement->execute(['booking_code' => $code]);
  $id = $statement->fetchColumn();

  return $id ? getBookingDetails((int) $id) : null;
}

function getBookingByCodeForCustomer(string $code, int $customerId): ?array
{
  global $pdo;

  $statement = $pdo->prepare(
    'SELECT id FROM booking WHERE booking_code = :booking_code AND customer_id = :customer_id LIMIT 1'
  );
  $statement->execute([
    'booking_code' => $code,
    'customer_id' => $customerId,
  ]);
  $id = $statement->fetchColumn();

  return $id ? getBookingDetails((int) $id) : null;
}

function getCustomerBookings(int $customerId, string $scope = 'upcoming'): array
{
  global $pdo;

  $query = 'SELECT b.*,
                   br.name AS barber_name, br.photo AS barber_photo,
                   s.name AS service_name, h.name AS hairstyle_name,
                   l.branch_name,
                   p.status AS payment_status, p.method AS payment_method,
                   r.stars AS rating_stars, r.comment AS rating_comment
            FROM booking b
            INNER JOIN barber br ON br.id = b.barber_id
            INNER JOIN service s ON s.id = b.service_id
            LEFT JOIN hairstyle h ON h.id = b.hairstyle_id
            INNER JOIN location l ON l.id = b.location_id
            LEFT JOIN payment p ON p.booking_id = b.id
            LEFT JOIN rating r ON r.booking_id = b.id
            WHERE b.customer_id = :customer_id';

  if ($scope === 'upcoming') {
    $query .= ' AND b.status IN (\'pending\', \'confirmed\', \'ongoing\')
                AND (b.booking_date > CURDATE() OR (b.booking_date = CURDATE() AND b.end_time >= CURTIME()))
                ORDER BY b.booking_date ASC, b.start_time ASC';
  } else {
    $query .= ' AND (b.status IN (\'completed\', \'cancelled\')
                OR b.booking_date < CURDATE()
                OR (b.booking_date = CURDATE() AND b.end_time < CURTIME()))
                ORDER BY b.booking_date DESC, b.start_time DESC';
  }

  $statement = $pdo->prepare($query);
  $statement->execute(['customer_id' => $customerId]);

  return $statement->fetchAll();
}

function getAllBookings(array $filters = []): array
{
  global $pdo;

  $query = 'SELECT b.*,
                   COALESCE(NULLIF(b.contact_name, \'\'), c.name) AS customer_name,
                   COALESCE(NULLIF(b.contact_phone, \'\'), c.phone_number) AS customer_phone,
                   br.name AS barber_name,
                   s.name AS service_name,
                   h.name AS hairstyle_name,
                   l.branch_name,
                   p.status AS payment_status, p.method AS payment_method
            FROM booking b
            INNER JOIN customer c ON c.id = b.customer_id
            INNER JOIN barber br ON br.id = b.barber_id
            INNER JOIN service s ON s.id = b.service_id
            LEFT JOIN hairstyle h ON h.id = b.hairstyle_id
            INNER JOIN location l ON l.id = b.location_id
            LEFT JOIN payment p ON p.booking_id = b.id
            WHERE 1 = 1';

  $parameters = [];

  if (!empty($filters['status'])) {
    $query .= ' AND b.status = :status';
    $parameters['status'] = $filters['status'];
  }

  if (!empty($filters['date'])) {
    $query .= ' AND b.booking_date = :booking_date';
    $parameters['booking_date'] = $filters['date'];
  }

  if (!empty($filters['search'])) {
    $query .= ' AND (b.booking_code LIKE :search
                OR c.name LIKE :search
                OR c.phone_number LIKE :search
                OR br.name LIKE :search)';
    $parameters['search'] = '%' . $filters['search'] . '%';
  }

  $query .= ' ORDER BY b.booking_date DESC, b.start_time DESC';

  $statement = $pdo->prepare($query);
  $statement->execute($parameters);

  return $statement->fetchAll();
}

function isTimeSlotAvailable(int $barberId, string $date, string $startTime, string $endTime, int $ignoreBookingId = 0): bool
{
  global $pdo;

  $statement = $pdo->prepare(
    'SELECT COUNT(*)
     FROM booking
     WHERE barber_id = :barber_id
       AND booking_date = :booking_date
       AND status IN (\'pending\', \'confirmed\', \'ongoing\')
       AND start_time < :end_time
       AND end_time > :start_time
       AND id <> :ignore_id'
  );
  $statement->execute([
    'barber_id' => $barberId,
    'booking_date' => $date,
    'end_time' => $endTime,
    'start_time' => $startTime,
    'ignore_id' => $ignoreBookingId,
  ]);

  return (int) $statement->fetchColumn() === 0;
}

function getBookedSlots(int $barberId, string $date): array
{
  global $pdo;

  $statement = $pdo->prepare(
    'SELECT start_time, end_time
     FROM booking
     WHERE barber_id = :barber_id
       AND booking_date = :booking_date
       AND status IN (\'pending\', \'confirmed\', \'ongoing\')
     ORDER BY start_time ASC'
  );
  $statement->execute([
    'barber_id' => $barberId,
    'booking_date' => $date,
  ]);

  return $statement->fetchAll();
}

function updateBookingStatus(int $id, string $status): void
{
  global $pdo;

  $statement = $pdo->prepare('UPDATE booking SET status = :status WHERE id = :id');
  $statement->execute([
    'status' => $status,
    'id' => $id,
  ]);
}

function cancelCustomerBooking(int $id, int $customerId): bool
{
  global $pdo;

  $statement = $pdo->prepare(
    'UPDATE booking
     SET status = \'cancelled\'
     WHERE id = :id
       AND customer_id = :customer_id
       AND status IN (\'pending\', \'confirmed\')
       AND (booking_date > CURDATE() OR (booking_date = CURDATE() AND start_time > CURTIME()))'
  );
  $statement->execute([
    'id' => $id,
    'customer_id' => $customerId,
  ]);

  return $statement->rowCount() > 0;
}

function deleteBooking(int $id): void
{
  global $pdo;

  $statement = $pdo->prepare('DELETE FROM booking WHERE id = :id');
  $statement->execute(['id' => $id]);
}

function getCustomerBookingStats(int $customerId): array
{
  global $pdo;

  $statement = $pdo->prepare(
    'SELECT
        COUNT(*) AS total,
        SUM(CASE WHEN status IN (\'pending\', \'confirmed\', \'ongoing\') THEN 1 ELSE 0 END) AS upcoming,
        SUM(CASE WHEN status = \'completed\' THEN 1 ELSE 0 END) AS completed,
        COALESCE(SUM(CASE WHEN status = \'completed\' THEN price ELSE 0 END), 0) AS total_spent
     FROM booking
     WHERE customer_id = :customer_id'
  );
  $statement->execute(['customer_id' => $customerId]);

  $stats = $statement->fetch();

  return $stats ?: [
    'total' => 0,
    'upcoming' => 0,
    'completed' => 0,
    'total_spent' => 0,
  ];
}

function getBookingStats(): array
{
  global $pdo;

  $stats = $pdo->query(
    'SELECT
        COUNT(*) AS total,
        SUM(CASE WHEN status = \'pending\' THEN 1 ELSE 0 END) AS pending,
        SUM(CASE WHEN status = \'confirmed\' THEN 1 ELSE 0 END) AS confirmed,
        SUM(CASE WHEN status = \'ongoing\' THEN 1 ELSE 0 END) AS ongoing,
        SUM(CASE WHEN status = \'completed\' THEN 1 ELSE 0 END) AS completed,
        SUM(CASE WHEN status = \'cancelled\' THEN 1 ELSE 0 END) AS cancelled,
        SUM(CASE WHEN booking_date = CURDATE() THEN 1 ELSE 0 END) AS today,
        COALESCE(SUM(CASE WHEN status = \'completed\' THEN price ELSE 0 END), 0) AS revenue
     FROM booking'
  )->fetch();

  return $stats ?: [];
}

function getRecentBookings(int $limit = 6): array
{
  global $pdo;

  $statement = $pdo->prepare(
    'SELECT b.*, c.name AS customer_name, br.name AS barber_name, s.name AS service_name,
            p.status AS payment_status
     FROM booking b
     INNER JOIN customer c ON c.id = b.customer_id
     INNER JOIN barber br ON br.id = b.barber_id
     INNER JOIN service s ON s.id = b.service_id
     LEFT JOIN payment p ON p.booking_id = b.id
     ORDER BY b.created_at DESC
     LIMIT :limit'
  );
  $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
  $statement->execute();

  return $statement->fetchAll();
}

function getTodayBookings(): array
{
  global $pdo;

  $statement = $pdo->prepare(
    'SELECT b.*, c.name AS customer_name, br.name AS barber_name, s.name AS service_name
     FROM booking b
     INNER JOIN customer c ON c.id = b.customer_id
     INNER JOIN barber br ON br.id = b.barber_id
     INNER JOIN service s ON s.id = b.service_id
     WHERE b.booking_date = CURDATE()
     ORDER BY b.start_time ASC'
  );
  $statement->execute();

  return $statement->fetchAll();
}

function getRevenueLast6Months(): array
{
  global $pdo;

  $start = new DateTime('first day of -5 months');
  $start->setTime(0, 0);

  $statement = $pdo->prepare(
    'SELECT DATE_FORMAT(booking_date, \'%Y-%m\') AS month_key,
            COALESCE(SUM(price), 0) AS total
     FROM booking
     WHERE status = \'completed\' AND booking_date >= :start_date
     GROUP BY month_key'
  );
  $statement->execute(['start_date' => $start->format('Y-m-d')]);

  $totals = [];
  foreach ($statement->fetchAll() as $row) {
    $totals[$row['month_key']] = (int) $row['total'];
  }

  $months = [];
  $cursor = clone $start;
  for ($i = 0; $i < 6; $i++) {
    $key = $cursor->format('Y-m');
    $months[] = [
      'label' => $cursor->format('M'),
      'total' => $totals[$key] ?? 0,
    ];
    $cursor->modify('+1 month');
  }

  return $months;
}

function getBookingStatusBreakdown(): array
{
  global $pdo;

  $statement = $pdo->query(
    'SELECT status, COUNT(*) AS total FROM booking GROUP BY status ORDER BY total DESC'
  );

  return $statement->fetchAll();
}
