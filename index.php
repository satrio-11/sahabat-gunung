<?php
// index.php — Halaman Beranda Sahabat Gunung
// Catatan Keamanan Dasar:
// 1. session_start() dikelola di includes/header.php, memastikan session tersedia.
// 2. Whitelist data gunung dalam array $gunung_list, mencegah arbitrary data injection.
// 3. htmlspecialchars() pada semua output dinamis (nama gunung, alt text).
// 4. Casting (int) pada ID sebelum digunakan di URL untuk mencegah injeksi parameter.
// 5. Tidak ada input GET/POST di halaman ini, sehingga minimal risiko SQL Injection/XSS.

// 1) Judul & header
$title = "Sahabat Gunung";
include_once 'includes/header.php';

// 2) Data daftar gunung (whitelist)
$gunung_list = [
    ['id'=>1, 'img'=>'gunung sindoro.jpeg', 'nama'=>'Gunung Sindoro'],
    ['id'=>2, 'img'=>'slamet.jpeg',          'nama'=>'Gunung Slamet'],
    ['id'=>3, 'img'=>'sumbing.jpeg',         'nama'=>'Gunung Sumbing'],
    ['id'=>4, 'img'=>'merbabu suwanting.jpeg','nama'=>'Gunung Merbabu'],
    ['id'=>5, 'img'=>'lawu.png',             'nama'=>'Gunung Lawu'],
    ['id'=>6, 'img'=>'gunung prau.jpeg',     'nama'=>'Gunung Prau'],
];
?>

<!-- Hero Section -->
<section class="bg-success bg-opacity-25 py-5 mb-4">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-7">
        <h1 class="display-5 fw-bold mb-3 text-success">Sahabat Gunung</h1>
        <p class="lead mb-4">
          Platform digital untuk para pendaki, membantu merencanakan pendakian gunung, pesan tiket jalur resmi, serta diskusi dan berbagi info jalur dan pengalaman bersama pendaki seluruh Indonesia.
        </p>
        <?php if (empty($_SESSION['username'])): ?>
          <a href="auth/login.php"    class="btn btn-success btn-lg me-2">Login</a>
          <a href="auth/register.php" class="btn btn-outline-success btn-lg">Daftar</a>
        <?php else: ?>
          <a href="modules/tiket/list.php" class="btn btn-success btn-lg">Pesan Tiket Pendakian</a>
        <?php endif; ?>
      </div>
      <div class="col-md-5 text-center d-none d-md-block">
        <img src="assets/img/logo.png" alt="Logo Sahabat Gunung" style="max-height: 230px;">
      </div>
    </div>
  </div>
</section>

<!-- Section: Daftar Gunung -->
<div class="container mb-5">
  <h3 class="mb-4 text-success text-center">Daftar Gunung Populer</h3>
  <div class="row g-4">
    <?php foreach ($gunung_list as $g): ?>
      <?php $id = (int)$g['id']; ?>
      <div class="col-12 col-sm-6 col-md-4">
        <a href="pages/gunung_detail.php?id=<?= $id ?>"
           class="text-decoration-none text-dark">
          <div class="card h-100 shadow-sm">
            <img src="assets/img/<?= htmlspecialchars($g['img'], ENT_QUOTES, 'UTF-8') ?>"
                 class="card-img-top"
                 alt="<?= htmlspecialchars($g['nama'], ENT_QUOTES, 'UTF-8') ?>"
                 style="height:170px;object-fit:cover;">
            <div class="card-body text-center">
              <h5 class="card-title mb-0"><?= htmlspecialchars($g['nama'], ENT_QUOTES, 'UTF-8') ?></h5>
            </div>
          </div>
        </a>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<!-- Tentang -->
<div class="container mb-5">
  <div class="row align-items-center">
    <div class="col-md-5 mb-3 mb-md-0">
      <img src="assets/img/pemandangan.jpg"
           alt="Pemandangan Gunung"
           class="img-fluid rounded shadow">
    </div>
    <div class="col-md-7">
      <h3 class="text-success mb-3">Tentang Sahabat Gunung</h3>
      <p>
        <strong>Sahabat Gunung</strong> adalah platform untuk kemudahan pemesanan tiket pendakian gunung di Indonesia secara online, update info jalur, serta forum diskusi komunitas pendaki. Misi kami membantu petualanganmu lebih mudah, aman, dan menyenangkan!
      </p>
      <ul>
        <li>Pemesanan tiket resmi & cepat</li>
        <li>Info jalur & basecamp up-to-date</li>
        <li>Forum komunitas & diskusi</li>
        <li>Dukungan destinasi gunung Jawa Tengah dan sekitarnya</li>
      </ul>
    </div>
  </div>
</div>

<?php include_once 'includes/footer.php'; ?>
