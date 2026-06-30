<?php

namespace App\Services;

use App\Models\Alumni;
use App\Models\TracerStudy;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class TracerStudyService
{
    public function getAlumniTracerStudy(int $alumniId): ?TracerStudy
    {
        return TracerStudy::where('alumni_id', $alumniId)->first();
    }

    public function createOrUpdate(Alumni $alumni, array $data): TracerStudy
    {
        $data['submitted_at'] = now();

        return TracerStudy::updateOrCreate(
            ['alumni_id' => $alumni->id],
            $data
        );
    }

    public function getPaginated(
        ?string $search = null,
        ?string $status = null,
        ?int $graduationYearId = null,
        ?int $departmentId = null,
        bool $lockedOnly = false,
        string $sort = 'desc',
    ): LengthAwarePaginator {
        $query = TracerStudy::with(['alumni', 'alumni.department', 'alumni.graduationYear'])
            ->whereHas('alumni', function (Builder $q) use ($search, $graduationYearId, $departmentId) {
                if ($search) {
                    $q->where(function (Builder $subQuery) use ($search) {
                        $subQuery->where('full_name', 'like', "%{$search}%")
                            ->orWhere('nisn', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
                }
                if ($graduationYearId) {
                    $q->where('graduation_year_id', $graduationYearId);
                }
                if ($departmentId) {
                    $q->where('department_id', $departmentId);
                }
            });

        if ($status) {
            $query->where('status', $status);
        }

        if ($lockedOnly) {
            $query->locked();
        }

        return $query->orderBy('submitted_at', $sort)
            ->paginate(15)
            ->withQueryString();
    }

    public function lock(TracerStudy $tracerStudy): void
    {
        $tracerStudy->update(['is_locked' => true]);
    }

    public function unlock(TracerStudy $tracerStudy): void
    {
        $tracerStudy->update(['is_locked' => false]);
    }

    public function delete(TracerStudy $tracerStudy): void
    {
        $tracerStudy->delete();
    }

    public function getStats(): array
    {
        $total = TracerStudy::count();
        $locked = TracerStudy::where('is_locked', true)->count();
        $unlocked = $total - $locked;

        return [
            'total' => $total,
            'locked' => $locked,
            'unlocked' => $unlocked,
        ];
    }
}
