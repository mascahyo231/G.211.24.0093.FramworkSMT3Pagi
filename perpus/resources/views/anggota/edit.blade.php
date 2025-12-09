<!DOCTYPE html>
<html>
<head>
    <title>Edit Anggota</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header bg-warning text-dark">
            <h4 class="mb-0">Edit Anggota</h4>
        </div>

        <div class="card-body">

            {{-- Validasi Error --}}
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

                <!-- Hidden -->
                <input type="hidden" name="id" value="{{ $query->ID_Anggota }}">
                <input type="hidden" name="is_update" value="1">

                <!-- NIM -->
                <div class="mb-3">
                    <label class="form-label">NIM</label>
                    <input type="text" 
                           name="nim" 
                           class="form-control" 
                           value="{{ old('nim', $query->nim) }}">
                </div>

                <!-- Nama -->
                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" 
                           name="nama" 
                           class="form-control" 
                           value="{{ old('nama', $query->nama) }}">
                </div>

                <!-- Progdi -->
                <div class="mb-3">
                    <label class="form-label">Progdi</label>
                    <select name="progdi" class="form-select">
                        <option value="">-- Pilih --</option>

                        <option value="teknik informatika"
                            {{ old('progdi', $query->progdi) == 'teknik informatika' ? 'selected' : '' }}>
                            Teknik Informatika
                        </option>

                        <option value="sistem informasi"
                            {{ old('progdi', $query->progdi) == 'sistem informasi' ? 'selected' : '' }}>
                            Sistem Informasi
                        </option>

                        <option value="manajemen"
                            {{ old('progdi', $query->progdi) == 'manajemen' ? 'selected' : '' }}>
                            Manajemen
                        </option>

                    </select>
                </div>

                <button type="submit" class="btn btn-warning">Update</button>
                <a href="{{ url('anggota') }}" class="btn btn-secondary">Kembali</a>

            </form>

        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
