<!DOCTYPE html>
<html>
<head>
    <title>Tambah Pinjam</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #e9f7ef, #ffffff);
        }

        .form-card {
            border-radius: 15px;
            overflow: hidden;
            border: none;
        }

        .card-header {
            padding: 20px;
        }

        .form-label {
            font-weight: 600;
        }

        .icon-title {
            font-size: 22px;
            margin-right: 8px;
        }
    </style>
</head>
<body>

<div class="container mt-5">

    <div class="col-md-8 mx-auto">

        <div class="card shadow form-card">
            <div class="card-header bg-success text-white d-flex align-items-center">
                <span class="icon-title">📚</span>
                <h4 class="mb-0">Form Tambah Pinjam</h4>
            </div>

            <div class="card-body">

                {{-- Error Validation --}}
                @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ url('pinjam/save') }}" method="POST">
                    @csrf

                    <input type="hidden" name="id" value="">
                    <input type="hidden" name="is_update" value="0">

                    {{-- Anggota --}}
                    <div class="mb-3">
                        <label class="form-label">Anggota</label>
                        <select name="ID_Anggota" class="form-select" required>
                            <option value="" @if(old('ID_Anggota')=='') selected @endif>
                                - Pilih Anggota -
                            </option>
                            @foreach ($opt_anggota as $key => $value)
                                <option value="{{ $key }}" {{ old('ID_Anggota') == $key ? 'selected' : '' }}>
                                    {{ $value }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Buku --}}
                    <div class="mb-3">
                        <label class="form-label">Buku</label>
                        <select name="ID_Buku" class="form-select" required>
                            <option value="" @if(old('ID_Buku')=='') selected @endif>
                                - Pilih Buku -
                            </option>
                            @foreach ($opt_buku as $key => $value)
                                <option value="{{ $key }}" {{ old('ID_Buku') == $key ? 'selected' : '' }}>
                                    {{ $value }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Tanggal Pinjam --}}
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Pinjam</label>
                            <input type="date" 
                                   name="tgl_pinjam"
                                   value="{{ old('tgl_pinjam') }}"
                                   class="form-control"
                                   required>
                        </div>

                        {{-- Tanggal Kembali --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Kembali</label>
                            <input type="date" 
                                   name="tgl_kembali"
                                   value="{{ old('tgl_kembali') }}"
                                   class="form-control"
                                   required>
                        </div>
                    </div>

                    <div class="mt-4 d-flex">
                        <button type="submit" class="btn btn-success px-4">
                            Simpan
                        </button>
                        <a href="{{ url('/pinjam') }}" class="btn btn-secondary ms-3 px-4">
                            Kembali
                        </a>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
