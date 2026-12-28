<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 40)->unique();
            $table->foreignId('pengecer_id')->constrained('pengecer')->restrictOnDelete();
            $table->foreignId('petani_id')->constrained('petani')->restrictOnDelete();
            $table->foreignId('komoditas_id')->constrained('komoditas')->restrictOnDelete();
            $table->decimal('jumlah_pesan', 12, 2); // kg
            $table->date('tanggal_pesan');
            $table->string('status', 20)->default('baru'); // baru | sebagian | selesai | batal
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
