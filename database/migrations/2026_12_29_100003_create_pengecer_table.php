<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengecer', function (Blueprint $table) {
            $table->id();
            $table->string('nama_toko', 120);
            $table->string('pemilik', 100);
            $table->string('wilayah', 100);
            $table->string('no_hp', 20);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengecer');
    }
};
