<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    protected $table = 'obat';
    protected $fillable = [
        'nama_obat',
        'id_jenis', 
        'stok'
    ];
    public function jenis()
{
    return $this->belongsTo(JenisObat::class, 'id_jenis');
}
}