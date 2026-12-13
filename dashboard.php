<?php
require_once "controller/proses_pelanggan.php";

$masuk = "";
$nama_pelanggan = "";
if (isset($_GET['masuk']) && trim($_GET['masuk']) != "") {
    $masuk = trim($_GET['masuk']);
    $cari = prosesCariPelanggan($masuk);
    if ($pelanggan = mysqli_fetch_array($cari)) {
        $nama_pelanggan = $pelanggan['nama'];
    } else {
        header("Location: login.php");
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}

require_once "view/dashboard.php";
?>