<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku_m extends Model
{
    protected $table = 'mst_buku';
    protected $primaryKey = 'ID_Buku';

    public $timestamps = false;

    protected $fillable = ['Judul', 'Pengarang', 'Kategori'];

    // Ambil semua atau per ID
    public function get_records($id = null)
    {
        $q = self::select('ID_Buku', 'Judul', 'Pengarang', 'Kategori');

        if (!is_null($id)) {
            $q->where('ID_Buku', $id);
        }

        return $q->orderBy('ID_Buku', 'asc');
    }

    public function insert_record($data)
    {
        return self::create($data);
    }

    public function update_by_id($data, $id)
    {
        return self::where('ID_Buku', $id)->update($data);
    }

    public function delete_by_id($id)
    {
        return self::where('ID_Buku', $id)->delete();
    }

    // =======================
    // DROPDOWN UNTUK PINJAM
    // =======================
    public static function opt_Buku(): array
    {
        $rows = self::select('ID_Buku', 'Judul', 'Pengarang')
                    ->orderBy('Judul')
                    ->get();

        $data = ['' => '- Pilih Buku -'];

        foreach ($rows as $r) {
            $data[$r->ID_Buku] = "{$r->Judul}" . ($r->Pengarang ? " - {$r->Pengarang}" : "");
        }

        return $data;
    }
}
