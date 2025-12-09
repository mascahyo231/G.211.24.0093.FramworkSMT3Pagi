<!DOCTYPE html>
<html>
<head>
    <title>Aplikasi Perpustakaan</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icon Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">

    <style>
        body {
            background: linear-gradient(135deg, #0d6efd, #6ea8fe);
            min-height: 100vh;
        }

        .menu-card {
            border-radius: 15px;
            background: white;
            padding: 35px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.15);
            transition: 0.3s;
        }

        .menu-card:hover {
            transform: scale(1.02);
            box-shadow: 0 10px 28px rgba(0,0,0,0.2);
        }

        .menu-item {
            transition: 0.2s;
        }

        .menu-item:hover {
            background: #f0f6ff;
            transform: translateX(4px);
        }

        .header-title {
            color: white;
            text-shadow: 1px 1px 4px rgba(0,0,0,0.4);
        }

        .icon-menu {
            font-size: 24px;
            margin-right: 10px;
        }
    </style>
</head>

<body>

<div class="container mt-5">

    <!-- Header -->
    <div class="text-center mb-4">
        <h2 class="fw-bold header-title">📚 Aplikasi Perpustakaan FTIK USM</h2>
        <p class="text-light">Kelola data perpustakaan dengan mudah dan cepat</p>
    </div>

    <!-- Card Menu -->
    <div class="menu-card col-md-6 mx-auto">

        <ol class="list-group list-group-numbered">

            <li class="list-group-item menu-item d-flex align-items-center">
                <i class="bi bi-book icon-menu text-primary"></i>
                <a href="{{ url('buku') }}" class="text-decoration-none fw-semibold ms-1">
                    Kelola Data Buku
                </a>
            </li>

            <li class="list-group-item menu-item d-flex align-items-center">
                <i class="bi bi-people icon-menu text-success"></i>
                <a href="{{ url('anggota') }}" class="text-decoration-none fw-semibold ms-1">
                    Kelola Data Anggota
                </a>
            </li>

            <li class="list-group-item menu-item d-flex align-items-center">
                <i class="bi bi-journal-text icon-menu text-warning"></i>
                <a href="{{ url('pinjam') }}" class="text-decoration-none fw-semibold ms-1">
                    Kelola Transaksi Pinjam
                </a>
            </li>

        </ol>

        <div class="text-center mt-4">
            <a href="{{ url('logout') }}" class="btn btn-danger px-4">
                <i class="bi bi-box-arrow-right me-1"></i> Logout
            </a>
        </div>
    </div>
</div>

</body>
</html>
