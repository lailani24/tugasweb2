<?php
require_once "controller/proses.php";

$masuk = "";
$hasil = null;

if (isset($_GET['masuk']) && trim($_GET['masuk']) != "") {
    $masuk = trim($_GET['masuk']);
    $riwayat = isset($_GET['pesanan']) && $_GET['pesanan'] == "riwayat";
    $hasil = prosesPesananPelanggan($masuk, $riwayat);
} else {
    header("Location: login.php");
    exit();
}

require_once "view/status.php";
?>