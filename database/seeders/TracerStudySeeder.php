<?php

namespace Database\Seeders;

use App\Models\Alumni;
use App\Models\TracerStudy;
use Illuminate\Database\Seeder;

class TracerStudySeeder extends Seeder
{
    public function run(): void
    {
        $alumni = Alumni::inRandomOrder()->limit(35)->get();

        foreach ($alumni as $person) {
            $statuses = ['bekerja', 'kuliah', 'wirausaha', 'belum_bekerja'];
            $status = $statuses[array_rand($statuses)];

            $data = [
                'alumni_id' => $person->id,
                'status' => $status,
                'is_locked' => rand(0, 10) > 7,
                'submitted_at' => now()->subDays(rand(1, 90)),
            ];

            if ($status === 'kuliah') {
                $data = array_merge($data, [
                    'college_name' => ['Universitas Indonesia', 'ITB', 'UGM', 'UNAIR', 'ITS'][array_rand([0, 1, 2, 3, 4])],
                    'college_major' => ['Computer Science', 'Engineering', 'Business', 'Law', 'Medicine'][array_rand([0, 1, 2, 3, 4])],
                    'college_degree' => ['S1', 'S2'][array_rand([0, 1])],
                    'college_address' => 'Jl. Universitas No. 1, Jakarta',
                ]);
            }

            if ($status === 'bekerja') {
                $data = array_merge($data, [
                    'company_name' => ['PT Tech Indonesia', 'PT Maju Jaya', 'PT Sejahtera', 'PT Abadi', 'PT Sentosa'][array_rand([0, 1, 2, 3, 4])],
                    'job_position' => ['Software Engineer', 'Data Analyst', 'Marketing Manager', 'Accountant', 'HRD'][array_rand([0, 1, 2, 3, 4])],
                    'company_address' => 'Jl. Sudirman No. 100, Jakarta',
                    'employment_sector' => ['Technology', 'Finance', 'Manufacturing', 'Education', 'Healthcare'][array_rand([0, 1, 2, 3, 4])],
                    'salary_range' => rand(3, 20) * 1000000,
                    'employment_duration' => rand(1, 5).' years',
                    'is_job_related_to_major' => (bool) rand(0, 1),
                ]);
            }

            if ($status === 'wirausaha') {
                $data = array_merge($data, [
                    'business_name' => ['Toko Online Shop', 'Kedai Kopi Enak', 'Bengkel Motor', 'Laundry Kiloan', 'Food Court'][array_rand([0, 1, 2, 3, 4])],
                    'business_type' => ['Retail', 'F&B', 'Services', 'Trading', 'Production'][array_rand([0, 1, 2, 3, 4])],
                    'business_address' => 'Jl. Malioboro No. 50, Yogyakarta',
                    'business_sector' => ['Retail', 'Food & Beverage', 'Services'][array_rand([0, 1, 2])],
                    'business_revenue' => rand(5, 50) * 1000000,
                    'business_employees' => rand(1, 20),
                ]);
            }

            if ($status === 'belum_bekerja') {
                $data = array_merge($data, [
                    'unemployed_reason' => ['Still looking', 'Preparing for CPNS', 'Further study plans'][array_rand([0, 1, 2])],
                    'unemployed_details' => 'Currently looking for opportunities.',
                    'is_looking_for_work' => (bool) rand(0, 1),
                ]);
            }

            TracerStudy::create($data);
        }
    }
}
