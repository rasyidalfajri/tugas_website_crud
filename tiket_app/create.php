<?php
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/header.php';
?>
<h3>Tambah Booking</h3>
<form action="store.php" method="post" class="row g-3">
  <div class="col-md-6">
    <label class="form-label">Nama Penumpang</label>
    <input name="passenger_name" class="form-control" required maxlength="150">
  </div>
  <div class="col-md-3">
    <label class="form-label">Nomor Penerbangan</label>
    <input name="flight_number" class="form-control" required>
  </div>
  <div class="col-md-3">
    <label class="form-label">Kelas</label>
    <select name="seat_class" class="form-select" required>
      <option>Economy</option>
      <option>Business</option>
      <option>First</option>
    </select>
  </div>
  <div class="col-md-3">
    <label class="form-label">Asal</label>
    <input name="origin" class="form-control" required>
  </div>
  <div class="col-md-3">
    <label class="form-label">Tujuan</label>
    <input name="destination" class="form-control" required>
  </div>
  <div class="col-md-4">
    <label class="form-label">Tanggal & Jam Keberangkatan</label>
    <input type="datetime-local" name="departure_date" class="form-control" required>
  </div>
  <div class="col-md-2">
    <label class="form-label">Harga (Rp)</label>
    <input type="number" step="0.01" name="price" class="form-control" required>
  </div>
  <div class="col-12">
    <button class="btn btn-primary">Simpan</button>
    <a href="index.php" class="btn btn-secondary">Batal</a>
  </div>
</form>

<?php require_once __DIR__ . '/footer.php'; ?>
