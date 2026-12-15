<?php
declare(strict_types=1);

// Update these values to match your local XAMPP MySQL setup.
const DB_HOST = '127.0.0.1';
const DB_NAME = 'washonhome';
const DB_USER = 'root';
const DB_PASS = '';
const APP_NAME = 'WashOnHome';
const APP_URL = '/Washonhomeweb2'; // XAMPP project folder under htdocs; update if you rename the folder.

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function db(): PDO
{
    static $pdo;
    if (!$pdo) {
        $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
    return $pdo;
}

function e(?string $value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function url(string $path = ''): string { return rtrim(APP_URL, '/') . '/' . ltrim($path, '/'); }
function money(int|float|string $amount): string { return 'Rp ' . number_format((float)$amount, 0, ',', '.'); }
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function verify_csrf(): void
{
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(400); exit('Permintaan tidak valid. Muat ulang halaman lalu coba lagi.');
    }
}
function flash(string $message, string $type = 'success'): void { $_SESSION['flash'] = [$message, $type]; }
function go(string $path): never { header('Location: ' . url($path)); exit; }
function track(string $event, ?int $partnerId = null, array $metadata = []): void
{
    try {
        $stmt = db()->prepare('INSERT INTO analytics_events (event_name, partner_id, session_key, metadata, created_at) VALUES (?, ?, ?, ?, NOW())');
        $stmt->execute([$event, $partnerId, session_id(), json_encode($metadata, JSON_UNESCAPED_UNICODE)]);
    } catch (Throwable $e) { /* Analytics should never block the customer flow. */ }
}
function require_admin(): void
{
    if (empty($_SESSION['admin_id'])) go('admin/login.php');
}
