<!DOCTYPE html>
<html>
<head>
    <title>Daftar Buku</title>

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
            box-shadow: 0px 8px 20px rgba(0,0,0,0.15);
            transition: 0.3s;
        }
        .card-custom:hover {
            transform: scale(1.01);
        }
        .table thead th {
            background: #0d6efd;
            color: white;
        }
        .btn-soft {
            border-radius: 6px;
            padding: 4px 10px;
        }
        .header-title {
            font-weight: 600;
        }
        .table-hover tbody tr:hover {
            background: #f0f7ff !important;
        }
    </style>
</head>

<body>

<div class="container mt-5">

    <div class="card card-custom">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center py-3">
            <h4 class="mb-0 header-title">
                <i class="bi bi-book-half me-2"></i> Daftar Buku
            </h4>
            <a href="{{ url('buku/add') }}" class="btn btn-light btn-sm fw-bold btn-soft">
                <i class="bi bi-plus-circle"></i> Tambah Buku
            </a>
        </div>

        <div class="card-body bg-white">

            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle text-center shadow-sm">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul</th>
                            <th>Pengarang</th>
                            <th>Kategori</th>
                            <th width="160px">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                    @foreach($query as $index => $row)
                    <tr>
                            <td>{{ $query->firstItem() + $index }}</td>
                            <td class="text-start fw-semibold">{{ $row->Judul }}</td>
                            <td>{{ $row->Pengarang }}</td>
                            <td>{{ $row->Kategori }}</td>
                            <td>
                                <a href="{{ url('buku/edit/' . $row->ID_Buku) }}" 
                                   class="btn btn-warning btn-sm btn-soft">
                                   <i class="bi bi-pencil-square"></i> Edit
                                </a>

                                <a href="{{ url('buku/delete/' . $row->ID_Buku) }}" 
                                   class="btn btn-danger btn-sm btn-soft"
                                   onclick="return confirm('Yakin ingin menghapus data ini?')">
                                   <i class="bi bi-trash3"></i> Delete
                                </a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>

                </table>
            </div>

            <div class="mt-3">
                {{ $query->links('vendor.pagination.mypage') }}
            </div>

        </div>
    </div>

    <a href="{{ url('/perpus') }}" class="btn btn-secondary mt-3">
        <i class="bi bi-arrow-left"></i> Kembali ke Menu
    </a>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
