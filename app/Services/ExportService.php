<?php

namespace App\Services;

use App\Models\Alumni;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Response;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

class ExportService
{
    public function exportCsv(?array $filters = null): SymfonyResponse
    {
        $alumni = $this->getAlumniQuery($filters)->get();

        $filename = 'alumni_export_'.date('Y-m-d_His').'.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($alumni) {
            $file = fopen('php://output', 'w');

            fputcsv($file, [
                'Full Name',
                'NIS',
                'NISN',
                'Gender',
                'Birth Place',
                'Birth Date',
                'Email',
                'Phone',
                'Address',
                'Department',
                'Graduation Year',
                'Class',
                'Education Level',
                'University',
                'Major',
                'Employment Status',
                'Company',
                'Job Position',
                'Salary',
                'LinkedIn',
                'Instagram',
            ]);

            foreach ($alumni as $row) {
                fputcsv($file, [
                    $row->full_name,
                    $row->nis,
                    $row->nisn,
                    $row->gender,
                    $row->birth_place,
                    $row->birth_date?->format('Y-m-d'),
                    $row->email,
                    $row->phone,
                    $row->address,
                    $row->department?->name,
                    $row->graduationYear?->year,
                    $row->schoolClass?->name,
                    $row->education_level,
                    $row->current_university,
                    $row->major,
                    $row->employment_status,
                    $row->company_name,
                    $row->job_position,
                    $row->salary,
                    $row->linkedin,
                    $row->instagram,
                ]);
            }

            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    public function exportPdf(?array $filters = null): SymfonyResponse
    {
        $alumni = $this->getAlumniQuery($filters)->get();

        $pdf = Pdf::loadView('exports.alumni-pdf', [
            'alumni' => $alumni,
            'exportDate' => now()->format('d M Y'),
            'totalRecords' => $alumni->count(),
        ]);

        $pdf->setPaper('a4', 'landscape');

        return $pdf->download('alumni_export_'.date('Y-m-d_His').'.pdf');
    }

    private function getAlumniQuery(?array $filters = null)
    {
        return Alumni::query()
            ->with(['department', 'graduationYear', 'schoolClass'])
            ->when($filters['department_id'] ?? null, fn ($q, $id) => $q->where('department_id', $id))
            ->when($filters['graduation_year_id'] ?? null, fn ($q, $id) => $q->where('graduation_year_id', $id))
            ->when($filters['class_id'] ?? null, fn ($q, $id) => $q->where('class_id', $id))
            ->when($filters['employment_status'] ?? null, fn ($q, $s) => $q->where('employment_status', $s))
            ->orderBy('full_name');
    }
}
