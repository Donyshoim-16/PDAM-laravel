<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pusat Bantuan PDAM</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to bottom right, #326ac4ff, #262878ff);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            animation: fadeIn 0.6s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .navbar {
            background-color: #03204aff;
            box-shadow: 0 2px 10px rgba(235, 229, 229, 0.15);
        }

        .navbar-brand, .nav-link {
            color: aqua !important;
            font-weight: 500;
        }

        .header-box {
            background: #153565ff;
            color: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }

        .card-custom {
            border-radius: 16px;
            box-shadow: 0 4px 14px rgba(2, 1, 1, 0.1);
            transition: 0.3s ease;
        }

        .card-custom:hover {
            transform: scale(1.01);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }

        footer {
            background-color: #1e365bff;
            color: white;
            text-align: center;
            padding: 12px;
            margin-top: 60px;
            box-shadow: 0 -3px 10px rgba(0,0,0,0.1);
        }

        .whatsapp-btn {
            font-size: 17px;
            padding: 10px 18px;
            border-radius: 10px;
        }

        .accordion-button {
            font-weight: 600;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="#"><i class="bi bi-droplet-half"></i> PDAM Online</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="/pembayaranPDAM"></a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}"><i class=""></i> Kembali</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- HEADER -->
<div class="container mt-4">
    <div class="header-box text-center">
        <h2 class="fw-bold"><i class="bi bi-headset"></i> Pusat Bantuan PDAM</h2>
        <p class="mb-0">Temukan jawaban atau hubungi admin jika Anda butuh bantuan lebih lanjut.</p>
    </div>
</div>

<!-- MAIN CONTENT -->
<div class="container mt-4">
    <div class="card card-custom p-4">

        <h5 class="text-primary fw-bold mb-3"><i class="bi bi-question-circle"></i> Pertanyaan yang Sering Ditanyakan</h5>

        <!-- ACCORDION -->
        <div class="accordion" id="faqAccordion">

            <div class="accordion-item">
                <h2 class="accordion-header" id="faq1">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#item1">
                        Bagaimana cara mengecek status tagihan PDAM?
                    </button>
                </h2>
                <div id="item1" class="accordion-collapse collapse show">
                    <div class="accordion-body">
                        Buka menu <b>Cek Status</b> pada dashboard. Anda dapat melihat status bulanan apakah sudah dibayar atau belum.
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="faq2">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#item2">
                        Bagaimana cara menghitung biaya pemakaian air?
                    </button>
                </h2>
                <div id="item2" class="accordion-collapse collapse">
                    <div class="accordion-body">
                        Buka menu <b>Hitung Tagihan</b>. Sistem otomatis menghitung berdasarkan jumlah pemakaian air (m³).
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="faq3">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#item3">
                        Saya tidak bisa login, apa yang harus dilakukan?
                    </button>
                </h2>
                <div id="item3" class="accordion-collapse collapse">
                    <div class="accordion-body">
                        Periksa kembali username dan password. Jika lupa sandi, hubungi admin CS PDAM untuk reset akun.
                    </div>
                </div>
            </div>

        </div>

        <hr class="my-4">

        <!-- CONTACT ADMIN -->
        <h5 class="text-primary fw-bold"><i class="bi bi-person-lines-fill"></i> Hubungi Admin Bantuan</h5>
        <p>Jika Anda masih memiliki kendala, silakan hubungi admin melalui WhatsApp.</p>

        <a href="https://wa.me/6281234567890" target="_blank" class="btn btn-success whatsapp-btn">
            <i class="bi bi-whatsapp"></i> Chat Admin via WhatsApp
        </a>
    </div>
</div>

<!-- FOOTER -->
<footer>
    <p>&copy; 2025 PDAM Online — Universitas Islam Negeri Sultan Thaha Saifuddin Jambi</p>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>