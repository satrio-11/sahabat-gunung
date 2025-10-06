<?php
// 1. Mulai session dan konfigurasi dasar
session_start();

// 2. Generate CSRF token (sekali per session)
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// 3. Jika sudah login, langsung ke beranda
if (isset($_SESSION['user_id'])) {
    header('Location: /index.php');
    exit;
}

// 4. Konfigurasi koneksi database (MySQLi)
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'sahabat_gunung';

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($conn->connect_error) {
    die('Koneksi database gagal: ' . $conn->connect_error);
}
$conn->set_charset('utf8');

// 5. Proses form login saat POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 5a. Verifikasi CSRF token
    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        die('CSRF token tidak valid.');
    }

    // 5b. Ambil & trim input
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // 5c. Validasi sederhana
    if ($username === '' || $password === '') {
        die('Username dan password wajib diisi.');
    }

    // 5d. Prepared statement untuk mencegah SQL Injection
    $stmt = $conn->prepare("
        SELECT id, password, role, status
        FROM users
        WHERE username = ?
        LIMIT 1
    ");
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $res = $stmt->get_result();
    $user = $res->fetch_assoc();
    $stmt->close();

    // 5e. Verifikasi password dan status
    if (
        !$user ||
        !password_verify($password, $user['password'])
    ) {
        die('Username atau password salah.');
    }
    if (strtolower($user['status']) !== 'aktif') {
        die('Akun Anda nonaktif. Hubungi admin.');
    }

    // 5f. Hardening session: regenerasi ID untuk mencegah session fixation
    session_regenerate_id(true);

    // 5g. Simpan data user di session
    $_SESSION['user_id']  = $user['id'];
    $_SESSION['username'] = $username;
    $_SESSION['role']     = $user['role'];

    // 5h. Redirect sesuai role
    if ($user['role'] === 'admin') {
        header('Location: /modules/admin/dashboard.php');
    } else {
        header('Location: /index.php');
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login – Sahabat Gunung</title>
  <link rel="stylesheet" href="../assets/css/styles.css">
  <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
  <div class="container my-5" style="max-width:400px;">
    <div class="card">
      <div class="card-body">
        <h4 class="text-success text-center mb-4">Login</h4>
        <?php if (isset($_GET['msg']) && $_GET['msg'] === 'registersuccess'): ?>
          <div class="alert alert-success text-center py-2">
            Registrasi berhasil! Silakan login.
          </div>
        <?php endif; ?>

        <!-- FORM LOGIN -->
        <form method="post" action="login.php" autocomplete="off">
          <!-- CSRF token -->
          <input type="hidden"
                 name="csrf_token"
                 value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

          <input type="text"
                 name="username"
                 class="form-control mb-2"
                 placeholder="Username"
                 required
                 autofocus>

          <input type="password"
                 name="password"
                 class="form-control mb-3"
                 placeholder="Password"
                 required>

          <button type="submit"
                  class="btn btn-success w-100">
            Masuk
          </button>
        </form>

        <div class="text-center mt-3">
          Belum punya akun?
          <a href="register.php">Daftar di sini</a>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
