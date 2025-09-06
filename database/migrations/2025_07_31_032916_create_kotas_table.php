<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kotas', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->string('nama'); // Nama kota, misalnya: Bandung, Surabaya, dll
            $table->foreignId('provinsi_id')->constrained('provinsis')->onDelete('cascade'); // Relasi ke provinsis
            $table->timestamps(); // created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kotas');
    }
};
