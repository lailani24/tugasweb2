<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pelanggan</title>
    <link rel="stylesheet" href="css/login.css">
</head>
<body class="halaman">
    <h2 class="judul">Login Pelanggan</h2>

    <?php
    if (isset($_GET['success'])) {
        if ($_GET['success'] == 1) {
            echo "<p class='pesan-sukses'>Pendaftaran berhasil. Silakan login.</p>";
        }
    }

    if (isset($_GET['error'])) {
        if ($_GET['error'] == 1) {
            echo "<p class='pesan-error'>Username atau password salah.</p>";
        }
    }
    ?>

    <div class="kartu">
        <form method="post" action="controller/proses_pelanggan.php">
            <label for="username">Username:</label>
            <input type="text" name="username" id="username">

            <label for="password">Password:</label>
            <input type="password" name="password" id="password">

            <input class="tombol" type="submit" value="Login" name="login">
        </form>
    </div>

    <a class="tautan" href="daftar.php">Belum punya akun? Daftar di sini</a>
    <a class="tautan" href="informasi.php">Informasi Toko</a>
</body>
</html>