<?php
// admin/dashboard.php

// ---------------------
// 1) Autentikasi admin
// ---------------------
include_once '../../includes/auth.php';
auth_admin();

// ---------------------
// 2) Koneksi database
// ---------------------
include_once '../../config/koneksi.php';

// ---------------------
// 3) Hitung statistik
// ---------------------
// (Keamanan dasar: hasil COUNT tidak berasal dari input user, jadi aman)
$result_user  = $conn->query("SELECT COUNT(*) AS total FROM users");
$total_user   = $result_user ? (int)$result_user->fetch_assoc()['total'] : 0;

$result_tiket = $conn->query("SELECT COUNT(*) AS total FROM tiket");
$total_tiket  = $result_tiket ? (int)$result_tiket->fetch_assoc()['total'] : 0;

// ----------------------------------
// 4) Siapkan data untuk Chart.js
// ----------------------------------
$chart_query  = $conn->query("SELECT gunung, COUNT(*) AS total FROM tiket GROUP BY gunung");
$chart_labels = [];
$chart_data   = [];
while ($row = $chart_query->fetch_assoc()) {
    $chart_labels[] = $row['gunung'];      // Data dari DB, pastikan field gunung valid
    $chart_data[]   = (int)$row['total'];
}

// ---------------------------------------------------
// 5) Ambil semua tiket + username (JOIN users/tiket)
// ---------------------------------------------------
$tiket_query = $conn->query("
    SELECT t.id, t.nama, t.tanggal, t.gunung, t.jalur, t.status, t.created_at, u.username
    FROM tiket t
    JOIN users u ON t.user_id = u.id
    ORDER BY t.created_at DESC
");

// -------------------------------
// 6) Notifikasi setup (whitelist)
// -------------------------------
$alerts = [
    'deleted'  => ['Tiket berhasil dihapus.', 'success'],
    'notfound' => ['Tiket tidak ditemukan.',        'danger'],
    'invalid'  => ['Permintaan tidak valid.',       'danger'],
    'updated'  => ['Tiket berhasil diproses.',      'success'],
];
$alert = '';
$alert_type = '';
if (!empty($_GET['msg']) && isset($alerts[$_GET['msg']])) {
    list($alert, $alert_type) = $alerts[$_GET['msg']];
    // Keamanan: tidak menampilkan pesan arbitrary dari GET
}

// ---------------------
// 7) Render header
// ---------------------
$title = "Dashboard Admin";
include_once '../../includes/header.php';
?>

<div class="container my-5">
  <div class="mb-4">
    <h2 class="fw-bold text-success mb-3">Dashboard Admin</h2>
    <a href="users.php" class="btn btn-outline-success mb-3">Kelola Pengguna</a>
    <a href="jalur.php" class="btn btn-outline-success mb-3 ms-2">Kelola Jalur Pendakian</a>

    <div class="row g-3">
      <div class="col-md-4">
        <div class="card stat-box bg-success bg-opacity-10 text-success border-0">
          <div class="card-body text-center">
            <div class="fs-1 fw-bold"><?= $total_user ?></div>
            <div class="fs-6">Pengguna</div>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card stat-box bg-success bg-opacity-10 text-success border-0">
          <div class="card-body text-center">
            <div class="fs-1 fw-bold"><?= $total_tiket ?></div>
            <div class="fs-6">Tiket Dipesan</div>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card stat-box bg-success bg-opacity-10 text-success border-0">
          <div class="card-body text-center">
            <canvas id="chartGunung" height="80"></canvas>
            <div class="fs-6 mt-3">Statistik Pendakian per Gunung</div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <?php if ($alert): ?>
    <div class="alert alert-<?= $alert_type ?> py-2 text-center">
      <?= htmlspecialchars($alert, ENT_QUOTES, 'UTF-8') ?>
    </div>
  <?php endif; ?>

  <div class="card mt-4">
    <div class="card-header bg-success bg-opacity-10">
      <h5 class="mb-0 text-success">Daftar Semua Tiket Pendakian</h5>
    </div>
    <div class="card-body table-responsive">
      <table class="table table-striped table-bordered align-middle table-ticket">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Pemesan</th>
            <th>Username</th>
            <th>Tanggal</th>
            <th>Gunung</th>
            <th>Jalur Pendakian</th>
            <th>Status</th>
            <th>Waktu Pesan</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $no = 1; while ($row = $tiket_query->fetch_assoc()): ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= htmlspecialchars($row['nama'],     ENT_QUOTES, 'UTF-8') ?></td>
              <td><?= htmlspecialchars($row['username'], ENT_QUOTES, 'UTF-8') ?></td>
              <td><?= htmlspecialchars($row['tanggal'],  ENT_QUOTES, 'UTF-8') ?></td>
              <td><?= htmlspecialchars($row['gunung'],   ENT_QUOTES, 'UTF-8') ?></td>
              <td><?= htmlspecialchars($row['jalur'],    ENT_QUOTES, 'UTF-8') ?></td>
              <td>
                <?php
                  $s = strtolower($row['status']);
                  if ($s === 'pending' || $s === 'menunggu') {
                      echo '<span class="badge bg-warning text-dark">Menunggu</span>';
                  } elseif ($s === 'disetujui') {
                      echo '<span class="badge bg-success">Disetujui</span>';
                  } elseif ($s === 'dibatalkan') {
                      echo '<span class="badge bg-secondary">Dibatalkan</span>';
                  }
                ?>
              </td>
              <td><?= htmlspecialchars($row['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
              <td>
                <a href="tiket_detail.php?id=<?= (int)$row['id'] ?>"
                   class="btn btn-sm btn-info mb-1">Detail</a>

                <?php if ($s === 'pending' || $s === 'menunggu'): ?>
                  <a href="proses_tiket.php?id=<?= (int)$row['id'] ?>&status=disetujui"
                     class="btn btn-sm btn-success mb-1"
                     onclick="return confirm('Setujui tiket ini?')">Setujui</a>
                  <a href="proses_tiket.php?id=<?= (int)$row['id'] ?>&status=dibatalkan"
                     class="btn btn-sm btn-warning mb-1"
                     onclick="return confirm('Batalkan tiket ini?')">Batalkan</a>
                <?php endif; ?>

                <a href="hapus.php?id=<?= (int)$row['id'] ?>"
                   class="btn btn-sm btn-outline-danger mb-1"
                   onclick="return confirm('Yakin hapus tiket ini?')">Hapus</a>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('chartGunung').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode($chart_labels) ?>,
        datasets: [{
            label: 'Jumlah Tiket',
            data: <?= json_encode($chart_data) ?>,
            backgroundColor: '#66bb6a'
        }]
    },
    options: {
        plugins: { legend: { display: false }},
        scales: { y: { beginAtZero: true, precision: 0 }}
    }
});
</script>

<?php include_once '../../includes/footer.php'; ?>
