<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku_m;

class BukuController extends Controller
{
    // =========================
    // LIST
    // =========================
    public function index(Buku_m $buku)
    {
        return view('buku.list', [
            'query' => $buku->paginate(5)
        ]);
    }

    // =========================
    // FORM TAMBAH
    // =========================
    public function add()
    {
        $optkategori = [
            '' => '- Pilih Kategori -',
            'novel' => 'Novel',
            'komik' => 'Komik',
            'film' => 'Film',
            'pemrograman' => 'Pemrograman',
        ];

        return view('buku.add', [
            'is_update'    => 0,
            'optkategori'  => $optkategori
        ]);
    }

    // =========================
    // SIMPAN
    // =========================
    public function save(Request $request, Buku_m $buku)
    {
        $validated = $request->validate([
            'judul'     => 'required',
            'pengarang' => 'required',
            'kategori'  => 'required',
        ]);

        $data = [
            'Judul'     => $validated['judul'],
            'Pengarang' => $validated['pengarang'],
            'Kategori'  => $validated['kategori'],
        ];

        $is_update = (int) $request->input('is_update', 0);

        if ($is_update === 0) {
            $buku->insert_record($data);
        } else {
            $id = $request->input('id');
            $buku->update_by_id($data, $id);
        }

        return redirect('/buku')->with('success', 'Data berhasil disimpan!');
    }

    // =========================
    // FORM EDIT
    // =========================
    public function edit($id, Buku_m $buku)
    {
        $optkategori = [
            '' => '- Pilih Kategori -',
            'novel' => 'Novel',
            'komik' => 'Komik',
            'film' => 'Film',
            'pemrograman' => 'Pemrograman',
        ];

        return view('buku.edit', [
            'query'        => $buku->get_records($id)->first(),
            'is_update'    => 1,
            'optkategori'  => $optkategori
        ]);
    }

    // =========================
    // HAPUS
    // =========================
    public function delete($id, Buku_m $buku)
    {
        $buku->delete_by_id($id);
        return redirect('/buku')->with('success', 'Data berhasil dihapus!');
    }
}
