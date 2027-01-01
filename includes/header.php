<?php require_once __DIR__ . '/functions.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buket Bunga AFN</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>
<nav class="navbar no-print">
    <a href="index.php" class="brand">Buket Bunga AFN</a>
    <div class="nav-links">
        <?php if (isset($_SESSION['id_user'])): ?>
            <a href="dashboard.php">Dashboard</a>
            <a href="produk.php">Data Buket</a>
            <a href="laporan.php">Riwayat Transaksi</a>
            <a href="index.php">Katalog</a>
            <form action="logout.php" method="post" class="d-inline" onsubmit="return confirm('Yakin ingin logout?');">
                <button type="submit" class="btn btn-danger btn-sm">Logout</button>
            </form>
        <?php else: ?>
            <a href="index.php">Katalog Buket</a>
            <a href="login.php">Login</a>
        <?php endif; ?>
    </div>
</nav>
<main class="container"></main>