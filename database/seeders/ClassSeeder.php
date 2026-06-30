<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\GraduationYear;
use App\Models\SchoolClass;
use Illuminate\Database\Seeder;

class ClassSeeder extends Seeder
{
    public function run(): void
    {
        $departments = Department::all();
        $graduationYears = GraduationYear::all();

        $classSuffixes = ['A', 'B', 'C'];

        foreach ($departments as $department) {
            foreach ($graduationYears as $year) {
                foreach ($classSuffixes as $suffix) {
                    SchoolClass::firstOrCreate(
                        [
                            'department_id' => $department->id,
                            'graduation_year_id' => $year->id,
                            'name' => $suffix,
                        ]
                    );
                }
            }
        }
    }
}
