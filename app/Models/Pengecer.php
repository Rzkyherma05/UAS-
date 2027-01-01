<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pengecer extends Model
{
    protected $table = 'pengecer';

    protected $fillable = [
        'nama_toko',
        'pemilik',
        'wilayah',
        'no_hp',
    ];

    public function pesanan(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'pengecer_id');
    }
}
