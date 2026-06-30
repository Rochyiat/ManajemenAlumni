<?php

namespace Database\Seeders;

use App\Models\Job;
use App\Models\User;
use Illuminate\Database\Seeder;

class JobSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@alumni.test')->first();
        $operator = User::where('email', 'operator@alumni.test')->first();

        $companies = [
            ['name' => 'Google', 'industry' => 'Technology'],
            ['name' => 'Microsoft', 'industry' => 'Technology'],
            ['name' => 'IBM', 'industry' => 'Technology'],
            ['name' => 'Oracle', 'industry' => 'Technology'],
            ['name' => 'Samsung', 'industry' => 'Technology'],
            ['name' => 'Tokopedia', 'industry' => 'E-Commerce'],
            ['name' => 'Shopee', 'industry' => 'E-Commerce'],
            ['name' => 'Traveloka', 'industry' => 'Travel & Lifestyle'],
            ['name' => 'Telkom Indonesia', 'industry' => 'Telecommunications'],
            ['name' => 'Bank Mandiri', 'industry' => 'Financial Services'],
        ];

        $jobTitles = [
            'Software Engineer',
            'Data Analyst',
            'Product Manager',
            'UI/UX Designer',
            'DevOps Engineer',
            'Marketing Manager',
            'Business Analyst',
            'Quality Assurance Engineer',
            'Project Manager',
            'Human Resources Specialist',
            'Financial Analyst',
            'Customer Service Representative',
            'Sales Executive',
            'Network Engineer',
            'Database Administrator',
            'Frontend Developer',
            'Backend Developer',
            'Mobile Developer',
            'Cloud Architect',
            'Cybersecurity Analyst',
        ];

        $employmentTypes = ['full_time', 'part_time', 'internship', 'contract', 'freelance'];
        $workModes = ['on_site', 'hybrid', 'remote'];
        $experienceLevels = ['Entry Level', 'Mid Level', 'Senior Level', 'Lead', 'Manager'];
        $educationReqs = ["Bachelor's Degree", "Master's Degree", 'Diploma', 'High School', 'Any'];
        $statuses = ['draft', 'published', 'published', 'published', 'closed'];

        $salaryRanges = [
            ['min' => 3000000, 'max' => 5000000],
            ['min' => 5000000, 'max' => 8000000],
            ['min' => 8000000, 'max' => 12000000],
            ['min' => 12000000, 'max' => 20000000],
            ['min' => 20000000, 'max' => 35000000],
        ];

        $descriptions = [
            'We are looking for a talented professional to join our team. The ideal candidate will have strong problem-solving skills and the ability to work in a fast-paced environment.',
            'Join our dynamic team and contribute to cutting-edge projects. We offer a collaborative work environment with opportunities for growth and development.',
            'Exciting opportunity to work with industry leaders. You will be responsible for driving innovation and delivering high-quality solutions.',
            'Be part of a world-class team that is shaping the future of technology. We value creativity, collaboration, and continuous learning.',
            'We seek a motivated individual to help us achieve our mission. This role offers competitive compensation and comprehensive benefits.',
        ];

        $requirements = [
            "- 2+ years of relevant experience\n- Strong communication skills\n- Team player with positive attitude\n- Problem-solving mindset",
            "- Bachelor's degree in related field\n- Excellent analytical skills\n- Proficiency in modern tools and frameworks\n- Ability to meet deadlines",
            "- Proven track record in similar role\n- Leadership and decision-making skills\n- Adaptability and willingness to learn\n- Strong attention to detail",
            "- Experience with agile methodologies\n- Cross-functional collaboration ability\n- Technical aptitude\n- Passion for excellence",
            "- Self-motivated and result-oriented\n- Creative thinking capability\n- Strong interpersonal skills\n- Growth mindset",
        ];

        $benefitsList = [
            "- Health insurance\n- Annual bonus\n- Flexible working hours\n- Professional development budget",
            "- Medical coverage for family\n- Performance incentive\n- Remote work options\n- Training and certification support",
            "- Comprehensive benefits package\n- Stock options\n- Paid time off\n- Team building activities",
            "- Competitive salary\n- Career advancement opportunities\n- Modern office environment\n- Employee wellness program",
            "- BPJS Kesehatan & Ketenagakerjaan\n- THR (Holiday Allowance)\n- Transport allowance\n- Lunch benefit",
        ];

        $locations = ['Jakarta', 'Bandung', 'Surabaya', 'Yogyakarta', 'Semarang', 'Bali', 'Remote'];

        for ($i = 1; $i <= 20; $i++) {
            $company = $companies[array_rand($companies)];
            $salary = $salaryRanges[array_rand($salaryRanges)];
            $status = $statuses[array_rand($statuses)];
            $deadline = now()->addDays(rand(7, 90));
            $isClosed = $status === 'closed';
            $isPublished = $status === 'published';

            Job::create([
                'created_by' => $i % 2 === 0 ? $admin?->id : $operator?->id,
                'title' => $jobTitles[array_rand($jobTitles)],
                'company_name' => $company['name'],
                'industry' => $company['industry'],
                'employment_type' => $employmentTypes[array_rand($employmentTypes)],
                'work_mode' => $workModes[array_rand($workModes)],
                'location' => $locations[array_rand($locations)],
                'salary_min' => $salary['min'],
                'salary_max' => $salary['max'],
                'experience_level' => $experienceLevels[array_rand($experienceLevels)],
                'education_requirement' => $educationReqs[array_rand($educationReqs)],
                'description' => $descriptions[array_rand($descriptions)],
                'requirements' => $requirements[array_rand($requirements)],
                'benefits' => $benefitsList[array_rand($benefitsList)],
                'application_url' => 'https://careers.'.strtolower(str_replace(' ', '', $company['name'])).'.com/apply',
                'contact_email' => 'hr@'.strtolower(str_replace(' ', '', $company['name'])).'.com',
                'contact_phone' => '021-'.rand(1000000, 9999999),
                'deadline' => $isClosed ? now()->subDays(rand(1, 30)) : $deadline,
                'status' => $status,
                'published_at' => $isPublished || $isClosed ? now()->subDays(rand(1, 30)) : null,
            ]);
        }
    }
}
