<?php
// modules/tiket/form.php — Form Pemesanan & Edit Tiket dengan catatan & keamanan dasar
// Catatan Keamanan Dasar:
// 1. auth_user(): pastikan hanya user terautentikasi dapat mengakses.
// 2. filter_input(): sanitasi parameter GET id, gunung, jalur.
// 3. Prepared statements: mencegah SQL Injection pada SELECT tiket dan jalur.
// 4. htmlspecialchars(): escape semua output agar aman dari XSS.
// 5. Validasi minimal: cek parameter gunung tidak kosong.

include_once '../../includes/auth.php';
auth_user();
include_once '../../config/koneksi.php';
include_once '../../includes/header.php';

// Helper: mapping nama gunung ke ID (untuk tombol kembali)
function gunung_id($nama) {
    $daftar = [
        'Gunung Sindoro' => 1,
        'Gunung Slamet'  => 2,
        'Gunung Sumbing' => 3,
        'Gunung Merbabu'=> 4,
        'Gunung Lawu'    => 5,
        'Gunung Prau'    => 6,
        'Gunung Ungaran' => 7,
        'Gunung Muria'   => 8,
    ];
    return $daftar[$nama] ?? 1;
}

// --- MODE: Tambah / Edit ---
$mode_edit = false;
$id        = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$gunung    = filter_input(INPUT_GET, 'gunung', FILTER_UNSAFE_RAW) ?: '';
$jalur     = filter_input(INPUT_GET, 'jalur', FILTER_UNSAFE_RAW) ?: '';
$nama      = $_SESSION['username'] ?? '';
$tanggal   = '';

if ($id > 0) {
    $mode_edit = true;
    // SELECT tiket milik user yang login
    $stmt = $conn->prepare("SELECT gunung, jalur, nama, tanggal FROM tiket WHERE id=? AND user_id=?");
    $stmt->bind_param("ii", $id, $_SESSION['user_id']);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if (!$row) {
        echo "<div class='container py-5'><div class='alert alert-danger'>Tiket tidak ditemukan.</div></div>";
        include_once '../../includes/footer.php';
        exit;
    }
    $gunung  = $row['gunung'];
    $jalur   = $row['jalur'];
    $nama    = $row['nama'];
    $tanggal = $row['tanggal'];
}

// Validasi gunung
if (!$gunung) {
    echo "<div class='container py-5'><div class='alert alert-danger'>Parameter gunung tidak valid!</div></div>";
    include_once '../../includes/footer.php';
    exit;
}

// Ambil jalur berdasarkan gunung (prepared statement)
$jalur_data = [];
$stmtJ = $conn->prepare("SELECT jalur, harga, maps_url FROM jalur_pendakian WHERE gunung=? ORDER BY jalur ASC");
$stmtJ->bind_param("s", $gunung);
$stmtJ->execute();
$resJ = $stmtJ->get_result();
while ($r = $resJ->fetch_assoc()) {
    $jalur_data[] = $r;
}
$stmtJ->close();

