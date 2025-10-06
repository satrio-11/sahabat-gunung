<?php
session_start();
include_once '../config/koneksi.php';

// 1) Buat CSRF token sekali per session
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// 2) Jika sudah login, redirect ke beranda
if (isset($_SESSION['user_id'])) {
    header('Location: /index.php');
    exit;
}

// 3) Proses form saat POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 3a) Verifikasi CSRF token
    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        die('Token keamanan tidak valid.');
    }

    // 3b) Ambil & trim input
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // 3c) Validasi wajib diisi
    if ($username === '' || $email === '' || $password === '') {
        $error = 'Semua field harus diisi.';
    }
    // 3d) Validasi format email
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    }

    if (empty($error)) {
        // 3e) Cek username uniqueness
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $error = 'Username sudah digunakan.';
        }
        $stmt->close();
    }

    if (empty($error)) {
        // 3f) Cek email uniqueness
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $error = 'Email sudah digunakan.';
        }
        $stmt->close();
    }

    if (empty($error)) {
        // 3g) Hash password dan insert
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("
            INSERT INTO users (username, email, password, status, role, created_at)
            VALUES (?, ?, ?, 'aktif', 'user', NOW())
        ");
        $stmt->bind_param("sss", $username, $email, $hashed);
        if ($stmt->execute()) {
            // sukses: redirect ke login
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

        <!-- Tampilkan error jika ada -->
        <?php if (!empty($error)): ?>
          <div class="alert alert-danger text-center py-2">
            <?= htmlspecialchars($error) ?>
          </div>
        <?php endif; ?>

        <form method="post" action="register.php" autocomplete="off">
          <!-- CSRF token -->
          <input type="hidden"
                 name="csrf_token"
                 value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

          <input type="text"
                 name="username"
                 class="form-control mb-2"
                 placeholder="Username"
                 required
                 value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">

          <input type="email"
                 name="email"
                 class="form-control mb-2"
                 placeholder="Email"
                 required
                 value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">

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
