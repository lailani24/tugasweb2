<?php
function simpanPesanan($kode_pesanan, $username, $nama_pembeli, $kontak, $alamat, $wilayah, $jenis, $ukuran, $jumlah, $harga_satuan, $ongkir, $total, $metode_pembayaran, $tanggal_pesan, $status, $catatan) {
  
    $sql= "INSERT INTO pesanan (
    kode_pesanan, username, nama_pembeli, kontak, alamat, wilayah, jenis, ukuran, lama_pengerjaan, jumlah, harga_satuan, ongkir,  total, metode_pembayaran, tanggal_pesan, tanggal_selesai, status, catatan
    )VALUES (
        '$kode_pesanan', '$username', '$nama_pembeli', '$kontak', '$alamat', '$wilayah', '$jenis', '$ukuran', NULL, '$jumlah', '$harga_satuan', '$ongkir', '$total', '$metode_pembayaran', '$tanggal_pesan', NULL, '$status', '$catatan'
    )";

    $hasil = mysqli_query($GLOBALS['con'], $sql);

return $hasil;
}
function tampilPesanan() {
    $sql = "SELECT * FROM pesanan";
    $hasil = mysqli_query($GLOBALS['con'], $sql);

    return $hasil;
}
function cariPesanan($kode) {
    $sql = "SELECT * FROM pesanan WHERE kode_pesanan='$kode'";
    $hasil = mysqli_query($GLOBALS['con'], $sql);

    return $hasil;
}

function ubahStatus($kode, $status, $lama_pengerjaan, $tanggal_selesai) {
    $sql = "UPDATE pesanan SET status='$status', lama_pengerjaan='$lama_pengerjaan', tanggal_selesai='$tanggal_selesai' WHERE kode_pesanan='$kode'";
    $hasil = mysqli_query($GLOBALS['con'], $sql);

    return $hasil;
}
function hapusPesanan($kode) {
    $sql = "DELETE FROM pesanan WHERE kode_pesanan='$kode'";
    $hasil = mysqli_query($GLOBALS['con'], $sql);

    return $hasil;
}function pesananTanggal($tanggal) {
    $sql = "SELECT * FROM pesanan WHERE tanggal_selesai='$tanggal'";
    $hasil = mysqli_query($GLOBALS['con'], $sql);

    return $hasil;
}
function pesananPelanggan($username, $riwayat = false) {
    if ($riwayat) {
        $sql = "SELECT * FROM pesanan WHERE username = ? AND status IN ('Selesai', 'Dibatalkan') ORDER BY tanggal_pesan DESC";
    } else {
        $sql = "SELECT * FROM pesanan WHERE username = ? AND status NOT IN ('Selesai', 'Dibatalkan') ORDER BY tanggal_pesan DESC";
    }

    $stmt = mysqli_prepare($GLOBALS['con'], $sql);
    if (!$stmt) {
        return false;
    }
    mysqli_stmt_bind_param($stmt, "s", $username);
    if (!mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        return false;
    }

    $hasil = mysqli_stmt_get_result($stmt);
    mysqli_stmt_close($stmt);
    return $hasil;
}

function unggahBuktiPembayaran($kode, $username, $bukti) {
    $sql = "UPDATE pesanan
            SET bukti_pembayaran = ?, status = 'Menunggu Verifikasi'
            WHERE kode_pesanan = ? AND username = ? AND status = 'Menunggu Pembayaran'
            AND metode_pembayaran != 'COD' AND bukti_pembayaran IS NULL";
    $stmt = mysqli_prepare($GLOBALS['con'], $sql);
    if (!$stmt) {
        return false;
    }
    mysqli_stmt_bind_param($stmt, "sss", $bukti, $kode, $username);
    $hasil = mysqli_stmt_execute($stmt) ? mysqli_stmt_affected_rows($stmt) : false;
    mysqli_stmt_close($stmt);
    return $hasil;
}

function batalkanPesananPelanggan($kode, $username) {
    $sql = "UPDATE pesanan SET status = 'Dibatalkan'
            WHERE kode_pesanan = ? AND username = ?
            AND status IN ('Menunggu Pembayaran', 'Menunggu Verifikasi', 'Baru')";
    $stmt = mysqli_prepare($GLOBALS['con'], $sql);
    if (!$stmt) {
        return false;
    }
    mysqli_stmt_bind_param($stmt, "ss", $kode, $username);
    $hasil = mysqli_stmt_execute($stmt) ? mysqli_stmt_affected_rows($stmt) : false;
    mysqli_stmt_close($stmt);
    return $hasil;
}
?>