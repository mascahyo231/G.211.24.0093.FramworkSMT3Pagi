<!DOCTYPE html>
<html>
<head>
    <title>Aplikasi Perpustakaan</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icon Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            height: 100vh;
            margin: 0;
            background: linear-gradient(135deg, #3f65ff, #6ec7ff);
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Poppins', sans-serif;
        }

        /* Card bergaya glass */
        .login-card {
            width: 380px;
            padding: 35px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.25);
            animation: fadeSlide 0.8s ease both;
        }

        /* Animasi awal */
        @keyframes fadeSlide {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .title {
            font-weight: 700;
            color: #fff;
        }

        /* Input style */
        .form-control {
            border-radius: 12px;
            padding-left: 40px;
        }

        .input-icon {
            position: absolute;
            top: 11px;
            left: 12px;
            color: #555;
        }

        /* Hover tombol */
        .btn-login {
            border-radius: 12px;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }

    </style>
</head>

<body>

    <div class="login-card">

        <h3 class="text-center mb-4 title">Silahkan Login</h3>

        <form action="{{ url('login') }}" method="post">
            @csrf

            <!-- Username -->
            <div class="mb-3 position-relative">
                <i class="bi bi-person-fill input-icon"></i>
                <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
            </div>

            <!-- Password -->
            <div class="mb-4 position-relative">
                <i class="bi bi-lock-fill input-icon"></i>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>

            <!-- Tombol Login -->
            <button type="submit" class="btn btn-primary w-100 py-2 btn-login">Login</button>

        </form>

    </div>

</body>
</html>
