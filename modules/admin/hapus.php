<?php
// admin/hapus.php — Hapus tiket (admin) dengan validasi & keamanan dasar

// 1) Autentikasi: hanya admin yang boleh mengakses
include_once '../../includes/auth.php';
auth_admin();

// 2) Koneksi database
include_once '../../config/koneksi.php';

// 3) Ambil & validasi parameter ID dari GET (sanitize dengan casting ke int)
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id < 1) {
    // Jika ID tidak valid, redirect dengan pesan
    header("Location: dashboard.php?msg=invalid");
    exit;
}

// 4) Cek apakah tiket dengan ID tersebut benar-benar ada
$stmt = $conn->prepare("SELECT id FROM tiket WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
if (!$res->fetch_assoc()) {
    // Jika tidak ditemukan, redirect dengan pesan notfound
    $stmt->close();
    header("Location: dashboard.php?msg=notfound");
    exit;
}
$stmt->close();

// 5) Hapus tiket menggunakan prepared statement (mencegah SQL Injection)
$stmt = $conn->prepare("DELETE FROM tiket WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

// 6) Redirect kembali ke dashboard admin dengan pesan sukses
header("Location: dashboard.php?msg=deleted");
exit;

/*
  Catatan Keamanan Dasar:
  - auth_admin(): memastikan hanya admin yang dapat menjalankan script ini.
  - (int)$_GET['id']: sanitasi input untuk memastikan ID benar-benar integer.
  - Prepared statements (prepare + bind_param): mencegah SQL Injection.
  - Cek keberadaan record sebelum melakukan DELETE: menghindari error/tindakan tak terduga.
  - Tambahan yang disarankan (future improvement): 
    * Gunakan metode POST + CSRF token untuk operasi DELETE agar tidak ter-trigger via GET.
    * Log tindakan penghapusan untuk audit trail.
*/
?>
