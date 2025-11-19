<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hitung Tagihan PDAM</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to right, #0b2e6eff, #274dd3ff);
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

        /* ---- WARNA INPUT JADI PUTIH ---- */
        input.form-control {
            color: #ffffff !important; 
            background-color: #73757dff !important;
            border: 1px solid #ffffff90;
        }
        input.form-control::placeholder {
            color: #100c0cff !important;
        }
        /* -------------------------------- */
        
        .btn-primary {
            background: #d7e0edff;
            border: none;
        }
        .btn-primary:hover {
            background: #e9eff9ff;
        }
    </style>
</head>

<body>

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
                <input type="number" name="meter_awal" id="meter_awal" class="form-control form-control-lg" placeholder="Masukkan meter awal..." required>
            </div>

            <div class="mb-3">
                <label for="meter_akhir" class="form-label fw-semibold">Meter Akhir</label>
                <input type="number" name="meter_akhir" id="meter_akhir" class="form-control form-control-lg" placeholder="Masukkan meter akhir..." required>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('dashboard') }}" class="btn btn-dark btn-lg px-4">
                    Kembali
                </a>
                <button type="submit" class="btn btn-dark btn-lg px-4">
                    Hitung Sekarang
                </button>
            </div>

        </form>

    </div>
</div>

</body>
</html>
