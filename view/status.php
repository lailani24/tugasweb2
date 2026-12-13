<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Pesanan</title>
    <link rel="stylesheet" href="css/status.css">
</head>
<body class="halaman">
    <h3 class="judul">Cek Pesanan</h3>

    <?php
    $tautan_baru = "status.php?masuk=" . urlencode($masuk) . "&pesanan=baru";
    $tautan_riwayat = "status.php?masuk=" . urlencode($masuk) . "&pesanan=riwayat";
    if ($masuk == "") {
        echo "<div class='kartu'>";
        echo "<p class='pesan-error'>Silakan login terlebih dahulu untuk melihat pesanan Anda.</p>";
        echo "</div>";
        echo "<a class='tautan' href='login.php'>Login Pelanggan</a>";
    } else {
        if (isset($_GET['success'])) {
            $pesan = array(
                "pesanan" => "Pesanan berhasil dibuat. Silakan lakukan pembayaran dan unggah bukti pembayaran.",
                "bukti" => "Bukti pembayaran berhasil dikirim dan menunggu verifikasi.",
                "batal" => "Pesanan berhasil dibatalkan."
            );
            if (isset($pesan[$_GET['success']])) {
                echo "<p class='pesan-sukses'>" . htmlspecialchars($pesan[$_GET['success']], ENT_QUOTES, 'UTF-8') . "</p>";
            }
        }
        if (isset($_GET['error'])) {
            $pesan_error = array(
                "bukti" => "Bukti tidak valid. Unggah file JPG, PNG, atau PDF maksimal 5 MB.",
                "simpan_bukti" => "Bukti pembayaran gagal disimpan atau pesanan tidak lagi dapat diperbarui.",
                "batal" => "Pesanan tidak dapat dibatalkan karena sudah diproses atau tidak ditemukan."
            );
            if (isset($pesan_error[$_GET['error']])) {
                echo "<p class='pesan-error'>" . htmlspecialchars($pesan_error[$_GET['error']], ENT_QUOTES, 'UTF-8') . "</p>";
            }
        }
        echo "<nav class='tab-pesanan'>";
        echo "<a class='" . ($riwayat ? "" : "aktif") . "' href='" . htmlspecialchars($tautan_baru, ENT_QUOTES, 'UTF-8') . "'>Pesanan Baru</a>";
        echo "<a class='" . ($riwayat ? "aktif" : "") . "' href='" . htmlspecialchars($tautan_riwayat, ENT_QUOTES, 'UTF-8') . "'>Riwayat Pesanan</a>";
        echo "</nav>";

        if ($hasil === false) {
            error_log("Gagal memuat pesanan pelanggan: " . mysqli_error($GLOBALS['con']));
            echo "<div class='kartu'>";
            echo "<p class='pesan-error'>Pesanan gagal dimuat. Hubungi pengelola toko.</p>";
            echo "</div>";
        } elseif (mysqli_num_rows($hasil) > 0) {
            echo "<div class='tabel-wrap'>";
            echo "<table class='tabel'>";
            echo "<tr>";
            echo "<th>Kode Pesanan</th>";
            echo "<th>Jenis</th>";
            echo "<th>Ukuran</th>";
            echo "<th>Jumlah</th>";
            echo "<th>Total</th>";
            echo "<th>Metode Pembayaran</th>";
            echo "<th>Catatan</th>";
            echo "<th>Estimasi Pengerjaan</th>";
            echo "<th>Status</th>";
            echo "<th>Bukti / Aksi</th>";
            echo "</tr>";

            while ($data = mysqli_fetch_assoc($hasil)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($data['kode_pesanan'], ENT_QUOTES, 'UTF-8') . "</td>";
                echo "<td>" . htmlspecialchars($data['jenis'], ENT_QUOTES, 'UTF-8') . "</td>";
                echo "<td>" . htmlspecialchars($data['ukuran'], ENT_QUOTES, 'UTF-8') . "</td>";
                echo "<td>" . htmlspecialchars($data['jumlah'], ENT_QUOTES, 'UTF-8') . "</td>";
                echo "<td>Rp " . number_format((float)$data['total'], 0, ',', '.') . "</td>";
                echo "<td>" . htmlspecialchars($data['metode_pembayaran'], ENT_QUOTES, 'UTF-8') . "</td>";
                echo "<td>" . htmlspecialchars($data['catatan'], ENT_QUOTES, 'UTF-8') . "</td>";
                if (!empty($data['lama_pengerjaan']) && !empty($data['tanggal_selesai'])) {
                    echo "<td>" . htmlspecialchars($data['lama_pengerjaan'], ENT_QUOTES, 'UTF-8') . " hari (estimasi selesai " . htmlspecialchars($data['tanggal_selesai'], ENT_QUOTES, 'UTF-8') . ")</td>";
                } else {
                    echo "<td>Belum ditentukan oleh admin</td>";
                }
                $kelas_status = preg_replace('/[^A-Za-z0-9_-]/', '', $data['status']);
                echo "<td><span class='status status-" . htmlspecialchars($kelas_status, ENT_QUOTES, 'UTF-8') . "'>" . htmlspecialchars($data['status'], ENT_QUOTES, 'UTF-8') . "</span></td>";
                echo "<td class='aksi-pesanan'>";
                if (!$riwayat && $data['metode_pembayaran'] != "COD" && $data['status'] == "Menunggu Pembayaran") {
                    echo "<p>Total bayar: Rp " . number_format((float)$data['total'], 0, ',', '.') . "</p>";
                    echo "<p>Lakukan pembayaran sesuai metode yang dipilih, lalu unggah bukti (JPG, PNG, atau PDF, maks. 5 MB).</p>";
                    echo "<form method='post' enctype='multipart/form-data' action='controller/proses.php'>";
                    echo "<input type='hidden' name='username' value='" . htmlspecialchars($masuk, ENT_QUOTES, 'UTF-8') . "'>";
                    echo "<input type='hidden' name='kode_pesanan' value='" . htmlspecialchars($data['kode_pesanan'], ENT_QUOTES, 'UTF-8') . "'>";
                    echo "<input type='file' name='bukti_pembayaran' accept='.jpg,.jpeg,.png,.pdf' required>";
                    echo "<button type='submit' name='unggah_bukti'>Kirim Bukti Pembayaran</button>";
                    echo "</form>";
                } elseif (!empty($data['bukti_pembayaran'])) {
                    echo "<a href='" . htmlspecialchars($data['bukti_pembayaran'], ENT_QUOTES, 'UTF-8') . "' target='_blank' rel='noopener'>Lihat bukti pembayaran</a>";
                } elseif (!$riwayat && $data['metode_pembayaran'] == "COD") {
                    echo "<p>Pembayaran dilakukan saat pesanan diterima.</p>";
                }
                if (!$riwayat && in_array($data['status'], array("Menunggu Pembayaran", "Menunggu Verifikasi", "Baru"), true)) {
                    echo "<form method='post' action='controller/proses.php' onsubmit='return confirm(\"Yakin ingin membatalkan pesanan ini?\")'>";
                    echo "<input type='hidden' name='username' value='" . htmlspecialchars($masuk, ENT_QUOTES, 'UTF-8') . "'>";
                    echo "<input type='hidden' name='kode_pesanan' value='" . htmlspecialchars($data['kode_pesanan'], ENT_QUOTES, 'UTF-8') . "'>";
                    echo "<button class='tombol-batal' type='submit' name='batalkan_pesanan'>Batalkan Pesanan</button>";
                    echo "</form>";
                }
                echo "</td>";
                echo "</tr>";
            }

            echo "</table>";
            echo "</div>";
        } else {
            echo "<div class='kartu'>";
            echo "<p class='pesan-kosong'>" . ($riwayat ? "Belum ada riwayat pesanan." : "Belum ada pesanan baru.") . "</p>";
            echo "</div>";
        }

        echo "<a class='tautan' href='dashboard.php?masuk=" . urlencode($masuk) . "'>Kembali ke dashboard</a>";
    }
    ?>
</body>
</html>