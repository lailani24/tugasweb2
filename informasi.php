<?php
// Memanggil controller
require_once "controller/proses_informasi.php";

$masuk = "";
if (isset($_GET['masuk'])) {
    $masuk = trim($_GET['masuk']);
}

// Mengambil data produk dari function
$daftar_produk = ambilDaftarProduk();

// Menampilkan halaman view informasi
require_once "view/informasi.php";
?>