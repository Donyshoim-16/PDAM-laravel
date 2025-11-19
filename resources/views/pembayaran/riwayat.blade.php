<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pembayaran</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

   <style>

        /* Background biru soft */
        body {
            background: linear-gradient(to bottom right, #3b57d3ff, #1e2338ff);
        }

        /* Card putih clean */
        .card-glass {
            background: #ffffff;
            border-radius: 18px;
            padding: 30px;
            border: none;
            box-shadow: 0 10px 35px rgba(0,0,0,0.18);
        }

        /* Judul elegan */
        h2, h5 {
            color: #ffffff;
            text-shadow: 0 2px 5px rgba(0,0,0,0.4);
        }

        /* Tabel putih bersih */
        table {
            background: #ffffff !important;
        }

        thead th {
            background: #1252b1ff !important;
            color: white !important;
        }

        tbody td {
            color: #222222;
            font-weight: 500;
        }

        /* Tombol */
        .btn-secondary {
            padding: 10px 20px;
            border-radius: 10px;
            background: #343a40;
            border: none;
        }

        .btn-secondary:hover {
            background: #23272b;
        }

    </style>
</head>

<body>

<div class="container mt-5">
    <h2 class="text-center mb-3">Riwayat Pembayaran PDAM</h2>
    <h5 class="text-center mb-4">Halo, {{ $nama }}</h5>

    <div class="card-glass">

        <table class="table table-bordered table-striped text-center">
            <thead>
                <tr>
                    <th>Bulan</th>
                    <th>Jumlah</th>
                    <th>Tanggal Pembayaran</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($riwayat as $r)
                <tr>
                    <td>{{ $r['bulan'] }}</td>
                    <td>{{ $r['jumlah'] }}</td>
                    <td>{{ $r['tanggal'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="text-center mt-4">
            <a href="/pembayaranPDAM/dashboard" class="btn btn-secondary">Kembali ke Dashboard</a>
        </div>

    </div>
</div>

</body>
</html>
