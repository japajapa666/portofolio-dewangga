<?php
declare(strict_types=1);

date_default_timezone_set('Asia/Jakarta');

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }

$storageDir = __DIR__ . DIRECTORY_SEPARATOR . 'storage';
$storageFile = $storageDir . DIRECTORY_SEPARATOR . 'portfolio.json';
$default = [
  'name' => 'Nama Kamu',
  'role' => 'Software Quality Assurance',
  'bio' => 'Saya software quality assurance yang senang membedah alur, menemukan celah, dan membantu tim mengirim produk digital dengan lebih yakin.',
  'about' => 'Berangkat dari dunia backend dan cybersecurity, saya menemukan bahwa produk yang baik bukan cuma soal bisa berjalan—tetapi juga soal dapat dipercaya.',
  'email' => 'example@email.com',
  'linkedin' => '#', 'github' => '#', 'instagram' => '#', 'photo' => ''
];

function respond(array $payload, int $status = 200): never {
  http_response_code($status);
  echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
  exit;
}

function ensureSession(): void {
  if (session_status() !== PHP_SESSION_ACTIVE) session_start();
}

$adminPassword = getenv('PORTFOLIO_ADMIN_PASSWORD') ?: 'admin123';
$action = $_GET['action'] ?? '';

function readVisits(string $file): array {
  if (!file_exists($file)) return [];
  $visits = json_decode((string) file_get_contents($file), true);
  return is_array($visits) ? $visits : [];
}

$visitsFile = $storageDir . DIRECTORY_SEPARATOR . 'visits.json';
if (!file_exists($visitsFile)) file_put_contents($visitsFile, "[]");
$messagesFile = $storageDir . DIRECTORY_SEPARATOR . 'messages.json';
if (!file_exists($messagesFile)) @file_put_contents($messagesFile, "[]");

if ($action === 'contact') {
  $rawMessage = (string) file_get_contents('php://input');
  $message = json_decode(preg_replace('/^\xEF\xBB\xBF/', '', $rawMessage) ?? $rawMessage, true);
  if (!is_array($message)) respond(['ok' => false, 'message' => 'Data pesan tidak valid.'], 400);
  if (trim((string) ($message['website'] ?? '')) !== '') respond(['ok' => true, 'message' => 'Pesan diterima.']);
  $name = trim((string) ($message['name'] ?? ''));
  $email = trim((string) ($message['email'] ?? ''));
  $text = trim((string) ($message['message'] ?? ''));
  if ($name === '' || strlen($name) > 80 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 160 || $text === '' || strlen($text) > 2000) {
    respond(['ok' => false, 'message' => 'Mohon isi nama, email, dan pesan dengan benar.'], 422);
  }
  $messages = json_decode((string) file_get_contents($messagesFile), true);
  $messages = is_array($messages) ? $messages : [];
  $ipHash = hash('sha256', (string) ($_SERVER['REMOTE_ADDR'] ?? 'unknown') . __DIR__);
  $recent = array_filter($messages, fn($item) => ($item['ip_hash'] ?? '') === $ipHash && strtotime((string) ($item['created_at'] ?? '')) > time() - 60);
  if ($recent) respond(['ok' => false, 'message' => 'Tunggu sebentar sebelum mengirim pesan lagi.'], 429);
  $messages[] = [
    'id' => bin2hex(random_bytes(8)),
    'name' => $name,
    'email' => $email,
    'message' => $text,
    'created_at' => date('c'),
    'ip_hash' => $ipHash,
    'user_agent' => substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 500)
  ];
  $cutoff = time() - (90 * 24 * 60 * 60);
  $messages = array_values(array_filter($messages, fn($item) => strtotime((string) ($item['created_at'] ?? '')) === false || strtotime((string) ($item['created_at'] ?? '')) >= $cutoff));
  $messages = array_slice($messages, -200);
  if (file_put_contents($messagesFile, json_encode($messages, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), LOCK_EX) === false) {
    respond(['ok' => false, 'message' => 'Pesan belum bisa disimpan. Periksa izin folder storage.'], 500);
  }
  respond(['ok' => true, 'message' => 'Pesan berhasil dikirim. Terima kasih!']);
}

