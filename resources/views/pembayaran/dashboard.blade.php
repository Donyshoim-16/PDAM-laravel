<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard PDAM</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- ICONS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #6688a5ff;
            font-family: 'Poppins', sans-serif;
        }

        .navbar {
            background: linear-gradient(90deg, #213647ff, #00B7FF);
            padding: 12px 0;
        }

        .navbar-brand {
            font-size: 22px;
            font-weight: 700;
            color: aqua !important;
        }

        .nav-link {
            color: white !important;
            font-weight: 500;
            margin-left: 15px;
        }

        .dashboard-header {
            background: whitesmoke;
            padding: 25px;
            border-radius: 18px;
            box-shadow: 0 4px 17px rgba(236, 9, 9, 0.07);
        }

        .greeting {
            font-size: 28px;
            font-weight: 800;
            color: #387bb3ff;
        }

.card-info {
    border-radius: 16px;
    padding: 20px;
    background: linear-gradient(135deg, #0d77ceff, #081013ff); 
    border: none;
    box-shadow: 0 6px 15px rgba(235, 148, 148, 0.07);
    transition: .25s;
    color: white;
}

.card-info h5,
.card-info p {
    color: white !important;
}

        }

        .card-info:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 18px rgba(190, 5, 5, 0.12);
        }

        .card-info h5 {
            font-size: 19px;
            font-weight: 700;
        }

        .section-title {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 15px;
            color: #225286ff;
        }

        .table-container {
            background: white;
            padding: 20px;
            border-radius: 16px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.08);
        }

        footer {
            padding: 15px;
            background: #224e72ff;
            color: white;
            margin-top: 40px;
            border-top-left-radius: 20px;
            border-top-right-radius: 20px;
        }

        .btn-main {
            border-radius: 12px;
            padding: 10px 20px;
            font-weight: 600;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="#"><i class="bi bi-droplet-half me-1"></i> PDAM Online</a>

    <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
      ☰
    </button>

    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="/pembayaranPDAM/status">Cek Status</a></li>
        <li class="nav-item"><a class="nav-link" href="/pembayaranPDAM/hitung">Hitung</a></li>
        <li class="nav-item"><a class="nav-link" href="/pembayaranPDAM/riwayat">Lihat Riwayat</a></li>
        <li class="nav-item"><a class="nav-link" href="/pembayaranPDAM/help">Pusat Bantuan</a></li>
        <li class="nav-item"><a class="nav-link" href="/pembayaranPDAM/contact">Kontak</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('logout') }}">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-4">

    <!-- HEADER -->
    <div class="dashboard-header mb-4">
        <h2 class="greeting">Halo, {{ $nama }} </h2>
        <p class="text-secondary">Sistem ini dirancang untuk membantu Anda mengelola data pemakaian air secara lebih akurat dan efisien. Mulai dari memantau konsumsi bulanan, memeriksa riwayat pembayaran, hingga mengakses fitur bantuan semuanya tersedia dalam satu tampilan yang ramah pengguna.</p>
    </div>

    <!-- KARTU UTAMA -->
    <div class="row g-5">

        <div class="col-md-4">
            <div class="card-info text-center">
                <i class="bi bi-receipt-cutoff fs-1 text-primary mb-2"></i>
                <h5>Status Pembayaran</h5>
                <p class="text-muted">Lihat rincian tagihan yang belum dibayar</p>
                <a href="/pembayaranPDAM/status" class="btn btn-primary btn-main">Cek Status</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card-info text-center">
                <i class="bi bi-calculator fs-1 text-success mb-2"></i>
                <h5>Hitung Tagihan</h5>
                <p class="text-muted">Masukkan meteran untuk hitung otomatis</p>
                <a href="{{ route('hitung') }}" class="btn btn-success btn-main">Hitung</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card-info text-center">
                <i class="bi bi-clock-history fs-1 text-info mb-2"></i>
                <h5>Riwayat Pembayaran</h5>
                <p class="text-muted">Lihat histori pembayaran Anda</p>
                <a href="/pembayaranPDAM/riwayat" class="btn btn-info text-white btn-main">Lihat Riwayat</a>
            </div>
        </div>

    </div>

    <!-- TABLE SECTION -->
    <div class="table-container mt-5">
        <h5 class="section-title">📊 Ringkasan Pemakaian Air</h5>

        <table class="table table-hover table-bordered">
            <thead class="table-primary">
                <tr>
                    <th>Bulan</th>
                    <th>Meter Awal</th>
                    <th>Meter Akhir</th>
                    <th>Pemakaian</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>November 2025</td>
                    <td>120</td>
                    <td>136</td>
                    <td>16</td>
                    <td><span class="badge bg-success">Lunas</span></td>
                </tr>
                <tr>
                    <td>Oktober 2025</td>
                    <td>104</td>
                    <td>120</td>
                    <td>16</td>
                    <td><span class="badge bg-danger">Belum Bayar</span></td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- CONTACT & HELP -->
    <div class="text-center mt-4">
        <a href="/pembayaranPDAM/help" class="btn btn-dark btn-lg rounded-3 mb-3">
            <i class="bi bi-question-circle me-1"></i> Pusat Bantuan
        </a>
        <br>
        <a href="/pembayaranPDAM/contact" class="btn btn-light rounded-3 mb-4">
            <i class="bi bi-telephone me-1"></i> Kontak PDAM
        </a>
    </div>

</div>

<!-- FOOTER -->
<footer class="text-center mt-5">
    <p>&copy; 2025 PDAM Online — Universitas Islam Negeri Sultan Thaha Saifuddin Jambi</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
