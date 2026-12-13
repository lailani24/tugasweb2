<?php
require_once "controller/proses.php";

if (isset($_GET['df'])) {
    $df = $_GET['df'];
    $hasil = prosesCari($df);
    $data = mysqli_fetch_array($hasil);
    if (!$data) {
        header("Location: admin.php");
        exit();
    }
} else {
    header("Location: admin.php");
    exit();
}

require_once "view/admin_ubah.php";
?>