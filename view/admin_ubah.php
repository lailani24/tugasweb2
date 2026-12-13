<!DOCTYPE html>
<html>
<head>
    <title>Ubah Status &amp; Estimasi Pesanan</title>
    <link rel="stylesheet" href="css/admin.css">
</head>
<body class="halaman">
    <h3 class="judul">Tentukan Estimasi &amp; Status Pesanan</h3>

    <?php
    if (isset($_GET['error'])) {
        if ($_GET['error'] == 1) {
            echo "<p class='pesan-error'>Estimasi pengerjaan harus diisi minimal 1 hari.</p>";
        }
    }
    ?>

    <div class="kartu">
        <p>Kode pesanan: <?php echo $data['kode_pesanan']; ?></p>
        <p>Nama pembeli: <?php echo $data['nama_pembeli']; ?></p>
        <p>Jenis: <?php echo $data['jenis']; ?></p>
        <p>Ukuran: <?php echo $data['ukuran']; ?></p>
        <p>Jumlah: <?php echo $data['jumlah']; ?></p>
        <p>Metode pembayaran: <?php echo $data['metode_pembayaran']; ?></p>
        <p>Catatan: <?php echo $data['catatan']; ?></p>
        <p>Status saat ini: <?php echo $data['status']; ?></p>

        <form method="POST" action="controller/proses.php?df=<?php echo $df; ?>">
            <label for="lama_pengerjaan">Lama Pengerjaan (hari):</label>
            <input type="number" name="lama_pengerjaan" id="lama_pengerjaan" min="1" required value="<?php echo !empty($data['lama_pengerjaan']) ? htmlspecialchars($data['lama_pengerjaan'], ENT_QUOTES, 'UTF-8') : ''; ?>">

            <label for="status">Status baru:</label>
            <select name="status" id="status">
                <option value="Baru" <?php if ($data['status'] == "Baru") { echo "selected"; } ?>>Baru</option>
                <option value="Menunggu Pembayaran" <?php if ($data['status'] == "Menunggu Pembayaran") { echo "selected"; } ?>>Menunggu Pembayaran</option>
                <option value="Menunggu Verifikasi" <?php if ($data['status'] == "Menunggu Verifikasi") { echo "selected"; } ?>>Menunggu Verifikasi</option>
                <option value="Diproduksi" <?php if ($data['status'] == "Diproduksi") { echo "selected"; } ?>>Diproduksi</option>
                <option value="Selesai" <?php if ($data['status'] == "Selesai") { echo "selected"; } ?>>Selesai</option>
                <option value="Dibatalkan" <?php if ($data['status'] == "Dibatalkan") { echo "selected"; } ?>>Dibatalkan</option>
            </select>
            <br><br>
            <input class="tombol" type="submit" value="Simpan" name="ubah">
        </form>
    </div>

    <a class="tautan" href="admin.php">Kembali</a>
</body>
</html>