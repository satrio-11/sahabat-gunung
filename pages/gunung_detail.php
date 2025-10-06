<?php
// pages/gunung_detail.php — Detail Gunung & Pilih Jalur
// Catatan Keamanan Dasar:
// 1. filter_input(): validasi parameter GET 'id' agar integer.
// 2. Whitelist $gunung_list: mencegah akses ID yang tidak ada.
// 3. Prepared statements: cegah SQL Injection saat SELECT jalur.
// 4. htmlspecialchars(): escape output untuk mencegah XSS.
// 5. Casting (int) pada ID sebelum penggunaan.
// 6. Exit segera setelah error untuk mencegah eksekusi lebih lanjut.

include_once '../includes/header.php';
include_once '../config/koneksi.php';

// 1) Validasi ID gunung dari GET
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;

// 2) Data gunung yang di-whitelist
$gunung_list = [
  1 => ['nama'=>'Gunung Sindoro',  'img'=>'../assets/img/Gunung Sindoro.jpeg', 'deskripsi'=>'Gunung Sindoro (3.153 mdpl) adalah salah satu gunung favorit pendaki Jawa Tengah dengan pemandangan savana dan sunrise.'],
  2 => ['nama'=>'Gunung Slamet',   'img'=>'../assets/img/slamet.jpeg',             'deskripsi'=>'Gunung tertinggi di Jawa Tengah (3.428 mdpl), dikenal jalur menantang dan pemandangan kawah aktif.'],
  3 => ['nama'=>'Gunung Sumbing',  'img'=>'../assets/img/Sumbing.jpeg',           'deskripsi'=>'Gunung Sumbing (3.371 mdpl) adalah gunung tertinggi kedua di Jawa Tengah, terkenal jalur terjalnya.'],
  4 => ['nama'=>'Gunung Merbabu',  'img'=>'../assets/img/merbabu suwanting.jpeg','deskripsi'=>'Gunung Merbabu (3.145 mdpl) punya jalur padang sabana dan sunrise meriah.'],
  5 => ['nama'=>'Gunung Lawu',     'img'=>'../assets/img/lawu.png',               'deskripsi'=>'Gunung Lawu (3.265 mdpl) favorit pendaki Jawa Tengah & Timur, terkenal dengan mistis dan sunrise.'],
  6 => ['nama'=>'Gunung Prau',     'img'=>'../assets/img/Gunung Prau.jpeg',      'deskripsi'=>'Gunung Prau (2.565 mdpl) destinasi populer buat pemula, view sunrise dan bukit teletubbies.'],
];

// 3) Cek keberadaan ID dalam whitelist
if (!isset($gunung_list[$id])) {
    echo "<div class='container py-5'><div class='alert alert-danger'>Data gunung tidak ditemukan!</div></div>";
    include_once '../includes/footer.php';
    exit;
}

// 4) Ambil data gunung
$g = $gunung_list[$id];
$nama_gunung = $g['nama'];

// 5) Ambil daftar jalur (prepared statement)
$jalur_list = [];
$stmt = $conn->prepare("SELECT * FROM jalur_pendakian WHERE gunung = ?");
$stmt->bind_param("s", $nama_gunung);
$stmt->execute();
$res = $stmt->get_result();
while ($row = $res->fetch_assoc()) {
    $jalur_list[] = $row;
}
$stmt->close();
?>

<div class="container py-5">
  <div class="row mb-4 align-items-center">
    <div class="col-md-6 mb-3 mb-md-0">
      <img
        src="<?= htmlspecialchars($g['img'], ENT_QUOTES, 'UTF-8') ?>"
        alt="<?= htmlspecialchars($g['nama'], ENT_QUOTES, 'UTF-8') ?>"
        class="img-fluid rounded shadow"
        style="max-height:370px;"
      >
    </div>
    <div class="col-md-6">
      <h2 class="mb-2 text-success"><?= htmlspecialchars($g['nama'], ENT_QUOTES, 'UTF-8') ?></h2>
      <p><?= htmlspecialchars($g['deskripsi'], ENT_QUOTES, 'UTF-8') ?></p>
      <hr>
      <h5>Pilih Jalur Pendakian:</h5>
      <div class="list-group">
        <?php if (empty($jalur_list)): ?>
          <div class="alert alert-warning">Belum ada jalur pendakian terdaftar.</div>
        <?php else: ?>
          <?php foreach ($jalur_list as $jalur): ?>
            <a
              href="../modules/tiket/form.php?gunung=<?= urlencode($g['nama']) ?>&jalur=<?= urlencode($jalur['jalur']) ?>"
              class="list-group-item list-group-item-action mb-2"
            >
              <?= htmlspecialchars($jalur['jalur'], ENT_QUOTES, 'UTF-8') ?>
            </a>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
      <a href="../index.php" class="btn btn-link mt-3">&larr; Kembali ke Beranda</a>
    </div>
  </div>
</div>

<?php include_once '../includes/footer.php'; ?>
