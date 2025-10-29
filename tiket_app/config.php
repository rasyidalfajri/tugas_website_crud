<?php
// config.php
declare(strict_types=1);

session_start();

// DB config
$dbHost = '127.0.0.1';
$dbName = 'tiket_db';
$dbUser = 'root';
$dbPass = ''; // sesuaikan

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO("mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4", $dbUser, $dbPass, $options);
} catch (PDOException $e) {
    // Log internal error and show friendly message
    if (!is_dir(__DIR__ . '/logs')) mkdir(__DIR__ . '/logs', 0755, true);
    file_put_contents(__DIR__ . '/logs/error.log', date('c') . " DB connect error: " . $e->getMessage() . PHP_EOL, FILE_APPEND);
    http_response_code(500);
    echo "Terjadi kesalahan pada server. Silakan coba lagi nanti.";
    exit;
}

// helper: flash messages
function flash(string $key, $value = null) {
    if ($value === null) {
        $v = $_SESSION['flash'][$key] ?? null;
        unset($_SESSION['flash'][$key]);
        return $v;
    }
    $_SESSION['flash'][$key] = $value;
}
