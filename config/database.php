<?php
$host = 'localhost';
$dbname = 'rusdii_barbershop';
$username = 'root';
$password = '';

$dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
$option = [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  PDO::ATTR_EMULATE_PREPARES => false,
];

try {
  $pdo = new PDO($dsn, $username, $password, $option);
} catch (PDOException $error) {
  die('Koneksi ke database gagal: ' . $error->getMessage());
}




date_default_timezone_set('Asia/Pontianak');

define('APP_BOOKING_OPEN', '10:00');
define('APP_BOOKING_CLOSE', '20:00');
define('APP_BOOKING_DAYS_AHEAD', 60);

define('APP_ROOT', str_replace('\\', '/', realpath(__DIR__ . '/..')));

$documentRoot = '';

if (isset($_SERVER['DOCUMENT_ROOT']) && $_SERVER['DOCUMENT_ROOT'] !== '') {
  $documentRoot = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT']));
}

$basePath = '';

if ($documentRoot !== '' && substr(APP_ROOT, 0, strlen($documentRoot)) === $documentRoot) {
  $basePath = substr(APP_ROOT, strlen($documentRoot));
}

define('BASE_URL', rtrim($basePath, '/'));

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

if (empty($_SESSION['csrf_token'])) {
  $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}


function e($value)
{
  return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function url($path = '')
{
  $path = ltrim($path, '/');

  return BASE_URL . ($path === '' ? '/' : '/' . $path);
}

function asset($path)
{
  $path = ltrim($path, '/');

  if (substr($path, 0, 7) === 'assets/') {
    $path = substr($path, 7);
  }

  return url('assets/' . $path);
}

function redirect($path)
{
  if (preg_match('/^https?:\/\//i', $path) === 1) {
    $target = $path;
  } elseif (substr($path, 0, 1) === '/') {
    $target = $path;
  } else {
    $target = url($path);
  }

  header('Location: ' . $target);
  exit;
}

function redirectToLogin($intendedPath = '')
{
  if ($intendedPath !== '') {
    $_SESSION['intended_url'] = $intendedPath;
  }

  flash('info', 'Silakan masuk', 'Kamu perlu masuk terlebih dahulu untuk melanjutkan.');
  redirect('pages/auth/login.php');
}

function isPost()
{
  return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function requirePost($fallback = 'index.php')
{
  if (!isPost()) {
    redirect($fallback);
  }
}

function csrfToken()
{
  if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
  }

  return $_SESSION['csrf_token'];
}

function csrfField()
{
  return '<input type="hidden" name="csrf_token" value="' . e(csrfToken()) . '">';
}

function requireCsrf($fallback = 'index.php')
{
  $sessionToken = $_SESSION['csrf_token'] ?? '';
  $requestToken = $_POST['csrf_token'] ?? '';

  if ($sessionToken === '' || !hash_equals($sessionToken, (string) $requestToken)) {
    flash('error', 'Sesi tidak valid', 'Muat ulang halaman lalu coba lagi.');
    redirect($fallback);
  }
}

function requestString($key, $default = '')
{
  $value = $_POST[$key] ?? $_GET[$key] ?? $default;

  return is_string($value) ? trim($value) : $default;
}

function requestInt($key, $default = 0)
{
  $value = $_POST[$key] ?? $_GET[$key] ?? $default;

  return is_numeric($value) ? (int) $value : $default;
}

function flash($type, $title, $message = '')
{
  $_SESSION['flash'] = [
    'type' => $type,
    'title' => $title,
    'message' => $message,
  ];
}

function pullFlash()
{
  if (!isset($_SESSION['flash'])) {
    return null;
  }

  $flash = $_SESSION['flash'];
  unset($_SESSION['flash']);

  return is_array($flash) ? $flash : null;
}
function setFormState($errors, $oldInput = [])
{
  $_SESSION['form_errors'] = $errors;
  $_SESSION['old_input'] = $oldInput;
}

function pullErrors()
{
  $errors = $_SESSION['form_errors'] ?? [];
  unset($_SESSION['form_errors']);

  return is_array($errors) ? $errors : [];
}

function pullOldInput()
{
  $oldInput = $_SESSION['old_input'] ?? [];
  unset($_SESSION['old_input']);

  return is_array($oldInput) ? $oldInput : [];
}

function oldValue($oldInput, $key, $default = '')
{
  return array_key_exists($key, $oldInput) ? $oldInput[$key] : $default;
}

function formatRupiah($amount)
{
  return 'Rp ' . number_format((float) $amount, 0, ',', '.');
}

function formatDuration($minutes)
{
  if ($minutes < 60) {
    return $minutes . ' menit';
  }

  $hours = floor($minutes / 60);
  $rest = $minutes % 60;

  return $rest === 0 ? $hours . ' jam' : $hours . ' jam ' . $rest . ' menit';
}

function formatDateId($date, $withDay = true)
{
  if ($date === null || $date === '') {
    return '-';
  }

  $timestamp = strtotime($date);

  if ($timestamp === false) {
    return $date;
  }

  $days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
  $months = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

  $label = $days[(int) date('w', $timestamp)] . ', ' . date('j', $timestamp) . ' ' . $months[(int) date('n', $timestamp)] . ' ' . date('Y', $timestamp);

  return $withDay ? $label : substr($label, strpos($label, ',') + 2);
}

function formatDateTimeId($dateTime)
{
  if ($dateTime === null || $dateTime === '') {
    return '-';
  }

  return formatDateId(substr($dateTime, 0, 10)) . ' • ' . substr($dateTime, 11, 5);
}

function formatTime($time)
{
  return $time === null || $time === '' ? '-' : substr($time, 0, 5);
}

function timeToMinutes($time)
{
  $parts = explode(':', $time);
  $hour = isset($parts[0]) ? (int) $parts[0] : 0;
  $minute = isset($parts[1]) ? (int) $parts[1] : 0;

  return ($hour * 60) + $minute;
}

function minutesToTime($minutes)
{
  return sprintf('%02d:%02d', floor($minutes / 60), $minutes % 60);
}

function calculateEndTime($startTime, $durationMinutes)
{
  return minutesToTime(timeToMinutes($startTime) + $durationMinutes);
}

function isValidPhone($phone)
{
  $digits = preg_replace('/\D+/', '', $phone);

  if (substr($digits, 0, 2) === '62') {
    $digits = '0' . substr($digits, 2);
  }

  return preg_match('/^08[0-9]{8,12}$/', $digits) === 1;
}

function isValidDate($date)
{
  $parsed = DateTime::createFromFormat('Y-m-d', $date);

  return $parsed !== false && $parsed->format('Y-m-d') === $date;
}

function initials($name)
{
  $parts = preg_split('/\s+/', trim($name));
  $letters = '';

  if (is_array($parts)) {
    foreach (array_slice($parts, 0, 2) as $part) {
      $letters .= strtoupper(substr($part, 0, 1));
    }
  }

  return $letters === '' ? 'BB' : $letters;
}

function bookingStatusLabel($status)
{
  $labels = [
    'pending' => 'Menunggu',
    'confirmed' => 'Terkonfirmasi',
    'ongoing' => 'Berlangsung',
    'completed' => 'Selesai',
    'cancelled' => 'Dibatalkan',
  ];

  return $labels[$status] ?? ucfirst($status);
}

function bookingStatusClass($status)
{
  if ($status === 'completed') {
    return 'badge badge-info';
  }

  if ($status === 'cancelled') {
    return 'badge badge-danger';
  }

  if ($status === 'pending') {
    return 'badge badge-warning';
  }

  return 'badge badge-success';
}

function paymentStatusLabel($status)
{
  $labels = [
    'unpaid' => 'Belum dibayar',
    'paid' => 'Lunas',
    'refunded' => 'Dikembalikan',
  ];

  return $labels[$status] ?? ucfirst($status);
}

function paymentStatusClass($status)
{
  if ($status === 'paid') {
    return 'badge badge-success';
  }

  if ($status === 'refunded') {
    return 'badge badge-info';
  }

  return 'badge badge-warning';
}

function roleLabel($role)
{
  return $role === 'admin' ? 'Administrator' : 'Customer';
}

function activeNav($current, $expected)
{
  return $current === $expected ? 'active' : '';
}


function icon($name, $class = '')
{
  $paths = [
    'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
    'close' => '<path d="M6 6l12 12M18 6L6 18"/>',
    'arrow-right' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
    'arrow-left' => '<path d="M19 12H5M11 18l-6-6 6-6"/>',
    'chevron-down' => '<path d="M6 9l6 6 6-6"/>',
    'chevron-right' => '<path d="M9 6l6 6-6 6"/>',
    'external-link' => '<path d="M14 4h6v6"/><path d="M20 4l-9 9"/><path d="M18 14v5a1 1 0 01-1 1H5a1 1 0 01-1-1V7a1 1 0 011-1h5"/>',
    'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/>',
    'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
    'user' => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/>',
    'users' => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 21c0-3.5 2.9-6 6.5-6s6.5 2.5 6.5 6"/><path d="M16 5.5a3.5 3.5 0 010 6.5M17.5 15.2c2.4.7 4 2.8 4 5.8"/>',
    'scissors' => '<circle cx="6" cy="6" r="2.5"/><circle cx="6" cy="18" r="2.5"/><path d="M8 7.5L20 19M8 16.5L20 5"/>',
    'home' => '<path d="M3 11l9-8 9 8"/><path d="M5 10v10h14V10"/><path d="M9 20v-6h6v6"/>',
    'map-pin' => '<path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1116 0z"/><circle cx="12" cy="10" r="2.5"/>',
    'phone' => '<path d="M22 16.9v3a2 2 0 01-2.2 2 19.8 19.8 0 01-8.6-3.1 19.5 19.5 0 01-6-6A19.8 19.8 0 012.1 4.2 2 2 0 014.1 2h3a2 2 0 012 1.7c.1 1 .4 2 .7 2.9a2 2 0 01-.5 2.1L8 10a16 16 0 006 6l1.3-1.3a2 2 0 012.1-.5c.9.3 1.9.6 2.9.7a2 2 0 011.7 2z"/>',
    'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>',
    'star' => '<path d="M12 3l2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-3-5.6 3 1.1-6.2L3 9.6l6.2-.9L12 3z"/>',
    'shield' => '<path d="M12 3l8 3v6c0 5-3.4 8-8 9-4.6-1-8-4-8-9V6l8-3z"/><path d="M9 12l2 2 4-4"/>',
    'settings' => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 00.3 1.9l.1.1-2.8 2.8-.1-.1a1.7 1.7 0 00-1.9-.3 1.7 1.7 0 00-1 1.6v.2h-4v-.2a1.7 1.7 0 00-1-1.6 1.7 1.7 0 00-1.9.3l-.1.1L4.2 17l.1-.1a1.7 1.7 0 00.3-1.9 1.7 1.7 0 00-1.6-1H2.8v-4H3a1.7 1.7 0 001.6-1 1.7 1.7 0 00-.3-1.9L4.2 7 7 4.2l.1.1A1.7 1.7 0 009 4.6a1.7 1.7 0 001-1.6v-.2h4V3a1.7 1.7 0 001 1.6 1.7 1.7 0 001.9-.3l.1-.1L19.8 7l-.1.1a1.7 1.7 0 00-.3 1.9 1.7 1.7 0 001.6 1h.2v4H21a1.7 1.7 0 00-1.6 1z"/>',
    'credit-card' => '<rect x="2.5" y="5" width="19" height="14" rx="2"/><path d="M2.5 10h19M6 15h4"/>',
    'chart' => '<path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/>',
    'logout' => '<path d="M9 4H4v16h5M15 8l4 4-4 4M19 12H9"/>',
    'trash' => '<path d="M4 7h16M9 7V4h6v3M7 7l1 14h8l1-14M10 11v6M14 11v6"/>',
    'edit' => '<path d="M4 20h4l10-10-4-4L4 16v4z"/><path d="M13.5 6.5l4 4"/>',
    'plus' => '<path d="M12 5v14M5 12h14"/>',
    'check' => '<path d="M4 12l5 5L20 6"/>',
    'x' => '<path d="M6 6l12 12M18 6L6 18"/>',
    'search' => '<circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/>',
    'grid' => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
    'sparkles' => '<path d="M12 3l1.5 4.5L18 9l-4.5 1.5L12 15l-1.5-4.5L6 9l4.5-1.5L12 3zM19 15l.8 2.2L22 18l-2.2.8L19 21l-.8-2.2L16 18l2.2-.8L19 15zM5 14l.6 1.6L7 16l-1.4.4L5 18l-.6-1.6L3 16l1.4-.4L5 14z"/>',
    'quote' => '<path d="M8 11H4a1 1 0 01-1-1V7a1 1 0 011-1h4a1 1 0 011 1v5c0 3-2 5-5 6M21 11h-4a1 1 0 01-1-1V7a1 1 0 011-1h4a1 1 0 011 1v5c0 3-2 5-5 6"/>',
    'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.5 6.5h.01"/>',
  ];

  $path = isset($paths[$name]) ? $paths[$name] : $paths['sparkles'];

  return '<svg class="icon ' . e($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $path . '</svg>';
}
