<!DOCTYPE html>
<html lang="id">
<head>
    <!-- Menentukan karakter encoding yang digunakan, yaitu UTF-8 -->
    <meta charset="UTF-8">
    <!-- Menyatakan bahwa dokumen ini dioptimalkan untuk perangkat mobile -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Judul halaman yang akan ditampilkan di tab browser -->
    <title>Galeri</title>
    <!-- Menyertakan file CSS dari Bootstrap melalui CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Menyertakan file CSS eksternal untuk styling tambahan -->
    <link rel="stylesheet" href="bootstrap-5.0.2-dist/css/styles.css">
    <!-- Bagian style untuk menambahkan CSS kustom -->
    <style>
        /* Mengatur background image dan posisi background di bagian header */
        .header {
            background-image: url('gambar/clubmotor.jpg');
            background-size: cover; /* Mengatur ukuran gambar agar menutupi elemen */
            background-position: center; /* Mengatur posisi gambar di tengah */
        }
    </style>
</head>
<body>

<!-- Header -->
<div class="header text-center text-white py-5">
    <!-- Judul utama situs -->
    <h1>Cirebon Motorcycle Club</h1>
    <!-- Subjudul yang memberikan deskripsi singkat tentang konten situs -->
    <h6 class="text-light">Club Motor Wilayah Cirebon dan sekitarnya</h6>
</div>

<!-- Navbar -->
<!-- Navigasi utama situs menggunakan Bootstrap Navbar -->
<nav class="navbar navbar-expand-lg" style="background-color: black;">
    <div class="container-fluid">
        <!-- Menu navigasi di tengah menggunakan kelas Bootstrap mx-auto -->
        <div class="navbar-nav mx-auto">
            <a class="nav-link" href="artikel.php">Home</a>
            <!-- Link navigasi menuju halaman Produk -->
            <a class="nav-link" href="produk.php">Produk</a>
            <!-- Link navigasi menuju halaman Tentang Kami -->
            <a class="nav-link" href="tentangkami.php">Tentang Kami</a>
            <!-- Link navigasi menuju halaman Kontak -->
            <a class="nav-link" href="kontak.php">Kontak</a>

            <!-- Dropdown Menu setelah Kontak -->
            <div class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    Lainnya
                </a>
                <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                    <li><a class="dropdown-item" href="profile.php">Profile</a></li>
                    <li><a class="dropdown-item" href="galeri.php">Galeri</a></li>
                    <li><a class="dropdown-item" href="daftar-klien.php">Daftar Klien</a></li>
                </ul>
            </div>
        </div>
    </div>
</nav>

<!-- Galeri -->
<div class="container my-5">
    <h2 class="text-center mb-4">Galeri Foto</h2>
    <div class="row">
        <div class="col-lg-4 col-md-6 mb-4">
            <img src="gambar/gambar1.jpg" class="img-fluid rounded" alt="Foto 1">
        </div>
        <div class="col-lg-4 col-md-6 mb-4">
            <img src="gambar/gambar2.jpg" class="img-fluid rounded" alt="Foto 2">
        </div>
        <div class="col-lg-4 col-md-6 mb-4">
            <img src="gambar/gambar3.jpg" class="img-fluid rounded" alt="Foto 3">
        </div>
        <div class="col-lg-4 col-md-6 mb-4">
            <img src="gambar/gambarr4.jpg" class="img-fluid rounded" alt="Foto 4">
        </div>
        <div class="col-lg-4 col-md-6 mb-4">
            <img src="gambar/gambar5.jpg" class="img-fluid rounded" alt="Foto 5">
        </div>
        <div class="col-lg-4 col-md-6 mb-4">
            <img src="gambar/gambar6.jpg" class="img-fluid rounded" alt="Foto 6">
        </div>
    </div>
</div>

<!-- Menyertakan file JavaScript dari Bootstrap melalui CDN -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
