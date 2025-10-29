<?php
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/header.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    flash('error', 'ID tidak valid.');
    header('Location: index.php');
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT * FROM bookings WHERE id = ?");
    $stmt->execute([$id]);
    $r = $stmt->fetch();
    if (!$r) {
        flash('error', 'Data tidak ditemukan.');
        header('Location: index.php');
        exit;
    }
} catch (Exception $e) {
    file_put_contents(__DIR__ . '/logs/error.log', date('c') . " Detail error: " . $e->getMessage() . PHP_EOL, FILE_APPEND);
    flash('error', 'Gagal mengambil detail.');
    header('Location: index.php');
    exit;
}
?>

<h3>Detail Booking</h3>
<table class="table">
  <tr><th>Kode</th><td><?= e($r['booking_code']) ?></td></tr>
  <tr><th>Nama</th><td><?= e($r['passenger_name']) ?></td></tr>
  <tr><th>Penerbangan</th><td><?= e($r['flight_number']) ?></td></tr>
  <tr><th>Rute</th><td><?= e($r['origin']) ?> → <?= e($r['destination']) ?></td></tr>
  <tr><th>Keberangkatan</th><td><?= e($r['departure_date']) ?></td></tr>
  <tr><th>Kelas</th><td><?= e($r['seat_class']) ?></td></tr>
  <tr><th>Harga</th><td><?= number_format((float)$r['price'],2) ?></td></tr>
  <tr><th>Dibuat</th><td><?= e($r['created_at']) ?></td></tr>
  <tr><th>Terakhir diupdate</th><td><?= e($r['updated_at']) ?></td></tr>
</table>
<a href="edit.php?id=<?= $r['id'] ?>" class="btn btn-warning">Edit</a>
<a href="index.php" class="btn btn-secondary">Kembali</a>

<?php require_once __DIR__ . '/footer.php'; ?>
