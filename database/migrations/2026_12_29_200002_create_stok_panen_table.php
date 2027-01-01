<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('stok_panen', function (Blueprint $table) {
    $table->id();
    $table->foreignId('petani_id')->constrained('petani')->onDelete('cascade');
    $table->foreignId('komoditas_id')->constrained('komoditas')->onDelete('cascade');
    $table->integer('jumlah');
    $table->date('tanggal_panen');
    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stok_panen');
    }
};
