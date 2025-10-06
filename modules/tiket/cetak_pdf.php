<?php
// modules/tiket/cetak_pdf.php — Cetak tiket PDF dengan Dompdf
// Catatan Keamanan Dasar:
// 1. auth_user(): hanya user terautentikasi yang boleh akses.
// 2. filter_input(..., FILTER_VALIDATE_INT): validasi parameter tiket ID.
// 3. Prepared statements: mencegah SQL Injection.
// 4. htmlspecialchars(): escape semua data ke HTML agar aman dari XSS.
// 5. (int) cast pada harga dan ID untuk memastikan numeric.
// 6. Filename PDF di‐sanitize dengan casting.

require_once '../../vendor/autoload.php';  // pastikan path benar
use Dompdf\Dompdf;

include_once '../../includes/auth.php';
auth_user();  // pastikan user sudah login

include_once '../../config/koneksi.php';

// 1) Ambil & validasi ID tiket dari GET
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    echo "<div class='container py-5'><div class='alert alert-danger'>ID tiket tidak valid.</div></div>";
    include_once '../../includes/footer.php';
    exit;
}

// 2) Query tiket yang sudah disetujui milik user ini
$stmt = $conn->prepare("
    SELECT t.nama, t.tanggal, t.gunung, t.jalur, t.harga, t.created_at, u.username, u.email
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

// 4) Bangun HTML untuk PDF
$html = '
<style>
  body { font-family: DejaVu Sans, sans-serif; }
  h2   { color: #388e3c; text-align:center; }
  .table { width: 100%; border-collapse: collapse; margin-top:20px;}
  .table th, .table td { border: 1px solid #ddd; padding: 8px; }
  .badge { background: #4caf50; color: #fff; border-radius:4px; padding:2px 10px; }
</style>
<h2>Tiket Pendakian Gunung</h2>
<table class="table">
  <tr><th>Nama Pemesan</th><td>' . $nama     . '</td></tr>
  <tr><th>Username</th>    <td>' . $username . '</td></tr>
  <tr><th>Email</th>       <td>' . $email    . '</td></tr>
  <tr><th>Gunung</th>      <td>' . $gunung   . '</td></tr>
  <tr><th>Jalur</th>       <td>' . $jalur    . '</td></tr>
  <tr><th>Tanggal</th>     <td>' . $tanggal  . '</td></tr>
  <tr><th>Harga</th>       <td>' . $harga    . '</td></tr>
  <tr><th>Status</th>      <td><span class="badge">Dipesan</span></td></tr>
  <tr><th>Waktu Pesan</th> <td>' . $waktu    . '</td></tr>
</table>
<p style="margin-top:30px; font-size:12px; color:#888; text-align:center;">
  Tunjukkan tiket ini saat registrasi di basecamp jalur pendakian.
</p>
';

// 5) Render PDF
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// 6) Stream PDF ke browser, filename aman dengan casting ID
$filename = 'tiket-pendakian-' . $id . '.pdf';
$dompdf->stream($filename, ["Attachment" => 1]);
exit;
?>
