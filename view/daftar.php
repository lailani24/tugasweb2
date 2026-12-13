<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pelanggan</title>
    <link rel="stylesheet" href="css/login.css">
</head>
<body class="halaman">
    <h2 class="judul">Daftar Pelanggan</h2>

    <?php
    if (isset($_GET['error'])) {
        if ($_GET['error'] == 1) {
            echo "<p class='pesan-error'>Semua data harus diisi.</p>";
        } elseif ($_GET['error'] == 2) {
            echo "<p class='pesan-error'>Username sudah digunakan. Pilih username lain.</p>";
        } elseif ($_GET['error'] == 3) {
            echo "<p class='pesan-error'>Terjadi kesalahan saat menyimpan data.</p>";
        }
    }
    ?>

    <div class="kartu">
        <form method="post" action="controller/proses_pelanggan.php">
            <label for="username">Username:</label>
            <input type="text" name="username" id="username">

            <label for="password">Password:</label>
            <input type="password" name="password" id="password">

            <label for="nama">Nama Lengkap:</label>
            <input type="text" name="nama" id="nama">

            <label for="kontak">Kontak:</label>
            <input type="text" name="kontak" id="kontak">

            <input class="tombol" type="submit" value="Daftar" name="daftar">
        </form>
    </div>

    <a class="tautan" href="login.php">Sudah punya akun? Login di sini</a>
    <a class="tautan" href="informasi.php">Informasi Toko</a>
</body>
</html>