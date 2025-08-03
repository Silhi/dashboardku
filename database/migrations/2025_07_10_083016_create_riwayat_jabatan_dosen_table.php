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
        Schema::create('riwayat_jabatan_dosen', function (Blueprint $table) {
        $table->id();
        $table->foreignId('id_dosen')->constrained('dosen')->onDelete('cascade');
        $table->foreignId('id_jabatan_akademik')->constrained('jabatan_akademik')->onDelete('cascade');
        $table->integer('tahun');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayat_jabatan_dosen');
    }
};
