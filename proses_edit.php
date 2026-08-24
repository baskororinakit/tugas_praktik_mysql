<?php
    include "config/koneksi.php";

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        die("Akses ditolak!");
    }

    $id = $_POST['id'];
    $username = $_POST['username'];
    $kelas = $_POST['kelas'];
    $email = $_POST['email'];

    $query = "UPDATE user SET
                username = '$username',
                kelas = '$kelas',
                email = '$email'
              WHERE id = '$id'";

    $hasil = mysqli_query($koneksi, $query);

    if ($hasil) {
        header("Location: index.php?status=update");
        exit;
    } else {
        echo "GAGAL " . mysqli_error($koneksi);
    }
?>