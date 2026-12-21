<?php
require_once 'koneksi.php';
require_once 'includes/functions.php';
cek_login(); // Wajib login!

$jml_produk    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM produk"))['total'];
$jml_transaksi = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM transaksi"))['total'];
$pendapatan    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total_harga) AS total FROM transaksi"))['total'] ?? 0;

include 'includes/header.php';
?>

<div class="card">
    <h2>Selamat Datang, <?= htmlspecialchars($_SESSION['nama_lengkap']); ?>!</h2>
    <p style="color: #666; margin-top: 5px;">Kelola katalog buket dan pantau pesanan masuk dari halaman ini.</p>
</div>

<div class="katalog-grid">
    <div class="card" style="text-align: center;">
        <h3>Total Paket Buket</h3>
        <p style="font-size: 2rem; font-weight: bold; color: #d65a7e; margin: 10px 0;"><?= $jml_produk; ?></p>
        <a href="produk.php" class="btn btn-primary btn-sm">Kelola Data Buket</a>
    </div>
    <div class="card" style="text-align: center;">
        <h3>Total Pesanan Masuk</h3>
        <p style="font-size: 2rem; font-weight: bold; color: #28a745; margin: 10px 0;"><?= $jml_transaksi; ?></p>
        <p style="font-size: 0.9rem; color: #555; margin-bottom: 10px;">Total Omzet: <strong><?= rupiah($pendapatan); ?></strong></p>
        <a href="laporan.php" class="btn btn-success btn-sm">Lihat Riwayat Transaksi</a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
