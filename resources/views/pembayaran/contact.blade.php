<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak PDAM Online</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icon Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            background: linear-gradient(to bottom right, #aabcdbff, #8893c9ff);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            animation: fadeIn 0.6s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

           .navbar {
            background: linear-gradient(90deg, #213647ff, #00B7FF);
            padding: 12px 0;
        }

        .navbar-brand, .nav-link {
            color: white !important;
            font-weight: 500;
        }

        .nav-link:hover {
            opacity: 0.8;
        }

        .card {
            border-radius: 18px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.1);
            transition: 0.3s ease;
        }

        .card:hover {
            transform: scale(1.02);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }

footer {
            padding: 15px;
            background: #224e72ff;
            color: white;
            margin-top: 40px;
            border-top-left-radius: 20px;
            border-top-right-radius: 20px;
        }

        .list-group-item {
            font-size: 16px;
        }

        .list-group-item i {
            font-size: 20px;
            color: #0d6efd;
            margin-right: 10px;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="#"><i class="bi bi-droplet-half me-1"></i> PDAM Online</a>
    <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">

      <li class="nav-item"><a class="nav-link" href="/pembayaranPDAM/dashboard">Kembali</a></li>

      </ul>
    </div>
  </div>
</nav>

<!-- CONTENT -->
<div class="container mt-5">

    <div class="text-center">
        <h3 class="fw-bold"><i class="bi bi-headset"></i> Kontak PDAM Online</h3>
        <p class="text-light">Silahkan hubungi kami melalui media berikut jika Anda membutuhkan bantuan atau informasi lebih lanjut.</p>
    </div>

    <div class="row mt-4 justify-content-center">
        <div class="col-md-6">
            <div class="card p-4">
                <ul class="list-group">

                    <li class="list-group-item">
                        <i class="bi bi-whatsapp"></i>
                        <strong>WhatsApp:</strong> 0821-2222-9988
                    </li>

                    <li class="list-group-item">
                        <i class="bi bi-facebook"></i>
                        <strong>Facebook:</strong> @PDAMOnlineOfficial
                    </li>

                    <li class="list-group-item">
                        <i class="bi bi-instagram"></i>
                        <strong>Instagram:</strong> @pdam_online.id
                    </li>

                    <li class="list-group-item">
                        <i class="bi bi-twitter-x"></i>
                        <strong>Twitter:</strong> @PDAMOnlineTweet
                    </li>

                    <li class="list-group-item">
                        <i class="bi bi-envelope"></i>
                        <strong>Email:</strong> support@pdamonline.id
                    </li>

                    <li class="list-group-item">
                        <i class="bi bi-telephone"></i>
                        <strong>Telepon Kantor:</strong> (0741) 7779988
                    </li>

                </ul>
            </div>
        </div>
    </div>

</div>

<!-- FOOTER -->
<footer class="text-center">
    <p>&copy; 2025 PDAM Online — Universitas Islam Negeri Sultan Thaha Saifuddin Jambi</p>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>