<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register PDAM</title>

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

        .register-box {
            width: 380px;
            padding: 30px;
            border-radius: 20px;
            backdrop-filter: blur(12px);
            background: rgba(255, 255, 255, 0.2);
            box-shadow: 0 0 25px rgba(255, 255, 255, 0.2);
            color: white;
            text-align: center;
        }

        .register-box h2 {
            font-weight: bold;
            margin-bottom: 15px;
        }

        input.form-control {
            border-radius: 30px;
            height: 45px;
            padding-left: 20px;
            margin-bottom: 15px;
        }

        .btn-register {
            width: 100%;
            height: 45px;
            border-radius: 30px;
            background: #28a745;
            border: none;
            font-weight: bold;
            color: white;
            transition: 0.3s;
        }

        .btn-register:hover {
            background: #1e7e34;
        }

        .link-login {
            color: #fff;
            font-size: 14px;
        }

        .alert-custom {
            background: rgba(255, 0, 0, 0.7);
            padding: 8px;
            border-radius: 8px;
            margin-bottom: 10px;
            color: white;
        }
    </style>
</head>

<body>
    <div class="overlay">

        <div class="register-box">

            <h2>Register Akun</h2>
            <p>Daftarkan identitas pelanggan PDAM</p>

            @if ($errors->any())
                <div class="alert-custom">
                    <ul class="m-0 p-0">
                        @foreach ($errors->all() as $error)
                            <li style="list-style:none;">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register.proses') }}" method="POST">
                @csrf

                <input 
                    type="text" 
                    name="nama" 
                    class="form-control" 
                    placeholder="Nama Lengkap"
                    required>

                <input 
                    type="text" 
                    name="nomor_pelanggan" 
                    class="form-control" 
                    placeholder="Nomor Pelanggan"
                    required>

                <input 
                    type="password" 
                    name="password" 
                    class="form-control" 
                    placeholder="Password"
                    required>

                <button type="submit" class="btn-register">
                    Daftar
                </button>
            </form>

            <br>

            <a href="{{ route('login') }}" class="link-login">Sudah punya akun? Login</a>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
