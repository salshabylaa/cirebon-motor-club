<!DOCTYPE html>
<html lang="id">
<head>
    <!-- Menentukan karakter encoding yang digunakan, yaitu UTF-8 -->
    <meta charset="UTF-8">
    <!-- Menyatakan bahwa dokumen ini dioptimalkan untuk perangkat mobile -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Judul halaman yang akan ditampilkan di tab browser -->
    <title>Produk</title>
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
                    <li><a class="dropdown-item" href="galeri.php">Galeri</a></li>
                    <li><a class="dropdown-item" href="daftar-klien.php">Daftar Klien</a></li>
                </ul>
            </div>
        </div>
    </div>
</nav>

<!-- Bagian konten utama untuk menampilkan pilihan paket wisata -->
<div class="container mt-4">
    <h5 class="fw-bold">Pilih Paket yang Kamu Inginkan!</h5><br>

    <div class="row">
        <!-- Setiap bagian div dalam row ini merepresentasikan satu paket wisata -->

        <!-- Paket 1: Labuan Bajo Package -->
        <div class="col-md-4 col-sm-6 mb-4">
            <div class="card">
                <!-- Gambar utama dari paket wisata -->
                <img src="gambar/motor1.jpg" class="card-img-top" alt="Paket Wisata A">
                <div class="card-body">
                    <!-- Judul dan deskripsi singkat tentang paket wisata -->
                    <h5 class="card-title">Jacket Package</h5>
                    <p class="card-text">Hoodie/Jacket berbahan lembut nyaman dipakai.</p>
                    <h6>Harga: Rp 199.000,-</h6>
                    <!-- Tombol untuk menampilkan lebih banyak detail -->
                    <a href="https://shopee.co.id/?gad_source=1&gclid=CjwKCAjwuMC2BhA7EiwAmJKRrJLjcNCAXUSLAxrDDnRfmxJG9E0N9gw-l1l2fOqru-4RSikcR1Y6xhoCwkIQAvD_BwE" class="btn btn-primary" target="_blank">Pesan Sekarang</a></p>
                </div>
            </div>
        </div>

        <!-- Paket 2: Pink Beach Package -->
        <div class="col-md-4 col-sm-6 mb-4">
            <div class="card">
                <!-- Gambar utama dari paket wisata -->
                <img src="gambar/motor2.jpg" class="card-img-top" alt="Pink Beach Package">
                <div class="card-body">
                    <!-- Judul dan deskripsi singkat tentang paket wisata -->
                    <h5 class="card-title">Shoe Package</h5>
                    <p class="card-text">Sepatu yang bisa anda gunakan untuk berbagai kegiatan anda.</p>
                    <h6>Harga: Rp 299.000,-</h6>
                    <!-- Tombol untuk menampilkan lebih banyak detail -->
                    <a href="https://shopee.co.id/?gad_source=1&gclid=CjwKCAjwuMC2BhA7EiwAmJKRrJLjcNCAXUSLAxrDDnRfmxJG9E0N9gw-l1l2fOqru-4RSikcR1Y6xhoCwkIQAvD_BwE" class="btn btn-primary" target="_blank">Pesan Sekarang</a></p>
                </div>
            </div>
        </div>

        <!-- Paket 3: Pulau Komodo Package -->
        <div class="col-md-4 col-sm-6 mb-4">
            <div class="card">
                <!-- Gambar utama dari paket wisata -->
                <img src="gambar/motor3.jpg" class="card-img-top" alt="Pulau Komodo Package">
                <div class="card-body">
                    <!-- Judul dan deskripsi singkat tentang paket wisata -->
                    <h5 class="card-title">Sock Package</h5>
                    <p class="card-text">Kaos kaki dengan bahas elastis dan lembut bisa digunakan sehari-hari.</p>
                    <h6>Harga: Rp 29.000,-</h6>
                    <!-- Tombol untuk menampilkan lebih banyak detail -->
                    <button class="btn btn-primary" onclick="window.location.href='pemesanan.php'">Beli Sekarang</button>
                </div>
            </div>
        </div>

        <!-- Paket 4: Wae Rebo Package -->
        <div class="col-md-4 col-sm-6 mb-4">
            <div class="card">
                <!-- Gambar utama dari paket wisata -->
                <img src="gambar/motor4.jpg" class="card-img-top" alt="Wae Rebo Package">
                <div class="card-body">
                    <!-- Judul dan deskripsi singkat tentang paket wisata -->
                    <h5 class="card-title">Hat Package</h5>
                    <p class="card-text">Topi dengan gaya trendy, cocok digunakan di berbagai macam outfit.</p>
                    <h6>Harga: Rp 79.000,-</h6>
                    <!-- Tombol untuk menampilkan lebih banyak detail -->
                    <button class="btn btn-primary" onclick="window.location.href='pemesanan.php'">Beli Sekarang</button>
                </div>
            </div>
        </div>

        <!-- Paket 5: Combo Package -->
        <div class="col-md-4 col-sm-6 mb-4">
            <div class="card">
                <!-- Gambar utama dari paket wisata -->
                <img src="gambar/motor5.jpg" class="card-img-top" alt="Combo Package">
                <div class="card-body">
                    <!-- Judul dan deskripsi singkat tentang paket wisata -->
                    <h5 class="card-title">Tumblr Package</h5>
                    <p class="card-text">Bisa digunakan untuk menyimpan minuman dingin ataupun hangat.</p>
                    <h6>Harga: Rp 99.000,-</h6>
                    <!-- Tombol untuk menampilkan lebih banyak detail -->
                    <button class="btn btn-primary" onclick="window.location.href='pemesanan.php'">Beli Sekarang</button>
                </div>
            </div>
        </div>

        <!-- Paket 6: Multi Package -->
        <div class="col-md-4 col-sm-6 mb-4">
            <div class="card">
                <!-- Gambar utama dari paket wisata -->
                <img src="gambar/motor6.jpg" class="card-img-top" alt="Multi Package">
                <div class="card-body">
                    <!-- Judul dan deskripsi singkat tentang paket wisata -->
                    <h5 class="card-title">T-Shirt Package</h5>
                    <p class="card-text">T-Shirt berbahan cotton combad berwarna hitam yang cocok untuk anda.</p>
                    <h6>Harga: Rp 97.000,-</h6>
                    <!-- Tombol untuk menampilkan lebih banyak detail -->
                    <button class="btn btn-primary" onclick="window.location.href='pemesanan.php'">Beli Sekarang</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Footer situs dengan informasi hak cipta -->
<footer class="text-center py-3" style="background-color: black; color: white;">
    <p>Cirebon Motorcycle &copy; 2024</p>
</footer>
<!-- Link ke Bootstrap JS dan Popper.js untuk fungsionalitas tambahan -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>

<!-- JavaScript untuk interaktivitas tombol 'Lihat Selengkapnya' -->
<script>
    function showDetails(id) {
        var element = document.getElementById(id);
        // Logika untuk menampilkan atau menyembunyikan detail paket wisata
        if (element.style.display === "none") {
            element.style.display = "block";
        } else {
            element.style.display = "none";
        }
    }
</script>

</body>
</html>
