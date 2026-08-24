<?php
session_start();
require_once 'config/koneksi.php';

$error = '';

if (isset($_POST['tombol_login'])) {

    $username = mysqli_real_escape_string(
        $koneksi,
        $_POST['username']
    );

    $password = $_POST['password'];

    $result = mysqli_query(
        $koneksi,
        "SELECT * FROM users WHERE username = '$username'"
    );

    if (mysqli_num_rows($result) === 1) {

        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row['password'])) {

            $_SESSION['login'] = true;
            $_SESSION['id_user'] = $row['id_user'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['nama_lengkap'] = $row['nama_lengkap'];
            $_SESSION['role'] = $row['role'];

            header("Location:dashboard.php");
            exit;

        } else {

            $error = "Password yang Anda masukkan salah!";
        }

    } else {

        $error = "Username tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>
    
<?php
    if (isset($_GET['pesan']) && $_GET['pesan'] === 'logout_berhasil'):
    ?>
        <p style="color: green;">
            Anda telah berhasil logout.
        </p>
<?php endif; ?>

<h2>Login</h2>

<?php if ($error != ''): ?>
    <p style="color:red;">
        <?= $error; ?>
    </p>
<?php endif; ?>

<form method="POST">

    <label>Username</label><br>
    <input type="text" name="username" required>

    <br><br>

    <label>Password</label><br>
    <input type="password" name="password" required>

    <br><br>

    <button type="submit" name="tombol_login">
        Login
    </button>

</form>

<p>
    Belum punya akun?
    <a href="register.php">Daftar</a>
</p>

</body>
</html>