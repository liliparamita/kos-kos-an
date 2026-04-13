<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>KosKosan - Temukan Kos Nyaman</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #f8f9fa;
        }

        header {
            background: #2c3e50;
            color: white;
            padding: 20px 10%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h1 {
            font-size: 22px;
        }

        header a {
            text-decoration: none;
            color: white;
            margin-left: 20px;
        }

        .hero {
            background: linear-gradient(to right, #3498db, #6dd5fa);
            color: white;
            padding: 100px 10%;
            text-align: center;
        }

        .hero h2 {
            font-size: 40px;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 18px;
            margin-bottom: 30px;
        }

        .btn {
            background: #2c3e50;
            padding: 12px 25px;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .features {
            padding: 70px 10%;
            text-align: center;
        }

        .features h3 {
            margin-bottom: 40px;
            font-size: 28px;
        }

        .feature-box {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
        }

        .card {
            background: white;
            width: 30%;
            padding: 25px;
            margin-bottom: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .card h4 {
            margin-bottom: 15px;
        }

        footer {
            background: #2c3e50;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 50px;
        }

        @media (max-width: 768px) {
            .card {
                width: 100%;
            }
        }
    </style>
</head>
<body>

<header>
    <h1>KosKosan</h1>
    <div>
        <a href="#">Login</a>
        <a href="#">Daftar</a>
    </div>
</header>

<section class="hero">
    <h2>Temukan Kos Nyaman & Terpercaya</h2>
    <p>Cari dan booking kos dengan mudah dan cepat.</p>
    <a href="#" class="btn">Lihat Daftar Kos</a>
</section>

<section class="features">
    <h3>Kenapa Pilih KosKosan?</h3>
    <div class="feature-box">
        <div class="card">
            <h4>Lokasi Strategis</h4>
            <p>Dekat kampus, kantor, dan pusat kota.</p>
        </div>

        <div class="card">
            <h4>Harga Terjangkau</h4>
            <p>Banyak pilihan harga sesuai budget mahasiswa.</p>
        </div>

        <div class="card">
            <h4>Booking Mudah</h4>
            <p>Pesan kamar langsung secara online.</p>
        </div>
    </div>
</section>

<footer>
    <p>&copy; 2026 KosKosan. All Rights Reserved.</p>
</footer>

</body>
</html>