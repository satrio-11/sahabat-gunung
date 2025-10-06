<?php
// tiket_detail_public.php — Lihat & cetak tiket (dengan kode unik)  
// Catatan Keamanan Dasar:  
// 1. auth_user(): memastikan hanya user terautentikasi atau admin yang bisa mengakses.  
// 2. filter_input(): validasi parameter GET 'id' sebagai integer.  
// 3. Prepared statement: mencegah SQL Injection pada SELECT tiket.  
// 4. htmlspecialchars(): escape semua output dari database untuk mencegah XSS.  
// 5. str_pad() dan casting (int) pada ID untuk menghasilkan kode unik yang aman.  

include_once 'includes/auth.php';
auth_user();  // pastikan user atau admin login

include_once 'config/koneksi.php';

// 1) Validasi dan sanitasi parameter ID tiket
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    echo "<div class='container my-5 text-center text-danger'>ID tiket tidak ditemukan.</div>";
    exit;
}

// 2) Query data tiket milik user ini atau admin
$sql = "
    SELECT t.*, u.username 
    FROM tiket t 
    JOIN users u ON t.user_id = u.id 
    WHERE t.id = ?" 
    . ((isset($_SESSION['role']) && $_SESSION['role'] === 'admin') 
        ? "" 
        : " AND t.user_id = ?"
    );
$stmt = $conn->prepare($sql);

if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    $stmt->bind_param("i", $id);
} else {
    $user_id = $_SESSION['user_id'];
    $stmt->bind_param("ii", $id, $user_id);
}

$stmt->execute();
$result = $stmt->get_result();
$tiket = $result->fetch_assoc();
$stmt->close();

// 3) Jika tidak ditemukan atau tidak berhak, tampilkan error
if (!$tiket) {
    echo "<div class='container my-5 text-center text-danger'>Tiket tidak ditemukan atau akses ditolak.</div>";
    exit;
}

// 4) Generate kode unik aman
$kode_unik = 'SGTIKET' . str_pad((int)$tiket['id'], 5, '0', STR_PAD_LEFT);

$title = "Tiket Pendakian";
include_once 'includes/header.php';
?>

<div class="container my-5" style="max-width:500px;">
  <div class="ticket-container card">
    <div class="card-body text-center">
      <h2 class="mb-3">Tiket Pendakian Berhasil Dipesan</h2>
      <div class="mb-2">
        <span class="fw-semibold">Nama:</span>
        <?= htmlspecialchars($tiket['nama'], ENT_QUOTES, 'UTF-8') ?>
      </div>
      <div class="mb-2">
        <span class="fw-semibold">Username:</span>
        <?= htmlspecialchars($tiket['username'], ENT_QUOTES, 'UTF-8') ?>
      </div>
      <div class="mb-2">
        <span class="fw-semibold">Gunung:</span>
        <?= htmlspecialchars($tiket['gunung'], ENT_QUOTES, 'UTF-8') ?>
      </div>
      <div class="mb-2">
        <span class="fw-semibold">Tanggal Pendakian:</span>
        <?= htmlspecialchars($tiket['tanggal'], ENT_QUOTES, 'UTF-8') ?>
      </div>
      <div class="mb-2">
        <span class="fw-semibold">Waktu Pemesanan:</span>
        <?= htmlspecialchars($tiket['created_at'], ENT_QUOTES, 'UTF-8') ?>
      </div>
      <div class="kode-tiket mt-3 mb-2">
        <span>Kode Tiket:</span>
        <span class="ms-1"><?= htmlspecialchars($kode_unik, ENT_QUOTES, 'UTF-8') ?></span>
      </div>
      <div class="btn-cetak mt-4">
        <button class="btn btn-success px-4" onclick="window.print()">Cetak Tiket</button>
        <a href="modules/tiket/list.php" class="btn btn-outline-success ms-2">Kembali</a>
      </div>
    </div>
  </div>
</div>

<?php include_once 'includes/footer.php'; ?>
