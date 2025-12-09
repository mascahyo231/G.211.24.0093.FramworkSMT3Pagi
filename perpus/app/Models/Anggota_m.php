<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anggota_m extends Model
{
    use HasFactory;

    protected $table = 'mst_anggota';
    protected $primaryKey = 'ID_Anggota';
    public $timestamps = false;

    protected $fillable = ['nim', 'nama', 'progdi'];

    // GET: Semua data atau berdasarkan ID (opsional)
    public function get_records($criteria = null)
    {
        $query = self::select('*');

        if (!empty($criteria)) {
            $query->where('ID_Anggota', $criteria);
        }

        return $query;   // ← penting! Kembalikan QUERY BUILDER, bukan Collection
    }

    // INSERT
    public function insert_record($data)
    {
        return $this->create($data);
    }

    // UPDATE
    public function update_by_id($data, $id)
    {
        return $this->where('ID_Anggota', $id)->update($data);
    }

    // DELETE
    public function delete_by_id($id)
    {
        return $this->where('ID_Anggota', $id)->delete();
    }

    // ============================================================
    // DROPDOWN ANGGOTA (sesuai modul)
    // Output:  ID_Anggota => "NIM - Nama"
    // ============================================================
    public static function opt_Anggota()
    {
        $data = self::orderBy('nama', 'ASC')->get();

        $rowAnggota = [];

        foreach ($data as $row) {
            $rowAnggota[$row->ID_Anggota] = $row->nim . ' - ' . $row->nama;
        }

        return $rowAnggota;
    }
}
