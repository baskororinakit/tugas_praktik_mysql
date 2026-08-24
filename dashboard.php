<?php
session_start();

if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <title>Dashboard</title>
    </head>
<body>
    <h1>
        Selamat datang,
        <?= htmlspecialchars($_SESSION['nama_lengkap']); ?>!
    </h1>
    <p>
        Username:
        <?= htmlspecialchars($_SESSION['username']); ?>
    </p>
    <p>
        Role:
        <?= htmlspecialchars($_SESSION['role']); ?>
    </p>
    <hr>
        <h3>Menu</h3>
        <a href="index.php">
            Kelola Data Siswa
        </a>
    <br><br>
    <a href="register.php">
        Register User
    </a>
    <br><br>

    <a href="logout.php"
    onclick="return confirm('Yakin ingin logout?')">
        Logout
    </a>
</body>
</html>