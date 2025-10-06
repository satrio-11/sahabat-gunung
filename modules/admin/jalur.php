<?php
// admin/jalur.php — Kelola Jalur Pendakian dengan validasi & keamanan dasar

include_once '../../includes/auth.php';
auth_admin();
include_once '../../config/koneksi.php';
include_once '../../includes/header.php';

// --- Notifikasi pesan (whitelist) ---
$alerts = [
    'deleted' => ['Jalur pendakian berhasil dihapus.', 'success'],
    'created' => ['Jalur baru berhasil ditambahkan.', 'success'],
    'updated' => ['Data jalur berhasil diubah.', 'success'],
    'invalid' => ['Permintaan tidak valid.', 'danger'],
];
$alert      = '';
$alert_type = '';
if (!empty($_GET['msg']) && isset($alerts[$_GET['msg']])) {
    list($alert, $alert_type) = $alerts[$_GET['msg']];
}

// --- Aksi Hapus Jalur (GET) ---
if (isset($_GET['hapus'])) {
    $id_hapus = intval($_GET['hapus']);
    if ($id_hapus > 0) {
        // Prepared statement untuk DELETE
        $stmt = $conn->prepare("DELETE FROM jalur_pendakian WHERE id = ?");
        $stmt->bind_param("i", $id_hapus);
        $stmt->execute();
        $stmt->close();
        header("Location: jalur.php?msg=deleted");
        exit;
    } else {
        header("Location: jalur.php?msg=invalid");
        exit;
    }
}

