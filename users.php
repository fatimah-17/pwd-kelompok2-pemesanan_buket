<?php
require_once 'koneksi.php';

$akun = [
    ['owner', 'owner123', 'Pemilik AFN', 'owner'],
    ['admin', 'admin123', 'Admin AFN', 'admin'],
];

$stmt = mysqli_prepare(
    $conn,
    "INSERT INTO users (username, password, nama_lengkap, role) VALUES (?, ?, ?, ?)
     ON DUPLICATE KEY UPDATE nama_lengkap = VALUES(nama_lengkap), role = VALUES(role)"
);

foreach ($akun as $a) {
    $hash = password_hash($a[1], PASSWORD_DEFAULT);
    mysqli_stmt_bind_param($stmt, "ssss", $a[0], $hash, $a[2], $a[3]);
    mysqli_stmt_execute($stmt);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
echo "Akun owner (owner/owner123) dan admin (admin/admin123) siap dipakai.";