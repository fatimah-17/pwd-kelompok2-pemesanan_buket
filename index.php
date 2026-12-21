<?php
require_once 'koneksi.php';
include 'includes/header.php';

$query_produk = mysqli_query($conn, "SELECT id_produk, kode_paket, nama_buket, harga, stok FROM produk ORDER BY kode_paket ASC");
?>

<div class="header-title">
    <h1>Buket Bunga AFN</h1>
    <p>- fresh flower bouquet -</p>
</div>

<form action="checkout.php" method="POST" id="formKatalog">
    <div class="katalog-grid">
        <?php while ($row = mysqli_fetch_assoc($query_produk)): ?>
        <div class="produk-card">
            <div class="produk-info">
                <h3>
                    <?= htmlspecialchars($row['kode_paket']); ?>
                    <span class="qty-badge d-none" id="badge-<?= (int)$row['id_produk']; ?>"></span>
                </h3>
                <div class="nama"><?= htmlspecialchars($row['nama_buket']); ?></div>
                <div class="harga"><?= rupiah($row['harga']); ?></div>
                <small class="text-sub d-block mb-1">Stok tersedia : <?= (int)$row['stok']; ?></small>

                <input type="hidden"
                    name="qty[<?= (int)$row['id_produk']; ?>]"
                    id="qty-<?= (int)$row['id_produk']; ?>"
                    class="input-qty"
                    data-harga="<?= (int)$row['harga']; ?>"
                    data-stok="<?= (int)$row['stok']; ?>"
                    value="0">
                
                <button type="button"
                    class="btn btn-primary btn-sm btn-tambah-item"
                    data-id="<?= (int)$row['id_produk']; ?>">
                   + Tambah 
                </button>
            </div>
        </div>
        <?php endwhile; ?>
    </div>

    <div class="summary-bar">
        <div>
            <p class="summary-qty">Jumlah Pesanan : <strong id="tampil-jumlah">0</strong> item</p>
            <p class="summary-total">Total Pesanan : <strong id="tampil-total">Rp 0</strong></p>
        </div>
        <div class="btn-group">
            <button type="button" id="btnResetPesanan" class="btn btn-secondary">Reset</button>
            <button type="submit" name="pesan_sekarang" class="btn btn-success">Pesan</button>
        </div>
    </div>
</form>

<?php
mysqli_free_result($query_produk);
mysqli_close($conn);
include 'includes/footer.php';
?>