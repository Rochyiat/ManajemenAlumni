<?php

namespace App\Services;

use App\Enums\LegalizationStatus;
use App\Models\LegalizationRequest;
use Illuminate\Support\Facades\DB;

class LegalizationStatisticsService
{
    public function getAdminStats(): array
    {
        return [
            'total' => LegalizationRequest::count(),
            'draft' => LegalizationRequest::draft()->count(),
            'pending_verification' => LegalizationRequest::pendingVerification()->count(),
            'processing' => LegalizationRequest::processing()->count(),
            'ready_for_pickup' => LegalizationRequest::readyForPickup()->count(),
            'completed' => LegalizationRequest::completed()->count(),
            'rejected' => LegalizationRequest::rejected()->count(),
            'archived' => LegalizationRequest::archived()->count(),
        ];
    }

    public function getOperatorStats(): array
    {
        return [
            'pending_verification' => LegalizationRequest::pendingVerification()->count(),
            'processing' => LegalizationRequest::processing()->count(),
            'ready_for_pickup' => LegalizationRequest::readyForPickup()->count(),
            'completed_today' => LegalizationRequest::completed()
                ->whereDate('completed_at', today())
                ->count(),
        ];
    }

    public function getAlumniStats(int $alumniId): array
    {
        return [
            'total' => LegalizationRequest::where('alumni_id', $alumniId)->count(),
            'draft' => LegalizationRequest::where('alumni_id', $alumniId)->draft()->count(),
            'pending' => LegalizationRequest::where('alumni_id', $alumniId)
                ->whereIn('status', [
                    LegalizationStatus::Submitted,
                    LegalizationStatus::DocumentVerification,
                    LegalizationStatus::Verified,
                ])->count(),
            'processing' => LegalizationRequest::where('alumni_id', $alumniId)->processing()->count(),
            'completed' => LegalizationRequest::where('alumni_id', $alumniId)->completed()->count(),
        ];
    }

    public function getAverageProcessingTime(): float
    {
        $result = LegalizationRequest::whereNotNull('submitted_at')
            ->whereNotNull('completed_at')
            ->selectRaw('AVG(TIMESTAMPDIFF(HOUR, submitted_at, completed_at)) as avg_hours')
            ->first();

        return round($result->avg_hours ?? 0, 1);
    }

    public function getMonthlyStats(int $months = 6): array
    {
        $results = LegalizationRequest::where('submitted_at', '>=', now()->subMonths($months))
            ->selectRaw('DATE_FORMAT(submitted_at, "%Y-%m") as month, COUNT(*) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return $results->pluck('total', 'month')->toArray();
    }
}
