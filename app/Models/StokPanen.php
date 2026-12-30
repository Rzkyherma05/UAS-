<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StokPanen extends Model
{
    protected $table = 'stok_panen';
    protected $fillable = ['petani_id', 'komoditas_id', 'jumlah', 'tanggal_panen'];

    public function petani()
    {
        return $this->belongsTo(Petani::class, 'petani_id');
    }

    public function komoditas()
    {
        return $this->belongsTo(Komoditas::class, 'komoditas_id');
    }
}