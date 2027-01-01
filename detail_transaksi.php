<?php
require_once 'koneksi.php';
require_once 'includes/functions.php';

$id_raw    = isset($_GET['id']) ? trim($_GET['id']) : '';
$transaksi = null;
$items     = [];

if ($id_raw !== '' && ctype_digit($id_raw)) {
    $id_transaksi = (int) $id_raw;

    $sql_h = "SELECT transaksi.*, pelanggan.nama_lengkap, pelanggan.np_hp, pelanggan.alamat
             FROM transaksi 
             INNER JOIN pelanggan ON transaksi.id_pelanggan = pelanggan.id_pelanggan 
             WHERE transaksi.id_transaksi = ?";
    $stmt_h = mysqli_prepare($conn, $sql_h);
    if ($stmt_h) {
        mysqli_stmt_bind_param($stmt_h, "i", $id_transaksi);
        mysqli_stmt_execute($stmt_h);
        $res_h     = mysqli_stmt_get_result($stmt_h);
        $transaksi = mysqli_fetch_assoc($res_h);
        mysqli_stmt_close($stmt_h);
    }

    if ($transaksi) {
        $sql_d = "SELECT detail_transaksi.*, produk.kode_paket, produk.nama_buket, produk.harga 
                  FROM detail_transaksi 
                  INNER JOIN produk ON detail_transaksi.id_produk = produk.id_produk 
                  WHERE detail_transaksi.id_transaksi = ?";
        $stmt_d = mysqli_prepare($conn, $sql_d);
        if ($stmt_d) {
            mysqli_stmt_bind_param($stmt_d, "i", $id_transaksi);
            mysqli_stmt_execute($stmt_d);
            $res_d = mysqli_stmt_get_result($stmt_d);
            while ($row_d = mysqli_fetch_assoc($res_d)) {
                $items[] = $row_d;
            }
            mysqli_stmt_close($stmt_d);
        }
    }
}
mysqli_close($conn);

include 'includes/header.php';
?>

<div class="card card-lg">
    <?php if ($transaksi): ?>
        <?php if (isset($_GET['baru'])): ?>
            <div class="alert alert-success no-print">
                Pesanan Anda berhasil dibuat! Silakan simpan atau cetak bukti pemesanan di bawah ini.
            </div>
        <?php endif; ?>

        <div class="header-title">
            <h1>Detail Pemesanan Buket</h1>
            <p>Buket Bunga AFN - Kode Transaksi: <strong><?= htmlspecialchars($transaksi['kode_transaksi']); ?></strong></p>
        </div>

        <table class="mb-3">
            <tr>
                <th class="col-label-nota">Nama Pemesan</th>
                <td><?= htmlspecialchars($transaksi['nama_lengkap']); ?></td>
            </tr>
            <tr>
                <th>No. HP</th>
                <td><?= htmlspecialchars($transaksi['no_hp']); ?></td>
            </tr>
            <tr>
                <th>Tanggal Pesan</th>
                <td><?= date('d-m-Y H:i', strtotime($transaksi['tgl_transaksi'])); ?></td>
            </tr>
            <tr>
                <th>Tanggal Pengambilan</th>
                <td><strong><?= date('d-m-Y', strtotime($transaksi['tgl_pengambilan'])); ?></strong></td>
            </tr>
            <tr>
                <th>Alamat</th>
                <td><?= nl2br(htmlspecialchars($transaksi['alamat'])); ?></td>
            </tr>
            <tr>
                <th>Kartu Ucapan</th>
                <td><?= $transaksi['kartu_ucapan'] !== '' && $transaksi['kartu_ucapan'] !== null ? nl2br(htmlspecialchars($transaksi['kartu_ucapan'])) : '<em>- Tidak ada kartu ucapan -</em>'; ?></td>
            </tr>
        </table>

        <h3>Rincian Paket Buket</h3>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Paket</th>
                        <th>Nama Buket</th>
                        <th>Harga Satuan</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($items as $item): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars($item['kode_paket']); ?></td>
                        <td><?= htmlspecialchars($item['nama_buket']); ?></td>
                        <td><?= rupiah($item['harga']); ?></td>
                        <td><?= (int)$item['jumlah']; ?></td>
                        <td><?= rupiah($item['subtotal']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <tr>
                        <th colspan="5" class="text-right">Total Pembayaran</th>
                        <th class="total-nota-cell"><?= rupiah($transaksi['total_harga']); ?></th>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="no-print flex-between mt-4">
            <?php if (isset($_SESSION['id_user'])): ?>
                <a href="laporan.php" class="btn btn-secondary">Kembali ke Riwayat Transaksi</a>
            <?php else: ?>
                <a href="index.php" class="btn btn-secondary">Pesan Lagi</a>
            <?php endif; ?>
            <button type="button" id="btnCetakStruk" class="btn btn-primary">Cetak Struk</button>
        </div>
    <?php else: ?>
        <div class="alert alert-danger">Data transaksi tidak ditemukan atau ID tidak valid.</div>
        <a href="index.php" class="btn btn-secondary">Kembali ke Beranda</a>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>