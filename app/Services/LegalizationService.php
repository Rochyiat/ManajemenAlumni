<?php

namespace App\Services;

use App\Enums\LegalizationStatus;
use App\Models\LegalizationRequest;
use App\Models\User;
use App\Notifications\NewLegalizationRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class LegalizationService
{
    public function __construct(
        protected LegalizationNumberService $numberService,
    ) {}

    public function getPaginated(
        ?string $search = null,
        array $filters = [],
        string $sort = 'desc',
        int $perPage = 15,
    ) {
        $query = LegalizationRequest::with(['alumni.department', 'alumni.graduationYear', 'verifier', 'processor', 'completer']);

        $query->search($search);
        $this->applyFilters($query, $filters);

        if ($sort === 'asc') {
            $query->oldest('created_at');
        } else {
            $query->latest('created_at');
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function createDraft(array $data, int $userId): LegalizationRequest
    {
        $alumni = \App\Models\Alumni::where('user_id', $userId)->firstOrFail();

        $data['alumni_id'] = $alumni->id;
        $data['request_number'] = $this->numberService->generate();
        $data['status'] = LegalizationStatus::Draft;

        if (isset($data['uploaded_document']) && $data['uploaded_document'] instanceof UploadedFile) {
            $data['uploaded_document'] = $data['uploaded_document']->store('legalization', 'public');
        }

        return LegalizationRequest::create($data);
    }

    public function updateDraft(LegalizationRequest $request, array $data): LegalizationRequest
    {
        if (! $request->isEditable()) {
            throw new \RuntimeException('This request cannot be edited in its current status.');
        }

        if (isset($data['uploaded_document']) && $data['uploaded_document'] instanceof UploadedFile) {
            if ($request->uploaded_document) {
                Storage::disk('public')->delete($request->uploaded_document);
            }
            $data['uploaded_document'] = $data['uploaded_document']->store('legalization', 'public');
        }

        $request->update($data);

        return $request;
    }

    public function submitForReview(LegalizationRequest $request): LegalizationRequest
    {
        if (! $request->isSubmittable()) {
            throw new \RuntimeException('This request cannot be submitted for review.');
        }

        $request->update([
            'status'       => LegalizationStatus::Submitted,
            'submitted_at' => now(),
        ]);

        $fresh = $request->fresh(['alumni']);

        // Notify all Administrators and Operators
        User::role(['Administrator', 'Operator'])->each(
            fn ($user) => $user->notify(new NewLegalizationRequest($fresh))
        );

        return $fresh;
    }

    public function cancelRequest(LegalizationRequest $request): LegalizationRequest
    {
        if (! $request->isCancellable()) {
            throw new \RuntimeException('This request can no longer be cancelled.');
        }

        $request->update([
            'status' => LegalizationStatus::Draft,
            'submitted_at' => null,
        ]);

        return $request->fresh();
    }

    public function deleteDraft(LegalizationRequest $request): bool
    {
        if ($request->status !== LegalizationStatus::Draft) {
            throw new \RuntimeException('Only draft requests can be deleted.');
        }

        if ($request->uploaded_document) {
            Storage::disk('public')->delete($request->uploaded_document);
        }

        return $request->delete();
    }

    public function getUserRequests(int $userId, ?string $search = null, ?string $status = null)
    {
        $alumni = \App\Models\Alumni::where('user_id', $userId)->first();

        if (! $alumni) {
            return collect();
        }

        $query = LegalizationRequest::where('alumni_id', $alumni->id)
            ->with(['verifier', 'processor', 'completer']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('request_number', 'like', "%{$search}%")
                    ->orWhere('document_number', 'like', "%{$search}%");
            });
        }

        if ($status) {
            $query->where('status', $status);
        }

        return $query->latest()->paginate(12)->withQueryString();
    }

    private function applyFilters($query, array $filters): void
    {
        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['document_type'])) {
            $query->where('document_type', $filters['document_type']);
        }

        if (! empty($filters['graduation_year'])) {
            $query->whereHas('alumni', function ($q) use ($filters) {
                $q->where('graduation_year_id', $filters['graduation_year']);
            });
        }

        if (! empty($filters['submitted_from'])) {
            $query->where('submitted_at', '>=', $filters['submitted_from']);
        }

        if (! empty($filters['submitted_to'])) {
            $query->where('submitted_at', '<=', $filters['submitted_to']);
        }
    }
}
