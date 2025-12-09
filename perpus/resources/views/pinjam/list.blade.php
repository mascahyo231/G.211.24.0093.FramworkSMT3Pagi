<!DOCTYPE html>
<html>
<head>
    <title>Data Pinjam</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Background gradient hijau lembut agar tidak polos */
        body {
            background: linear-gradient(140deg, #d0f5d8, #f1fff4);
        }

        /* Card styling */
        .card-custom {
            border-radius: 14px;
            overflow: hidden;
            border: none;
        }

        /* Header hijau */
        .header-green {
            background: #2ecc71 !important;
            color: white !important;
            padding: 18px;
        }

        /* Tabel header hijau */
        .thead-green {
            background: #27ae60 !important;
            color: #fff;
        }

        /* Hover row table */
        tbody tr:hover {
            background-color: #e9fbee !important;
        }

        /* Tombol hijau */
        .btn-green {
            background: #27ae60;
            color: white;
            border: none;
        }

        .btn-green:hover {
            background: #1e8449;
            color: white;
        }
    </style>

</head>
<body>

<div class="container mt-5">

    <div class="card shadow card-custom">

        <!-- Header -->
        <div class="card-header header-green d-flex justify-content-between">
            <h4 class="mb-0">Data Pinjam</h4>

            <a href="{{ url('pinjam/add') }}" class="btn btn-light btn-sm fw-bold">
                + Tambah Pinjam
            </a>
        </div>

        <div class="card-body">

            <table class="table table-bordered table-striped align-middle">
                <thead class="thead-green">
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Anggota</th>
                        <th>Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th style="width: 150px;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($query as $index => $row)
                    <tr>
                        <td>{{ $query->firstItem() + $index }}</td>
                        <td>{{ $opt_anggota[$row->ID_Anggota] ?? '-' }}</td>
                        <td>{{ $opt_buku[$row->ID_Buku] ?? '-' }}</td>
                        <td>{{ $row->tgl_pinjam }}</td>
                        <td>{{ $row->tgl_kembali }}</td>

                        <td>
                            <a href="{{ url('pinjam/edit/' . $row->ID_Pinjam) }}" 
                               class="btn btn-warning btn-sm">Edit</a>

                            <a href="{{ url('pinjam/delete/' . $row->ID_Pinjam) }}"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Yakin hapus data ini?')">
                                Delete
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>

            </table>

            <div class="mt-3">
                {{ $query->links('vendor.pagination.mypage') }}
            </div>

        </div>
    </div>

    <a href="{{ url('/perpus') }}" class="btn btn-secondary mt-3">← Kembali ke Menu</a>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
