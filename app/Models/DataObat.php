<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataObat extends Model
{
    use HasFactory;

    protected $table = 'data_obat';

    protected $fillable = [
        'nama_obat',
        'id_jenis'
    ];
    public function jenis()
{
    return $this->belongsTo(JenisObat::class, 'id_jenis');
}
}

