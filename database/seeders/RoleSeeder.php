<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            // User Management
            'manage users',
            
            // Alumni Management
            'manage alumni',
            'view alumni',
            'create alumni',
            'edit alumni',
            'delete alumni',
            'import alumni',
            'export alumni',
            
            // Tracer Study
            'manage tracer study',
            'view tracer study',
            'export tracer study',
            
            // Legalization
            'manage legalisir',
            'view legalizations',
            
            // News
            'manage news',
            'view news',
            'create news',
            'edit news',
            'delete news',
            'publish news',
            
            // Jobs
            'view jobs',
            'create jobs',
            'edit jobs',
            'delete jobs',
            'publish jobs',
            
            // Achievements
            'view achievements',
            'create achievements',
            'edit achievements',
            'delete achievements',
            'publish achievements',
            'review achievements',
            
            // Dashboard & Reports
            'read dashboard',
            'read reports',
            
            // Profile
            'manage own profile',
            'fill tracer study',
            'submit legalisir request',
            
            // Master Data: Departments
            'view departments',
            'create departments',
            'edit departments',
            'delete departments',
            
            // Master Data: Graduation Years
            'view graduation years',
            'create graduation years',
            'edit graduation years',
            'delete graduation years',
            
            // Master Data: Classes
            'view classes',
            'create classes',
            'edit classes',
            'delete classes',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Administrator - Full Access
        $admin = Role::firstOrCreate(['name' => 'Administrator', 'guard_name' => 'web']);
        $admin->syncPermissions($permissions);

        // Operator - Most Access except user management
        $operatorPermissions = [
            'manage alumni',
            'view alumni',
            'create alumni',
            'edit alumni',
            'delete alumni',
            'import alumni',
            'export alumni',
            'manage tracer study',
            'view tracer study',
            'export tracer study',
            'manage legalisir',
            'view legalizations',
            'manage news',
            'view news',
            'create news',
            'edit news',
            'delete news',
            'publish news',
            'view jobs',
            'create jobs',
            'edit jobs',
            'delete jobs',
            'publish jobs',
            'view achievements',
            'create achievements',
            'edit achievements',
            'delete achievements',
            'publish achievements',
            'review achievements',
            'read dashboard',
            'read reports',
            'view departments',
            'create departments',
            'edit departments',
            'delete departments',
            'view graduation years',
            'create graduation years',
            'edit graduation years',
            'delete graduation years',
            'view classes',
            'create classes',
            'edit classes',
            'delete classes',
        ];

        $operator = Role::firstOrCreate(['name' => 'Operator', 'guard_name' => 'web']);
        $operator->syncPermissions($operatorPermissions);

        // Kepala Sekolah - View Only
        $kepala = Role::firstOrCreate(['name' => 'Kepala Sekolah', 'guard_name' => 'web']);
        $kepala->syncPermissions([
            'read dashboard',
            'read reports',
            'view alumni',
            'view jobs',
            'view news',
            'view achievements',
        ]);

        // Alumni - Self Service
        $alumni = Role::firstOrCreate(['name' => 'Alumni', 'guard_name' => 'web']);
        $alumni->syncPermissions([
            'manage own profile',
            'fill tracer study',
            'submit legalisir request',
            'view tracer study',
            'export tracer study',
            'view jobs',
            'view news',
            'view achievements',
            'create achievements',
            'edit achievements',
            'delete achievements',
        ]);
    }
}
