<!DOCTYPE html>
<html lang="id">
<head>
    <!-- Menentukan karakter encoding yang digunakan, yaitu UTF-8 -->
    <meta charset="UTF-8">
    <!-- Menyatakan bahwa dokumen ini dioptimalkan untuk perangkat mobile -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Judul halaman yang akan ditampilkan di tab browser -->
    <title>Tentang Kami</title>
    <!-- Menyertakan file CSS dari Bootstrap melalui CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Menyertakan file CSS eksternal untuk styling tambahan -->
    <link rel="stylesheet" href="bootstrap-5.0.2-dist/css/styles.css">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
                    <li><a class="dropdown-item" href="galeri.php">Galeri</a></li>x
                    <li><a class="dropdown-item" href="daftar-klien.php">Daftar Klien</a></li>
                </ul>
            </div>
        </div>
    </div>
</nav>

<!-- Seksi Tentang Kami -->
<div class="container my-5"> <!-- Kontainer untuk konten dengan margin vertikal -->
    <h2 class="text-center mb-4">Tentang Kami</h2> <!-- Judul seksi tentang kami -->
    <p class="text-center">
        <!-- Paragraf penjelasan tentang perusahaan -->
        Kami Club Motordengan layanan terbaik untuk anda. Ratusan orang 
        bahkan ribuan orang telah memilih kami sebagai penyedia layanan wisata untuk mereka, 
        khususnya untuk Wilayah Cirebon. Jangan ragu untuk memilih layanan kami.
        Kami sudah berdiri sejak 5 tahun lalu dan merupakan salah club yang dapat dipercaya. Berawal dari
        hanya beberapa orang kian menjadi sebuah club yang unggul dan dapat diandalkan.
    </p>

    <div class="row mt-5">
        <!-- Kolom untuk Misi -->
        <div class="col-md-4 text-center">
            <h4>Misi Kami</h4> <!-- Judul kolom -->
            <p>Penyedia Club Motor yang memenuhi kebutuhan anggota dan mewujudkan kepercayaan, kenyamanan, keamanan anggota.</p>
        </div>
        <!-- Kolom untuk Visi -->
        <div class="col-md-4 text-center">
            <h4>Visi Kami</h4> <!-- Judul kolom -->
            <p>Menjadi penyedia layanan yang selalu mengutamakan anggota agar selalu menjadi pilihan yang tepat saat dibutuhkan.</p>
        </div>
        <!-- Kolom untuk Nilai-nilai -->
        <div class="col-md-4 text-center">
            <h4>Nilai Kami</h4> <!-- Judul kolom -->
            <p>Kami telah menjadi yang terbaik selama 5 tahun berdiri. Kenyamanan anda adalah prioritas kami.</p>
        </div>
    </div>
</div>

<!-- Footer situs dengan informasi hak cipta -->
<footer class="text-center py-3" style="background-color: black; color: white;">
    <p>Cirebon Motorcycle &copy; 2024</p>
</footer>

<!-- Link ke Bootstrap JS dan Popper.js untuk interaktivitas -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>

</body>
</html>
