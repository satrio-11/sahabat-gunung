<?php
// includes/auth.php — helper session & access control dengan pengamanan tambahan

// 1) Konfigurasi cookie session agar hanya lewat HTTPS, HttpOnly, dan SameSite=Strict
$secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'domain'   => '',         // sesuaikan domain produksi jika perlu
    'secure'   => $secure,    // hanya kirim cookie lewat HTTPS jika tersedia
    'httponly' => true,       // mencegah JavaScript mengakses session cookie
    'samesite' => 'Strict'    // melindungi dari CSRF
]);

// 2) Mulai session jika belum
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 3) Prevent session fixation: regenerasi ID session sekali di awal
if (empty($_SESSION['__session_initiated'])) {
    session_regenerate_id(true);
    $_SESSION['__session_initiated'] = true;
}

/**
 * Hanya user yang sudah login boleh akses halaman ini.
 * Redirect ke login jika belum login.
 */
function auth_user() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: /auth/login.php');
        exit;
    }
}

/**
 * Hanya admin yang boleh akses halaman ini.
 * Redirect ke login jika belum login sebagai admin.
 */
function auth_admin() {
    if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
        header('Location: /auth/login.php');
        exit;
    }
}

/**
 * Jika sudah login, redirect ke beranda.
 * (Digunakan di halaman login/register agar tidak bisa diakses saat sudah login)
 */
function redirect_if_loggedin() {
    if (isset($_SESSION['user_id'])) {
        header('Location: /index.php');
        exit;
    }
}
