<?php
// File: auth/register.php

// 1) Mulai session dan atur cookie params di includes/auth.php
include_once __DIR__ . '/../includes/auth.php';

// 2) Koneksi ke database
include_once __DIR__ . '/../config/koneksi.php';

// 3) Jika sudah login, langsung ke beranda
redirect_if_loggedin();

// 4) Buat CSRF token jika belum ada
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = '';

// 5) Proses form registrasi
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // a) Verifikasi CSRF token
    if (
        empty($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        $error = 'Token keamanan tidak valid.';
    }

    // b) Ambil & trim input
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');

    // c) Validasi wajib diisi
    if (!$error && ($username === '' || $email === '' || $password === '')) {
        $error = 'Semua field harus diisi.';
    }
    // d) Validasi format email
    elseif (!$error && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    }

    // e) Cek unik username
    if (!$error) {
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $error = 'Username sudah digunakan.';
        }
        $stmt->close();
    }

    // f) Cek unik email
    if (!$error) {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $error = 'Email sudah digunakan.';
        }
        $stmt->close();
    }

    // g) Jika valid, hash password & insert
    if (!$error) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("
            INSERT INTO users
              (username, email, password, status, role, created_at)
            VALUES (?, ?, ?, 'aktif', 'user', NOW())
        ");
        $stmt->bind_param("sss", $username, $email, $hashed);
        if ($stmt->execute()) {
            header('Location: login.php?msg=registersuccess');
            exit;
        } else {
            $error = 'Gagal mendaftar: ' . htmlspecialchars($stmt->error);
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Daftar Akun – Sahabat Gunung</title>
  <link rel="stylesheet" href="../assets/css/styles.css">
  <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
  <div class="container my-5" style="max-width:400px;">
    <div class="card">
      <div class="card-body">
        <h4 class="text-success text-center mb-4">Daftar Akun</h4>

        <!-- Tampilkan pesan error jika ada -->
        <?php if ($error): ?>
          <div class="alert alert-danger text-center py-2">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
          </div>
        <?php endif; ?>

        <form method="post" action="register.php" autocomplete="off">
          <!-- CSRF token -->
          <input type="hidden"
                 name="csrf_token"
                 value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

          <input type="text"
                 name="username"
                 class="form-control mb-2"
                 placeholder="Username"
                 required
                 value="<?= htmlspecialchars($_POST['username'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

          <input type="email"
                 name="email"
                 class="form-control mb-2"
                 placeholder="Email"
                 required
                 value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

          <input type="password"
                 name="password"
                 class="form-control mb-3"
                 placeholder="Password"
                 required>

          <button type="submit"
                  class="btn btn-success w-100">
            Daftar
          </button>
        </form>

        <div class="text-center mt-3">
          Sudah punya akun?
          <a href="login.php">Login di sini</a>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
