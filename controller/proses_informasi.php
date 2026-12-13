<?php
// Variabel global identitas web
$nama_web = "Toko Rajut Nusantara";
$deskripsi_web = "Website Pemesanan Produk Rajut Handmade";
$bidang = "Kerajinan Rajut (Tas, Gantungan Kunci, dan Sweater)";
$wilayah_layanan = "Jakarta, Bogor, Depok, Tangerang, Bekasi";
$kontak_web = "0812-3456-7890";
$email_web = "tokorajut@contoh.com";
$jam_layanan = "08.00 - 20.00 WIB";

// Fungsi tanpa parameter untuk menampilkan sapaan waktu
function tampilSapaan() {
    $jam = date("H");
    if ($jam < "10") {
        echo "<p>Selamat pagi! Selamat datang di " . $GLOBALS['nama_web'] . ".</p>";
    } elseif ($jam < "18") {
        echo "<p>Selamat siang/sore! Selamat datang di " . $GLOBALS['nama_web'] . ".</p>";
    } else {
        echo "<p>Selamat malam! Selamat datang di " . $GLOBALS['nama_web'] . ".</p>";
    }
}

// Fungsi tanpa parameter untuk menampilkan identitas web
function tampilIdentitasWeb() {
    echo "<tr><td>Nama Website</td><td>" . $GLOBALS['nama_web'] . "</td></tr>";
    echo "<tr><td>Keterangan</td><td>" . $GLOBALS['deskripsi_web'] . "</td></tr>";
    echo "<tr><td>Bidang Usaha</td><td>" . $GLOBALS['bidang'] . "</td></tr>";
    echo "<tr><td>Wilayah Layanan</td><td>" . $GLOBALS['wilayah_layanan'] . "</td></tr>";
    echo "<tr><td>Kontak / WhatsApp</td><td>" . $GLOBALS['kontak_web'] . "</td></tr>";
    echo "<tr><td>Email</td><td>" . $GLOBALS['email_web'] . "</td></tr>";
    echo "<tr><td>Jam Operasional</td><td>" . $GLOBALS['jam_layanan'] . "</td></tr>";
}

// Fungsi untuk mengambil daftar produk rajut
function ambilDaftarProduk() {
    $daftar = array(
        array("jenis" => "Tas Rajut", "harga" => "Rp 100.000 - Rp 250.000", "lama" => "Minimal 3 hari", "gambar" => "img/tas1.jpg"),
        array("jenis" => "Gantungan Kunci Rajut", "harga" => "Rp 50.000 - Rp 80.000", "lama" => "Minimal 1 hari", "gambar" => "img/keychain1.jpg"),
        array("jenis" => "Sweater Rajut", "harga" => "Rp 200.000 - Rp 275.000", "lama" => "Minimal 5 hari", "gambar" => "img/baju1.jpg")
    );

    return $daftar;
}
?>
