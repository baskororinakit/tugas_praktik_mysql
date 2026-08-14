<?php
    include "config/koneksi.php";

    $username = $_POST['username'];
    $kelas = $_POST['kelas'];
    $email = $_POST['email'];

    $query = "INSERT INTO user (`username`, `kelas`, `email`) VALUES ('$username', '$kelas', '$email')";
    $hasil = mysqli_query($koneksi, $query);

 
    if ($hasil) {
        header("Location: index.php?status=sukses");

    } else {
        echo "GAGAL ".mysqli_error($koneksi);
    }
?>