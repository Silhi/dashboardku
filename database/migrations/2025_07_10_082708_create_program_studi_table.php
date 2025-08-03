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
        Schema::create('program_studi', function (Blueprint $table) {
        $table->id();
        $table->string('nama', 100);
        $table->enum('jenjang', ['D3', 'S1', 'S2', 'S3']);
        $table->boolean('status_aktif')->default(true);
        $table->string('akreditasi', 50)->nullable();
        $table->timestamps();
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('program_studi');
    }
};
