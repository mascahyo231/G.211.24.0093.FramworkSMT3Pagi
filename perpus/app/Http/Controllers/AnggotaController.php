<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Anggota_m;

class AnggotaController extends Controller
{
    // =========================
    // LIST
    // =========================
    public function index(Anggota_m $anggota)
    {
        return view('anggota.list', [
            'query' => $anggota->paginate(5)
        ]);
    }

    // =========================
    // FORM TAMBAH
    // =========================
    public function add()
    {
        // Dropdown contoh (sesuaikan kalau perlu)
        $optprogdi = [
            '' => '- Pilih Progdi -',
            'teknik informatika' => 'Teknik Informatika',
            'sistem informasi'   => 'Sistem Informasi',
            'manajemen'          => 'Manajemen',
        ];

        return view('anggota.add', [
            'is_update' => 0,
            'optprogdi' => $optprogdi
        ]);
    }

    // =========================
    // SIMPAN (INSERT / UPDATE)
    // =========================
    public function save(Request $request, Anggota_m $anggota)
    {
        // Validasi sesuai name="" di form
        $validated = $request->validate([
            'nim'   => 'required',
            'nama'  => 'required',
            'progdi' => 'required'
        ]);

        // Mapping ke nama kolom database
        $data = [
            'nim'   => $validated['nim'],
            'nama'  => $validated['nama'],
            'progdi' => $validated['progdi'],
        ];

        // Apakah insert atau update?
        $is_update = (int) $request->input('is_update', 0);

        if ($is_update === 0) {
            // INSERT
            $anggota->insert_record($data);
        } else {
            // UPDATE
            $id = $request->input('id');
            $anggota->update_by_id($data, $id);
        }

        return redirect('/anggota')->with('success', 'Data berhasil disimpan!');
    }

    // =========================
    // FORM EDIT
    // =========================
    public function edit($id, Anggota_m $anggota)
    {
        // Dropdown tetap sama dengan form add
        $optprogdi = [
            '' => '- Pilih Progdi -',
            'teknik informatika' => 'Teknik Informatika',
            'sistem informasi'   => 'Sistem Informasi',
            'manajemen'          => 'Manajemen',
        ];

        return view('anggota.edit', [
            'query'     => $anggota->get_records($id)->first(),
            'is_update' => 1,
            'opt_progdi' => $optprogdi
        ]);
    }

    // =========================
    // HAPUS
    // =========================
    public function delete($id, Anggota_m $anggota)
    {
        $anggota->delete_by_id($id);
        return redirect('/anggota')->with('success', 'Data berhasil dihapus!');
    }
}
