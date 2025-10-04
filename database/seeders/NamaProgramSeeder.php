<?php

namespace Database\Seeders;

use App\Models\NamaProgram;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NamaProgramSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        NamaProgram::insert([
            'nama' =>  'Program Utama',
            'deskripsi' => 'Program Utama Gereja',
        ]);
    }
}
