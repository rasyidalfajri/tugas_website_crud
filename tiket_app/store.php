<?php
require_once __DIR__ . '/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: create.php');
    exit;
}

// ambil & sanitasi
$data = [
    'passenger_name' => clean_input($_POST['passenger_name'] ?? ''),
    'flight_number' => clean_input($_POST['flight_number'] ?? ''),
    'origin' => clean_input($_POST['origin'] ?? ''),
    'destination' => clean_input($_POST['destination'] ?? ''),
    'departure_date' => $_POST['departure_date'] ?? '',
    'seat_class' => clean_input($_POST['seat_class'] ?? ''),
    'price' => $_POST['price'] ?? '0',
];

// validasi
$errors = validateBooking($data);

if (!empty($errors)) {
    flash('error', implode(' ', $errors));
    header('Location: create.php');
    exit;
}

// simpan
try {
    $booking_code = generateBookingCode($pdo);
    $stmt = $pdo->prepare("INSERT INTO bookings (booking_code, passenger_name, flight_number, origin, destination, departure_date, seat_class, price) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $booking_code,
        $data['passenger_name'],
        $data['flight_number'],
        $data['origin'],
        $data['destination'],
        $data['departure_date'],
        $data['seat_class'],
        number_format((float)$data['price'],2,'.','')
    ]);
    flash('success', 'Booking berhasil disimpan. Kode: ' . $booking_code);
    header('Location: index.php');
    exit;
} catch (Exception $e) {
    file_put_contents(__DIR__ . '/logs/error.log', date('c') . " Store error: " . $e->getMessage() . PHP_EOL, FILE_APPEND);
    flash('error', 'Gagal menyimpan booking. Silakan coba lagi nanti.');
    header('Location: create.php');
    exit;
}
