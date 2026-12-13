<?php
require_once __DIR__.'/../model/pesanan.php';
require_once __DIR__.'/../config/koneksi.php';

function hitungHarga($jenis, $ukuran) {
    switch ($jenis) {
        case "Gantungan Kunci":
            if ($ukuran == "S") {
                $harga = 50000;
            } elseif ($ukuran == "M") {
                $harga = 60000;
            } elseif ($ukuran == "L") {
                $harga = 70000;
            } elseif ($ukuran == "XL") {
                $harga = 80000;
            } else {
                return null;
            }
            break;
        case "Tas":
            if ($ukuran == "S") {
                $harga = 100000;
            } elseif ($ukuran == "M") {
                $harga = 150000;
            } elseif ($ukuran == "L") {
                $harga = 200000;
            } elseif ($ukuran == "XL") {
                $harga = 250000;
            } else {
                return null;
            }
            break;
        case "Sweater":
            if ($ukuran == "S") {
                $harga = 200000;
            } elseif ($ukuran == "M") {
                $harga = 225000;
            } elseif ($ukuran == "L") {
                $harga = 250000;
            } elseif ($ukuran == "XL") {
                $harga = 275000;
            } else {
                return null;
            }
            break;
        default:
            return null;
    }

    return $harga;
}

function hitungOngkir($wilayah) {
    switch ($wilayah) {
        case "Jakarta":
            $ongkir = 10000;
            break;
        case "Depok":
            $ongkir = 15000;
            break;
        case "Tangerang":
            $ongkir = 15000;
            break;
        case "Bogor":
            $ongkir = 20000;
            break;
        case "Bekasi":
            $ongkir = 20000;
            break;
        default:
            return null;
    }

    return $ongkir;
}function batasKuota($jenis) {
    switch ($jenis) {
        case "Gantungan Kunci":
            return 3;
        case "Tas":
            return 1;
        default:
            return null;
    }
}

function hitungKuota($tanggal, $jenis) {
    $hasil = pesananTanggal($tanggal);
    $terpakai = 0;

    while ($data = mysqli_fetch_array($hasil)) {
        if ($data['jenis'] == $jenis && $data['status'] != "Dibatalkan") {
            $terpakai++;
        }
    }

    return $terpakai;
}

