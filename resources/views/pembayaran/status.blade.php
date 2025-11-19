<!DOCTYPE html>
<html lang="id">
<head>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Status Pembayaran PDAM</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

  <style>
        body {
            background: #9fcdf6ff;
            font-family: 'Poppins', sans-serif;
        
      font-family: 'Segoe UI', Tahoma, sans-serif;
      animation: fadeIn 0.5s ease-out;
  }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }

   .navbar {
            background: linear-gradient(90deg, #213647ff, #00B7FF);
            padding: 12px 0;
        }

    .navbar a { color: aqua !important; font-weight: 500; }

    .card {
      border-radius: 15px;
      box-shadow: 0 4px 14px rgba(0,0,0,0.1);
      transition: 0.3s ease;
    }
    .card:hover {
      transform: scale(1.01);
      box-shadow: 0 6px 20px rgba(48, 14, 134, 0.12);
    }

    .stat-card {
      transition: 0.3s;
      border-radius: 15px;
    }
    .stat-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }

    .badge {
      font-size: 15px;
      padding: 7px 12px;
    }

    footer {
            padding: 15px;
            background: #224e72ff;
            color: white;
            margin-top: 40px;
            border-top-left-radius: 20px;
            border-top-right-radius: 20px;
        }
  </style>

</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="/pembayaranPDAM/dashboard">
      <i class="bi bi-droplet-half"></i> PDAM Online
    </a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
  
      </ul>
    </div>
  </div>
</nav>



<!-- HEADER -->
<div class="container mt-4 text-center">
  <h2 class="fw-bold text-white">
     Status Pembayaran PDAM
  </h2>
  <p class="text-light">Riwayat dan status pembayaran tagihan air Anda.</p>
</div>


<!-- SUMMARY STATISTIC CARDS -->
<div class="container mt-4">
  <div class="row g-3">

    <div class="col-md-4">
      <div class="p-3 bg-primary text-white stat-card">
        <h5><i class="bi bi-wallet2"></i> Total Tagihan</h5>
        <h3 class="fw-bold">Rp 180.000</h3>
      </div>
    </div>

    <div class="col-md-4">
      <div class="p-3 bg-success text-white stat-card">
        <h5><i class="bi bi-check-circle"></i> Total Lunas</h5>
        <h3 class="fw-bold">Rp 96.000</h3>
      </div>
    </div>

    <div class="col-md-4">
      <div class="p-3 bg-danger text-white stat-card">
        <h5><i class="bi bi-x-circle"></i> Belum Bayar</h5>
        <h3 class="fw-bold">Rp 84.000</h3>
      </div>
    </div>

  </div>
</div>



<!-- TABLE -->
<div class="container mt-4">
  <div class="card p-4">
    <h5 class="mb-3"><i class="bi bi-journal-text"></i> Riwayat Tagihan</h5>

    <table class="table table-striped table-bordered text-center align-middle">
      <thead class="table-primary">
        <tr>
          <th>Bulan</th>
          <th>Pemakaian (m³)</th>
          <th>Tagihan</th>
          <th>Status</th>
          <th>Tanggal Pembayaran</th>
        </tr>
      </thead>

      <tbody>

        <tr>
          <td>November 2025</td>
          <td>16</td>
          <td><strong>Rp 96.000</strong></td>
          <td><span class="badge bg-success"><i class="bi bi-check-circle-fill"></i> Lunas</span></td>
          <td>06 November 2025</td>
        </tr>

        <tr>
          <td>Oktober 2025</td>
          <td>14</td>
          <td><strong>Rp 84.000</strong></td>
          <td><span class="badge bg-danger"><i class="bi bi-x-circle-fill"></i> Belum Bayar</span></td>
          <td>-</td>
        </tr>

      </tbody>
    </table>
  </div>
</div>



<!-- BACK BUTTON -->
<div class="container text-center mt-4">
  <a href="/pembayaranPDAM/dashboard" class="btn btn-secondary">
     Kembali ke Dashboard
  </a>
</div>



<!-- FOOTER -->
<footer class="text-center mt-5">
    <p>&copy; 2025 PDAM Online — Universitas Islam Negeri Sultan Thaha Saifuddin Jambi</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
