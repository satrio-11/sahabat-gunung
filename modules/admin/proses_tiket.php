<?php
// admin/proses_tiket.php — ubah status tiket (admin) dengan sanitasi & validasi ketat

// 1) Autentikasi: hanya admin yang boleh mengakses
include_once '../../includes/auth.php';
auth_admin();

// 2) Koneksi database
include_once '../../config/koneksi.php';

// 3) Ambil & validasi parameter dari GET
//    - Gunakan filter_input untuk sanitasi
$id     = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$status = filter_input(INPUT_GET, 'status', FILTER_UNSAFE_RAW) ?: '';
$allowed_status = ['disetujui', 'dibatalkan'];

if ($id < 1 || !in_array($status, $allowed_status, true)) {
    header("Location: dashboard.php?msg=invalid");
    exit;
}

// 4) Cek keberadaan tiket sebelum update
$stmt = $conn->prepare("SELECT 1 FROM tiket WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
if (!$res->fetch_assoc()) {
    $stmt->close();
    header("Location: dashboard.php?msg=notfound");
    exit;
}
$stmt->close();

// 5) Update status tiket (prepared statement untuk cegah SQLi)
$stmt   = $conn->prepare("UPDATE tiket SET status = ? WHERE id = ?");
$stmt->bind_param("si", $status, $id);
$success = $stmt->execute();
$stmt->close();

// 6) Redirect dengan pesan sesuai hasil
if ($success) {
    // (Opsional) Kirim notifikasi ke user atau log audit di sini
    header("Location: dashboard.php?msg=updated");
} else {
    header("Location: dashboard.php?msg=invalid");
}
exit;

/*
  Keamanan dasar:
  - auth_admin(): memastikan hanya admin yang bisa menjalankan skrip.
  - filter_input(): sanitasi dan validasi tipe data.
  - in_array(..., true): whitelist status, type‐safe.
  - Prepared statements (prepare + bind_param): cegah SQL Injection.
  - Cek keberadaan record sebelum update untuk hindari duplikat atau error.
  - (Future improvement): pindahkan aksi ke metode POST + CSRF token agar tidak via GET.
*/
?>
