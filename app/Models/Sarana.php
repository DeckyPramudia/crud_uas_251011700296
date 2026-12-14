<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sarana extends Model
{
    protected $fillable = [
        'nama',
        'kategori',
        'lokasi',
        'jumlah',
        'kondisi',
        'keterangan',
    ];
}
