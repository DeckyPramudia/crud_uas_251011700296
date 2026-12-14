<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sarana extends Model
{
    protected $fillable = [
        'id_sarana',
        'nama',
        'kategori',
        'gambar',
        'lokasi',
        'jumlah',
        'kondisi',
        'keterangan',
    ];
}
