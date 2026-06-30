<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            AdminSeeder::class,
            UserSeeder::class,
            DepartmentSeeder::class,
            GraduationYearSeeder::class,
            ClassSeeder::class,
            DashboardSeeder::class,
            TracerStudySeeder::class,
            JobSeeder::class,
            NewsSeeder::class,
            AchievementSeeder::class,
            LegalizationSeeder::class,
        ]);
    }
}
