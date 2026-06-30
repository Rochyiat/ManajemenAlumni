<?php

namespace App\Services\Reports;

use App\Models\News;
use Illuminate\Support\Collection;

class NewsReportService
{
    public function getData(array $filters = []): Collection
    {
        $query = News::with('author');

        if (! empty($filters['category'])) {
            $query->where('category', $filters['category']);
        }
        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (! empty($filters['published_from'])) {
            $query->where('published_at', '>=', $filters['published_from']);
        }
        if (! empty($filters['published_to'])) {
            $query->where('published_at', '<=', $filters['published_to'] . ' 23:59:59');
        }
        if (! empty($filters['search'])) {
            $query->where('title', 'like', "%{$filters['search']}%");
        }

        return $query->latest()->get();
    }

    public function getHeaders(): array
    {
        return ['No', 'Judul Berita', 'Kategori', 'Status', 'Penulis', 'Tgl Publikasi'];
    }

    public function getRows(Collection $data): array
    {
        return $data->values()->map(fn ($n, $i) => [
            $i + 1,
            $n->title,
            $n->category_label ?? ucfirst($n->category?->value ?? '-'),
            $n->status_label ?? ucfirst($n->status?->value ?? '-'),
            $n->author?->name ?? '-',
            $n->published_at?->format('d M Y') ?? '-',
        ])->toArray();
    }

    public function getTitle(): string
    {
        return 'Laporan Berita';
    }

    public function getSummary(Collection $data): array
    {
        return [
            'Total Berita' => $data->count(),
            'Dipublikasikan' => $data->filter(fn ($n) => $n->status?->value === 'published')->count(),
            'Draf' => $data->filter(fn ($n) => $n->status?->value === 'draft')->count(),
            'Diarsipkan' => $data->filter(fn ($n) => $n->status?->value === 'archived')->count(),
        ];
    }

    public function getFilters(): array
    {
        return ['category', 'status', 'published_from', 'published_to', 'search'];
    }
}
