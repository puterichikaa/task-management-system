<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolesSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('roles')->insert([
            [
                'name' => 'Project Manager',
                'description' => 'Mengelola project dan koordinasi tim',
                'role_type' => "manager",
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Manager Operasional',
                'description' => 'Mengelola operasional dan proses bisnis',
                'role_type' => "manager",
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        DB::table('roles')->insert([
            [
                'name' => 'Backend',
                'description' => 'Tim pengembangan backend',
                'role_type' => "team",
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Frontend',
                'description' => 'Tim pengembangan frontend',
                'role_type' => "team",
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'UI/UX',
                'description' => 'Tim desain UI/UX',
                'role_type' => "team",
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
