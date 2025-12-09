<!DOCTYPE html>
<html>
<head>
    <title>Tambah Buku</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">

    <style>
        body {
            background: linear-gradient(135deg, #0d6efd, #6ea8fe);
            min-height: 100vh;
            padding-bottom: 40px;
        }
        .card-custom {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0px 8px 20px rgba(0,0,0,0.2);
            transition: 0.3s;
        }
        .card-custom:hover {
            transform: scale(1.01);
        }
        .form-label {
            font-weight: 600;
        }
    </style>
</head>

<body>

<div class="container mt-5">

    <div class="card card-custom">
        <div class="card-header bg-primary text-white py-3">
            <h4 class="mb-0">
                <i class="bi bi-bookmark-plus me-2"></i> Tambah Buku
            </h4>
        </div>

        <div class="card-body bg-white">

            <!-- Error Form -->
            @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ url('buku/save') }}" method="POST">
                @csrf

                <input type="hidden" name="is_update" value="0">

                <div class="mb-3">
                    <label class="form-label">Judul Buku</label>
                    <input type="text" name="judul" class="form-control shadow-sm"
                           placeholder="Masukkan judul buku"
                           value="{{ old('judul') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Pengarang</label>
                    <input type="text" name="pengarang" class="form-control shadow-sm"
                           placeholder="Masukkan nama pengarang"
                           value="{{ old('pengarang') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="kategori" class="form-select shadow-sm">
                        <option value="">-- Pilih Kategori --</option>
                        <option value="komik"         {{ old('kategori')=='komik'?'selected':'' }}>Komik</option>
                        <option value="teori"         {{ old('kategori')=='teori'?'selected':'' }}>Teori</option>
                        <option value="film"          {{ old('kategori')=='film'?'selected':'' }}>Film</option>
                        <option value="pemrograman"   {{ old('kategori')=='pemrograman'?'selected':'' }}>Pemrograman</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle"></i> Simpan
                </button>

                <a href="{{ url('buku') }}" class="btn btn-secondary ms-2">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>

            </form>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
