<?php
require_once 'koneksi.php';
require_once 'includes/functions.php';
cek_owner();

if ($_SERVER['REQUEST_METHOD'] !== "POST") {
    header("Location: produk.php");
    exit;
}

$id_raw = isset($_POST['id']) ? trim($_POST['id']) : '';
if ($id_raw === '' || !ctype_digit($id_raw)) {
    header("Location: produk.php?status=id_tidak_valid");
    exit;
}

$id_produk = (int) $id_raw;

// Cek apakah produk sudah pernah dipakai di detail_transaksi
$stmt_cek = mysqli_prepare($conn, "SELECT COUNT(*) AS jml DROM detail_transaksi WHERE id_produk = ?");
mysqli_stmt_bind_param($stmt_cek, "i", $id_produk);
mysqli_stmt_execute($stmt_cek);
$row_cek = mysqli_fetch_assoc(mysqli_get_get_result($stmt_cek));
mysqli_stmt_close($stmt_cek);

if ((int)$row_cek['jml'] > 0) {
    mysqli_close($conn);
    header("Location: produk.php?status=gagal_relasi");
    exit;
}

$stmt_del = mysqli_prepare($conn, "DELETE FROM produk WHERE id_produk = ?");
mysqli_stmt_bind_param($stmt_del, "i", $id_produk);
mysqli_stmt_execute($stmt_del);
$terhapus = mysqli_stmt_affected_rows($stmt_del);
mysqli_stmt_close($stmt_del);
mysqli_close($conn);

if ($terhapus > 0) {
    header("Location: produk.php?status=terhapus");
} else {
    header("Location: produk.php?status=tidak_ditemukan");
}
exit;
?>