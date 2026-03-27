<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;
use App\Models\Role;

class PermissionSeeder extends Seeder
{
    /**
     * Each permission maps to one sidebar module.
     * Slug must match what is used in @can checks in the blade template.
     */
    protected array $modules = [
        ['name' => 'Dashboard',           'slug' => 'dashboard'],
        ['name' => 'Projects / Sites',    'slug' => 'projects'],
        ['name' => 'Labour Categories',   'slug' => 'labour-categories'],
        ['name' => 'Labours',             'slug' => 'labours'],
        ['name' => 'Attendance',          'slug' => 'attendance'],
        ['name' => 'Wages',               'slug' => 'wages'],
        ['name' => 'Advances',            'slug' => 'advances'],
        ['name' => 'Salaries / Payroll',  'slug' => 'salaries'],
        ['name' => 'Expenses',            'slug' => 'expenses'],
        ['name' => 'Bill Records',        'slug' => 'bills'],
        ['name' => 'Reports',             'slug' => 'reports'],
        ['name' => 'User Management',     'slug' => 'users'],
        ['name' => 'Theme Settings',      'slug' => 'theme-settings'],
    ];

    public function run(): void
    {
        // Create all permissions
        foreach ($this->modules as $module) {
            Permission::firstOrCreate(
                ['slug' => $module['slug']],
                ['name' => $module['name']]
            );
        }

        // Admin gets ALL permissions
        $admin = Role::where('slug', 'admin')->first();
        if ($admin) {
            $admin->permissions()->syncWithoutDetaching(
                Permission::pluck('id')->toArray()
            );
        }

        // Supervisor gets limited permissions
        $supervisorSlugs = ['attendance', 'labours', 'expenses', 'bills'];
        $supervisor = Role::where('slug', 'supervisor')->first();
        if ($supervisor) {
            $supervisorPermissions = Permission::whereIn('slug', $supervisorSlugs)->pluck('id')->toArray();
            $supervisor->permissions()->syncWithoutDetaching($supervisorPermissions);
        }

        // Co-Admin gets nearly all permissions (except theme settings by default)
        $coAdmin = Role::firstOrCreate(['slug' => 'co-admin'], ['name' => 'Co-Admin']);
        if ($coAdmin) {
            $coAdminSlugs = [
                'dashboard', 'projects', 'labour-categories', 'labours',
                'attendance', 'wages', 'advances', 'salaries',
                'expenses', 'bills', 'reports', 'users'
            ];
            $coAdminPermissions = Permission::whereIn('slug', $coAdminSlugs)->pluck('id')->toArray();
            $coAdmin->permissions()->syncWithoutDetaching($coAdminPermissions);
        }
    }
}