// Initial value
$harga    = 0;
$maps_url = '';
foreach ($jalur_data as $j) {
    if ($j['jalur'] === $jalur) {
        $harga    = $j['harga'];
        $maps_url = $j['maps_url'];
        break;
    }
}
if (!$maps_url) {
    $maps_url = 'https://www.google.com/maps?output=embed';
}
?>
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="card shadow">
        <div class="card-body">
          <h3 class="text-success text-center mb-4"><?= $mode_edit ? 'Edit Tiket Pendakian' : 'Pesan Tiket Pendakian' ?></h3>
          <form action="proses.php" method="post" id="form-tiket">
            <?php if ($mode_edit): ?>
              <input type="hidden" name="id" value="<?= (int)$id ?>">
            <?php endif; ?>
            <div class="mb-3">
              <label class="form-label">Nama Lengkap</label>
              <input type="text" class="form-control" name="nama" required
                     value="<?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="mb-3">
              <label class="form-label">Tanggal Pendakian</label>
              <input type="date" class="form-control" name="tanggal" required
                     value="<?= htmlspecialchars($tanggal, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="mb-3">
              <label class="form-label">Gunung</label>
              <input type="text" class="form-control" name="gunung"
                     value="<?= htmlspecialchars($gunung, ENT_QUOTES, 'UTF-8') ?>" readonly>
            </div>
            <div class="mb-3">
              <label class="form-label">Jalur Pendakian</label>
              <select name="jalur" id="jalur" class="form-control" required>
                <option value="">-- Pilih Jalur --</option>
                <?php foreach ($jalur_data as $j): ?>
                  <option value="<?= htmlspecialchars($j['jalur'], ENT_QUOTES, 'UTF-8') ?>"
                          data-harga="<?= (int)$j['harga'] ?>"
                          data-maps="<?= htmlspecialchars($j['maps_url'], ENT_QUOTES, 'UTF-8') ?>"
                    <?= $j['jalur'] === $jalur ? 'selected' : '' ?>>
                    <?= htmlspecialchars($j['jalur'], ENT_QUOTES, 'UTF-8') ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label">Harga Tiket</label>
              <input type="text" class="form-control" id="harga-tiket" readonly
                     value="Rp <?= number_format((int)$harga, 0, ',', '.') ?>">
            </div>
            <div class="mb-3">
              <label class="form-label">Lokasi Basecamp (Maps)</label>
              <div class="ratio ratio-16x9 rounded overflow-hidden" id="maps-area">
                <iframe loading="lazy" allowfullscreen style="border:0;"
                        src="<?= htmlspecialchars($maps_url, ENT_QUOTES, 'UTF-8') ?>">
                </iframe>
              </div>
              <p class="small text-muted mt-1" id="label-lokasi">
                <?= htmlspecialchars($gunung . ' via ' . $jalur, ENT_QUOTES, 'UTF-8') ?> Basecamp
              </p>
            </div>
            <div class="d-grid">
              <button type="submit" class="btn btn-success"><?= $mode_edit ? 'Update Tiket' : 'Pesan Tiket' ?></button>
            </div>
            <div class="mt-3 text-center">
              <a href="../../pages/gunung_detail.php?id=<?= gunung_id($gunung) ?>"
                 class="btn btn-outline-success btn-sm">Kembali ke Jalur Lain</a>
            </div>
          </form>
          <div class="text-muted small mt-2">
            * Pilih jalur, harga & maps akan berubah otomatis.<br>
            * Gunung tidak dapat diubah dari sini.
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<script>
// Format angka ke rupiah
function toRupiah(angka) {
    return !angka || isNaN(angka) ? '-' : 'Rp ' + Number(angka).toLocaleString('id-ID');
}

// Update harga & maps otomatis
document.addEventListener('DOMContentLoaded', function() {
  const jalurSelect = document.getElementById('jalur');
  const hargaInput  = document.getElementById('harga-tiket');
  const mapsArea    = document.getElementById('maps-area');
  const labelLokasi = document.getElementById('label-lokasi');
  const gunungVal   = <?= json_encode($gunung, JSON_HEX_TAG) ?>;

  function updateHargaMaps() {
    const opt   = jalurSelect.selectedOptions[0];
    const harga = opt.getAttribute('data-harga');
    const maps  = opt.getAttribute('data-maps');
    const jalur = opt.value;

    hargaInput.value = toRupiah(harga);
    labelLokasi.innerHTML = gunungVal + ' via ' + jalur + ' Basecamp';

    mapsArea.innerHTML = '<iframe loading="lazy" allowfullscreen style="border:0;"'
                       + ' src="' + maps + '"></iframe>';
  }

  jalurSelect.addEventListener('change', updateHargaMaps);
  updateHargaMaps();
});
</script>
<?php include_once '../../includes/footer.php'; ?>
