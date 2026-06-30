<?php

namespace Database\Seeders;

use App\Models\Alumni;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $this->createOperator();
        $this->createKepalaSekolah();
        $this->createAlumniUsers();
    }

    private function createOperator(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'operator@alumni.test'],
            [
                'name' => 'Operator Satu',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        $role = Role::where('name', 'Operator')->first();
        if ($role && ! $user->hasRole('Operator')) {
            $user->assignRole('Operator');
        }
    }

    private function createKepalaSekolah(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'kepala@alumni.test'],
            [
                'name' => 'Kepala Sekolah',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        $role = Role::where('name', 'Kepala Sekolah')->first();
        if ($role && ! $user->hasRole('Kepala Sekolah')) {
            $user->assignRole('Kepala Sekolah');
        }
    }

    private function createAlumniUsers(): void
    {
        $alumniData = [
            [
                'name' => 'Ahmad Rizky Pratama',
                'email' => 'ahmad.rizky@alumni.test',
                'gender' => 'male',
                'birth_place' => 'Surabaya',
                'birth_date' => '1995-03-15',
                'phone' => '081234567890',
                'address' => 'Jl. Diponegoro No. 45, Surabaya, Jawa Timur',
                'education_level' => 'S1',
                'current_university' => 'Institut Teknologi Sepuluh Nopember',
                'major' => 'Teknik Informatika',
                'employment_status' => 'bekerja',
                'company_name' => 'PT Teknologi Maju',
                'job_position' => 'Software Engineer',
                'salary' => '15000000',
                'bio' => 'Lulusan terbaik jurusan Teknik Informatika. Bekerja sebagai Software Engineer di PT Teknologi Maju.',
            ],
            [
                'name' => 'Siti Nurhaliza',
                'email' => 'siti.nurhaliza@alumni.test',
                'gender' => 'female',
                'birth_place' => 'Malang',
                'birth_date' => '1996-07-22',
                'phone' => '081234567891',
                'address' => 'Jl. Semeru No. 12, Malang, Jawa Timur',
                'education_level' => 'S2',
                'current_university' => 'Universitas Brawijaya',
                'major' => 'Manajemen',
                'employment_status' => 'bekerja',
                'company_name' => 'Bank Mandiri',
                'job_position' => 'Branch Manager',
                'salary' => '25000000',
                'bio' => 'Alumni berprestasi yang bekerja di sektor perbankan.',
            ],
            [
                'name' => 'Budi Santoso',
                'email' => 'budi.santoso@alumni.test',
                'gender' => 'male',
                'birth_place' => 'Jakarta',
                'birth_date' => '1994-11-08',
                'phone' => '081234567892',
                'address' => 'Jl. Sudirman No. 100, Jakarta Selatan',
                'education_level' => 'S1',
                'current_university' => 'Universitas Indonesia',
                'major' => 'Ekonomi',
                'employment_status' => 'wirausaha',
                'company_name' => 'PT Startup Indonesia',
                'job_position' => 'CEO & Founder',
                'salary' => '50000000',
                'bio' => 'Entrepreneur muda yang mendirikan startup fintech.',
            ],
            [
                'name' => 'Dewi Kartika Sari',
                'email' => 'dewi.kartika@alumni.test',
                'gender' => 'female',
                'birth_place' => 'Bandung',
                'birth_date' => '1997-01-30',
                'phone' => '081234567893',
                'address' => 'Jl. Asia Afrika No. 5, Bandung, Jawa Barat',
                'education_level' => 'S1',
                'current_university' => 'Institut Teknologi Bandung',
                'major' => 'Desain Komunikasi Visual',
                'employment_status' => 'bekerja',
                'company_name' => 'PT Kreatif Nusantara',
                'job_position' => 'UI/UX Designer',
                'salary' => '12000000',
                'bio' => 'Desainer kreatif yang berpengalaman di bidang UI/UX.',
            ],
            [
                'name' => 'Eko Prasetyo',
                'email' => 'eko.prasetyo@alumni.test',
                'gender' => 'male',
                'birth_place' => 'Yogyakarta',
                'birth_date' => '1993-05-12',
                'phone' => '081234567894',
                'address' => 'Jl. Malioboro No. 20, Yogyakarta',
                'education_level' => 'S2',
                'current_university' => 'Universitas Gadjah Mada',
                'major' => 'Hukum',
                'employment_status' => 'bekerja',
                'company_name' => 'Law Firm Prasetyo & Partners',
                'job_position' => 'Senior Associate',
                'salary' => '30000000',
                'bio' => 'Advokat muda berprestasi di bidang hukum korporasi.',
            ],
            [
                'name' => 'Fatimah Azzahra',
                'email' => 'fatimah.azzahra@alumni.test',
                'gender' => 'female',
                'birth_place' => 'Semarang',
                'birth_date' => '1998-09-05',
                'phone' => '081234567895',
                'address' => 'Jl. Pandanaran No. 8, Semarang, Jawa Tengah',
                'education_level' => 'S1',
                'current_university' => 'Universitas Diponegoro',
                'major' => 'Kedokteran',
                'employment_status' => 'bekerja',
                'company_name' => 'RSUP Dr. Kariadi',
                'job_position' => 'Dokter Umum',
                'salary' => '18000000',
                'bio' => 'Dokter muda yang berkomitmen untuk pelayanan kesehatan masyarakat.',
            ],
            [
                'name' => 'Gunawan Wibowo',
                'email' => 'gunawan.wibowo@alumni.test',
                'gender' => 'male',
                'birth_place' => 'Surabaya',
                'birth_date' => '1995-12-18',
                'phone' => '081234567896',
                'address' => 'Jl. Pemuda No. 33, Surabaya, Jawa Timur',
                'education_level' => 'S1',
                'current_university' => 'Universitas Airlangga',
                'major' => 'Teknik Sipil',
                'employment_status' => 'bekerja',
                'company_name' => 'PT Waskita Karya',
                'job_position' => 'Project Engineer',
                'salary' => '14000000',
                'bio' => 'Insinyur sipil yang terlibat dalam proyek infrastruktur nasional.',
            ],
            [
                'name' => 'Hana Permata Sari',
                'email' => 'hana.permata@alumni.test',
                'gender' => 'female',
                'birth_place' => 'Denpasar',
                'birth_date' => '1996-04-25',
                'phone' => '081234567897',
                'address' => 'Jl. Sunset Road No. 15, Denpasar, Bali',
                'education_level' => 'S1',
                'current_university' => 'Universitas Udayana',
                'major' => 'Sastra Inggris',
                'employment_status' => 'bekerja',
                'company_name' => 'Marriott International',
                'job_position' => 'Guest Relations Manager',
                'salary' => '10000000',
                'bio' => 'Profesional hospitality yang bekerja di hotel bintang 5.',
            ],
            [
                'name' => 'Indra Kurniawan',
                'email' => 'indra.kurniawan@alumni.test',
                'gender' => 'male',
                'birth_place' => 'Medan',
                'birth_date' => '1994-08-10',
                'phone' => '081234567898',
                'address' => 'Jl. Jenderal Sudirman No. 25, Medan, Sumatera Utara',
                'education_level' => 'S2',
                'current_university' => 'Universitas Sumatera Utara',
                'major' => 'Akuntansi',
                'employment_status' => 'bekerja',
                'company_name' => 'KPMG Indonesia',
                'job_position' => 'Senior Auditor',
                'salary' => '22000000',
                'bio' => 'Akuntan profesional bersertifikat yang bekerja di Big 4.',
            ],
            [
                'name' => 'Julia Rose',
                'email' => 'julia.rose@alumni.test',
                'gender' => 'female',
                'birth_place' => 'Manado',
                'birth_date' => '1997-06-20',
                'phone' => '081234567899',
                'address' => 'Jl. Sam Ratulangi No. 10, Manado, Sulawesi Utara',
                'education_level' => 'S1',
                'current_university' => 'Universitas Sam Ratulangi',
                'major' => 'Biologi',
                'employment_status' => 'kuliah',
                'bio' => 'Melanjutkan studi pascasarjana di bidang biologi kelautan.',
            ],
        ];

        $alumniRole = Role::where('name', 'Alumni')->first();
        $departments = \App\Models\Department::all();
        $graduationYears = \App\Models\GraduationYear::all();

        foreach ($alumniData as $index => $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                    'is_active' => true,
                ]
            );

            if ($alumniRole && ! $user->hasRole('Alumni')) {
                $user->assignRole('Alumni');
            }

            if (! $user->alumni) {
                $alumniDataArray = [
                    'user_id' => $user->id,
                    'department_id' => $departments->isNotEmpty() ? $departments->random()->id : null,
                    'graduation_year_id' => $graduationYears->isNotEmpty() ? $graduationYears->random()->id : null,
                    'nis' => str_pad($index + 1, 6, '0', STR_PAD_LEFT),
                    'nisn' => str_pad(100000 + $index, 10, '0', STR_PAD_LEFT),
                    'full_name' => $data['name'],
                    'gender' => $data['gender'],
                    'birth_place' => $data['birth_place'],
                    'birth_date' => $data['birth_date'],
                    'email' => $data['email'],
                    'phone' => $data['phone'],
                    'address' => $data['address'],
                    'education_level' => $data['education_level'],
                    'current_university' => $data['current_university'] ?? null,
                    'major' => $data['major'] ?? null,
                    'employment_status' => $data['employment_status'],
                    'company_name' => $data['company_name'] ?? null,
                    'job_position' => $data['job_position'] ?? null,
                    'salary' => $data['salary'] ?? null,
                    'bio' => $data['bio'] ?? null,
                ];

                Alumni::create($alumniDataArray);
            }
        }
    }
}
