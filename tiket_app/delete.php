<?php
require_once __DIR__ . '/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) {
    flash('error', 'ID tidak valid.');
    header('Location: index.php');
    exit;
}

try {
    $stmt = $pdo->prepare("DELETE FROM bookings WHERE id = ?");
    $stmt->execute([$id]);
    flash('success', 'Booking berhasil dihapus.');
    header('Location: index.php');
    exit;
} catch (Exception $e) {
    file_put_contents(__DIR__ . '/logs/error.log', date('c') . " Delete error: " . $e->getMessage() . PHP_EOL, FILE_APPEND);
    flash('error', 'Gagal menghapus booking.');
    header('Location: index.php');
    exit;
}
