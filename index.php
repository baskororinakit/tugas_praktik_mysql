<?php
    session_start();

    if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
        header("Location: ../auth/login.php");
        exit;
}
    
    include "config/koneksi.php";

    if(isset($_GET['id'])) {
        $get = $_GET['id'];
        $query = "SELECT * FROM user WHERE username = '$get'";
    } else {
        $query = "SELECT * FROM user";
    }

    $result = mysqli_query($koneksi, $query);
    



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Siswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <a href="dashboard.php">
            Kembali Ke Dashboard
        </a>
    <form action="addData.php" method="POST">
        <input type="text" name="username" placeholder="Masukkan Nama" required>
        <input type="text" name="kelas" placeholder="Masukkan Kelas" required>
        <input type="text" name="email" placeholder="Masukkan Email" required>
        <button type="submit">Simpan</button>
    </form>

    <table>
        <tr>
            <th>ID</th>
            <th>Nama Siswa</th>
            <th>Kelas</th>
            <th>Email</th>
            <th>Aksi</th>
        </tr>

        <?php while ($row =mysqli_fetch_assoc($result)) {?>
            <tr>
                <td><?php echo$row['id']; ?></td>
                <td><?php echo$row['username']; ?></td>
                <td><?php echo$row['kelas']; ?></td>
                <td><?php echo$row['email']; ?></td>

                <td>
                    <a href="edit.php?id=<?php echo $row ['id'];?>">Edit</a>

                    <a href="hapus.php?id=<?php echo $row ['id'];?>"
                        onclick="return confirm('Yakin ingin menghapus data ini?')">
                        Hapus
                    </a>
                </td>
            </tr>

        <?php } ?>
    </table>
</body>
</html>