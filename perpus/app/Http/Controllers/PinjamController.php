<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pinjam_m;
use App\Models\Anggota_m;
use App\Models\Buku_m;

class PinjamController extends Controller
{
    protected $data = [];

    public function __construct()
    {
        $this->data['opt_anggota'] = Anggota_m::opt_Anggota();
        $this->data['opt_buku']    = Buku_m::opt_Buku();
    }

    public function index(Pinjam_m $pinjam)
    {
        return view('pinjam.list', [
            'query'        => $pinjam->paginate(5),
            'opt_anggota'  => $this->data['opt_anggota'],
            'opt_buku'     => $this->data['opt_buku'],
        ]);
    }

    public function add()
    {
        return view('pinjam.add', [
            'is_update'    => 0,
            'opt_anggota'  => $this->data['opt_anggota'],
            'opt_buku'     => $this->data['opt_buku'],
        ]);
    }

    public function save(Pinjam_m $pinjam, Request $request)
    {
        // Validasi
        $validated = $request->validate([
            'ID_Anggota'    => 'required|integer',
            'ID_Buku'       => 'required|integer',
            'tgl_pinjam'    => 'required|date',
            'tgl_kembali'   => 'required|date|after:tgl_pinjam',
        ]);

        // Data yang akan disimpan
        $data = [
            'ID_Anggota'    => $validated['ID_Anggota'],
            'ID_Buku'       => $validated['ID_Buku'],
            'tgl_pinjam'    => $validated['tgl_pinjam'],
            'tgl_kembali'   => $validated['tgl_kembali'],
        ];

        // Insert
        if ($request->input('is_update', 0) == 0) {
            if ($pinjam->insert_record($data)) {
                return redirect('/pinjam')->with('success', 'Data pinjam berhasil ditambahkan.');
            }
        } 
        // Update
        else {
            if ($pinjam->update_by_id($data, $request->id)) {
                return redirect('/pinjam')->with('success', 'Data pinjam berhasil diperbarui.');
            }
        }

        return back()->with('error', 'Proses gagal.');
    }

    public function edit($id, Pinjam_m $pinjam)
    {
        return view('pinjam.edit', [
            'query'        => $pinjam->get_records($id)->first(),
            'is_update'    => 1,
            'opt_anggota'  => $this->data['opt_anggota'],
            'opt_buku'     => $this->data['opt_buku'],
        ]);
    }

    public function delete($id, Pinjam_m $pinjam)
    {
        if ($pinjam->delete_by_id($id)) {
            return redirect('/pinjam')->with('success', 'Data berhasil dihapus.');
        }

        return back()->with('error', 'Gagal menghapus data.');
    }
}
