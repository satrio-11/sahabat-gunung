<?php
// modules/tiket/list.php — Daftar Tiket Saya dengan catatan & peningkatan keamanan dasar
// Catatan Keamanan Dasar:
// 1. auth_user(): memastikan hanya user terautentikasi yang dapat mengakses.
// 2. filter_input(): validasi parameter GET 'msg' untuk notifikasi.
// 3. Prepared statements: mencegah SQL Injection pada SELECT tiket.
// 4. htmlspecialchars(): escape semua output dari database untuk mencegah XSS.
// 5. Casting (int) pada ID dan harga untuk memastikan nilai numerik.
// 6. Redirect dan exit segera setelah error untuk mencegah eksekusi lebih lanjut.

include_once '../../includes/auth.php';
auth_user();  // pastikan user sudah login

include_once '../../config/koneksi.php';

// 1) Whitelist notifikasi
$alerts = [
    'deleted' => ['Tiket berhasil dibatalkan.', 'success'],
    'updated' => ['Tiket berhasil diubah.',      'success'],
    'created' => ['Tiket berhasil dipesan.',     'success'],
];
$msg = filter_input(INPUT_GET, 'msg', FILTER_UNSAFE_RAW) ?: '';
if (!isset($alerts[$msg])) {
    $msg = '';
}
$alert = $alert_type = '';
if ($msg !== '') {
    list($alert, $alert_type) = $alerts[$msg];
}

// 2) Judul & header
$title = "Daftar Tiket Saya";
include_once '../../includes/header.php';

// 3) Ambil data tiket milik user login (prepared statement)
$stmt = $conn->prepare("
    SELECT id, nama, tanggal, gunung, jalur, harga, status, created_at
    FROM tiket
    WHERE user_id = ?
    ORDER BY created_at DESC
");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$stmt->close();
?>

<div class="container my-5">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="text-success">Tiket Pendakian Saya</h3>
    <a href="../../index.php" class="btn btn-success">+ Pesan Tiket Baru</a>
  </div>

  <!-- Tampilkan notifikasi jika ada -->
  <?php if ($alert): ?>
    <div class="alert alert-<?= htmlspecialchars($alert_type, ENT_QUOTES, 'UTF-8') ?> py-2 text-center">
      <?= htmlspecialchars($alert,      ENT_QUOTES, 'UTF-8') ?>
    </div>
  <?php endif; ?>

  <div class="card">
    <div class="card-body table-responsive">
      <table class="table table-striped align-middle mb-0">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Tanggal</th>
            <th>Gunung</th>
            <th>Jalur Pendakian</th>
            <th>Harga Tiket</th>
            <th>Status</th>
            <th>Waktu Pesan</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
            <?php
              // Sanitasi & casting
              $id       = (int)$row['id'];
              $nama     = htmlspecialchars($row['nama'],     ENT_QUOTES, 'UTF-8');
              $tanggal  = htmlspecialchars($row['tanggal'],  ENT_QUOTES, 'UTF-8');
              $gunung   = htmlspecialchars($row['gunung'],   ENT_QUOTES, 'UTF-8');
              $jalur    = htmlspecialchars($row['jalur'],    ENT_QUOTES, 'UTF-8');
              $hargaVal = is_numeric($row['harga']) ? (int)$row['harga'] : 0;
              $harga    = $hargaVal > 0 ? 'Rp ' . number_format($hargaVal, 0, ',', '.') : '<span class="text-danger">-</span>';
              $status   = strtolower($row['status']);
              $waktu    = htmlspecialchars($row['created_at'], ENT_QUOTES, 'UTF-8');
            ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= $nama ?></td>
              <td><?= $tanggal ?></td>
              <td><?= $gunung ?></td>
              <td><?= $jalur ?></td>
              <td><?= $harga ?></td>
              <td>
                <?php if ($status === 'pending' || $status === 'menunggu'): ?>
                  <span class="badge bg-warning text-dark">Menunggu</span>
                <?php elseif ($status === 'disetujui'): ?>
                  <span class="badge bg-success">Dipesan</span>
                <?php elseif ($status === 'dibatalkan'): ?>
                  <span class="badge bg-secondary">Dibatalkan</span>
                <?php else: ?>
                  <?= htmlspecialchars($row['status'], ENT_QUOTES, 'UTF-8') ?>
                <?php endif; ?>
              </td>
              <td><?= $waktu ?></td>
              <td>
                <?php if ($status === 'pending' || $status === 'menunggu'): ?>
                  <a href="form.php?id=<?= $id ?>" class="btn btn-outline-primary btn-sm">Edit</a>
                  <a href="batal.php?id=<?= $id ?>"
                     class="btn btn-outline-danger btn-sm"
                     onclick="return confirm('Yakin ingin membatalkan tiket ini?')">
                    Batalkan
                  </a>
                <?php elseif ($status === 'disetujui'): ?>
                  <a href="konfirmasi_tiket.php?id=<?= $id ?>" target="_blank"
                     class="btn btn-success btn-sm">Tiket Masuk</a>
                <?php elseif ($status === 'dibatalkan'): ?>
                  <span class="text-muted">Dibatalkan</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endwhile; ?>

          <?php if ($no === 1): ?>
            <tr>
              <td colspan="9" class="text-center text-muted">Belum ada tiket dipesan.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include_once '../../includes/footer.php'; ?>
