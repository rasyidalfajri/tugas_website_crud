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
    file_put_contents(__DIR__ . '/logs/error.log', date('c') . " Edit fetch error: " . $e->getMessage() . PHP_EOL, FILE_APPEND);
    flash('error', 'Gagal mengambil data.');
    header('Location: index.php');
    exit;
}
?>

<h3>Edit Booking</h3>
<form action="update.php" method="post" class="row g-3">
  <input type="hidden" name="id" value="<?= e($r['id']) ?>">
  <div class="col-md-6">
    <label class="form-label">Nama Penumpang</label>
    <input name="passenger_name" class="form-control" required maxlength="150" value="<?= e($r['passenger_name']) ?>">
  </div>
  <div class="col-md-3">
    <label class="form-label">Nomor Penerbangan</label>
    <input name="flight_number" class="form-control" required value="<?= e($r['flight_number']) ?>">
  </div>
  <div class="col-md-3">
    <label class="form-label">Kelas</label>
    <select name="seat_class" class="form-select" required>
      <?php foreach(['Economy','Business','First'] as $c): ?>
        <option <?= $r['seat_class'] === $c ? 'selected' : '' ?>><?= $c ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-3">
    <label class="form-label">Asal</label>
    <input name="origin" class="form-control" required value="<?= e($r['origin']) ?>">
  </div>
  <div class="col-md-3">
    <label class="form-label">Tujuan</label>
    <input name="destination" class="form-control" required value="<?= e($r['destination']) ?>">
  </div>
  <div class="col-md-4">
    <label class="form-label">Tanggal & Jam Keberangkatan</label>
    <?php
      // convert to input datetime-local format
      $dt = (new DateTime($r['departure_date']))->format('Y-m-d\TH:i');
    ?>
    <input type="datetime-local" name="departure_date" class="form-control" required value="<?= e($dt) ?>">
  </div>
  <div class="col-md-2">
    <label class="form-label">Harga (Rp)</label>
    <input type="number" step="0.01" name="price" class="form-control" required value="<?= e($r['price']) ?>">
  </div>
  <div class="col-12">
    <button class="btn btn-primary">Update</button>
    <a href="index.php" class="btn btn-secondary">Batal</a>
  </div>
</form>

<?php require_once __DIR__ . '/footer.php'; ?>
