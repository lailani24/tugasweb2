<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pesanan Admin</title>
    <link rel="stylesheet" href="css/admin.css">
</head>
<body class="halaman">
    <?php
if (isset($_GET['success'])) {
    if ($_GET['success'] == 1) {
        echo "<p class='pesan-sukses'>Data berhasil diubah.</p>";
    } elseif ($_GET['success'] == 2) {
        echo "<p class='pesan-sukses'>Data berhasil dihapus.</p>";
    }
}
if (isset($_GET['error'])) {
    if ($_GET['error'] == 1) {
        echo "<p class='pesan-error'>Terjadi kesalahan saat mengubah data.</p>";
    }
}
?>
    <h3 class="judul">Daftar Pesanan</h3>

    <?php
    if ($hasil && mysqli_num_rows($hasil) > 0) {
        echo "<div class='tabel-wrap'>";
        echo "<table class='tabel'>";
        echo "<thead><tr>";
        echo "<th>Kode Pesanan</th>";
        echo "<th>Nama Pembeli</th>";
        echo "<th>Kontak</th>";
        echo "<th>Alamat</th>";
        echo "<th>Wilayah</th>";
        echo "<th>Jenis</th>";
        echo "<th>Ukuran</th>";
        echo "<th>Jumlah</th>";
        echo "<th>Total</th>";
        echo "<th>Metode Pembayaran</th>";
        echo "<th>Bukti Pembayaran</th>";
        echo "<th>Catatan</th>";
        echo "<th>Estimasi Pengerjaan</th>";
        echo "<th>Status</th>";
        echo "<th>Aksi</th>";
        echo "</tr></thead><tbody>";
        while ($row = mysqli_fetch_array($hasil)) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['kode_pesanan'], ENT_QUOTES, 'UTF-8') . "</td>";
            echo "<td>" . htmlspecialchars($row['nama_pembeli'], ENT_QUOTES, 'UTF-8') . "</td>";
            echo "<td>" . htmlspecialchars($row['kontak'], ENT_QUOTES, 'UTF-8') . "</td>";
            echo "<td>" . htmlspecialchars($row['alamat'], ENT_QUOTES, 'UTF-8') . "</td>";
            echo "<td>" . htmlspecialchars($row['wilayah'], ENT_QUOTES, 'UTF-8') . "</td>";
            echo "<td>" . htmlspecialchars($row['jenis'], ENT_QUOTES, 'UTF-8') . "</td>";
            echo "<td>" . htmlspecialchars($row['ukuran'], ENT_QUOTES, 'UTF-8') . "</td>";
            echo "<td>" . htmlspecialchars($row['jumlah'], ENT_QUOTES, 'UTF-8') . "</td>";
            echo "<td>Rp " . number_format((float)$row['total'], 0, ',', '.') . "</td>";
            echo "<td>" . htmlspecialchars($row['metode_pembayaran'], ENT_QUOTES, 'UTF-8') . "</td>";
            if (!empty($row['bukti_pembayaran'])) {
                echo "<td><a href='" . htmlspecialchars($row['bukti_pembayaran'], ENT_QUOTES, 'UTF-8') . "' target='_blank' rel='noopener'>Lihat bukti</a></td>";
            } else {
                echo "<td>Belum diunggah</td>";
            }
            echo "<td>" . htmlspecialchars($row['catatan'], ENT_QUOTES, 'UTF-8') . "</td>";
            if (!empty($row['lama_pengerjaan'])) {
                echo "<td>" . htmlspecialchars($row['lama_pengerjaan'], ENT_QUOTES, 'UTF-8') . " hari, selesai " . htmlspecialchars($row['tanggal_selesai'], ENT_QUOTES, 'UTF-8') . "</td>";
            } else {
                echo "<td>Belum ditentukan</td>";
            }
            $kelas_status = preg_replace('/[^A-Za-z0-9_-]/', '', $row['status']);
            echo "<td><span class='status status-" . htmlspecialchars($kelas_status, ENT_QUOTES, 'UTF-8') . "'>" . htmlspecialchars($row['status'], ENT_QUOTES, 'UTF-8') . "</span></td>";
            $kode_url = urlencode($row['kode_pesanan']);
            echo "<td class='aksi-tabel'><a class='aksi-ubah' href='admin_ubah.php?df=" . $kode_url . "'>Ubah</a> | <a class='aksi-hapus' href='controller/proses.php?hapus=" . $kode_url . "'>Hapus</a></td>";
            echo "</tr>";
        }
        echo "</tbody></table></div>";
    } else {
        echo "<p class='pesan-error'>Belum ada pesanan masuk.</p>";
    }
    ?>
</body>
</html>