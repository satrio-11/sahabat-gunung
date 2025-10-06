<?php
// admin/tiket_detail.php — Detail tiket dengan sanitasi & validasi

// 1) Autentikasi: hanya admin yang boleh mengakses
include_once '../../includes/auth.php';
auth_admin();

// 2) Koneksi database
include_once '../../config/koneksi.php';

// 3) Header keamanan (CSP)
header("Content-Security-Policy: default-src 'self'; style-src 'self' https://cdn.jsdelivr.net; img-src 'self' data:;");

// 4) Ambil & validasi parameter ID
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
if ($id < 1) {
    echo "<div class='container py-5'><div class='alert alert-danger'>ID tiket tidak valid.</div></div>";
    include_once '../../includes/footer.php';
    exit;
}

// 5) Query tiket + data user (prepared statement)
$stmt = $conn->prepare("
    SELECT t.nama, t.tanggal, t.gunung, t.jalur, t.harga, t.status, t.created_at,
           u.username, u.email
    FROM tiket t
    JOIN users u ON t.user_id = u.id
    WHERE t.id = ?
    LIMIT 1
");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();
$stmt->close();

if (!$row) {
    echo "<div class='container py-5'><div class='alert alert-danger'>Tiket tidak ditemukan.</div></div>";
    include_once '../../includes/footer.php';
    exit;
}

// 6) Sanitasi dan fallback harga
$harga = is_numeric($row['harga']) ? (int)$row['harga'] : 0;

// 7) Render header
$title = "Detail Tiket Pendakian";
include_once '../../includes/header.php';
?>
<div class="container my-5">
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="card shadow border-0">
        <div class="card-header bg-success bg-opacity-10 border-bottom-0">
          <h4 class="mb-0 text-success fw-bold">Detail Tiket Pendakian</h4>
        </div>
        <div class="card-body">
          <table class="table table-borderless mb-0">
            <tr>
              <th width="200" class="text-end">Nama Pemesan</th>
              <td><?= htmlspecialchars($row['nama'], ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
            <tr>
              <th class="text-end">Username</th>
              <td><?= htmlspecialchars($row['username'], ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
            <tr>
              <th class="text-end">Email</th>
              <td><?= htmlspecialchars($row['email'], ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
            <tr>
              <th class="text-end">Gunung</th>
              <td><?= htmlspecialchars($row['gunung'], ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
            <tr>
              <th class="text-end">Jalur Pendakian</th>
              <td><?= htmlspecialchars($row['jalur'], ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
            <tr>
              <th class="text-end">Tanggal Pendakian</th>
              <td><?= htmlspecialchars($row['tanggal'], ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
            <tr>
              <th class="text-end">Harga Tiket</th>
              <td>
                <?= $harga > 0
                    ? 'Rp ' . number_format($harga, 0, ',', '.')
                    : '<span class="text-danger">-</span>'
                ?>
              </td>
            </tr>
            <tr>
              <th class="text-end">Status</th>
              <td>
                <?php
                  $s = strtolower($row['status']);
                  if ($s === 'pending' || $s === 'menunggu') {
                      echo '<span class="badge bg-warning text-dark">Menunggu</span>';
                  } elseif ($s === 'disetujui') {
                      echo '<span class="badge bg-success">Disetujui</span>';
                  } elseif ($s === 'dibatalkan') {
                      echo '<span class="badge bg-secondary">Dibatalkan</span>';
                  } else {
                      echo htmlspecialchars($row['status'], ENT_QUOTES, 'UTF-8');
                  }
                ?>
              </td>
            </tr>
            <tr>
              <th class="text-end">Waktu Pesan</th>
              <td><?= htmlspecialchars($row['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
          </table>
          <div class="mt-4 text-end">
            <a href="dashboard.php" class="btn btn-outline-success">Kembali ke Dashboard</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php
/* 
  Keamanan Dasar:
  - filter_input(): validasi ID tiket.
  - Prepared statement: cegah SQL Injection.
  - htmlspecialchars(): escape semua output.
  - Whitelist status badge.
  - CSP header: batasi sumber content.
  - Fallback harga numeric untuk keamanan.
*/
?>
