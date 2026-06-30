<?php

namespace App\Services\Reports;

use App\Models\TracerStudy;
use Illuminate\Support\Collection;

class TracerReportService
{
    public function getData(array $filters = []): Collection
    {
        $query = TracerStudy::with(['alumni.department', 'alumni.graduationYear']);

        if (! empty($filters['graduation_year'])) {
            $query->whereHas('alumni', fn ($q) => $q->where('graduation_year_id', $filters['graduation_year']));
        }
        if (! empty($filters['department'])) {
            $query->whereHas('alumni', fn ($q) => $q->where('department_id', $filters['department']));
        }
        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (! empty($filters['submitted_from'])) {
            $query->where('submitted_at', '>=', $filters['submitted_from']);
        }
        if (! empty($filters['submitted_to'])) {
            $query->where('submitted_at', '<=', $filters['submitted_to'] . ' 23:59:59');
        }

        return $query->latest('submitted_at')->get();
    }

    public function getHeaders(): array
    {
        return ['No', 'Alumni', 'Tahun Lulus', 'Jurusan', 'Status', 'Perusahaan/Universitas', 'Jabatan/Jurusan', 'Tanggal Pengisian'];
    }

    public function getRows(Collection $data): array
    {
        return $data->values()->map(fn ($t, $i) => [
            $i + 1,
            $t->alumni?->full_name ?? '-',
            $t->alumni?->graduationYear?->year ?? '-',
            $t->alumni?->department?->name ?? '-',
            ucfirst(str_replace('_', ' ', $t->status ?? '-')),
            $t->company_name ?? $t->college_name ?? $t->business_name ?? '-',
            $t->job_position ?? $t->college_major ?? $t->business_type ?? '-',
            $t->submitted_at?->format('d M Y') ?? '-',
        ])->toArray();
    }

    public function getTitle(): string
    {
        return 'Laporan Tracer Study';
    }

    public function getSummary(Collection $data): array
    {
        $total = $data->count();

        return [
            'Total Responden' => $total,
            'Bekerja' => $data->where('status', 'bekerja')->count(),
            'Kuliah' => $data->where('status', 'kuliah')->count(),
            'Wirausaha' => $data->where('status', 'wirausaha')->count(),
            'Belum Bekerja' => $data->where('status', 'belum_bekerja')->count(),
            'Tingkat Respons' => $total > 0
                ? round(($total / max(\App\Models\Alumni::count(), 1)) * 100, 1) . '%'
                : '0%',
        ];
    }

    public function getFilters(): array
    {
        return ['graduation_year', 'department', 'status', 'submitted_from', 'submitted_to'];
    }
}
