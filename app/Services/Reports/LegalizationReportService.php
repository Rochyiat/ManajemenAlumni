<?php

namespace App\Services\Reports;

use App\Models\LegalizationRequest;
use Illuminate\Support\Collection;

class LegalizationReportService
{
    public function getData(array $filters = []): Collection
    {
        $query = LegalizationRequest::with(['alumni.department', 'alumni.graduationYear', 'verifier']);

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (! empty($filters['document_type'])) {
            $query->where('document_type', $filters['document_type']);
        }
        if (! empty($filters['submitted_from'])) {
            $query->where('submitted_at', '>=', $filters['submitted_from']);
        }
        if (! empty($filters['submitted_to'])) {
            $query->where('submitted_at', '<=', $filters['submitted_to'] . ' 23:59:59');
        }
        if (! empty($filters['graduation_year'])) {
            $query->whereHas('alumni', fn ($q) => $q->where('graduation_year_id', $filters['graduation_year']));
        }

        return $query->latest()->get();
    }

    public function getHeaders(): array
    {
        return ['No', 'No. Permintaan', 'Nama Alumni', 'Jenis Dokumen', 'Jumlah Kopi', 'Status', 'Tgl Pengajuan', 'Tgl Selesai'];
    }

    public function getRows(Collection $data): array
    {
        return $data->values()->map(fn ($l, $i) => [
            $i + 1,
            $l->request_number,
            $l->alumni?->full_name ?? '-',
            $l->document_type_label ?? ucfirst($l->document_type?->value ?? '-'),
            $l->copies,
            $l->status_label ?? ucfirst($l->status?->value ?? '-'),
            $l->submitted_at?->format('d M Y') ?? '-',
            $l->completed_at?->format('d M Y') ?? '-',
        ])->toArray();
    }

    public function getTitle(): string
    {
        return 'Laporan Legalisir Dokumen';
    }

    public function getSummary(Collection $data): array
    {
        return [
            'Total Permintaan' => $data->count(),
            'Selesai' => $data->filter(fn ($l) => $l->status?->value === 'completed')->count(),
            'Diproses' => $data->filter(fn ($l) => in_array($l->status?->value, ['processing', 'ready_for_pickup']))->count(),
            'Menunggu' => $data->filter(fn ($l) => in_array($l->status?->value, ['submitted', 'document_verification']))->count(),
            'Ditolak' => $data->filter(fn ($l) => $l->status?->value === 'rejected')->count(),
        ];
    }

    public function getFilters(): array
    {
        return ['status', 'document_type', 'submitted_from', 'submitted_to', 'graduation_year'];
    }
}
