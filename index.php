<?php
//memanggil controller proses.php
require_once "controller/proses.php";
require_once "controller/proses_pelanggan.php";
$hasil = prosesTampil();

$masuk = "";
$nama_pelanggan = "";
$kontak_pelanggan = "";
if (isset($_GET['masuk']) && trim($_GET['masuk']) != "") {
    $masuk = trim($_GET['masuk']);
    $cari = prosesCariPelanggan($masuk);
    if ($pelanggan = mysqli_fetch_array($cari)) {
        $nama_pelanggan = $pelanggan['nama'];
        $kontak_pelanggan = $pelanggan['kontak'];
    } else {
        header("Location: login.php");
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}

//memanggil form input data
require_once "view/formC.php";
?>