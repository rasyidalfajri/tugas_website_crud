<?php
// functions.php
require_once __DIR__ . '/config.php';

/**
 * sanitize input untuk DB (trim + strip tags)
 */
function clean_input(string $v): string {
    return trim(strip_tags($v));
}

/**
 * generate booking code unik (simple)
 */
function generateBookingCode(PDO $pdo): string {
    do {
        $code = strtoupper(bin2hex(random_bytes(3))); // 6 hex chars
        $stmt = $pdo->prepare("SELECT id FROM bookings WHERE booking_code = ?");
        $stmt->execute([$code]);
        $exists = $stmt->fetch();
    } while ($exists);
    return $code;
}

/**
 * Validasi data input, kembalikan array errors (empty jika valid)
 */
function validateBooking(array $data): array {
    $errors = [];

    if (empty($data['passenger_name'])) {
        $errors['passenger_name'] = 'Nama penumpang wajib diisi.';
    } elseif (mb_strlen($data['passenger_name']) > 150) {
        $errors['passenger_name'] = 'Nama terlalu panjang (maks 150 karakter).';
    }

    if (empty($data['flight_number'])) {
        $errors['flight_number'] = 'Nomor penerbangan wajib diisi.';
    }

    if (empty($data['origin'])) {
        $errors['origin'] = 'Kota asal wajib diisi.';
    }

    if (empty($data['destination'])) {
        $errors['destination'] = 'Kota tujuan wajib diisi.';
    }

    if (empty($data['departure_date'])) {
        $errors['departure_date'] = 'Tanggal & jam keberangkatan wajib diisi.';
    } else {
        $d = date_create($data['departure_date']);
        if (!$d) $errors['departure_date'] = 'Format tanggal tidak valid.';
    }

    if (empty($data['seat_class']) || !in_array($data['seat_class'], ['Economy','Business','First'], true)) {
        $errors['seat_class'] = 'Kelas kursi tidak valid.';
    }

    if (!isset($data['price']) || !is_numeric($data['price']) || floatval($data['price']) < 0) {
        $errors['price'] = 'Harga harus berupa angka >= 0.';
    }

    return $errors;
}

/**
 * safeEcho untuk output HTML
 */
function e($v) {
    echo htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
