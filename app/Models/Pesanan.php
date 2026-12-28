<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanan';

    protected $fillable = ['kode', 'pengecer_id', 'petani_id', 'komoditas_id', 'jumlah_pesan', 'tanggal_pesan', 'status'];
}
