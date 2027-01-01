<?php
require_once 'koneksi.php';
require_once 'includes/functions.php';
cek_login();

$sql    = "SELECT transaksi.*, pelanggan.nama_lengkap, pelanggan.no_hp,
           FROM transaksi INNER JOIN pelanggan ON transaksi.id_pelanggan = pelanggan.id_pelanggan
           ORDER BY transaksi.id_transaksi DESC";
$result = mysqli_query($conn, $sql);

include 'includes/header.php';
?>

<div class="card">
    <h2>Riwayat Transaksi Pemesanan</h2>
    <p class="text-muted mb-2">Daftar seluruh pesanan buket yang masuk dari pelanggan.</p>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Transaksi</th>
                    <th>Nama Pemesan</th>
                    <th>No. HP</th>
                    <th>Tgl. Pengambilan</th>
                    <th>Total Harga</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && mysqli_num_rows($result) > 0): ?>
                    <?php $no = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><strong><?= htmlspecialchars($row['kode_transaksi']); ?></strong></td>
                        <td><?= htmlspecialchars($row['nama_lengkap']); ?></td>
                        <td><?= htmlspecialchars($row['no_hp']); ?></td>
                        <td><?= date('d-m-Y', strtotime($row['tgl_pengambilan'])); ?></td>
                        <td><strong><?= rupiah($row['total_harga']); ?></strong></td>
                        <td>
                            <a href="detail_transaksi.php?id=<?= (int)$row['id_transaksi']; ?>" 
                            class="btn btn-primary btn-sm">Detail Pesanan</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center text-sub">Belum ada data transaksi.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
if ($result) mysqli_free_result($result);
mysqli_close($conn);
include 'includes/footer.php';
?>