<?php

namespace App\Services\Reports;

use App\Models\Job;
use Illuminate\Support\Collection;

class CareerReportService
{
    public function getData(array $filters = []): Collection
    {
        $query = Job::query();

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (! empty($filters['industry'])) {
            $query->where('industry', 'like', "%{$filters['industry']}%");
        }
        if (! empty($filters['employment_type'])) {
            $query->where('employment_type', $filters['employment_type']);
        }
        if (! empty($filters['published_from'])) {
            $query->where('published_at', '>=', $filters['published_from']);
        }
        if (! empty($filters['published_to'])) {
            $query->where('published_at', '<=', $filters['published_to'] . ' 23:59:59');
        }
        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('company_name', 'like', "%{$search}%");
            });
        }

        return $query->latest()->get();
    }

    public function getHeaders(): array
    {
        return ['No', 'Judul Pekerjaan', 'Perusahaan', 'Industri', 'Tipe Pekerjaan', 'Mode Kerja', 'Lokasi', 'Status', 'Tgl Publikasi'];
    }

    public function getRows(Collection $data): array
    {
        return $data->values()->map(fn ($j, $i) => [
            $i + 1,
            $j->title,
            $j->company_name,
            $j->industry ?? '-',
            $j->employment_type_label ?? ucfirst($j->employment_type?->value ?? '-'),
            $j->work_mode_label ?? ucfirst($j->work_mode?->value ?? '-'),
            $j->location ?? '-',
            $j->status_label ?? ucfirst($j->status?->value ?? '-'),
            $j->published_at?->format('d M Y') ?? '-',
        ])->toArray();
    }

    public function getTitle(): string
    {
        return 'Laporan Portal Karir';
    }

    public function getSummary(Collection $data): array
    {
        return [
            'Total Lowongan' => $data->count(),
            'Aktif' => $data->filter(fn ($j) => $j->status?->value === 'published')->count(),
            'Ditutup' => $data->filter(fn ($j) => $j->status?->value === 'closed')->count(),
        ];
    }

    public function getFilters(): array
    {
        return ['status', 'industry', 'employment_type', 'published_from', 'published_to', 'search'];
    }
}
