<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SaranaActivityLog extends Model
{
    protected $fillable = [
        'user_id',
        'sarana_id',
        'action',
        'nama_sarana',
        'description',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
