<?php

namespace Database\Seeders;

use App\Models\KasGereja;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KasGerejaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        KasGereja::insert([
            'nama' =>  'anggaran',
            'deskripsi' => 'Kas Gereja',
        ]);
    }
}
