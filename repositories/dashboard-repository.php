<?php

require_once __DIR__ . '/../config/database.php';

function getDashboardSummary(): array
{
  global $pdo;

  $summary = $pdo->query(
    'SELECT
        (SELECT COUNT(*) FROM customer) AS total_customers,
        (SELECT COUNT(*) FROM booking) AS total_bookings,
        (SELECT COUNT(*) FROM booking WHERE booking_date = CURDATE()) AS today_bookings,
        (SELECT COUNT(*) FROM barber WHERE status = \'active\') AS active_barbers,
        (SELECT COUNT(*) FROM contact_messages WHERE status = \'new\') AS new_messages,
        (SELECT COALESCE(SUM(amount), 0) FROM payment WHERE status = \'paid\') AS total_revenue,
        (SELECT COUNT(*) FROM payment WHERE status = \'unpaid\') AS unpaid_payments'
  )->fetch();

  return $summary ?: [];
}
