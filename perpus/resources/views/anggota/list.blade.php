<!DOCTYPE html>
<html>
<head>
    <title>Data Anggota</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #e3f2fd, #e8eaf6);
            min-height: 100vh;
        }

        .card-custom {
            border-radius: 12px;
            overflow: hidden;
        }

        .header-title {
            font-weight: 600;
        }

        .btn-soft {
            border-radius: 8px;
            padding: 6px 14px;
            font-weight: 500;
        }

        table thead th {
            background: #0d6efd !important;
            color: white !important;
        }

        .table-hover tbody tr:hover {
            background: rgba(13,110,253,0.08);
        }
    </style>
</head>

<body>

<div class="container mt-5">

    <!-- Header + Button -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="header-title text-primary">👥 Data Anggota</h3>

        <a href="{{ url('anggota/add') }}" 
           class="btn btn-primary btn-soft fw-bold">
            + Tambah Anggota
        </a>
    </div>

    <!-- Card -->
    <div class="card shadow-sm card-custom">
        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0 text-center">
                    <thead>
                        <tr>
                            <th width="50px">No</th>
                            <th>NIM</th>
                            <th>Nama</th>
                            <th>Progdi</th>
                            <th width="160px">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($query as $index => $row)
                    <tr>
                            <td>{{ $query->firstItem() + $index }}</td>

                            <td>{{ $row->nim }}</td>

                            <td class="text-start">{{ $row->nama }}</td>

                            <td>{{ $opt_progdi[$row->progdi] ?? ucfirst(strtolower($row->progdi)) }}</td>

                            <td>
                                <a href="{{ url('anggota/edit/' . $row->ID_Anggota) }}" 
                                   class="btn btn-warning btn-sm btn-soft">
                                   Edit
                                </a>

                                <a href="{{ url('anggota/delete/' . $row->ID_Anggota) }}"
                                   onclick="return confirm('Yakin ingin menghapus?')"
                                   class="btn btn-danger btn-sm btn-soft">
                                   Delete
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-3">
        {{ $query->links('vendor.pagination.mypage') }}
    </div>

    <a href="{{ url('/perpus') }}" class="btn btn-secondary mt-3">
        ← Kembali ke Menu
    </a>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
