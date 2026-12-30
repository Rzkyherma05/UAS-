<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lahan extends Model
{
    protected $table = 'lahan';
    protected $fillable = ['petani_id', 'komoditas_id', 'luas'];

    public function petani()
    {
        return $this->belongsTo(Petani::class, 'petani_id');
    }

    public function komoditas()
    {
        return $this->belongsTo(Komoditas::class, 'komoditas_id');
    }
}