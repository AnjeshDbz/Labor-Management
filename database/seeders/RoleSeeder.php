<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            ['name' => 'Admin', 'slug' => 'admin'],
            ['name' => 'Supervisor', 'slug' => 'supervisor'],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['slug' => $role['slug']], $role);
        }

        // Create Default Admin
        $adminRole = Role::where('slug', 'admin')->first();
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'System Admin',
                'password' => Hash::make('password'),
                'role_id' => $adminRole->id,
            ]
        );

        // Create Default Supervisor
        $supervisorRole = Role::where('slug', 'supervisor')->first();
        User::firstOrCreate(
            ['email' => 'supervisor@example.com'],
            [
                'name' => 'Test Supervisor',
                'password' => Hash::make('password'),
                'role_id' => $supervisorRole->id,
            ]
        );
    }
}
