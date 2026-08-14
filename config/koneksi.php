<?php
    $host = "localhost";
    $user = "root";
    $pass = "";
    $db = "db_sekolah_form";

    $koneksi = mysqli_connect($host, $user, $pass, $db);

    if(!$koneksi) {
        die("Error connection".mysqli_connect_error());
    }
?>  