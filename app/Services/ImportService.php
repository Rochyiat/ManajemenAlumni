<?php

namespace App\Services;

use App\Models\Alumni;
use App\Models\Department;
use App\Models\GraduationYear;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class ImportService
{
    public function importCsv(string $filePath): array
    {
        $handle = fopen($filePath, 'r');

        if ($handle === false) {
            return ['success' => 0, 'failed' => 0, 'skipped' => 0, 'errors' => ['Cannot open file.']];
        }

        $header = fgetcsv($handle);

        if ($header === false) {
            fclose($handle);

            return ['success' => 0, 'failed' => 0, 'skipped' => 0, 'errors' => ['Empty or invalid CSV file.']];
        }

        $header = array_map('trim', $header);
        $header = array_map('strtolower', $header);

        $success = 0;
        $failed = 0;
        $skipped = 0;
        $errors = [];
        $lineNumber = 1;

        while (($row = fgetcsv($handle)) !== false) {
            $lineNumber++;
            $data = array_combine($header, $row);

            if (! $data || ! isset($data['email'])) {
                $failed++;
                $errors[] = "Line {$lineNumber}: Missing required field 'email'.";

                continue;
            }

            $email = trim($data['email']);

            if (User::where('email', $email)->exists()) {
                $skipped++;

                continue;
            }

            try {
                $fullName = trim($data['full_name'] ?? $data['nama'] ?? '');
                $nisn = trim($data['nisn'] ?? '');

                if ($fullName === '' || $nisn === '') {
                    $failed++;
                    $errors[] = "Line {$lineNumber}: 'full_name' and 'nisn' are required.";

                    continue;
                }

                $departmentId = $this->resolveDepartmentId(trim($data['department'] ?? $data['jurusan'] ?? ''));
                $graduationYearId = $this->resolveGraduationYearId(trim($data['graduation_year'] ?? $data['tahun_lulus'] ?? ''));
                $classId = $this->resolveClassId($departmentId, $graduationYearId, trim($data['class'] ?? ''));

                $user = User::create([
                    'name' => $fullName,
                    'email' => $email,
                    'password' => Hash::make('password'),
                    'is_active' => true,
                ]);

                $user->assignRole('Alumni');

                Alumni::create([
                    'user_id' => $user->id,
                    'full_name' => $fullName,
                    'nisn' => $nisn,
                    'nis' => trim($data['nis'] ?? '') ?: null,
                    'email' => $email,
                    'phone' => trim($data['phone'] ?? '') ?: null,
                    'department_id' => $departmentId,
                    'graduation_year_id' => $graduationYearId,
                    'class_id' => $classId,
                    'gender' => $this->resolveGender(trim($data['gender'] ?? '')),
                    'employment_status' => trim($data['employment_status'] ?? '') ?: null,
                ]);

                $success++;
            } catch (\Exception $e) {
                $failed++;
                $errors[] = "Line {$lineNumber}: {$e->getMessage()}";
                Log::error("Alumni import error line {$lineNumber}: {$e->getMessage()}");
            }
        }

        fclose($handle);

        return [
            'success' => $success,
            'failed' => $failed,
            'skipped' => $skipped,
            'errors' => $errors,
        ];
    }

    private function resolveDepartmentId(string $name): ?int
    {
        if ($name === '') {
            return null;
        }

        $dept = Department::where('name', $name)->first();

        return $dept?->id;
    }

    private function resolveGraduationYearId(string $year): ?int
    {
        if ($year === '') {
            return null;
        }

        $year = (int) $year;

        if ($year < 1900 || $year > (int) date('Y') + 1) {
            return null;
        }

        $gy = GraduationYear::where('year', $year)->first();

        return $gy?->id;
    }

    private function resolveClassId(?int $departmentId, ?int $graduationYearId, string $name): ?int
    {
        if ($departmentId === null || $graduationYearId === null || $name === '') {
            return null;
        }

        $class = SchoolClass::where('department_id', $departmentId)
            ->where('graduation_year_id', $graduationYearId)
            ->where('name', $name)
            ->first();

        return $class?->id;
    }

    private function resolveGender(string $gender): ?string
    {
        $gender = strtolower($gender);

        return match ($gender) {
            'l', 'laki-laki', 'laki', 'male', 'pria' => 'male',
            'p', 'perempuan', 'female', 'wanita' => 'female',
            default => null,
        };
    }
}
