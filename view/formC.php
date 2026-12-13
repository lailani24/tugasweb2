
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Input Data</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="halaman">

<?php

if (isset($_GET['success'])) {
    if ($_GET['success'] == 1) {
        echo "<p class='pesan-sukses'>Data berhasil disimpan.</p>";
        if (isset($_GET['kode'])) {
            echo "<p class='pesan-sukses'>Kode pesanan Anda: " . $_GET['kode'] . "</p>";
        }
    }
}

if (isset($_GET['error'])) {
    if ($_GET['error'] == 1) {
        echo "<p class='pesan-error'>Terjadi kesalahan saat menyimpan data.</p>";
    }if ($_GET['error'] == 2) {
            echo "<p class='pesan-error'>Data tidak valid. Periksa jenis, ukuran, wilayah, metode pembayaran, dan jumlah.</p>";
    }if ($_GET['error'] == 3) {
            echo "<p class='pesan-error'>Kuota untuk tanggal selesai tersebut sudah penuh. Pilih lama pengerjaan lain.</p>";
    }
}
?>

    <h2 class="judul">Form Input Data</h2>

    <form class="form-pesanan" method="post" action="controller/proses.php?masuk=<?php echo $masuk; ?>">

        <label for="nama_pembeli">Nama Pembeli:</label>
        <input type="text" name="nama_pembeli" id="nama_pembeli" value="<?php echo $nama_pelanggan; ?>"><br><br>

        <label for="kontak">Kontak:</label>
        <input type="text" name="kontak" id="kontak" value="<?php echo $kontak_pelanggan; ?>"><br><br>

        <label for="alamat">Alamat:</label>
        <textarea name="alamat" id="alamat"></textarea><br><br>

        <label for="wilayah">Wilayah:</label>
        <select name="wilayah" id="wilayah">
            <option value="">Pilih Wilayah</option>
            <option value="Jakarta">Jakarta</option>
            <option value="Bogor">Bogor</option>
            <option value="Depok">Depok</option>
            <option value="Tangerang">Tangerang</option>
            <option value="Bekasi">Bekasi</option>
        </select><br><br>

        <label for="jenis_pesanan">Jenis Pesanan:</label>
        <select name="jenis_pesanan" id="jenis_pesanan">
            <option value="">Pilih Jenis Pesanan</option>
            <option value="Tas">Tas</option>
            <option value="Gantungan Kunci">Gantungan Kunci</option>
            <option value="Sweater">Sweater</option>
        </select><br><br>

        <label for="ukuran">Ukuran:</label>
        <select name="ukuran" id="ukuran">
            <option value="">Pilih Ukuran</option>
            <option value="S">S</option>
            <option value="M">M</option>
            <option value="L">L</option>
            <option value="XL">XL</option>
        </select><br><br>

        <label for="jumlah">Jumlah:</label>
        <input type="number" name="jumlah" id="jumlah"><br><br>

        <label for="metode_pembayaran">Metode Pembayaran:</label>
        <select name="metode_pembayaran" id="metode_pembayaran">
            <option value="">Pilih Metode Pembayaran</option>
            <option value="Transfer Bank">Transfer Bank</option>
            <option value="E-Wallet">E-Wallet</option>
            <option value="QRIS">QRIS</option>
            <option value="COD">COD</option>
        </select><br><br>

        <label for="catatan">Catatan:</label>
        <textarea name="catatan" id="catatan"></textarea><br><br>

        <input class="tombol" type="submit" value="Submit" name="simpan">

    </form>
    <div class="menu-bawah">
        <a class="tautan" href="dashboard.php<?php if ($masuk != '') { echo '?masuk=' . $masuk; } ?>">Kembali ke Dashboard</a>
        <a class="tautan" href="login.php">Login Pelanggan</a>
    </div>
</body>
</html>
