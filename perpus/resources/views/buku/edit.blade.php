<!DOCTYPE html>
<html>
<head>
    <title>Edit Buku</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #e3f2fd, #e8eaf6);
            min-height: 100vh;
            padding-top: 40px;
        }

        .card-custom {
            border-radius: 14px;
            overflow: hidden;
        }

        .card-header {
            font-size: 20px;
            font-weight: 600;
        }

        .form-control, .form-select {
            border-radius: 8px;
            transition: 0.2s;
        }

        .form-control:focus, .form-select:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 6px rgba(13, 110, 253, 0.4);
        }

        .btn-custom {
            padding: 7px 18px;
            border-radius: 8px;
            font-weight: 500;
        }
    </style>
</head>

<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">

            <div class="card shadow-sm border-0 card-custom">
                <div class="card-header bg-warning text-dark d-flex align-items-center">
                    <span style="font-size:22px;">✏️</span>
                    <span class="ms-2">Edit Buku</span>
                </div>

                <div class="card-body bg-white">

                    <!-- Error Validasi -->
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

                        <input type="hidden" name="id" value="{{ $query->ID_Buku }}">
                        <input type="hidden" name="is_update" value="{{ $is_update }}">

                        <!-- Judul -->
                        <div class="mb-3">
                            <label class="form-label">Judul Buku</label>
                            <input type="text" 
                                   name="judul"
                                   class="form-control"
                                   value="{{ $query->Judul }}"
                                   maxlength="100">
                        </div>

                        <!-- Pengarang -->
                        <div class="mb-3">
                            <label class="form-label">Pengarang</label>
                            <input type="text"
                                   name="pengarang"
                                   class="form-control"
                                   value="{{ $query->Pengarang }}"
                                   maxlength="150">
                        </div>

                        <!-- Kategori -->
                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <select name="kategori" class="form-select">
                                @foreach ($optkategori as $key => $value)
                                    <option value="{{ $key }}" 
                                        {{ $query->Kategori == $key ? 'selected' : '' }}>
                                        {{ $value }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Tombol -->
                        <button type="submit" class="btn btn-primary btn-custom">
                            💾 Simpan
                        </button>
                        <a href="{{ url('buku') }}" class="btn btn-secondary btn-custom ms-2">
                            ← Kembali
                        </a>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
