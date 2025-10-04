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
        Schema::create('penganggarandan_realisasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('nama_program_id')->constrained('nama_programs')->cascadeOnDelete();
            $table->foreignId('bidang_id')->constrained('bidangs')->cascadeOnDelete();
            $table->string('nama_kegiatan');
            $table->string('dana_kegiatan');
            $table->string('dana_realisasi')->nullable();
            $table->string('dana_sisa')->nullable();
            $table->date('tanggal');
            $table->text('keterangan')->nullable();
            $table->text('deskripsi')->nullable();
            $table->json('rincian_pengeluaran')->nullable();
            $table->enum('status', ['Approve', 'Pending'])->default('Pending');
            $table->string('file')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penganggarandan_realisasis');
    }
};
