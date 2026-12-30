<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kendaraan extends Model
{
    protected $table = 'kendaraan';

    protected $fillable = ['plat_nomor', 'jenis', 'kapasitas_kg', 'status'];

    public function kurirs(): HasMany
    {
        return $this->hasMany(Kurir::class);
    }
}
