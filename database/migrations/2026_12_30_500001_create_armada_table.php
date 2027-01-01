<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('armada', function (Blueprint $table) {
            $table->id();
            $table->string('plat_nomor', 15)->unique();
            $table->string('jenis', 40);
            $table->string('nama_sopir', 80);
            $table->decimal('kapasitas_kg', 12, 2);
            $table->string('status', 20)->default('tersedia'); // tersedia | dipakai | perawatan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('armada');
    }
};
