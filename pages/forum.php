<?php
// pages/forum.php — Forum Diskusi Pendaki dengan catatan & peningkatan keamanan dasar
// Catatan Keamanan Dasar:
// 1. auth_user(): hanya user yang terautentikasi yang dapat mengakses dan berkomentar.
// 2. filter_input(): sanitasi & validasi input GET/POST ('komentar', 'hapus').
// 3. Prepared statements: mencegah SQL Injection pada INSERT dan DELETE komentar.
// 4. htmlspecialchars() & nl2br(): escape output untuk mencegah XSS.
// 5. Batas minimal panjang komentar (misalnya ≥ 3 karakter).
// 6. Redirect setelah operasi untuk mencegah double‐submit.

include_once '../includes/auth.php';
auth_user();  // Pastikan user sudah login

include_once '../config/koneksi.php';
$title = "Forum Diskusi Pendaki";
include_once '../includes/header.php';

// 1) Handle submit komentar (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $komentar = trim(filter_input(INPUT_POST, 'komentar', FILTER_UNSAFE_RAW) ?? '');
    if (mb_strlen($komentar, 'UTF-8') >= 3) {
        $user_id  = $_SESSION['user_id'];
        $nama     = $_SESSION['username'];

        $stmt = $conn->prepare("
            INSERT INTO forum (user_id, nama, komentar, created_at)
            VALUES (?, ?, ?, NOW())
        ");
        $stmt->bind_param("iss", $user_id, $nama, $komentar);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: forum.php");
    exit;
}

// 2) Handle delete komentar (GET) oleh admin
$hapus_id = filter_input(INPUT_GET, 'hapus', FILTER_VALIDATE_INT);
if ($hapus_id && ($_SESSION['role'] ?? '') === 'admin') {
    $stmt = $conn->prepare("DELETE FROM forum WHERE id = ?");
    $stmt->bind_param("i", $hapus_id);
    $stmt->execute();
    $stmt->close();
    header("Location: forum.php");
    exit;
}

// 3) Ambil semua komentar terbaru
$forum = $conn->query("
    SELECT f.id, f.nama, f.komentar, f.created_at, u.role
    FROM forum f
    JOIN users u ON f.user_id = u.id
    ORDER BY f.created_at DESC
");
?>

<div class="container my-5" style="max-width:700px;">
  <div class="card">
    <div class="card-body">
      <h4 class="text-success text-center mb-4">Forum Diskusi Pendaki</h4>

      <!-- Form Komentar -->
      <form method="post" class="mb-4" autocomplete="off">
        <div class="mb-2">
          <textarea
            name="komentar"
            class="form-control"
            rows="3"
            placeholder="Tulis komentar minimal 3 karakter..."
            required
            minlength="3"
          ></textarea>
        </div>
        <div class="d-flex justify-content-end">
          <button type="submit" class="btn btn-success">Kirim</button>
        </div>
      </form>

      <hr>
      <h6 class="mb-3 text-success">Diskusi Terbaru</h6>

      <?php if ($forum && $forum->num_rows > 0): ?>
        <?php while ($row = $forum->fetch_assoc()): ?>
          <div class="mb-3 pb-2 border-bottom">
            <div class="d-flex align-items-center mb-1">
              <span class="fw-bold me-2">
                <?= htmlspecialchars($row['nama'], ENT_QUOTES, 'UTF-8') ?>
              </span>
              <?php if ($row['role'] === 'admin'): ?>
                <span class="badge bg-success bg-opacity-75 ms-1">admin</span>
              <?php endif; ?>
              <span class="text-muted ms-2" style="font-size:0.92em">
                <?= date('d M Y H:i', strtotime($row['created_at'])) ?>
              </span>
              <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                <a
                  href="forum.php?hapus=<?= (int)$row['id'] ?>"
                  class="btn btn-sm btn-danger ms-auto"
                  onclick="return confirm('Hapus komentar ini?')"
                >Hapus</a>
              <?php endif; ?>
            </div>
            <div><?= nl2br(htmlspecialchars($row['komentar'], ENT_QUOTES, 'UTF-8')) ?></div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <div class="text-center text-muted py-4">Belum ada diskusi.</div>
      <?php endif; ?>

    </div>
  </div>
</div>

<?php include_once '../includes/footer.php'; ?>
