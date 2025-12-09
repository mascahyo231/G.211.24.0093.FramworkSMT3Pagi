<!DOCTYPE html>
<html>
<head>
    <title>Tambah Anggota</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #e3f2fd, #e8eaf6);
            min-height: 100vh;
        }

        .card-custom {
            border-radius: 14px;
            overflow: hidden;
        }

        .btn-soft {
            border-radius: 8px;
            padding: 6px 14px;
            font-weight: 500;
        }

        .header-title {
            font-weight: 600;
        }
    </style>
</head>

<body>

<div class="container mt-5">

    <div class="card shadow card-custom">
        <div class="card-header bg-primary text-white py-3">
            <h4 class="mb-0 header-title">👤 Tambah Anggota</h4>
        </div>

        <div class="card-body">

            {{-- Error Validasi --}}
            @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ url('anggota/save') }}" method="POST">
                @csrf

                <input type="hidden" name="is_update" value="0">

                <!-- NIM -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">NIM</label>
                    <input type="text" 
                           name="nim" 
                           class="form-control"
                           value="{{ old('nim') }}"
                           placeholder="Masukkan NIM...">
                </div>

                <!-- Nama -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama</label>
                    <input type="text" 
                           name="nama" 
                           class="form-control"
                           value="{{ old('nama') }}"
                           placeholder="Masukkan nama lengkap...">
                </div>

                <!-- Progdi -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Progdi</label>
                    <select name="progdi" class="form-select">
                        <option value="">-- Pilih Program Studi --</option>

                        <option value="teknik informatika" 
                            {{ old('progdi')=='teknik informatika'?'selected':'' }}>
                            Teknik Informatika
                        </option>

                        <option value="sistem informasi" 
                            {{ old('progdi')=='sistem informasi'?'selected':'' }}>
                            Sistem Informasi
                        </option>

                        <option value="manajemen" 
                            {{ old('progdi')=='manajemen'?'selected':'' }}>
                            Manajemen
                        </option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary btn-soft">Simpan</button>
                <a href="{{ url('anggota') }}" class="btn btn-secondary btn-soft ms-2">Kembali</a>

            </form>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
