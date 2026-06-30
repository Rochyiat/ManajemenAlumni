<?php

namespace App\Services;

use App\Models\Alumni;
use App\Models\Department;
use App\Models\GraduationYear;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;

class AlumniService
{
    public function getPaginated(
        string $search = '',
        ?int $departmentId = null,
        ?int $graduationYearId = null,
        ?int $classId = null,
        ?string $employmentStatus = null,
        string $sort = 'asc',
        int $perPage = 10,
    ): LengthAwarePaginator {
        return Alumni::query()
            ->with(['department', 'graduationYear', 'schoolClass'])
            ->when($search, fn ($q, $s) => $q->where(function ($query) use ($s) {
                $query->where('full_name', 'like', "%{$s}%")
                    ->orWhere('nis', 'like', "%{$s}%")
                    ->orWhere('nisn', 'like', "%{$s}%")
                    ->orWhere('email', 'like', "%{$s}%")
                    ->orWhere('phone', 'like', "%{$s}%");
            }))
            ->when($departmentId, fn ($q, $id) => $q->where('department_id', $id))
            ->when($graduationYearId, fn ($q, $id) => $q->where('graduation_year_id', $id))
            ->when($classId, fn ($q, $id) => $q->where('class_id', $id))
            ->when($employmentStatus, fn ($q, $status) => $q->where('employment_status', $status))
            ->orderBy('full_name', $sort === 'desc' ? 'desc' : 'asc')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function create(array $data): Alumni
    {
        $password = Hash::make('password');

        $user = User::create([
            'name' => $data['full_name'],
            'email' => $data['email'],
            'password' => $password,
            'is_active' => true,
        ]);

        $user->assignRole('Alumni');

        $alumniData = array_merge($data, ['user_id' => $user->id]);

        return Alumni::create($alumniData);
    }

    public function update(Alumni $alumni, array $data): Alumni
    {
        $alumni->update($data);

        if (isset($data['full_name']) && $alumni->user) {
            $alumni->user->update(['name' => $data['full_name']]);
        }

        if (isset($data['email']) && $alumni->user) {
            $alumni->user->update(['email' => $data['email']]);
        }

        return $alumni->fresh(['department', 'graduationYear', 'schoolClass']);
    }

    public function delete(Alumni $alumni): bool
    {
        if ($alumni->profile_photo) {
            $photoPath = storage_path('app/public/'.$alumni->profile_photo);
            if (file_exists($photoPath)) {
                unlink($photoPath);
            }
        }

        foreach ($alumni->documents as $doc) {
            $docPath = storage_path('app/public/'.$doc->file_path);
            if (file_exists($docPath)) {
                unlink($docPath);
            }
        }

        if ($alumni->user) {
            $alumni->user->delete();
        }

        return $alumni->delete();
    }

    public function getStats(): array
    {
        return [
            'total' => Alumni::count(),
            'employed' => Alumni::where('employment_status', 'bekerja')->count(),
            'studying' => Alumni::where('employment_status', 'kuliah')->count(),
            'entrepreneur' => Alumni::where('employment_status', 'wirausaha')->count(),
            'unemployed' => Alumni::where('employment_status', 'belum_bekerja')->count(),
        ];
    }

    public function getFilterOptions(): array
    {
        return [
            'departments' => Department::orderBy('name')->get(),
            'graduationYears' => GraduationYear::orderByDesc('year')->get(),
            'classes' => SchoolClass::with(['department', 'graduationYear'])->orderBy('name')->get(),
            'employmentStatuses' => ['bekerja', 'kuliah', 'wirausaha', 'belum_bekerja'],
        ];
    }
}
