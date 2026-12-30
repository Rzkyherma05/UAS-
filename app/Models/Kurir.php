<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kurir extends Model
{
    protected $table = 'kurir';

    protected $fillable = ['nama', 'no_hp', 'kendaraan_id'];

    public function kendaraan(): BelongsTo
    {
        return $this->belongsTo(Kendaraan::class);
    }
}
