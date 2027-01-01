<?php
require_once 'koneksi.php';
require_once 'includes/functions.php';
cek_login();

$status = isset($_GET['status']) ? $_GET['status'] : '';
$sql = "SELECT * FROM produk ORDER BY kode_paket ASC";
$hasil = mysqli_query($conn, $sql);

include 'includes/header.php';
?>

<div class="card">
    <div class="flex-between mb-2">
        <h2>Daftar Paket Buket</h2>
        <a href="tambah_produk.php" class="btn btn-primary">+ Tambah Buket</a>
    </div>

    <?php if ($status === 'tambah_sukses'): ?>
        <div class="alert alert-succes">Paket buket baru berhasil ditambahkan!</div>
    <?php elseif ($status === 'ubah_sukses'): ?>
        <div class="alert alert-succes">Data paket buket berhasil diperbarui!</div>
    <?php elseif ($status === 'terhapus'): ?>
        <div class="alert alert-succes">Data paket buket berhasil dihapus.</div>
    <?php elseif ($status === 'akses_ditolak'): ?>
        <div class="alert alert-danger">Akses ditolak! 
        Hanya Owner yang dapat menghapus produk.</div>
    <?php elseif ($status === 'gagal_relasi'): ?>
        <div class="alert alert-danger">Gagal menghapus! Paket buket ini sudah memiliki riwayat transaksi.</div>
    <?php elseif ($status === 'id_tidak valid'): ?>
        <div class="alert alert-danger">ID data tidak valid.</div>
    <?php elseif ($status === 'tidak_ditemukan'): ?>
        <div class="alert alert-danger">Data tidak ditemukan atau sudah dihapus.</div>
    <?php endif; ?>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Paket</th>
                    <th>Nama Buket</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($hasil && mysqli_num_rows($hasil) > 0): ?>
                    <?php $no = 1; while ($row = mysqli_fetch_assoc($hasil)): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><strong><?= htmlspecialchars($row['kode_buket']); ?></strong></td>
                        <td><strong><?= htmlspecialchars($row['nama_buket']); ?></strong></td>
                        <td><?= rupiah($row['harga']); ?></td>
                        <td><?= (int)$row['stok']; ?></td>
                        <td>
                            <a href="ubah_produk.php?id=<? (int)$row['id_produk']; ?>" class="btn btn-warning btn-sm">Ubah</a>

                            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'owner'): ?>
                                <form action="hapus_produk.php" method="POST" class="d-inline" 
                                        onsubmit="return confirm('Yakin ingin menghapus <?= htmlspecialchars($row['kode_paket']); ?> - <?= htmlspecialchars($row['nama_buket']); ?>?');">
                                    <input type="hidden" name="id" value="<?= (int)$row['id_produk']; ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center text-sub">Belum ada data paket buket.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
if ($hasil) mysqli_free_result($hasil);
mysqli_close($conn);
include 'includes/footer.php';
?>