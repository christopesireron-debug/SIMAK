<?php

namespace Database\Seeders;

use App\Models\Penganggaran;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PenganggaranSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Penganggaran::insert([
            'nama_program_id' => 1,
            'bidang_id' => 1,
            'alokasi_dana' => 'Kas Gereja',
            'anggaran' => '100000000',
            'status' => 'Selesai'
        ]);
    }
}
