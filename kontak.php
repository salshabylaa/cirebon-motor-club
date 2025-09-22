<!DOCTYPE html>
<html lang="id">
<head>
    <!-- Menentukan karakter encoding yang digunakan, yaitu UTF-8 -->
    <meta charset="UTF-8">
    <!-- Menyatakan bahwa dokumen ini dioptimalkan untuk perangkat mobile -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Judul halaman yang akan ditampilkan di tab browser -->
    <title>Kontak</title>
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

<!-- Form Kontak -->
<div class="container mt-5">
    <h2 class="text-center mb-4">Kontak Kami</h2> <!-- Judul form -->
    <p class="text-center mb-5">Kami menerima keluhan dan masukan anda dengan senang hati</p> <!-- Deskripsi form -->

    <!-- Form untuk pengisian data kontak -->
    <form action="proses-kontak.php" method="POST" class="mx-auto" style="max-width: 600px;">
        <div class="mb-3">
            <!-- Input untuk nama lengkap -->
            <label for="name" class="form-label">Nama Lengkap</label>
            <input type="text" class="form-control" id="name" name="name" required>
        </div>
        <div class="mb-3">
            <!-- Input untuk email -->
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" required>
        </div>
        <div class="mb-3">
            <!-- Input untuk pesan -->
            <label for="message" class="form-label">Pesan</label>
            <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
        </div>
        <!-- Tombol untuk mengirimkan form -->
        <button type="submit" class="btn btn-primary w-100">Kirim Pesan</button>
        <br><br><br>
    </form>
</div>

<!-- PHP Script untuk Memproses Form -->
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari form dan amankan dengan htmlspecialchars
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);

    // Persiapan email
    $to = "email @travelertimur.com";  // Ganti dengan alamat email Anda
    $subject = "Pesan dari Form Kontak"; // Subjek email
    $body = "Nama: $name\nEmail: $email\nPesan:\n$message"; // Isi email
    $headers = "From: $email"; // Header email

    // Kirim email dan tampilkan pesan sukses atau gagal
    if (mail($to, $subject, $body, $headers)) {
        echo "<div class='alert alert-success text-center mt-4'>Pesan Anda telah berhasil dikirim. Kami akan segera menghubungi Anda.</div>";
    } else {
        echo "<div class='alert alert-danger text-center mt-4'>Maaf, pesan Anda gagal dikirim. Silakan coba lagi nanti.</div>";
    }
}
?>

<!-- Footer situs dengan informasi hak cipta -->
<footer class="text-center py-3" style="background-color: black; color: white;">
    <p>Cirebon Motorcycle &copy; 2024</p>
</footer>

<!-- Link ke Bootstrap JS dan Popper.js untuk fungsi interaktif -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>

</body>
</html>