// --- Proses Tambah / Edit Jalur (POST) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $gunung   = trim($_POST['gunung']   ?? '');
    $jalur    = trim($_POST['jalur']    ?? '');
    $harga    = intval($_POST['harga']  ?? 0);
    $maps_url = trim($_POST['maps_url'] ?? '');
    $id_edit  = intval($_POST['id']     ?? 0);

    // Validasi sederhana
    if ($gunung === '' || $jalur === '' || $harga <= 0 || $maps_url === '') {
        header("Location: jalur.php?msg=invalid");
        exit;
    }

    if ($id_edit > 0) {
        // Edit: prepared UPDATE
        $stmt = $conn->prepare("
            UPDATE jalur_pendakian
            SET gunung = ?, jalur = ?, harga = ?, maps_url = ?
            WHERE id = ?
        ");
        $stmt->bind_param("ssisi", $gunung, $jalur, $harga, $maps_url, $id_edit);
        $stmt->execute();
        $stmt->close();
        header("Location: jalur.php?msg=updated");
        exit;
    } else {
        // Tambah: prepared INSERT
        $stmt = $conn->prepare("
            INSERT INTO jalur_pendakian (gunung, jalur, harga, maps_url)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->bind_param("ssis", $gunung, $jalur, $harga, $maps_url);
        $stmt->execute();
        $stmt->close();
        header("Location: jalur.php?msg=created");
        exit;
    }
}

// --- Ambil data jika edit (prepared SELECT) ---
$edit_data = null;
if (isset($_GET['edit'])) {
    $id_edit = intval($_GET['edit']);
    if ($id_edit > 0) {
        $stmt = $conn->prepare("
            SELECT id, gunung, jalur, harga, maps_url
            FROM jalur_pendakian
            WHERE id = ?
        ");
        $stmt->bind_param("i", $id_edit);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($row = $res->fetch_assoc()) {
            $edit_data = $row;
        }
        $stmt->close();
    }
}

// --- Ambil daftar jalur pendakian (read-only) ---
$jalur_list = $conn->query("SELECT * FROM jalur_pendakian ORDER BY gunung, jalur ASC");
?>

<div class="container my-5">
  <h2 class="fw-bold text-success mb-4">Kelola Jalur Pendakian</h2>

  <?php if ($alert): ?>
    <div class="alert alert-<?= $alert_type ?>"><?= htmlspecialchars($alert, ENT_QUOTES, 'UTF-8') ?></div>
  <?php endif; ?>

  <!-- Form Tambah/Edit -->
  <div class="card mb-4">
    <div class="card-body">
      <h5 class="mb-3">
        <?= $edit_data ? 'Edit Jalur' : 'Tambah Jalur Baru' ?>
      </h5>
      <form method="post" action="jalur.php<?= $edit_data ? '?edit=' . intval($edit_data['id']) : '' ?>">
        <?php if ($edit_data): ?>
          <input type="hidden" name="id" value="<?= intval($edit_data['id']) ?>">
        <?php endif; ?>
        <div class="row g-2">
          <div class="col-md-3">
            <input
              type="text"
              name="gunung"
              class="form-control"
              placeholder="Nama Gunung"
              required
              value="<?= htmlspecialchars($edit_data['gunung'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
            >
          </div>
          <div class="col-md-3">
            <input
              type="text"
              name="jalur"
              class="form-control"
              placeholder="Nama Jalur"
              required
              value="<?= htmlspecialchars($edit_data['jalur'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
            >
          </div>
          <div class="col-md-2">
            <input
              type="number"
              name="harga"
              class="form-control"
              placeholder="Harga"
              min="1"
              required
              value="<?= htmlspecialchars($edit_data['harga'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
            >
          </div>
          <div class="col-md-3">
            <input
              type="url"
              name="maps_url"
              class="form-control"
              placeholder="Google Maps URL"
              required
              value="<?= htmlspecialchars($edit_data['maps_url'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
            >
          </div>
          <div class="col-md-1 d-grid">
            <button type="submit" class="btn btn-success">
              <?= $edit_data ? 'Update' : 'Tambah' ?>
            </button>
          </div>
        </div>
        <?php if ($edit_data): ?>
          <div class="mt-2">
            <a href="jalur.php" class="btn btn-sm btn-outline-secondary">Batal Edit</a>
          </div>
        <?php endif; ?>
      </form>
    </div>
  </div>

  <!-- Tabel Jalur -->
  <div class="card">
    <div class="card-header bg-success bg-opacity-10">
      <h5 class="mb-0 text-success">Daftar Jalur Pendakian</h5>
    </div>
    <div class="card-body table-responsive">
      <table class="table table-bordered table-hover align-middle">
        <thead>
          <tr>
            <th>No</th>
            <th>Gunung</th>
            <th>Jalur</th>
            <th>Harga</th>
            <th>Link Maps</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
        <?php $no = 1; while ($row = $jalur_list->fetch_assoc()): ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['gunung'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($row['jalur'],  ENT_QUOTES, 'UTF-8') ?></td>
            <td>Rp <?= number_format((int)$row['harga'], 0, ',', '.') ?></td>
            <td>
              <a
                href="<?= htmlspecialchars($row['maps_url'], ENT_QUOTES, 'UTF-8') ?>"
                target="_blank"
                class="btn btn-outline-primary btn-sm"
              >Lihat Maps</a>
            </td>
            <td>
              <a href="jalur.php?edit=<?= (int)$row['id'] ?>"
                 class="btn btn-warning btn-sm">Edit</a>
              <a href="jalur.php?hapus=<?= (int)$row['id'] ?>"
                 class="btn btn-danger btn-sm"
                 onclick="return confirm('Yakin ingin menghapus jalur ini?')"
              >Hapus</a>
            </td>
          </tr>
        <?php endwhile; ?>
        <?php if ($no === 1): ?>
          <tr>
            <td colspan="6" class="text-center text-muted">Belum ada data jalur.</td>
          </tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include_once '../../includes/footer.php'; ?>

<?php
/*
  Keamanan Dasar:
  - auth_admin(): memastikan hanya admin yang mengakses.
  - intval()/is_numeric(): sanitasi parameter GET.
  - Prepared statements (prepare + bind_param): cegah SQL Injection.
  - htmlspecialchars(): escape output untuk mencegah XSS.
  - Whitelist pesan notifikasi: hindari injection lewat GET.
  - Validasi input form (required, min, type="url").
  - Disarankan (future improvement): gunakan metode POST + CSRF token untuk operasi hapus.
*/
?>
