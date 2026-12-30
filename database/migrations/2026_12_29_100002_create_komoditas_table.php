
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('komoditas', function (Blueprint $table) {
    HEAD
            $table->id();
            $table->string('nama');
            $table->timestamps();

    $table->id();
    $table->string('nama');
    $table->timestamps();
    f4019700d21b44da347b0b784f35bb8a23282de4
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('komoditas');
    }
};
