<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pinjam_m extends Model
{
    use HasFactory;

    protected $table = 'pinjam';
    protected $primaryKey = 'ID_Pinjam';
    public $timestamps = false;

    protected $fillable = [
        'ID_Anggota',
        'ID_Buku',
        'tgl_pinjam',
        'tgl_kembali'
    ];

    public function get_records($criteria = null)
    {
        return $this->when($criteria, function($q, $criteria) {
                return $q->where('ID_Pinjam', $criteria);
            })
            ->get();
    }

    public function insert_record($data)
    {
        return $this->create($data);
    }

    public function update_by_id($data, $id)
    {
        return $this->where('ID_Pinjam', $id)->update($data);
    }

    public function delete_by_id($id)
    {
        return $this->where('ID_Pinjam', $id)->delete();
    }
}
