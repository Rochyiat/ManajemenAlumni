<?php

namespace App\Services;

use App\Models\Job;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

class JobService
{
    public function getPaginated(
        ?string $search = null,
        ?string $status = null,
        ?string $employmentType = null,
        ?string $workMode = null,
        ?string $industry = null,
        ?string $companyName = null,
        ?string $deadlineFrom = null,
        ?string $deadlineTo = null,
        string $sort = 'desc',
        int $perPage = 12,
    ): LengthAwarePaginator {
        $query = Job::with('creator');

        $query->search($search)->filter([
            'status' => $status,
            'employment_type' => $employmentType,
            'work_mode' => $workMode,
            'industry' => $industry,
            'company_name' => $companyName,
            'deadline_from' => $deadlineFrom,
            'deadline_to' => $deadlineTo,
        ]);

        return $query->orderBy('created_at', $sort)
            ->paginate($perPage)
            ->withQueryString();
    }

    public function getPublicPaginated(
        ?string $search = null,
        ?string $employmentType = null,
        ?string $workMode = null,
        ?string $industry = null,
        ?string $companyName = null,
        string $sort = 'desc',
        int $perPage = 12,
    ): LengthAwarePaginator {
        return Job::active()
            ->search($search)
            ->filter([
                'employment_type' => $employmentType,
                'work_mode' => $workMode,
                'industry' => $industry,
                'company_name' => $companyName,
            ])
            ->orderBy('published_at', $sort)
            ->paginate($perPage)
            ->withQueryString();
    }

    public function create(array $data, ?int $userId): Job
    {
        if (isset($data['company_logo']) && $data['company_logo'] instanceof UploadedFile) {
            $data['company_logo'] = $data['company_logo']->store('company-logos', 'public');
        }

        $data['created_by'] = $userId;

        return Job::create($data);
    }

    public function update(Job $job, array $data): Job
    {
        if (isset($data['company_logo']) && $data['company_logo'] instanceof UploadedFile) {
            if ($job->company_logo) {
                Storage::disk('public')->delete($job->company_logo);
            }
            $data['company_logo'] = $data['company_logo']->store('company-logos', 'public');
        }

        $job->update($data);

        return $job;
    }

    public function delete(Job $job): bool
    {
        if ($job->company_logo) {
            Storage::disk('public')->delete($job->company_logo);
        }

        return $job->delete();
    }

    public function publish(Job $job): Job
    {
        $job->update([
            'status' => 'published',
            'published_at' => now(),
        ]);

        return $job;
    }

    public function close(Job $job): Job
    {
        $job->update(['status' => 'closed']);

        return $job;
    }

    public function reopen(Job $job): Job
    {
        $job->update([
            'status' => 'draft',
            'published_at' => null,
        ]);

        return $job;
    }

    public function getStats(): array
    {
        return [
            'total' => Job::count(),
            'draft' => Job::draft()->count(),
            'published' => Job::published()->count(),
            'closed' => Job::closed()->count(),
            'expired' => Job::expired()->count(),
        ];
    }

    public function getIndustries(): Collection
    {
        return Job::whereNotNull('industry')
            ->distinct()
            ->pluck('industry')
            ->sort()
            ->values();
    }

    public function getCompanies(): Collection
    {
        return Job::whereNotNull('company_name')
            ->distinct()
            ->pluck('company_name')
            ->sort()
            ->values();
    }
}
