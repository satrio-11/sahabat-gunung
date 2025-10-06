<?php
// modules/tiket/konfirmasi_tiket.php — Konfirmasi Tiket Pendakian
// Catatan Keamanan Dasar:
// 1. auth_user(): hanya user terautentikasi yang dapat mengakses halaman ini.
// 2. filter_input(): sanitasi parameter GET 'id' untuk memastikan integer.
// 3. Prepared statements: mencegah SQL Injection pada SELECT tiket.
// 4. htmlspecialchars(): escape semua output dari database untuk mencegah XSS.
// 5. Casting (int) pada ID dan harga untuk memastikan nilai numerik.
// 6. Redirect dan exit segera setelah error untuk mencegah eksekusi lebih lanjut.

include_once '../../includes/auth.php';
auth_user();  // Pastikan user sudah login

include_once '../../config/koneksi.php';
include_once '../../includes/header.php';

// 1) Validasi dan sanitasi parameter ID tiket
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
if ($id < 1) {
    echo "<div class='container py-5'><div class='alert alert-danger'>ID tiket tidak valid.</div></div>";
    include_once '../../includes/footer.php';
    exit;
}

// 2) Ambil tiket yang sudah disetujui milik user ini (prepared statement)
$stmt = $conn->prepare("
    SELECT t.*, u.username, u.email
    FROM tiket t
    JOIN users u ON t.user_id = u.id
    WHERE t.id = ? AND t.user_id = ? AND t.status = 'disetujui'
    LIMIT 1
");
$stmt->bind_param("ii", $id, $_SESSION['user_id']);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();
$stmt->close();

if (!$row) {
    echo "<div class='container py-5'><div class='alert alert-danger'>Tiket tidak ditemukan atau belum disetujui.</div></div>";
    include_once '../../includes/footer.php';
    exit;
}

// 3) Sanitasi & format data
$nama      = htmlspecialchars($row['nama'],      ENT_QUOTES, 'UTF-8');
$username  = htmlspecialchars($row['username'],  ENT_QUOTES, 'UTF-8');
$email     = htmlspecialchars($row['email'],     ENT_QUOTES, 'UTF-8');
$gunung    = htmlspecialchars($row['gunung'],    ENT_QUOTES, 'UTF-8');
$jalur     = htmlspecialchars($row['jalur'],     ENT_QUOTES, 'UTF-8');
$tanggal   = htmlspecialchars($row['tanggal'],   ENT_QUOTES, 'UTF-8');
$harga_val = is_numeric($row['harga']) ? (int)$row['harga'] : 0;
$harga     = $harga_val > 0
               ? 'Rp ' . number_format($harga_val, 0, ',', '.')
               : '<span class="text-danger">-</span>';
$waktu     = htmlspecialchars($row['created_at'],ENT_QUOTES, 'UTF-8');

// 4) Tampilkan halaman konfirmasi
?>
<div class="container my-5">
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="card shadow border-0">
        <div class="card-header bg-success bg-opacity-10 border-bottom-0">
          <h4 class="mb-0 text-success fw-bold">Konfirmasi Tiket Pendakian</h4>
        </div>
        <div class="card-body">
          <table class="table table-borderless mb-0">
            <tr>
              <th width="200" class="text-end">Nama Pemesan</th>
              <td><?= $nama ?></td>
            </tr>
            <tr>
              <th class="text-end">Username</th>
              <td><?= $username ?></td>
            </tr>
            <tr>
              <th class="text-end">Email</th>
              <td><?= $email ?></td>
            </tr>
            <tr>
              <th class="text-end">Gunung</th>
              <td><?= $gunung ?></td>
            </tr>
            <tr>
              <th class="text-end">Jalur Pendakian</th>
              <td><?= $jalur ?></td>
            </tr>
            <tr>
              <th class="text-end">Tanggal Pendakian</th>
              <td><?= $tanggal ?></td>
            </tr>
            <tr>
              <th class="text-end">Harga Tiket</th>
              <td><?= $harga ?></td>
            </tr>
            <tr>
              <th class="text-end">Status</th>
              <td><span class="badge bg-success">Dipesan</span></td>
            </tr>
            <tr>
              <th class="text-end">Waktu Pesan</th>
              <td><?= $waktu ?></td>
            </tr>
          </table>
          <div class="mt-4 text-end">
            <!-- Tombol cetak PDF -->
            <a href="cetak_pdf.php?id=<?= (int)$row['id'] ?>" target="_blank" class="btn btn-success">
              Cetak Tiket (PDF)
            </a>
            <a href="list.php" class="btn btn-outline-success ms-2">Kembali ke Daftar Tiket</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php include_once '../../includes/footer.php'; ?>
