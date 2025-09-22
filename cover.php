<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cover Page</title>
    <style>
        body, html {
            margin: 0;
            padding: 0;
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            background: url('gambar/clubmotor.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: Arial, sans-serif;
        }

        .overlay {
            background-color: rgba(0, 0, 0, 0.5);
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
        }

        .content {
            color: white;
            text-align: center;
            z-index: 2;
            position: relative;
        }

        h1 {
            font-size: 4em;
            margin-bottom: 20px;
        }

        .btn {
            background-color: #ffffff;
            color: #000000;
            padding: 15px 30px;
            text-decoration: none;
            font-size: 1.2em;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .btn:hover {
            background-color: #dddddd;
        }
    </style>
</head>
<body>
    <div class="overlay"></div>
    <div class="content">
        <h1>Cirebon Motorcycle Club (CMC)</h1>
        <h4>Club Motor yang mewadahi masyarakat cirebon dan sekitarnya. Silahkan bergabung bersama kami. 
            <br>Bila anda hal yang ingin anda tanyakan silahkan mengisi Form Kontak yang tersedia
            <br>di halaman website ini.
        </h4>
        <br>
        <a href="artikel.php" class="btn">Cari tahu lebih lanjut</a>
    </div>
</body>
</html>
