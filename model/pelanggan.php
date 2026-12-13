<?php
function simpanPelanggan($username, $password, $nama, $kontak) {
    $sql = "INSERT INTO pelanggan (username, password, nama, kontak) VALUES ('$username', '$password', '$nama', '$kontak')";
    $hasil = mysqli_query($GLOBALS['con'], $sql);

    return $hasil;
}

function cariUsername($username) {
    $sql = "SELECT * FROM pelanggan WHERE username='$username'";
    $hasil = mysqli_query($GLOBALS['con'], $sql);

    return $hasil;
}
?>