if ($action === 'visit') {
  $rawVisit = (string) file_get_contents('php://input');
  $visit = json_decode(preg_replace('/^\xEF\xBB\xBF/', '', $rawVisit) ?? $rawVisit, true);
  if (!is_array($visit)) respond(['ok' => false, 'message' => 'Visit payload tidak valid.'], 400);
  $now = time();
  $started = isset($visit['started_at']) ? (int) $visit['started_at'] : $now;
  $record = [
    'id' => bin2hex(random_bytes(8)),
    'visitor_name' => trim((string) ($visit['visitor_name'] ?? 'Anonymous')) ?: 'Anonymous',
    'gender' => null,
    'page' => trim((string) ($visit['page'] ?? 'home')) ?: 'home',
    'started_at' => date('c', $started > 0 ? $started : $now),
    'ended_at' => date('c', $now),
    'duration_seconds' => max(0, min(86400, (int) ($visit['duration_seconds'] ?? ($now - $started)))),
    'referrer' => substr(trim((string) ($_SERVER['HTTP_REFERER'] ?? $visit['referrer'] ?? 'Direct')), 0, 500),
    'user_agent' => substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 500),
    'ip_hash' => hash('sha256', (string) ($_SERVER['REMOTE_ADDR'] ?? 'unknown') . __DIR__),
    'screen' => substr(trim((string) ($visit['screen'] ?? 'unknown')), 0, 40),
    'language' => substr(trim((string) ($visit['language'] ?? 'unknown')), 0, 40)
  ];
  $visits = readVisits($visitsFile);
  $visits[] = $record;
  $cutoff = time() - (90 * 24 * 60 * 60);
  $visits = array_values(array_filter($visits, function (array $item) use ($cutoff): bool {
    $time = strtotime((string) ($item['started_at'] ?? ''));
    return $time === false || $time >= $cutoff;
  }));
  $visits = array_slice($visits, -500);
  file_put_contents($visitsFile, json_encode($visits, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), LOCK_EX);
  respond(['ok' => true]);
}

if ($action === 'messages') {
  ensureSession();
  if (empty($_SESSION['portfolio_admin'])) respond(['ok' => false, 'message' => 'Login admin diperlukan.'], 401);
  $messages = json_decode((string) file_get_contents($messagesFile), true);
  $messages = is_array($messages) ? array_reverse($messages) : [];
  $messages = array_map(fn($item) => [
    'name' => $item['name'] ?? 'Anonymous',
    'email' => $item['email'] ?? '',
    'message' => $item['message'] ?? '',
    'created_at' => $item['created_at'] ?? ''
  ], array_slice($messages, 0, 100));
  respond(['ok' => true, 'messages' => $messages]);
}

if ($action === 'stats') {
  ensureSession();
  if (empty($_SESSION['portfolio_admin'])) respond(['ok' => false, 'message' => 'Login admin diperlukan.'], 401);
  $visits = array_reverse(readVisits($visitsFile));
  $byPage = [];
  foreach ($visits as $visit) $byPage[$visit['page']] = ($byPage[$visit['page']] ?? 0) + 1;
  $totalDuration = array_sum(array_map(fn($visit) => (int) ($visit['duration_seconds'] ?? 0), $visits));
  respond(['ok' => true, 'summary' => ['total' => count($visits), 'average_duration' => count($visits) ? (int) round($totalDuration / count($visits)) : 0, 'by_page' => $byPage], 'visits' => array_slice($visits, 0, 100)]);
}

if ($action === 'me') {
  ensureSession();
  respond(['ok' => true, 'authenticated' => !empty($_SESSION['portfolio_admin'])]);
}

if ($action === 'login') {
  ensureSession();
  $rawLogin = (string) file_get_contents('php://input');
  $login = json_decode(preg_replace('/^\xEF\xBB\xBF/', '', $rawLogin) ?? $rawLogin, true);
  if (!is_array($login) || !isset($login['password']) || !hash_equals($adminPassword, (string) $login['password'])) {
    respond(['ok' => false, 'message' => 'Password admin salah.'], 401);
  }
  session_regenerate_id(true);
  $_SESSION['portfolio_admin'] = true;
  respond(['ok' => true, 'message' => 'Login admin berhasil.']);
}

if ($action === 'logout') {
  ensureSession();
  $_SESSION = [];
  if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
  }
  session_destroy();
  respond(['ok' => true]);
}

if (!is_dir($storageDir)) mkdir($storageDir, 0755, true);
if (!file_exists($storageFile)) file_put_contents($storageFile, json_encode($default, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
  $data = json_decode((string) file_get_contents($storageFile), true) ?: $default;
  respond(['ok' => true, 'data' => array_merge($default, $data)]);
}

ensureSession();
if (empty($_SESSION['portfolio_admin'])) {
  respond(['ok' => false, 'message' => 'Login admin diperlukan untuk mengubah portfolio.'], 401);
}

$rawBody = (string) file_get_contents('php://input');
$rawBody = preg_replace('/^\xEF\xBB\xBF/', '', $rawBody) ?? $rawBody;
$body = json_decode($rawBody, true);
if (!is_array($body)) respond(['ok' => false, 'message' => 'Payload JSON tidak valid.'], 400);

$allowed = array_keys($default);
$current = json_decode((string) file_get_contents($storageFile), true) ?: $default;
$next = array_merge($default, $current);
foreach ($allowed as $key) {
  if (array_key_exists($key, $body) && is_string($body[$key])) $next[$key] = trim($body[$key]);
}
if (file_put_contents($storageFile, json_encode($next, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), LOCK_EX) === false) {
  respond(['ok' => false, 'message' => 'Storage portfolio tidak bisa ditulis.'], 500);
}
respond(['ok' => true, 'data' => $next, 'message' => 'Portfolio berhasil disimpan di server.']);
