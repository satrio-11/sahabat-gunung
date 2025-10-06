<?php if(session_status() == PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($title) ? $title : 'Sahabat Gunung' ?></title>
  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <!-- Custom CSS -->
  <link rel="stylesheet" href="/assets/css/styles.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="/index.php">
      <img src="/assets/img/logo.png" alt="Logo" height="36" class="me-2">
      <span>Sahabat Gunung</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNavbar">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link<?= basename($_SERVER['SCRIPT_NAME'])=='index.php' ? ' active' : '' ?>" href="/index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link<?= strpos($_SERVER['SCRIPT_NAME'],'forum')!==false ? ' active' : '' ?>" href="/pages/forum.php">Forum</a>
        </li>
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
        <li class="nav-item">
          <a class="nav-link<?= strpos($_SERVER['SCRIPT_NAME'],'admin')!==false ? ' active' : '' ?>" href="/modules/admin/dashboard.php">Admin</a>
        </li>
        <?php else: ?>
        <li class="nav-item">
          <a class="nav-link<?= strpos($_SERVER['SCRIPT_NAME'],'tiket')!==false ? ' active' : '' ?>" href="/modules/tiket/list.php">Tiket</a>
        </li>
        <?php endif; ?>
      </ul>
      <div class="d-flex">
        <?php if (isset($_SESSION['username'])): ?>
          <span class="me-2 text-success fw-semibold d-none d-lg-block" title="Akun"><?= htmlspecialchars($_SESSION['username']) ?></span>
          <a href="/auth/logout.php" class="btn btn-success ms-2" id="btnLogout">Logout</a>
        <?php else: ?>
          <a href="/auth/login.php" class="btn btn-outline-success ms-2">Login</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>

<!-- Konfirmasi Logout (gunakan sekali saja di bawah navbar) -->
<script>
document.addEventListener('DOMContentLoaded', function() {
  var btnLogout = document.getElementById('btnLogout');
  if (btnLogout) {
    btnLogout.addEventListener('click', function(e) {
      if(!confirm('Yakin ingin logout?')) e.preventDefault();
    });
  }
});
</script>