if (isset($_POST['simpan'])) {
    $kode_pesanan = uniqid();
    $username = isset($_POST['username']) ? trim($_POST['username']) : "";
    $nama_pembeli = $_POST['nama_pembeli'];
    $kontak = $_POST['kontak'];
    $alamat = $_POST['alamat'];
    $wilayah = $_POST['wilayah'];
    $jenis = $_POST['jenis_pesanan'];
    $ukuran = $_POST['ukuran'];
    $jumlah = isset($_POST['jumlah']) ? (int)$_POST['jumlah'] : 0;
    $metode_pembayaran = isset($_POST['metode_pembayaran']) ? $_POST['metode_pembayaran'] : "";
    $catatan = isset($_POST['catatan']) ? $_POST['catatan'] : "";

    $harga_satuan = hitungHarga($jenis, $ukuran);
    $ongkir = hitungOngkir($wilayah);

    if ($harga_satuan == null || $ongkir == null || $jumlah < 1 || $metode_pembayaran == "") {
        if ($username != "") {
            header("Location: ../index.php?error=2&masuk=" . $username);
        } else {
            header("Location: ../index.php?error=2");
        }
        exit();
    }

    $total = ($harga_satuan * $jumlah) + $ongkir;
        
    $tanggal_pesan = date('Y-m-d');
    $status = $metode_pembayaran == "COD" ? "Baru" : "Menunggu Pembayaran";

    $hasil = simpanPesanan(
        $kode_pesanan, $username, $nama_pembeli, $kontak, $alamat, $wilayah, $jenis, $ukuran, $jumlah, $harga_satuan, $ongkir, $total, $metode_pembayaran, $tanggal_pesan, $status, $catatan
       );

    if ($hasil) {
        header("Location: ../status.php?masuk=" . urlencode($username) . "&pesanan=baru&success=pesanan");
        exit();
    } else {
        if ($username != "") {
            header("Location: ../index.php?error=1&masuk=" . $username);
        } else {
            header("Location: ../index.php?error=1");
        }
        exit();
    }
}
if (isset($_POST['ubah'])) {
    $kode = isset($_GET['df']) ? trim($_GET['df']) : "";
    $status = isset($_POST['status']) ? $_POST['status'] : "";
    $lama_pengerjaan = isset($_POST['lama_pengerjaan']) ? (int)$_POST['lama_pengerjaan'] : 0;
    $status_valid = array("Menunggu Pembayaran", "Menunggu Verifikasi", "Baru", "Diproduksi", "Selesai", "Dibatalkan");

    if ($kode == "" || $lama_pengerjaan < 1 || !in_array($status, $status_valid, true)) {
        header("Location: ../admin_ubah.php?df=" . urlencode($kode) . "&error=1");
        exit();
    }

    $tanggal_selesai = date('Y-m-d', strtotime('+' . $lama_pengerjaan . ' days'));
    $hasil = ubahStatus($kode, $status, $lama_pengerjaan, $tanggal_selesai);

    if ($hasil) {
        header("Location: ../admin.php?success=1");
        exit();
    } else {
        header("Location: ../admin.php?error=1");
        exit();
    }
}
if (isset($_POST['unggah_bukti'])) {
    $kode = isset($_POST['kode_pesanan']) ? trim($_POST['kode_pesanan']) : "";
    $username = isset($_POST['username']) ? trim($_POST['username']) : "";
    $upload = isset($_FILES['bukti_pembayaran']) ? $_FILES['bukti_pembayaran'] : null;

    if ($kode == "" || $username == "" || !$upload || $upload['error'] != UPLOAD_ERR_OK || $upload['size'] > 5 * 1024 * 1024) {
        header("Location: ../status.php?masuk=" . urlencode($username) . "&pesanan=baru&error=bukti");
        exit();
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    if (!$finfo) {
        header("Location: ../status.php?masuk=" . urlencode($username) . "&pesanan=baru&error=simpan_bukti");
        exit();
    }
    $mime = finfo_file($finfo, $upload['tmp_name']);
    finfo_close($finfo);
    $ekstensi = array(
        "image/jpeg" => "jpg",
        "image/png" => "png",
        "application/pdf" => "pdf"
    );
    if (!isset($ekstensi[$mime]) || !is_uploaded_file($upload['tmp_name'])) {
        header("Location: ../status.php?masuk=" . urlencode($username) . "&pesanan=baru&error=bukti");
        exit();
    }

    $direktori = __DIR__ . "/../uploads/pembayaran";
    if (!is_dir($direktori) && !mkdir($direktori, 0755, true)) {
        header("Location: ../status.php?masuk=" . urlencode($username) . "&pesanan=baru&error=simpan_bukti");
        exit();
    }
    $nama_file = bin2hex(random_bytes(16)) . "." . $ekstensi[$mime];
    $lokasi_file = $direktori . "/" . $nama_file;
    $path_bukti = "uploads/pembayaran/" . $nama_file;

    if (!move_uploaded_file($upload['tmp_name'], $lokasi_file)) {
        header("Location: ../status.php?masuk=" . urlencode($username) . "&pesanan=baru&error=simpan_bukti");
        exit();
    }

    $hasil = unggahBuktiPembayaran($kode, $username, $path_bukti);
    if ($hasil === 1) {
        header("Location: ../status.php?masuk=" . urlencode($username) . "&pesanan=baru&success=bukti");
    } else {
        unlink($lokasi_file);
        header("Location: ../status.php?masuk=" . urlencode($username) . "&pesanan=baru&error=simpan_bukti");
    }
    exit();
}
if (isset($_POST['batalkan_pesanan'])) {
    $kode = isset($_POST['kode_pesanan']) ? trim($_POST['kode_pesanan']) : "";
    $username = isset($_POST['username']) ? trim($_POST['username']) : "";
    $hasil = batalkanPesananPelanggan($kode, $username);

    if ($hasil === 1) {
        header("Location: ../status.php?masuk=" . urlencode($username) . "&pesanan=baru&success=batal");
    } else {
        header("Location: ../status.php?masuk=" . urlencode($username) . "&pesanan=baru&error=batal");
    }
    exit();
}
if (isset($_GET['hapus'])) {
    $kode = $_GET['hapus'];

    $hasil = hapusPesanan($kode);

    if ($hasil) {
        header("Location: ../admin.php?success=2");
        exit();
    } else {
        header("Location: ../admin.php?error=1");
        exit();
    }
}if (isset($_POST['cek'])) {
    $kode = trim($_POST['kode']);
    header("Location: ../status.php?df=" . $kode);
    exit();
}
function prosesTampil() {
    return tampilPesanan();                                                                                                                                                                                        
}
function prosesCari($kode) {
    return cariPesanan($kode);
}
function prosesPesananPelanggan($username, $riwayat = false) {
    return pesananPelanggan($username, $riwayat);
}
?>