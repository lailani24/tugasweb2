<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $nama_web; ?></title>
    <link rel="stylesheet" href="css/informasi.css">
</head>
<body class="halaman">
    <div class="wadah">
        <header class="navbar">
            <div class="merek"><?php echo $nama_web; ?></div>
            <div class="tagline"><?php echo $deskripsi_web; ?></div>
        </header>

        <section class="hero">
            <div class="hero-teks">
                <span class="label">100% Rajutan Handmade</span>
                <h1 class="judul">Rajutan Hangat, Dibuat Khusus Untukmu</h1>
                <p class="subjudul">Tas, gantungan kunci, dan sweater rajut pilihan dengan sentuhan personal.</p>
                <div class="aksi">
                    <a class="tombol" href="login.php">Login</a>
                    <a class="tombol-sekunder" href="daftar.php">Daftar</a>
                </div>
            </div>
            <div class="hero-gambar">
                <img src="img/hero-rajut.jpg" alt="Kerajinan Rajut Handmade">
            </div>
        </section>

        <section class="keunggulan">
            <div class="item">
                <h3>Handmade Pilihan</h3>
                <p>Dirajut rapi dengan benang berkualitas.</p>
            </div>
            <div class="item">
                <h3>Bisa Custom</h3>
                <p>Pilih ukuran &amp; tulis catatan sesuai selera.</p>
            </div>
            <div class="item">
                <h3>Pantau Pesanan</h3>
                <p>Cek progres pengerjaan kapan saja.</p>
            </div>
        </section>

        <footer class="footer">
            <?php echo $nama_web . " &bull; " . $kontak_web . " &bull; " . $jam_layanan; ?>
        </footer>
    </div>
</body>
</html>