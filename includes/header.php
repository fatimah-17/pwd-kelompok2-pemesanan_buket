<?php require_once 'includes/functions.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buket Bunga AFN - Fresh Flower Bouquet</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>

<nav class="navbar no-print">
    <a href="index.php" class="brand">Buket Bunga AFN</a>
    <div class="nav-links">
        <?php if (isset($_SESSION['id_admin'])): ?>
            <a href="dashboard.php">Dashboard</a>
            <a href="produk.php">Data Buket (CRUD)</a>
            <a href="laporan.php">Riwayat Transaksi</a>
            <a href="index.php" target="_blank">Lihat Katalog</a>
            <a href="logout.php" onclick="return confirm('Yakin ingin logout?')">Logout</a>
        <?php else: ?>
            <a href="index.php">Katalog Buket</a>
            <a href="login.php">Login Admin</a>
        <?php endif; ?>
    </div>
</nav>

<div class="container">
