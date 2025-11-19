<!DOCTYPE html>
<html>
<head>
    <title>Hasil Pembayaran PDAM</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background: url('{{ asset('PDAM5.jpg') }}') no-repeat center center fixed; background-size: cover;">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header text-center bg-primary text-white rounded-top-4">
                    <h4 class="m-2">Hasil Perhitungan Tagihan PDAM</h4>
                </div>

                <div class="card-body p-4 fs-5">
                    <p><strong>Nama Pelanggan:</strong> {{ $nama }}</p>
                    <p><strong>Total Tagihan:</strong> 
                        <span class="text-danger fw-bold">
                            Rp {{ number_format($total,0,',','.') }}
                        </span>
                    </p>
                </div>

                <div class="">
                    <a href="/pembayaran/pdam" class="</a>
                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
