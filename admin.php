<?php
//memanggil controller proses.php
require_once "controller/proses.php";
$hasil = prosesTampil();
//memanggil view daftar pesanan.php
require_once "view/admin_daftar.php";
?>