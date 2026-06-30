<?php

namespace App\Services\Reports;

use App\Models\Alumni;
use Illuminate\Support\Collection;

class AlumniReportService
{
    public function getData(array $filters = []): Collection
    {
        $query = Alumni::with(['department', 'graduationYear']);

        if (! empty($filters['graduation_year'])) {
            $query->where('graduation_year_id', $filters['graduation_year']);
        }
        if (! empty($filters['department'])) {
            $query->where('department_id', $filters['department']);
        }
        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('nis', 'like', "%{$search}%")
                    ->orWhere('nisn', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        return $query->orderBy('full_name')->get();
    }

    public function getHeaders(): array
    {
        return ['No', 'Nama Lengkap', 'NIS', 'NISN', 'Jurusan', 'Tahun Lulus', 'Telepon', 'Email', 'Status Pekerjaan'];
    }

    public function getRows(Collection $data): array
    {
        return $data->values()->map(fn ($a, $i) => [
            $i + 1,
            $a->full_name,
            $a->nis ?? '-',
            $a->nisn ?? '-',
            $a->department?->name ?? '-',
            $a->graduationYear?->year ?? '-',
            $a->phone ?? '-',
            $a->email ?? '-',
            $a->employment_status ?? '-',
        ])->toArray();
    }

    public function getTitle(): string
    {
        return 'Laporan Data Alumni';
    }

    public function getFilters(): array
    {
        return ['graduation_year', 'department', 'search'];
    }
}
