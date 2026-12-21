<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek apakah admin sudah login
function cek_login() {
    if (!isset($_SESSION['id_admin'])) {
        header("Location: login.php?pesan=belum_login");
        exit;
    }
}

// Format angka ke Rupiah
function rupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}
?>
