<?php
require_once __DIR__ . '/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = (int)($_POST['id'] ?? 0);
$data = [
    'passenger_name' => clean_input($_POST['passenger_name'] ?? ''),
    'flight_number' => clean_input($_POST['flight_number'] ?? ''),
    'origin' => clean_input($_POST['origin'] ?? ''),
    'destination' => clean_input($_POST['destination'] ?? ''),
    'departure_date' => $_POST['departure_date'] ?? '',
    'seat_class' => clean_input($_POST['seat_class'] ?? ''),
    'price' => $_POST['price'] ?? '0',
];

$errors = validateBooking($data);

if ($id <= 0 || !empty($errors)) {
    flash('error', 'Data tidak valid. ' . implode(' ', $errors));
    header('Location: edit.php?id=' . $id);
    exit;
}

try {
    $stmt = $pdo->prepare("UPDATE bookings SET passenger_name=?, flight_number=?, origin=?, destination=?, departure_date=?, seat_class=?, price=?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
    $stmt->execute([
        $data['passenger_name'],
        $data['flight_number'],
        $data['origin'],
        $data['destination'],
        $data['departure_date'],
        $data['seat_class'],
        number_format((float)$data['price'],2,'.',''),
        $id
    ]);
    flash('success', 'Booking berhasil diupdate.');
    header('Location: index.php');
    exit;
} catch (Exception $e) {
    file_put_contents(__DIR__ . '/logs/error.log', date('c') . " Update error: " . $e->getMessage() . PHP_EOL, FILE_APPEND);
    flash('error', 'Gagal update. Silakan coba lagi nanti.');
    header('Location: edit.php?id=' . $id);
    exit;
}
