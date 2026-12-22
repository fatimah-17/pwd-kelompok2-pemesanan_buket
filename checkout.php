<?php
require_once 'koneksi.php';
require_once 'includes/functions.php';

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['proses_checkout'])) {
    $nama_lengkap    = isset($_POST['nama_lengkap']) ? trim($_POST['nama_lengkap']) : '';
    $no_hp           = isset($_POST['no_hp']) ? trim($_POST['no_hp']) : '';
    $tgl_pengambilan = isset($_POST['tgl_pengambilan']) ? trim($_POST['tgl_pengambilan']) : '';
    $alamat          = isset($_POST['alamat']) ? trim($_POST['alamat']) : '';
    $kartu_ucapan    = isset($_POST['kartu_ucapan']) ? trim($_POST['kartu_ucapan']) : '';
    $items           = $_POST['items'] ?? [];

    if (empty($nama_lengkap)) {
        $errors[] = "Nama lengkap tidak boleh kosong.";
    }
    if (empty($no_hp)) {
        $errors[] = "Nomor HP tidak boleh kosong.";
    } elseif (!ctype_digit($no_hp)) {
        $errors[] = "Nomor HP hanya boleh berisi angka.";
    }
    if (empty($tgl_pengambilan)) {
        $errors[] = "Tanggal pengambilan wajib diisi.";
    }
    if (empty($alamat)) {
        $errors[] = "Alamat tidak boleh kosong.";
    }
    if (empty($items) || !is_array($items)) {
        $errors[] = "Tidak ada paket buket yang dipilih.";
    }

    if (empty($errors)) {
        $total_harga  = 0;
        $detail_valid = [];

        $stmt_prod = mysqli_prepare($conn, "SELECT harga, stok FROM produk WHERE id_produk = ?");
        foreach ($items as $id_prod_raw => $qty_raw) {
            if (ctype_digit((string)$id_prod_raw) && ctype_digit((string)$qty_raw) && (int)$qty_raw > 0) {
                $id_p = (int)$id_prod_raw;
                $qty  = (int)$qty_raw;

                mysqli_stmt_bind_param($stmt_prod, "i", $id_p);
                mysqli_stmt_execute($stmt_prod);
                $res_p = mysqli_stmt_get_result($stmt_prod);
                if ($row_p = mysqli_fetch_assoc($res_p)) {
                    $sub = $row_p['harga'] * $qty;
                    $total_harga += $sub;
                    $detail_valid[] = [
                        'id_produk' => $id_p, 
                        'jumlah' => $qty, 
                        'subtotal' => $sub];
                }
            }
        }
        mysqli_stmt_close($stmt_prod);

        if (!empty($detail_valid) && $total_harga > 0) {
            $stmt_pel = mysqli_prepare($conn, "INSERT INTO pelanggan (nama_lengkap, no_hp, alamat) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($stmt_pel, "sss", $nama_lengkap, $no_hp, $alamat);

            if (mysqli_stmt_execute($stmt_pel)) {
                $id_pelanggan_baru = mysqli_insert_id($conn);
                mysqli_stmt_close($stmt_pel);

                $kode_transaksi = "AFN-" . date("Ymd") . "-" . rand(100, 999);
                $stmt_tr = mysqli_prepare($conn, "INSERT INTO transaksi (kode_transaksi, id_pelanggan, tgl_pengambilan, kartu_ucapan, total_harga) VALUES (?, ?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt_tr, "sissi", $kode_transaksi, $id_pelanggan_baru, $tgl_pengambilan, $kartu_ucapan, $total_harga);

                if (mysqli_stmt_execute($stmt_tr)) {
                    $id_transaksi_baru = mysqli_insert_id($conn);
                    mysqli_stmt_close($stmt_pel);

                    $stmt_det  = mysqli_prepare($conn, "INSERT INTO detail_transaksi (id_transaksi, id_produk, jumlah, subtotal) VALUES (?, ?, ?, ?)");
                    $stmt_stok = mysqli_prepare($conn, "UPDATE produk SET stok = stok - ? WHERE id_produk = ?");

                    foreach ($detail_valid as $d) {
                    mysqli_stmt_bind_param($stmt_det, "iiii", $id_transaksi_baru, $d['id_produk'], $d['jumlah'], $d['subtotal']);
                    mysqli_stmt_execute($stmt_det);

                    mysqli_stmt_bind_param($stmt_stok, "ii", $d['jumlah'], $d['id_produk']);
                    mysqli_stmt_execute($stmt_stok);
                }
                
                

                mysqli_stmt_close($stmt_det);
                mysqli_stmt_close($stmt_stok);
                mysqli_close($conn);

                header("Location: detail_transaksi.php?id=" . $id_transaksi_baru . "&baru=1");
                exit;
                }
            }
        }
    }
}

$pesanan_terpilih = [];
$total_harga_awal = 0;
$sumber_qty = isset($_POST['qty']) ? $_POST['qty'] : (isset($_POST['items']) ? $_POST['items'] : []);

if (is_array($sumber_qty)) {
    $stmt_katalog = mysqli_prepare($conn, "SELECT id_produk, kode_paket, nama_buket, harga FROM produk WHERE id_produk = ?");
    foreach ($sumber_qty as $id_produk => $jumlah) {
        if (ctype_digit((string)$id_produk) && ctype_digit((string)$jumlah) && (int)$jumlah > 0) {
            $id_p = (int)$id_produk;
            $qty  = (int)$jumlah;
            mysqli_stmt_bind_param($stmt_katalog, "i", $id_p);
            mysqli_stmt_execute($stmt_katalog);
            $res = mysqli_stmt_get_result($stmt_katalog);
            if ($prod = mysqli_fetch_assoc($res)) {$subtotal = $prod['harga'] * $qty;
                $total_harga_awal += $subtotal;
                $pesanan_terpilih[] = [
                    'id_produk'  => $prod['id_produk'],
                    'kode_paket' => $prod['kode_paket'],
                    'nama_buket' => $prod['nama_buket'],
                    'jumlah'     => $qty,
                    'subtotal'   => $subtotal
                ];
            }
        }
    }
    mysqli_stmt_close($stmt_katalog);
}

if (empty($pesanan_terpilih)) {
    header("Location: index.php");
    exit;
}

include 'includes/header.php';
?>

<div class="card card-lg">
    <div class="header-title">
        <h1>Form Pemesanan Buket</h1>
        <p>Lengkapi data diri Anda untuk menyelesaikan pesanan</p>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="list-error">
                <?php foreach ($errors as $err): ?>
                    <li><?= htmlspecialchars($err); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="checkout.php" method="POST" id="formCheckout">
        <div class="form-group">
            <label for="nama_lengkap">Nama Lengkap *</label>
            <input type="text" name="nama_lengkap" id="nama_lengkap" class="form-control" 
                   value="<?= htmlspecialchars($_POST['nama_lengkap'] ?? ''); ?>" 
                   placeholder="Masukkan nama lengkap Anda">
        </div>

        <div class="form-group">
            <label for="no_hp">No. HP / WhatsApp *</label>
            <input type="text" name="no_hp" id="no_hp" class="form-control" 
                   value="<?= htmlspecialchars($_POST['no_hp'] ?? ''); ?>" 
                   placeholder="Contoh: 081234567890">
        </div>

        <div class="form-group">
            <label for="tgl_pengambilan">Tgl. Pengambilan *</label>
            <input type="date" name="tgl_pengambilan" id="tgl_pengambilan" class="form-control" 
                   value="<?= htmlspecialchars($_POST['tgl_pengambilan'] ?? ''); ?>" 
                   min="<?= date('Y-m-d'); ?>">
        </div>

        <div class="form-group">
            <label for="alamat">Alamat Lengkap *</label>
            <textarea name="alamat" id="alamat" rows="3" class="form-control" 
                      placeholder="Masukkan alamat lengkap Anda"><?= htmlspecialchars($_POST['alamat'] ?? ''); ?></textarea>
        </div>

        <div class="form-group">
            <label>Pemesanan (Otomatis dari Katalog)</label>
            <div class="checkout-box">
                <table>
                    <thead>
                        <tr>
                            <th>Paket Buket</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pesanan_terpilih as $item): ?>
                        <tr>
                            <td><?= htmlspecialchars($item['kode_paket'] . " - " . $item['nama_buket']); ?></td>
                            <td><?= (int)$item['jumlah']; ?>x</td>
                            <td><?= rupiah($item['subtotal']); ?></td>
                        </tr>
                        <input type="hidden" name="items[<?= (int)$item['id_produk']; ?>]" value="<?= (int)$item['jumlah']; ?>">
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="form-group">
            <label for="kartu_ucapan">Kartu Ucapan (Opsional)</label>
            <textarea name="kartu_ucapan" id="kartu_ucapan" rows="2" class="form-control" 
            placeholder="Tuliskan pesan untuk kartu ucapan jika ada..."><?= 
            htmlspecialchars($_POST['kartu_ucapan'] ?? ''); ?></textarea>
        </div>

        <div class="form-group">
            <label>Total Harga</label>
            <input type="text" class="form-control input-total-readonly" value="<?= rupiah($total_harga_awal); ?>" readonly>
        </div>

        <div class="flex-between mt-3">
            <a href="index.php" class="btn btn-secondary">Kembali ke Katalog</a>
            <button type="submit" name="proses_checkout" class="btn btn-primary">Checkout</button>
        </div>
    </form>
</div>

<?php
mysqli_close($conn);
include 'includes/footer.php';
?>