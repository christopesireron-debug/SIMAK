<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            'view penganggaran',
            'create penganggaran',
            'edit penganggaran',
            'delete penganggaran',
            'approve penganggaran',
            'audit penganggaran'
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create roles and assign permissions
        $adminRole = Role::create(['name' => 'admin']);
        $adminRole->givePermissionTo([
            'view penganggaran',
            'create penganggaran',
            'edit penganggaran',
            'delete penganggaran',
            'approve penganggaran'
        ]);

        $auditRole = Role::create(['name' => 'audit']);
        $auditRole->givePermissionTo([
            'view penganggaran',
            'audit penganggaran'
        ]);

        // Create admin user
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('12345678')
        ]);
        $admin->assignRole($adminRole);

        // Create audit user
        $auditor = User::create([
            'name' => 'Audit',
            'email' => 'audit@gmail.com',
            'password' => Hash::make('12345678')
        ]);
        $auditor->assignRole($auditRole);
    }
}
