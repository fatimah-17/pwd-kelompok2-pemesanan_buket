<?php
session_start();
require_once 'koneksi.php';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query  = "SELECT * FROM admin WHERE username = '$username'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['password'])) {
            $_SESSION['id_admin']     = $row['id_admin'];
            $_SESSION['nama_lengkap'] = $row['nama_lengkap'];
            header("Location: dashboard.php");
            exit;
        }
    }
    header("Location: login.php?pesan=gagal");
    exit;
}
?>
