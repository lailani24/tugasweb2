<?php
require_once __DIR__.'/../model/pelanggan.php';
require_once __DIR__.'/../config/koneksi.php';

if (isset($_POST['daftar'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $nama = trim($_POST['nama']);
    $kontak = trim($_POST['kontak']);

    if ($username == "" || $password == "" || $nama == "" || $kontak == "") {
        header("Location: ../daftar.php?error=1");
        exit();
    }

    $cek = cariUsername($username);
    if (mysqli_num_rows($cek) > 0) {
        header("Location: ../daftar.php?error=2");
        exit();
    }

    $hasil = simpanPelanggan($username, $password, $nama, $kontak);

    if ($hasil) {
        header("Location: ../login.php?success=1");
    } else {
        header("Location: ../daftar.php?error=3");
    }
    exit();
}

if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $hasil = cariUsername($username);
    $data = mysqli_fetch_array($hasil);

    if ($data) {
        if ($data['password'] == $password) {
            header("Location: ../dashboard.php?masuk=" . $username);
            exit();
        }
    }

    header("Location: ../login.php?error=1");
    exit();
}

function prosesCariPelanggan($username) {
    return cariUsername($username);
}
?>