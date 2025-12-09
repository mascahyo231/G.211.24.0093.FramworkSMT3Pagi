<!DOCTYPE html>
<html>
<head>
    <title>Edit Pinjam</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Background gradient hijau lembut */
        body {
            background: linear-gradient(135deg, #b9f6ca, #e8f5e9);
        }

        /* Card modern */
        .card-custom {
            border-radius: 12px;
            overflow: hidden;
            border: none;
        }

        /* Header hijau */
        .card-header-custom {
            background: #27ae60;
            color: white;
            padding: 18px;
        }

        /* Button utama (hijau) */
        .btn-green {
            background: #27ae60;
            color: white;
            border: none;
        }

        .btn-green:hover {
            background: #1e874b;
            color: #fff;
        }

        /* Focus input */
        .form-control:focus, .form-select:focus {
            border-color: #27ae60;
            box-shadow: 0 0 5px rgba(39, 174, 96, 0.5);
        }
    </style>
</head>

<body>

<div class="container mt-5">

    <div class="card shadow card-custom">
        
        <div class="card-header card-header-custom">
            <h4 class="mb-0">Edit Data Pinjam</h4>
        </div>

        <div class="card-body">

            <form action="{{ url('pinjam/save') }}" method="POST">
                @csrf

                <!-- Hidden -->
                <input type="hidden" name="id" value="{{ $query->ID_Pinjam }}">
                <input type="hidden" name="is_update" value="1">

                {{-- Anggota --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Anggota</label>
                    <select name="ID_Anggota" class="form-select" required>
                        @foreach ($opt_anggota as $key => $value)
                            <option value="{{ $key }}"
                                {{ $query->ID_Anggota == $key ? 'selected' : '' }}>
                                {{ $value }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Buku --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Buku</label>
                    <select name="ID_Buku" class="form-select" required>
                        @foreach ($opt_buku as $key => $value)
                            <option value="{{ $key }}"
                                {{ $query->ID_Buku == $key ? 'selected' : '' }}>
                                {{ $value }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Tanggal Pinjam --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Tanggal Pinjam</label>
                    <input type="date"
                           name="tgl_pinjam"
                           class="form-control"
                           value="{{ $query->tgl_pinjam }}"
                           required>
                </div>

                {{-- Tanggal Kembali --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Tanggal Kembali</label>
                    <input type="date"
                           name="tgl_kembali"
                           class="form-control"
                           value="{{ $query->tgl_kembali }}"
                           required>
                </div>

                <!-- Tombol -->
                <button type="submit" class="btn btn-green px-4">Update</button>
                <a href="{{ url('/pinjam') }}" class="btn btn-secondary ms-2 px-4">Kembali</a>

            </form>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
