<?php

namespace App\Http\Controllers;

use App\Services\AuditLogService;
use App\Services\ExportService;
use App\Services\Reports\AchievementReportService;
use App\Services\Reports\AlumniReportService;
use App\Services\Reports\CareerReportService;
use App\Services\Reports\LegalizationReportService;
use App\Services\Reports\NewsReportService;
use App\Services\Reports\TracerReportService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    public function __construct(
        protected AlumniReportService $alumniReport,
        protected TracerReportService $tracerReport,
        protected LegalizationReportService $legalizationReport,
        protected AchievementReportService $achievementReport,
        protected CareerReportService $careerReport,
        protected NewsReportService $newsReport,
        protected ExportService $exportService,
    ) {}

    /**
     * Export report for admin/operator.
     * Returns StreamedResponse (CSV) or Response (PDF).
     */
    public function export(Request $request, string $type, string $format): Response|StreamedResponse
    {
        $user = auth()->user();

        // Operators cannot export executive-only reports — they can export everything in scope
        $allowedTypes = ['alumni', 'tracer', 'legalization', 'achievement', 'career', 'news'];
        if (! in_array($type, $allowedTypes)) {
            abort(404);
        }

        $filters = $request->only([
            'graduation_year', 'department', 'status', 'document_type',
            'year', 'achievement_type', 'achievement_level', 'category',
            'industry', 'employment_type', 'submitted_from', 'submitted_to',
            'published_from', 'published_to', 'search',
        ]);

        $filters = array_filter($filters, fn ($v) => $v !== '' && $v !== null);

        $data = match ($type) {
            'alumni' => $this->alumniReport->getData($filters),
            'tracer' => $this->tracerReport->getData($filters),
            'legalization' => $this->legalizationReport->getData($filters),
            'achievement' => $this->achievementReport->getData($filters),
            'career' => $this->careerReport->getData($filters),
            'news' => $this->newsReport->getData($filters),
            default => abort(404),
        };

        $headers = match ($type) {
            'alumni' => $this->alumniReport->getHeaders(),
            'tracer' => $this->tracerReport->getHeaders(),
            'legalization' => $this->legalizationReport->getHeaders(),
            'achievement' => $this->achievementReport->getHeaders(),
            'career' => $this->careerReport->getHeaders(),
            'news' => $this->newsReport->getHeaders(),
        };

        $rows = match ($type) {
            'alumni' => $this->alumniReport->getRows($data),
            'tracer' => $this->tracerReport->getRows($data),
            'legalization' => $this->legalizationReport->getRows($data),
            'achievement' => $this->achievementReport->getRows($data),
            'career' => $this->careerReport->getRows($data),
            'news' => $this->newsReport->getRows($data),
        };

        $title = match ($type) {
            'alumni' => $this->alumniReport->getTitle(),
            'tracer' => $this->tracerReport->getTitle(),
            'legalization' => $this->legalizationReport->getTitle(),
            'achievement' => $this->achievementReport->getTitle(),
            'career' => $this->careerReport->getTitle(),
            'news' => $this->newsReport->getTitle(),
        };

        $summary = match ($type) {
            'tracer' => $this->tracerReport->getSummary($data),
            'legalization' => $this->legalizationReport->getSummary($data),
            'achievement' => $this->achievementReport->getSummary($data),
            'career' => $this->careerReport->getSummary($data),
            'news' => $this->newsReport->getSummary($data),
            default => [],
        };

        $filename = $type . '-report-' . now()->format('Y-m-d');

        AuditLogService::log(
            'Reports',
            'EXPORT',
            "Exported {$title} as " . strtoupper($format),
        );

        if ($format === 'pdf') {
            return $this->exportService->exportPdf($title, $headers, $rows, $filename, $summary, $filters);
        }

        return $this->exportService->exportCsv($title, $headers, $rows, $filename);
    }

    /**
     * Export personal data for alumni — only own records.
     */
    public function personalExport(Request $request, string $type): Response|StreamedResponse
    {
        $user = auth()->user();
        $alumni = \App\Models\Alumni::where('user_id', $user->id)->first();

        if (! $alumni) {
            abort(404, 'Profil alumni tidak ditemukan.');
        }

        return match ($type) {
            'profile' => $this->exportProfile($alumni),
            'tracer' => $this->exportPersonalTracer($alumni),
            'achievements' => $this->exportPersonalAchievements($alumni),
            'legalization' => $this->exportPersonalLegalization($alumni),
            default => abort(404),
        };
    }

    private function exportProfile($alumni): StreamedResponse
    {
        $headers = ['Field', 'Nilai'];
        $rows = [
            ['Nama Lengkap', $alumni->full_name],
            ['NIS', $alumni->nis ?? '-'],
            ['NISN', $alumni->nisn ?? '-'],
            ['Jurusan', $alumni->department?->name ?? '-'],
            ['Tahun Lulus', $alumni->graduationYear?->year ?? '-'],
            ['Telepon', $alumni->phone ?? '-'],
            ['Email', $alumni->email ?? '-'],
            ['Status Pekerjaan', $alumni->employment_status ?? '-'],
            ['Perusahaan', $alumni->company_name ?? '-'],
            ['Jabatan', $alumni->job_position ?? '-'],
            ['Alamat', $alumni->address ?? '-'],
        ];

        return $this->exportService->exportCsv('Profil Saya', $headers, $rows, 'profil-saya');
    }

    private function exportPersonalTracer($alumni): StreamedResponse
    {
        $tracer = $alumni->tracerStudies()->latest()->first();

        if (! $tracer) {
            abort(404, 'Data tracer study tidak ditemukan.');
        }

        $headers = ['Field', 'Nilai'];
        $rows = [
            ['Status', ucfirst(str_replace('_', ' ', $tracer->status ?? '-'))],
            ['Perusahaan', $tracer->company_name ?? '-'],
            ['Jabatan', $tracer->job_position ?? '-'],
            ['Universitas', $tracer->college_name ?? '-'],
            ['Jurusan Kuliah', $tracer->college_major ?? '-'],
            ['Nama Bisnis', $tracer->business_name ?? '-'],
            ['Tgl Pengisian', $tracer->submitted_at?->format('d M Y') ?? '-'],
        ];

        return $this->exportService->exportCsv('Tracer Study Saya', $headers, $rows, 'tracer-study-saya');
    }

    private function exportPersonalAchievements($alumni): StreamedResponse
    {
        $achievements = $alumni->achievements()->latest('achievement_date')->get();

        $headers = ['No', 'Judul', 'Jenis', 'Tingkat', 'Organisasi', 'Tanggal'];
        $rows = $achievements->values()->map(fn ($a, $i) => [
            $i + 1,
            $a->title,
            $a->type_label ?? ucfirst($a->achievement_type?->value ?? '-'),
            $a->level_label ?? ucfirst($a->achievement_level?->value ?? '-'),
            $a->organization ?? '-',
            $a->achievement_date?->format('d M Y') ?? '-',
        ])->toArray();

        return $this->exportService->exportCsv('Prestasi Saya', $headers, $rows, 'prestasi-saya');
    }

    private function exportPersonalLegalization($alumni): StreamedResponse
    {
        $requests = $alumni->legalizationRequests()->latest()->get();

        $headers = ['No', 'No. Permintaan', 'Jenis Dokumen', 'Jumlah Kopi', 'Status', 'Tgl Pengajuan'];
        $rows = $requests->values()->map(fn ($l, $i) => [
            $i + 1,
            $l->request_number,
            $l->document_type_label ?? ucfirst($l->document_type?->value ?? '-'),
            $l->copies,
            $l->status_label ?? ucfirst($l->status?->value ?? '-'),
            $l->submitted_at?->format('d M Y') ?? '-',
        ])->toArray();

        return $this->exportService->exportCsv('Riwayat Legalisir Saya', $headers, $rows, 'riwayat-legalisir-saya');
    }
}
