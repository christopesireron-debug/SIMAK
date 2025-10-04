<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\PerencanaanProgram;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        $this->call(RolePermissionSeeder::class);
        $this->call(NamaProgramSeeder::class);
        $this->call(BidangSeeder::class);
        $this->call(PerencanaanProgramSeeder::class);
        $this->call(PenganggarandanRealiasasiSeeder::class);
        $this->call(PenganggaranSeeder::class);
        $this->call(KasGerejaSeeder::class);
    }
}
