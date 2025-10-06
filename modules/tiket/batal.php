<?php
// modules/tiket/batal.php — Batalkan tiket pengguna dengan validasi & catatan keamanan dasar

// Catatan Keamanan Dasar:
// 1. auth_user(): memastikan hanya user yang sudah login yang dapat mengakses.
// 2. filter_input(): sanitasi parameter GET 'id' untuk memastikan integer.
// 3. Prepared statements: mencegah SQL Injection pada SELECT dan UPDATE.
// 4. Verifikasi kepemilikan tiket: pastikan user hanya bisa membatalkan tiket miliknya sendiri.
// 5. Redirect selalu setelah update untuk menghindari double‐submit.

// 1) Autentikasi: hanya user yang sudah login
include_once '../../includes/auth.php';
auth_user();

// 2) Koneksi database
include_once '../../config/koneksi.php';

// 3) Ambil & sanitasi parameter ID dari GET
$id      = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$user_id = $_SESSION['user_id'];

// Jika ID tidak valid, langsung redirect dengan pesan error (alternatif: msg=invalid)
if ($id < 1) {
    header("Location: list.php?msg=invalid");
    exit;
}

// 4) Cek bahwa tiket benar‐benar milik user yang sedang login
$stmt = $conn->prepare("SELECT id FROM tiket WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->fetch_assoc()) {
    // 5) Update status menjadi 'dibatalkan'
    $stmt2 = $conn->prepare("
        UPDATE tiket
        SET status = 'dibatalkan'
        WHERE id = ? AND user_id = ?
    ");
    $stmt2->bind_param("ii", $id, $user_id);
    $stmt2->execute();
    $stmt2->close();
}
$stmt->close();

// 6) Redirect kembali ke daftar tiket dengan notifikasi sukses
header("Location: list.php?msg=deleted");
exit;
?>
