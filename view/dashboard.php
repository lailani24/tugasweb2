<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Produk Rajut</title>
    <link rel="stylesheet" href="css/dashboard.css">
</head>
<body class="halaman">
    <h2 class="judul">Dashboard Produk Rajut</h2>

    <?php

    $link_pesan = "index.php";
    $link_status = "status.php";
    if ($masuk != "") {
        $link_pesan = "index.php?masuk=" . $masuk;
        $link_status = "status.php?masuk=" . $masuk;
    }

    $kategori_produk = array(
        "Tas" => array(
            array("kode" => "TAS-01", "harga" => "Rp 100.000 - Rp 250.000", "gambar" => "img/tas1.jpg"),
            array("kode" => "TAS-02", "harga" => "Rp 100.000 - Rp 250.000", "gambar" => "img/tas2.jpg"),
            array("kode" => "TAS-03", "harga" => "Rp 100.000 - Rp 250.000", "gambar" => "img/tas3.jpg"),
            array("kode" => "TAS-04", "harga" => "Rp 100.000 - Rp 250.000", "gambar" => "img/tas4.jpg")
        ),
        "Gantungan Kunci" => array(
            array("kode" => "GK-01", "harga" => "Rp 50.000 - Rp 80.000", "gambar" => "img/keychain1.jpg"),
            array("kode" => "GK-02", "harga" => "Rp 50.000 - Rp 80.000", "gambar" => "img/keychain5.jpg"),
            array("kode" => "GK-03", "harga" => "Rp 50.000 - Rp 80.000", "gambar" => "img/keychain3.jpg"),
            array("kode" => "GK-04", "harga" => "Rp 50.000 - Rp 80.000", "gambar" => "img/keychain4.jpg")
        ),
        "Sweater" => array(
            array("kode" => "SWT-01", "harga" => "Rp 200.000 - Rp 275.000", "gambar" => "img/baju1.jpg"),
            array("kode" => "SWT-02", "harga" => "Rp 200.000 - Rp 275.000", "gambar" => "img/baju2.jpg"),
            array("kode" => "SWT-03", "harga" => "Rp 200.000 - Rp 275.000", "gambar" => "img/baju3.jpg"),
            array("kode" => "SWT-04", "harga" => "Rp 200.000 - Rp 275.000", "gambar" => "img/baju4.jpg")
        )
    );
    ?>

    <div class="menu-aksi">
        <a class="tombol" href="<?php echo $link_pesan; ?>">Buat Pesanan</a>
        <a class="tombol-sekunder" href="<?php echo $link_status; ?>">Cek Pesanan</a>
    </div>

    <p class="info-catatan">Pilih kode rajut di bawah ini dan tuliskan pada kolom Catatan saat membuat pesanan.</p>

    <?php
    foreach ($kategori_produk as $jenis => $daftar) {
        echo "<div class='bagian-kategori'>";
        echo "<h3 class='judul-kategori'>" . $jenis . "</h3>";
        echo "<div class='daftar-produk'>";
        foreach ($daftar as $item) {
            echo "<div class='kartu-produk'>";
            echo "<img class='gambar-produk' src='" . $item['gambar'] . "' alt='" . $item['kode'] . "'>";
            echo "<p class='kode-produk'>Kode: " . $item['kode'] . "</p>";
            echo "<p class='harga-produk'>" . $item['harga'] . "</p>";
            echo "</div>";
        }
        echo "</div>";
        echo "</div>";
    }
    ?>

    <a class="tautan" href="login.php">Keluar / Ganti Akun</a>
</body>
</html>