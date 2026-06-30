<?php

namespace Database\Seeders;

use App\Models\GraduationYear;
use Illuminate\Database\Seeder;

class GraduationYearSeeder extends Seeder
{
    public function run(): void
    {
        for ($year = 2020; $year <= 2026; $year++) {
            GraduationYear::firstOrCreate(['year' => $year]);
        }
    }
}
