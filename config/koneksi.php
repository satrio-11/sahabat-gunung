<?php
// Setting koneksi database MySQL

$host = 'localhost';     // Server database (default: localhost)
$user = 'root';          // Username MySQL (default XAMPP: root)
$pass = '';              // Password MySQL (kosong jika di XAMPP)
$db   = 'sahabat_gunung'; // Nama database (samakan dengan yang kamu buat)

// Membuat koneksi
$conn = new mysqli($host, $user, $pass, $db);

// Cek koneksi, tampilkan pesan error jika gagal
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Pastikan koneksi menggunakan UTF-8 (supaya karakter Indonesia tidak error)
$conn->set_charset("utf8");
?>
