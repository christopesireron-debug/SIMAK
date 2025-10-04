<?php

namespace Database\Seeders;

use App\Models\Bidang;
use App\Models\NamaProgram;
use App\Models\PerencanaanProgram;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PerencanaanProgramSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    // database/seeders/PerencanaanProgramSeeder.php
    public function run(): void
    {
        // Pastikan data referensi ada terlebih dahulu
        $namaProgram = NamaProgram::firstOrCreate(
            ['nama' => 'Program Contoh'],
            ['nama' => 'Program Contoh']
        );

        $bidang = Bidang::firstOrCreate(
            ['nama' => 'Bidang Contoh'],
            ['nama' => 'Bidang Contoh']
        );

        PerencanaanProgram::create([
            'nama_program_id' => $namaProgram->id, // Pastikan ID benar
            'bidang_id' => $bidang->id, // Pastikan ID benar
            'latar_belakang' => 'Latar belakang Program',
            'tujuan' => 'Wajib',
            'kegiatan' => 'Utama',
            'sasaran' => 'masyarakat',
            'waktu' => now(),
            'anggaran' => '2000000',
            'penanggung_jawab' => 'Yosep',
            'keterangan' => 'Terlaksana'
        ]);
    }
}
