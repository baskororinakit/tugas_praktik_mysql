<?php
    include "config/koneksi.php";

    if (!isset ($_GET['id']) || empty($_GET['id'])) {
        die("ID siswa tidak ditemukan!");
    }


    $id = $_GET['id'];

    $query = "SELECT * FROM user WHERE id = '$id'";
    $result = mysqli_query($koneksi, $query);

    $row = mysqli_fetch_assoc($result);

    if(!$row) {
        die("Data tidak Ditemukan");
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Siswa</title>
</head>
<body>
    <h2>Edit Data Siswa</h2>

    <form action="proses_edit.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $row['id'];?>">

        <input type="text" 
        placeholder="Username"
        name="username" 
        value="<?php echo $row ['username'];?>" 
        required>
        <input type="text"
        placeholder="Kelass" 
        name="kelas" 
        value="<?php echo $row ['kelas'];?>" 
        required>
        <input type="text"
        placeholder="Email" 
        name="email" 
        value="<?php echo $row ['email'];?>" 
        required>

        <button type="submit">Simpan Perubahan</button>

    </form>
</body>
</html>