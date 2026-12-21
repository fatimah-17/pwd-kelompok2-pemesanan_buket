<?php
require_once 'includes/functions.php';
if (isset($_SESSION['id_admin'])) {
    header("Location: dashboard.php");
    exit;
}
include 'includes/header.php';
?>

<div class="login-wrapper">
    <div class="card">
        <div class="header-title">
            <h1>Login Admin</h1>
            <p>Buket Bunga AFN</p>
        </div>

        <?php if (isset($_GET['pesan'])): ?>
            <?php if ($_GET['pesan'] == 'gagal'): ?>
                <div class="alert alert-danger">Username atau password salah!</div>
            <?php elseif ($_GET['pesan'] == 'belum_login'): ?>
                <div class="alert alert-danger">Silakan login terlebih dahulu untuk mengakses halaman admin.</div>
            <?php elseif ($_GET['pesan'] == 'logout'): ?>
                <div class="alert alert-success">Anda berhasil logout.</div>
            <?php endif; ?>
        <?php endif; ?>

        <form action="authentication.php" method="POST" onsubmit="return validasiLogin()">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" id="username" class="form-control" placeholder="Masukkan username">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="Masukkan password">
            </div>
            <button type="submit" name="login" class="btn btn-primary" style="width: 100%;">Masuk</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
