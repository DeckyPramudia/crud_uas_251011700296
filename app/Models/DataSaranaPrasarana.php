<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataSaranaPrasarana extends Model
{
    protected $fillable = [
        'id_sarana',
        'gambar',
        'nama_sarana',
        'jenis',
        'kondisi',
        'lokasi',
    ];
}
