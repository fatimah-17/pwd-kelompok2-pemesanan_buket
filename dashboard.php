<?php
require_once 'koneksi.php';
require_once 'includes/functions.php';
cek_login();

$jml_produk    = (int)(mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM produk"))['total'] ?? 0);
$row_tr        = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS jml, COALESCE(SUM(total_harga), 0) AS omzet FROM transaksi"));
$jml_transaksi = (int)($row_tr['jml'] ?? 0);
$pendapatan    = (int)($row_tr['omzet'] ?? 0);

include 'includes/header.php';
?>

<div class="card">
    <h2>Selamat Datang, <?= htmlspecialchars($_SESSION['nama_lengkap'] ?? ''); ?>!</h2>
    <p class="text-muted mt-1">Role aktif: <strong><?= htmlspecialchars(strtoupper($_SESSION['role'] ?? 'admin')); ?></strong></p>
</div>

<div class="dashboard-grid">
    <div class="card text-center">
        <h3>Total Paket Buket</h3>
        <p class="stat-number-pink"><?= $jml_produk; ?></p>
        <a href="produk.php" class="btn btn-primary btn-sm">Kelola Data Buket</a>
    </div>
    <div class="card text-center">
        <h3>Total Pesanan Masuk</h3>
        <p class="stat-number-green"><?= $jml_transaksi; ?></p>
        <p class="stat-sub">Total Omzet: <strong><?= rupiah($pendapatan); ?></strong></p>
        <a href="laporan.php" class="btn btn-success btn-sm">Lihat Riwayat Transaksi</a>
    </div>
</div>

<?php
mysqli_close($conn);
include 'includes/footer.php';
?>