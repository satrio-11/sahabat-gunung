<?php
// Footer statis dengan output escaping, atribut keamanan, dan lazy-loading untuk performa
?>
<footer class="bg-success bg-opacity-75 text-white mt-5" role="contentinfo">
  <div class="container py-4">
    <div class="row align-items-center">
      <div class="col-md-4 mb-3 mb-md-0 d-flex align-items-center">
        <!-- URL dan atribut di-escape untuk mencegah XSS -->
        <img
          src="<?= htmlspecialchars('/assets/img/logo.png', ENT_QUOTES, 'UTF-8') ?>"
          alt="Logo Sahabat Gunung"
          class="me-2 bg-white rounded p-1"
          style="height:48px;max-width:48px;object-fit:contain;"
          loading="lazy"
        >
        <div>
          <h5 class="mb-0 fw-bold">Sahabat Gunung</h5>
          <small class="text-white-50">
            Platform informasi dan layanan pendakian gunung di Indonesia.
          </small>
        </div>
      </div>
      <div class="col-md-4 mb-3 mb-md-0">
        <h6 class="fw-bold">Menu</h6>
        <ul class="list-unstyled mb-0">
          <li><a href="/index.php" class="text-white text-decoration-none">Beranda</a></li>
          <li><a href="/pages/forum.php" class="text-white text-decoration-none">Forum</a></li>
          <li><a href="/modules/tiket/list.php" class="text-white text-decoration-none">Tiket</a></li>
        </ul>
      </div>
      <div class="col-md-4">
        <h6 class="fw-bold">Kontak</h6>
        <ul class="list-unstyled mb-0">
          <li>📍 Jl. Petualang No. 88, Gunung Sejuk, Jateng</li>
          <li>✉️ <a href="mailto:info@sahabatgunung.id" class="text-white text-decoration-none">info@sahabatgunung.id</a></li>
          <li>☎️ <a href="tel:+622817654321" class="text-white text-decoration-none">(0281) 7654321</a></li>
        </ul>
      </div>
    </div>
    <hr class="bg-white my-3 opacity-50">
    <div class="text-center small">
      &copy; <?= htmlspecialchars(date('Y'), ENT_QUOTES, 'UTF-8') ?> Sahabat Gunung. All rights reserved.
    </div>
  </div>
</footer>
