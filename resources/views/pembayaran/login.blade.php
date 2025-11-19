<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login PDAM</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: url('{{ asset('PDAM.png') }}') center/cover no-repeat fixed;
            font-family: 'Segoe UI', sans-serif;
        }

        .overlay {
            background: rgba(0, 0, 0, 0.5);
            height: 100vh;
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .login-box {
            width: 350px;
            padding: 30px;
            border-radius: 20px;
            backdrop-filter: blur(12px);
            background: rgba(255, 255, 255, 0.2);
            box-shadow: 0 0 20px rgba(255, 255, 255, 0.2);
            color: white;
            text-align: center;
        }

        .login-box h2 {
            font-weight: bold;
            margin-bottom: 15px;
        }

        input.form-control {
            border-radius: 30px;
            height: 45px;
            padding-left: 20px;
            margin-bottom: 15px;
        }

        .btn-login, .btn-register {
            width: 100%;
            height: 45px;
            border-radius: 30px;
            border: none;
            font-weight: bold;
            color: white;
            transition: 0.3s;
        }

        .btn-login {
            background: #00aaff;
        }

        .btn-login:hover {
            background: #0088cc;
        }

        .btn-register {
            background: #28a745;
            margin-top: 10px;
        }

        .btn-register:hover {
            background: #1e7e34;
        }

        .alert-custom {
            background: rgba(255, 0, 0, 0.7);
            padding: 8px;
            border-radius: 8px;
            margin-bottom: 10px;
            color: white;
        }

        .branding {
            margin-bottom: 15px;
            font-size: 14px;
            opacity: 0.9;
        }
    </style>
</head>

<body>
    <div class="overlay">

        <div class="login-box">

            <h2>PDAM Online</h2>
            <p class="branding">Akses cepat & mudah pembayaran air</p>

            @if(session('error'))
                <div class="alert-custom">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('login.proses') }}" method="POST">
                @csrf

                <input 
                    type="text" 
                    name="nomor_pelanggan" 
                    class="form-control" 
                    placeholder="Masukkan Nomor Pelanggan" 
                    required>

                <button type="submit" class="btn-login">
                    Login
                </button>
            </form>

            <!-- Tombol Register -->
            <a href="{{ route('register') }}">
                <button class="btn-register">Register</button>
            </a>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
