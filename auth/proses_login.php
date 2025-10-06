<?php
session_start();
include_once '../config/koneksi.php';

// 1. Pastikan hanya bisa diakses via POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

// 2. Verifikasi CSRF token (harus dikirimkan dari form login)
if (
    !isset($_POST['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'])
) {
    echo "<div style='color:red; text-align:center; margin-top:2rem;'>
            Token keamanan tidak valid.<br>
            <a href='login.php'>Kembali</a>
          </div>";
    exit;
}

// Ambil dan bersihkan input
$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

// 3. Validasi wajib diisi
if ($username === '' || $password === '') {
    echo "<div style='color:red; text-align:center; margin-top:2rem;'>
            Username dan password wajib diisi.<br>
            <a href='login.php'>Kembali</a>
          </div>";
    exit;
}

// 4. Prepared statement untuk mencegah SQL Injection
$stmt = $conn->prepare("SELECT * FROM users WHERE username=? LIMIT 1");
$stmt->bind_param("s", $username);
$stmt->execute();
$res  = $stmt->get_result();
$user = $res->fetch_assoc();
$stmt->close();

// 5. Verifikasi password
if ($user && password_verify($password, $user['password'])) {
    // === CEK STATUS USER ===
    if (!isset($user['status']) || strtolower($user['status']) !== 'aktif') {
        echo "<div style='color:red; text-align:center; margin-top:2rem;'>
                Akun Anda nonaktif.<br>
                Silakan hubungi admin.<br>
                <a href='login.php'>Kembali</a>
              </div>";
        exit;
    }

    // 6. Hardening session: regenerasi ID untuk mencegah session fixation
    session_regenerate_id(true);

    // 7. Simpan session penting
    $_SESSION['user_id']  = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role']     = $user['role'];
    $_SESSION['status']   = $user['status'];

    // 8. Redirect sesuai role
    if ($user['role'] === 'admin') {
        header("Location: ../modules/admin/dashboard.php");
    } else {
        header("Location: ../index.php");
    }
    exit;

} else {
    echo "<div style='color:red; text-align:center; margin-top:2rem;'>
            Username atau password salah.<br>
            <a href='login.php'>Kembali</a>
          </div>";
    exit;
}
?>
