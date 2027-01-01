<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogPenolakan extends Model
{
    protected $table = 'log_penolakan';

    protected $fillable = ['pesanan_id', 'jumlah_diminta', 'alasan'];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class);
    }
}
