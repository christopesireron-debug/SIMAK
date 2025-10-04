<?php

namespace Database\Seeders;

use App\Models\PenganggarandanRealisasi;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PenganggarandanRealiasasiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PenganggarandanRealisasi::insert([
            'nama_program_id' => 1,
            'bidang_id' => 1,
            'nama_kegiatan' => 'test',
            'dana_kegiatan' => '10000000',
            'dana_realisasi' => '10000',
            'dana_sisa' => '0',
            'tanggal' => now(),
            'keterangan' => 'test',
            'deskripsi' => 'test',
            'status' => 'pending'
        ]);
    }
}
