<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home PDAM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #6c7486ff;
            font-family: 'Segoe UI', sans-serif;
        }

        /* Hero Banner */
        .hero {
            position: relative;
            height: 280px;
            border-radius: 20px;
            overflow: hidden;
            margin-bottom: 30px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }

        .hero img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: brightness(70%);
        }

        .hero-text {
            position: absolute;
            bottom: 20px;
            left: 30px;
            color: white;
        }

        .hero-text h1 {
            font-weight: bold;
            text-shadow: 0 3px 6px rgba(203, 175, 175, 0.4);
        }

        /* Card mewah */
        .custom-card {
            border-radius: 18px;
            background: white;
            box-shadow: 0 5px 12px rgba(0,0,0,0.1);
            border: none;
        }

        /* Semua header card jadi biru gelap */
        .custom-header {
            padding: 15px 20px;
            font-weight: bold;
            color: white;
            border-radius: 18px 18px 0 0;
            background: #072e72ff;   /* BIRU GELAP */
        }

        .btn-dashboard {
            height: 50px;
            border-radius: 30px;
            font-size: 18px;
            font-weight: bold;
            background: #1d2a3f;
            border: none;
            box-shadow: 0 4px 10px rgba(29, 42, 63, 0.4);
        }

        .btn-dashboard:hover {
            transform: scale(1.02);
            background: #243556;
            transition: 0.2s;
        }
    </style>
</head>

<body>

<div class="container mt-4">

    <!-- FOTO HEADER (Hero Section) -->
    <div class="hero">
        <img src="{{ asset('pdam_banner.jpg') }}" alt="Banner PDAM">
        <div class="hero-text">
            <h1>Layanan Air Bersih PDAM</h1>
            <p>Aman • Bersih • Terjangkau</p>
        </div>
    </div>

    <!-- Sejarah -->
    <div class="card custom-card mb-4">
        <div class="custom-header">Sejarah Singkat PDAM</div>
        <div class="card-body">
            <p>
                PDAM merupakan perusahaan daerah yang bergerak dalam penyediaan air bersih
                untuk masyarakat. Dibentuk untuk memenuhi kebutuhan air layak konsumsi,
                meningkatkan kesehatan, dan mendukung kesejahteraan masyarakat secara berkelanjutan.
            </p>
        </div>
    </div>

    <!-- Visi -->
    <div class="card custom-card mb-4">
        <div class="custom-header">Visi</div>
        <div class="card-body">
            <p>
                Menjadi perusahaan penyedia layanan air bersih yang modern, profesional,
                dan berorientasi pada kepuasan pelanggan.
            </p>
        </div>
    </div>

    <!-- Misi -->
    <div class="card custom-card mb-4">
        <div class="custom-header">Misi</div>
        <div class="card-body">
            <ul>
                <li>Memberikan layanan air bersih yang berkualitas dan berkelanjutan.</li>
                <li>Memanfaatkan teknologi modern untuk meningkatkan pelayanan.</li>
                <li>Mendistribusikan air secara merata kepada seluruh masyarakat.</li>
                <li>Membangun kepercayaan melalui pelayanan yang transparan dan responsif.</li>
            </ul>
        </div>
    </div>

    <a href="{{ route('dashboard') }}" class="btn btn-dark">
        Masuk ke Dashboard
    </a>

</div>

</body>
</html>
