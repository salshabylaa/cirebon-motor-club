<!DOCTYPE html>
<html lang="id">
<head>
    <!-- Menentukan karakter encoding yang digunakan, yaitu UTF-8 -->
    <meta charset="UTF-8">
    <!-- Menyatakan bahwa dokumen ini dioptimalkan untuk perangkat mobile -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Judul halaman yang akan ditampilkan di tab browser -->
    <title>Profile</title>
    <!-- Menyertakan file CSS dari Bootstrap melalui CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Menyertakan file CSS eksternal untuk styling tambahan -->
    <link rel="stylesheet" href="bootstrap-5.0.2-dist/css/styles.css">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bagian style untuk menambahkan CSS kustom -->
    <style>
        body{
    background-color: white !important;
}
        /* Mengatur background image dan posisi background di bagian header */
        .header {
            background-image: url('gambar/clubmotor.jpg');
            background-size: cover; /* Mengatur ukuran gambar agar menutupi elemen */
            background-position: center; /* Mengatur posisi gambar di tengah */
        }
        .pp{
            background-color:black !important;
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
    <div class="pp container-fluid">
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


<div class="container mt-4">
    <!-- Judul konten utama halaman Tentang Kami -->
    <h3 class="fw-bold">Kelebihan dan kekurangan 
        <br>Cirebon Motorcycle Club</h3>

    <!-- Paragraf pengantar yang memberikan informasi tentang Nusa Tenggara Timur -->
    <p class="lead">Kelebihan kami adalah penyelenggara club motor yang fleksibel sesuai waktu anda. Anda
        dapat untuk tidak mengikuti event jika anda berhalangan dan bukan suatu kerugian bagi kami. Kami sudah 
        mendapatkan banyak klien dari perusahaan bonafie. Anda juga akan mendapatkan benefietnya jikalau anda bergabung 
        bersama kami. Walaupun Club Motor seringkali dipandang buruk oleh masyarakat namun program-program kami merupakan
        program yang positif diantaranya terdapat Bakti Sosial, Workshop dan pelatihan serta masih banyak program lainnya.
    </p>

    <!-- Menjadikan teks berada di tengah -->
    <div class="text-center my-4">
        <!-- Menampilkan gambar Desa Wae Rebo dengan styling responsive -->
        <img src="gambar/gambar1.jpg" class="img-fluid" alt="Gambar Wisata" style="max-width: 35%; height: auto;">
    </div>

    <!-- Paragraf tambahan tentang keunikan NTT dalam hal alam, budaya, dan kuliner -->
    <p class="lead">Kekurangan kami adalah kami memiliki banyak anggota sehingga tidak muddah bagi kami mengkoordinir anggota
        dan biasanya anggota juga sudah memiliki kesibukan masing-masing. Selain itu, kami hanya menerima anggota yang hanya
        berasal dari wilayah Cirebon saja, bagi anda yang berada di luar wilayah Cirebon anda bia mengikuti Club Motor di Wilayah Anda.
    </p>

    <!-- Placeholder tetap untuk referensi atau elemen lain yang mungkin akan ditambahkan nanti -->
    <div class="placeholder bg-secondary my-2"></div>
    <div class="placeholder bg-secondary my-2"></div>
    <div class="placeholder bg-secondary my-2"></div>
    <div class="placeholder bg-secondary my-2"></div>
</div>

<!-- Footer situs dengan informasi hak cipta -->
<footer class="text-center py-3" style="background-color: black; color: white;">
    <p>Cirebon Motorcycle &copy; 2024</p>
</footer>

<!-- Link ke Bootstrap JS dan Popper.js -->
<!-- Menghubungkan file JS Bootstrap dan Popper.js dari CDN untuk fungsionalitas interaktif -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>
</html>
