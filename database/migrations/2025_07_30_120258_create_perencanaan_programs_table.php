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
        Schema::create('perencanaan_programs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('nama_program_id')->constrained('nama_programs')->cascadeOnDelete();
            $table->foreignId('bidang_id')->constrained('bidangs')->cascadeOnDelete();
            $table->string('latar_belakang');
            $table->string('tujuan');
            $table->string('kegiatan');
            $table->string('sasaran');
            $table->date('waktu');
            $table->string('anggaran');
            $table->string('penanggung_jawab');
            $table->string('keterangan')->nullable();
            $table->enum('status',['pending','approve','reject'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perencanaan_programs');
    }
};
