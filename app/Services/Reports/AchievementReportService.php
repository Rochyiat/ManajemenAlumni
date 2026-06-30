<?php

namespace App\Services\Reports;

use App\Models\Achievement;
use Illuminate\Support\Collection;

class AchievementReportService
{
    public function getData(array $filters = []): Collection
    {
        $query = Achievement::with(['alumni.department', 'alumni.graduationYear']);

        if (! empty($filters['year'])) {
            $query->where('year', $filters['year']);
        }
        if (! empty($filters['achievement_type'])) {
            $query->where('achievement_type', $filters['achievement_type']);
        }
        if (! empty($filters['achievement_level'])) {
            $query->where('achievement_level', $filters['achievement_level']);
        }
        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (! empty($filters['graduation_year'])) {
            $query->whereHas('alumni', fn ($q) => $q->where('graduation_year_id', $filters['graduation_year']));
        }
        if (! empty($filters['department'])) {
            $query->whereHas('alumni', fn ($q) => $q->where('department_id', $filters['department']));
        }

        return $query->latest('achievement_date')->get();
    }

    public function getHeaders(): array
    {
        return ['No', 'Alumni', 'Jurusan', 'Judul Prestasi', 'Jenis', 'Tingkat', 'Organisasi', 'Tanggal', 'Status'];
    }

    public function getRows(Collection $data): array
    {
        return $data->values()->map(fn ($a, $i) => [
            $i + 1,
            $a->alumni?->full_name ?? '-',
            $a->alumni?->department?->name ?? '-',
            $a->title,
            $a->type_label ?? ucfirst($a->achievement_type?->value ?? '-'),
            $a->level_label ?? ucfirst($a->achievement_level?->value ?? '-'),
            $a->organization ?? '-',
            $a->achievement_date?->format('d M Y') ?? '-',
            $a->status_label ?? ucfirst($a->status?->value ?? '-'),
        ])->toArray();
    }

    public function getTitle(): string
    {
        return 'Laporan Prestasi Alumni';
    }

    public function getSummary(Collection $data): array
    {
        return [
            'Total Prestasi' => $data->count(),
            'Dipublikasikan' => $data->where('is_published', true)->count(),
            'Unggulan' => $data->where('is_featured', true)->count(),
        ];
    }

    public function getFilters(): array
    {
        return ['year', 'achievement_type', 'achievement_level', 'status', 'graduation_year', 'department'];
    }
}
