<?php
require_once 'config/koneksi.php';

$pesan = '';

if (isset($_POST['tombol_register'])) {

    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $password = $_POST['password'];

    if (empty($username) || empty($password) || empty($nama_lengkap)) {

        $pesan = "Semua kolom wajib diisi!";

    } else {

        $cek_user = mysqli_query(
            $koneksi,
            "SELECT * FROM users WHERE username = '$username'"
        );

        if (mysqli_num_rows($cek_user) > 0) {

            $pesan = "Username sudah terdaftar!";

        } else {

            $password_aman = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $query = "INSERT INTO users
                      (username, password, nama_lengkap)
                      VALUES
                      ('$username', '$password_aman', '$nama_lengkap')";

            if (mysqli_query($koneksi, $query)) {

                $pesan = "Registrasi berhasil! Silakan login.";

            } else {

                $pesan = "Gagal mendaftar: " . mysqli_error($koneksi);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
</head>
<body>

<h2>Form Registrasi</h2>

<?php if ($pesan != ''): ?>
    <p><?= $pesan; ?></p>
<?php endif; ?>

<form method="POST">

    <label>Nama Lengkap</label><br>
    <input type="text" name="nama_lengkap" required>

    <br><br>

    <label>Username</label><br>
    <input type="text" name="username" required>

    <br><br>

    <label>Password</label><br>
    <input type="password" name="password" required>

    <br><br>

    <button type="submit" name="tombol_register">
        Daftar
    </button>

</form>

<p>
    Sudah punya akun?
    <a href="login.php">Login</a>
</p>

</body>
</html>