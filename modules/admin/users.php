<?php
// admin/users.php — Manajemen Pengguna dengan catatan & peningkatan keamanan dasar

// Catatan Keamanan Dasar:
// 1. auth_admin(): hanya admin yang dapat mengakses halaman ini.
// 2. Whitelist notifikasi: hanya pesan yang sudah ditentukan yang akan ditampilkan.
// 3. filter_input(): validasi dan sanitasi parameter GET.
// 4. htmlspecialchars(): escape output untuk mencegah XSS.
// 5. (int) cast untuk ID di URL, mencegah injeksi parameter.
// 6. Query hanya mengambil kolom yang dibutuhkan, tanpa menyertakan input langsung.

// 1) Autentikasi admin
include_once '../../includes/auth.php';
auth_admin();

// 2) Koneksi database
include_once '../../config/koneksi.php';

// 3) Whitelist notifikasi
$alerts = [
    'updated' => ['Status pengguna berhasil diubah.', 'success'],
    'invalid' => ['Permintaan tidak valid.',      'danger'],
];
$msg = filter_input(INPUT_GET, 'msg', FILTER_UNSAFE_RAW) ?: '';
if (!isset($alerts[$msg])) {
    $msg = '';
}
$alert = $alert_type = '';
if ($msg !== '') {
    list($alert, $alert_type) = $alerts[$msg];
}

// 4) Set judul dan sertakan header (header.php sudah mengatur CSP, session, dll.)
$title = "Manajemen Pengguna";
include_once '../../includes/header.php';

// 5) Ambil data user (role != admin)
$users = $conn->query("
    SELECT id, username, email, status, created_at
    FROM users
    WHERE role <> 'admin'
    ORDER BY created_at DESC
");
?>

<div class="container my-5">
  <h2 class="fw-bold text-success mb-3">Manajemen Pengguna</h2>

  <!-- Tampilkan notifikasi jika ada -->
  <?php if ($alert): ?>
    <div class="alert alert-<?= htmlspecialchars($alert_type, ENT_QUOTES, 'UTF-8') ?> text-center">
      <?= htmlspecialchars($alert,      ENT_QUOTES, 'UTF-8') ?>
    </div>
  <?php endif; ?>

  <div class="card mt-3">
    <div class="card-header bg-success bg-opacity-10">
      <h5 class="mb-0 text-success">Daftar Pengguna</h5>
    </div>
    <div class="card-body table-responsive">
      <table class="table table-striped table-bordered align-middle">
        <thead>
          <tr>
            <th>No</th>
            <th>Username</th>
            <th>Email</th>
            <th>Status</th>
            <th>Terdaftar</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
        <?php $no = 1; while ($u = $users->fetch_assoc()): ?>
          <tr>
            <!-- Cast no dan id ke integer untuk keamanan -->
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($u['username'],   ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($u['email'],      ENT_QUOTES, 'UTF-8') ?></td>
            <td>
              <?php if ($u['status'] === 'aktif'): ?>
                <span class="badge bg-success">Aktif</span>
              <?php else: ?>
                <span class="badge bg-secondary">Nonaktif</span>
              <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($u['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
            <td>
              <?php $id = (int)$u['id']; ?>
              <?php if ($u['status'] === 'aktif'): ?>
                <a
                  href="proses_user.php?id=<?= $id ?>&aksi=nonaktif"
                  class="btn btn-sm btn-danger"
                  onclick="return confirm('Nonaktifkan user ini?')">
                  Nonaktifkan
                </a>
              <?php else: ?>
                <a
                  href="proses_user.php?id=<?= $id ?>&aksi=aktif"
                  class="btn btn-sm btn-success"
                  onclick="return confirm('Aktifkan user ini?')">
                  Aktifkan
                </a>
              <?php endif; ?>
            </td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

  <a href="dashboard.php" class="btn btn-outline-success mt-3">&larr; Kembali ke Dashboard</a>
</div>

<?php include_once '../../includes/footer.php'; ?>
