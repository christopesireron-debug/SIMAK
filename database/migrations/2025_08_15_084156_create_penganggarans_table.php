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
        Schema::create('penganggarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('nama_program_id')->constrained('nama_programs')->cascadeOnDelete();
            $table->foreignId('bidang_id')->constrained('bidangs')->cascadeOnDelete();
            $table->foreignId('kas_gereja_id')->constrained('kas_gerejas')->cascadeOnDelete();
            $table->string('anggaran');
            $table->enum('status', ['Dalam Proses', 'Selesai'])->default('Dalam Proses');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penganggarans');
    }
};
