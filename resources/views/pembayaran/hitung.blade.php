<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hitung Tagihan PDAM</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        background: #9fcdf6ff;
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


    .card-light {
        border-radius: 20px;
        padding: 25px;
        box-shadow: 0 8px 25px rgba(184, 225, 219, 0.1);
        background: #d4d5e1ff;
    }

    .title-gradient {
        font-weight: 700;
        background: linear-gradient(to right, #0066ff, #00bbff);
        -webkit-background-clip: text;
        color: transparent;
    }

    input.form-control {
        color: #ffffff !important; 
        background-color: #edeff7ff !important;
        border: 1px solid #fcfbfbf7;
    }
    input.form-control::placeholder {
        color: #f7f5f5ff !important;
    }

    .btn-custom {
        background: #005f99;
        border: none;
        color: white;
        font-weight: 600;
    }
    .btn-custom:hover {
        background: #0077c2;
    }
</style>
</head>

<body>

<!-- ================= NAVBAR ================= -->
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
<!-- ========================================== -->

<div class="container mt-5 d-flex justify-content-center">
    <div class="card-light col-md-6">

        <h2 class="title-gradient text-center mb-3">Hitung Tagihan PDAM</h2>
        <p class="text-center">Halo, <strong>{{ $nama }}</strong></p>

        <form action="{{ route('hitung') }}" method="POST" class="mt-4">
            @csrf

            <div class="mb-3">
                <label for="meter_awal" class="form-label fw-semibold">
                    Meter Awal <span class="text-muted">(Harga per meter = 2.500)</span>
                </label>
                <input type="number" name="meter_awal" id="meter_awal" 
                       class="form-control form-control-lg" placeholder="Masukkan meter awal...">
            </div>

            <div class="mb-3">
                <label for="meter_akhir" class="form-label fw-semibold">Meter Akhir</label>
                <input type="number" name="meter_akhir" id="meter_akhir" 
                       class="form-control form-control-lg" placeholder="Masukkan meter akhir...">
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('dashboard') }}" class="btn btn-custom btn-lg px-4">
                    Kembali
                </a>
                <button type="submit" class="btn btn-custom btn-lg px-4">
                    Hitung Sekarang
                </button>
            </div>

        </form>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
