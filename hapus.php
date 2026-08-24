<?php
    include "config/koneksi.php";

    if (!isset($_GET['id']) || empty($_GET['id'])) {
        die("ID data tidak ditemukan!");
    }

    $id = $_GET['id'];

    $query = "DELETE FROM user WHERE id = '$id'";

    $hasil = mysqli_query($koneksi, $query);

    if ($hasil) {
        header("Location: index.php?status=hapus");
        exit;
    } else {
        echo "GAGAL " . mysqli_error($koneksi);
    }
?>