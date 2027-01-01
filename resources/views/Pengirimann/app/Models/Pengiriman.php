<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengiriman extends Model
{
    protected $table = 'pengiriman';

    protected $fillable = ['pesanan_id', 'kendaraan_id', 'jumlah_kirim', 'tanggal_kirim', 'status'];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class);
    }

    public function kendaraan()
    {
        return $this->belongsTo(Kendaraan::class);
    }
}
