<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function rupiah($angka) {
    return "Rp " . number_format((int)$angka, 0, ',', '.');
}

function cek_login() {
    if (!isset($_SESSION['id_user'])) {
        header("Location: login.php");
        exit;
    }
}

function cek_owner() {
    cek_login();
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'owner') {
        header("Location: produk.php?status=akses_ditolak");
        exit;
    }
}