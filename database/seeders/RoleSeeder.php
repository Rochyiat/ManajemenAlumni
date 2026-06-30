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
            'manage users',
            'manage alumni',
            'view alumni',
            'create alumni',
            'edit alumni',
            'delete alumni',
            'import alumni',
            'export alumni',
            'manage tracer study',
            'manage legalisir',
            'manage news',
            'read dashboard',
            'read reports',
            'manage own profile',
            'fill tracer study',
            'submit legalisir request',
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
            'view tracer study',
            'export tracer study',
            'view jobs',
            'create jobs',
            'edit jobs',
            'delete jobs',
            'publish jobs',
            'view news',
            'create news',
            'edit news',
            'delete news',
            'publish news',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $masterDataPermissions = [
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

        $alumniPermissions = [
            'manage alumni',
            'view alumni',
            'create alumni',
            'edit alumni',
            'delete alumni',
            'import alumni',
            'export alumni',
        ];

        $admin = Role::firstOrCreate(['name' => 'Administrator', 'guard_name' => 'web']);
        $admin->syncPermissions($permissions);

        $operator = Role::firstOrCreate(['name' => 'Operator', 'guard_name' => 'web']);
        $operator->syncPermissions(array_merge(
            $alumniPermissions,
            [
                'manage tracer study',
                'manage legalisir',
                'manage news',
                'view jobs',
                'create jobs',
                'edit jobs',
                'delete jobs',
                'publish jobs',
                'view news',
                'create news',
                'edit news',
                'delete news',
                'publish news',
            ],
            $masterDataPermissions,
        ));

        $kepala = Role::firstOrCreate(['name' => 'Kepala Sekolah', 'guard_name' => 'web']);
        $kepala->syncPermissions([
            'read dashboard',
            'read reports',
            'view alumni',
            'view jobs',
            'view news',
        ]);

        $alumni = Role::firstOrCreate(['name' => 'Alumni', 'guard_name' => 'web']);
        $alumni->syncPermissions([
            'manage own profile',
            'fill tracer study',
            'submit legalisir request',
            'view tracer study',
            'export tracer study',
            'view jobs',
            'view news',
        ]);
    }
}
