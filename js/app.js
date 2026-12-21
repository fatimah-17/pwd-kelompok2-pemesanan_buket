function formatRupiah(angka) {
    return "Rp " + Number(angka).toLocaleString("id-ID");
}

function hitungTotalKatalog() {
    let totalItem = 0;
    let totalHarga = 0;

    const semuaInputQty = document.querySelectorAll(".input-qty");
    semuaInputQty.forEach(function (input) {
        const qty = Number(input.value);
        const harga = Number(input.getAttribute("data-harga"));

        totalItem = totalItem + qty;
        totalHarga = totalHarga + (qty * harga);
    });

    const elJumlah = document.getElementById("tampil-jumlah");
    const elTotal = document.getElementById("tampil-total");

    if (elJumlah) {
        elJumlah.textContent = totalItem;
    }
    if (elTotal) {
        elTotal.textContent = formatRupiah(totalHarga);
    }
}


const formKatalog = document.getElementById("formKatalog");

if (formKatalog) {
    // Event click untuk semua tombol "+ Tambah"
    const tombolTambahList = document.querySelectorAll(".btn-tambah-item");
    tombolTambahList.forEach(function (tombol) {
        tombol.addEventListener("click", function () {
            const idProduk = tombol.getAttribute("data-id");
            const inputQty = document.getElementById("qty-" + idProduk);
            const badgeQty = document.getElementById("badge-" + idProduk);

            const stok = Number(inputQty.getAttribute("data-stok"));
            let qtySekarang = Number(inputQty.value);

            if (qtySekarang >= stok) {
                alert("Maaf, jumlah pesanan sudah mencapai batas stok yang tersedia (" + stok + ")!");
                return;
            }

            qtySekarang = qtySekarang + 1;
            inputQty.value = qtySekarang;

            if (badgeQty) {
                badgeQty.style.display = "inline-block";
                badgeQty.textContent = qtySekarang + "x";
            }

            hitungTotalKatalog();
        });
    });

    // Event click untuk tombol "Reset"
    const tombolReset = document.getElementById("btnResetPesanan");
    if (tombolReset) {
        tombolReset.addEventListener("click", function () {
            const semuaInputQty = document.querySelectorAll(".input-qty");
            semuaInputQty.forEach(function (input) {
                input.value = 0;
            });

            const semuaBadge = document.querySelectorAll(".qty-badge");
            semuaBadge.forEach(function (badge) {
                badge.style.display = "none";
                badge.textContent = "0x";
            });

            hitungTotalKatalog();
        });
    }

    // Validasi saat form katalog dikirim (tombol "Pesan")
    formKatalog.addEventListener("submit", function (event) {
        let totalItem = 0;
        const semuaInputQty = document.querySelectorAll(".input-qty");
        semuaInputQty.forEach(function (input) {
            totalItem = totalItem + Number(input.value);
        });

        if (totalItem <= 0) {
            alert("Silakan pilih minimal 1 paket buket terlebih dahulu dengan menekan tombol + Tambah!");
            event.preventDefault();
        }
    });
}


const formCheckout = document.getElementById("formCheckout");

if (formCheckout) {
    formCheckout.addEventListener("submit", function (event) {
        const nama = document.getElementById("nama_lengkap").value.trim();
        const noHp = document.getElementById("no_hp").value.trim();
        const tgl = document.getElementById("tgl_pengambilan").value.trim();
        const alamat = document.getElementById("alamat").value.trim();

        if (nama === "") {
            alert("Nama Lengkap wajib diisi!");
            document.getElementById("nama_lengkap").focus();
            event.preventDefault();
            return;
        }
        if (noHp === "" || !/^[0-9]+$/.test(noHp)) {
            alert("Nomor HP wajib diisi dan hanya boleh berupa angka!");
            document.getElementById("no_hp").focus();
            event.preventDefault();
            return;
        }
        if (tgl === "") {
            alert("Tanggal Pengambilan wajib dipilih!");
            document.getElementById("tgl_pengambilan").focus();
            event.preventDefault();
            return;
        }
        if (alamat === "") {
            alert("Alamat wajib diisi!");
            document.getElementById("alamat").focus();
            event.preventDefault();
            return;
        }

        const konfirmasi = confirm("Apakah data pesanan Anda sudah benar?");
        if (!konfirmasi) {
            event.preventDefault();
        }
    });
}


const formLogin = document.getElementById("formLogin");

if (formLogin) {
    formLogin.addEventListener("submit", function (event) {
        const user = document.getElementById("username").value.trim();
        const pass = document.getElementById("password").value.trim();

        if (user === "" || pass === "") {
            alert("Username dan Password tidak boleh kosong!");
            event.preventDefault();
        }
    });
}

const formProduk = document.getElementById("formProduk");

if (formProduk) {
    formProduk.addEventListener("submit", function (event) {
        const kode = document.getElementById("kode_paket").value.trim();
        const nama = document.getElementById("nama_buket").value.trim();
        const harga = document.getElementById("harga").value.trim();
        const stok = document.getElementById("stok").value.trim();

        if (kode === "" || nama === "" || harga === "" || stok === "") {
            alert("Semua field bertanda (*) wajib diisi!");
            event.preventDefault();
            return;
        }
        if (Number(harga) <= 0 || Number(stok) < 0) {
            alert("Harga harus lebih dari 0 dan Stok tidak boleh negatif!");
            event.preventDefault();
        }
    });
}

const tombolCetak = document.getElementById("btnCetakStruk");

if (tombolCetak) {
    tombolCetak.addEventListener("click", function () {
        window.print();
    });
}
