<?php
// admin/proses_user.php — Aktif/nonaktifkan user dengan sanitasi & validasi

// 1) Autentikasi: hanya admin yang boleh mengakses
include_once '../../includes/auth.php';
auth_admin();

// 2) Koneksi database
include_once '../../config/koneksi.php';

// 3) Ambil & validasi parameter dari GET
$id   = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$aksi = filter_input(INPUT_GET, 'aksi', FILTER_UNSAFE_RAW) ?: '';
$valid_actions = ['aktif', 'nonaktif'];

if ($id < 1 || !in_array($aksi, $valid_actions, true)) {
    header("Location: users.php?msg=invalid");
    exit;
}

// 4) Tentukan status baru berdasarkan aksi
$status = ($aksi === 'aktif') ? 'aktif' : 'nonaktif';

// 5) Prepared statement untuk UPDATE (cegah SQL Injection)
$stmt  = $conn->prepare("UPDATE users SET status = ? WHERE id = ?");
$stmt->bind_param("si", $status, $id);
$success = $stmt->execute();
$stmt->close();

// 6) Redirect dengan pesan
if ($success) {
    header("Location: users.php?msg=updated");
} else {
    header("Location: users.php?msg=invalid");
}
exit;

/*
  Catatan Keamanan Dasar:
  - auth_admin(): memastikan hanya admin yang dapat menjalankan skrip ini.
  - filter_input(): sanitasi dan validasi tipe data (integer untuk ID).
  - in_array(..., true): whitelist untuk aksi, type‐safe.
  - Prepared statements (prepare + bind_param): memisahkan kode dan data, mencegah SQL Injection.
  - Disarankan: pindahkan operasi ke metode POST dengan CSRF token untuk lebih aman.
*/
?>
