<?php

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportService
{
    /**
     * Export data as CSV (streamed download).
     */
    public function exportCsv(string $title, array $headers, array $rows, string $filename): StreamedResponse
    {
        $callback = function () use ($headers, $rows) {
            $handle = fopen('php://output', 'w');
            // BOM for Excel UTF-8 compatibility
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, $headers);
            foreach ($rows as $row) {
                fputcsv($handle, (array) $row);
            }
            fclose($handle);
        };

        return response()->streamDownload($callback, "{$filename}.csv", [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}.csv\"",
        ]);
    }

    /**
     * Export data as PDF (inline download).
     */
    public function exportPdf(
        string $title,
        array $headers,
        array $rows,
        string $filename,
        array $summary = [],
        array $filters = [],
        ?string $subtitle = null,
    ): Response {
        $pdf = Pdf::loadView('reports.pdf.template', [
            'title'       => $title,
            'subtitle'    => $subtitle,
            'headers'     => $headers,
            'rows'        => $rows,
            'summary'     => $summary,
            'filters'     => $filters,
            'generatedAt' => now()->format('d M Y, H:i'),
            'generatedBy' => auth()->user()?->name ?? 'System',
            'recordCount' => count($rows),
        ]);

        $pdf->setPaper('a4', 'landscape');
        $pdf->setOption('isRemoteEnabled', false);
        $pdf->setOption('isHtml5ParserEnabled', true);

        return $pdf->download("{$filename}.pdf");
    }

    /**
     * Build preview data array for display in the preview view.
     */
    public function getPreviewData(
        string $title,
        array $headers,
        array $rows,
        array $summary = [],
        array $filters = [],
    ): array {
        return [
            'title'       => $title,
            'headers'     => $headers,
            'rows'        => $rows,
            'summary'     => $summary,
            'filters'     => $filters,
            'recordCount' => count($rows),
            'generatedAt' => now()->format('d M Y, H:i'),
            'generatedBy' => auth()->user()?->name ?? 'System',
        ];
    }
}
