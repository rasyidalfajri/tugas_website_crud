<?php
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/header.php';

$perPage = 5;
$page = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $perPage;

$search = isset($_GET['q']) ? trim($_GET['q']) : '';

// Count total
try {
    if ($search !== '') {
        $countStmt = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE passenger_name LIKE ?");
        $countStmt->execute(["%$search%"]);
    } else {
        $countStmt = $pdo->query("SELECT COUNT(*) FROM bookings");
    }
    $total = (int)$countStmt->fetchColumn();
} catch (Exception $e) {
    file_put_contents(__DIR__ . '/logs/error.log', date('c') . " Index count error: " . $e->getMessage() . PHP_EOL, FILE_APPEND);
    $total = 0;
    flash('error', 'Gagal mengambil data. Silakan coba lagi nanti.');
}

$pages = max(1, (int)ceil($total / $perPage));

// Fetch rows
try {
    if ($search !== '') {
        $stmt = $pdo->prepare("SELECT id, booking_code, passenger_name, flight_number, origin, destination, departure_date, seat_class, price, created_at FROM bookings WHERE passenger_name LIKE ? ORDER BY created_at DESC LIMIT ? OFFSET ?");
        $stmt->bindValue(1, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(2, $perPage, PDO::PARAM_INT);
        $stmt->bindValue(3, $offset, PDO::PARAM_INT);
        $stmt->execute();
    } else {
        $stmt = $pdo->prepare("SELECT id, booking_code, passenger_name, flight_number, origin, destination, departure_date, seat_class, price, created_at FROM bookings ORDER BY created_at DESC LIMIT ? OFFSET ?");
        $stmt->bindValue(1, $perPage, PDO::PARAM_INT);
        $stmt->bindValue(2, $offset, PDO::PARAM_INT);
        $stmt->execute();
    }
    $rows = $stmt->fetchAll();
} catch (Exception $e) {
    file_put_contents(__DIR__ . '/logs/error.log', date('c') . " Index fetch error: " . $e->getMessage() . PHP_EOL, FILE_APPEND);
    $rows = [];
    flash('error', 'Gagal mengambil daftar booking.');
}
?>

<?php if ($msg = flash('success')): ?>
  <div class="alert alert-success"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>
<?php if ($msg = flash('error')): ?>
  <div class="alert alert-danger"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<div class="card mb-3">
  <div class="card-body">
    <form class="row g-2" method="get">
      <div class="col-auto">
        <input type="text" name="q" class="form-control" placeholder="Cari nama penumpang..." value="<?= htmlspecialchars($search) ?>">
      </div>
      <div class="col-auto">
        <button class="btn btn-primary">Cari</button>
        <a href="index.php" class="btn btn-outline-secondary">Reset</a>
      </div>
    </form>
  </div>
</div>

<div class="table-responsive mb-3">
  <table class="table table-striped table-bordered">
    <thead>
      <tr>
        <th>#</th>
        <th>Kode</th>
        <th>Nama Penumpang</th>
        <th>Penerbangan</th>
        <th>Rute</th>
        <th>Keberangkatan</th>
        <th>Kelas</th>
        <th>Harga</th>
        <th>Dibuat</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($rows)): ?>
        <tr><td colspan="10" class="text-center">Tidak ada data.</td></tr>
      <?php else: ?>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td><?= e($r['id']) ?></td>
            <td><?= e($r['booking_code']) ?></td>
            <td><?= e($r['passenger_name']) ?></td>
            <td><?= e($r['flight_number']) ?></td>
            <td><?= e($r['origin']) ?> → <?= e($r['destination']) ?></td>
            <td><?= e($r['departure_date']) ?></td>
            <td><?= e($r['seat_class']) ?></td>
            <td><?= number_format((float)$r['price'],2) ?></td>
            <td><?= e($r['created_at']) ?></td>
            <td>
              <a class="btn btn-sm btn-info" href="detail.php?id=<?= $r['id'] ?>">Lihat</a>
              <a class="btn btn-sm btn-warning" href="edit.php?id=<?= $r['id'] ?>">Edit</a>
              <form method="post" action="delete.php" style="display:inline" onsubmit="return confirm('Hapus booking ini?');">
                <input type="hidden" name="id" value="<?= $r['id'] ?>">
                <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<!-- Pagination -->
<nav>
  <ul class="pagination">
    <?php for ($p=1;$p<=$pages;$p++): ?>
      <li class="page-item <?= $p === $page ? 'active' : '' ?>">
        <a class="page-link" href="?<?= http_build_query(['q'=>$search,'page'=>$p]) ?>"><?= $p ?></a>
      </li>
    <?php endfor; ?>
  </ul>
</nav>

<?php require_once __DIR__ . '/footer.php'; ?>
