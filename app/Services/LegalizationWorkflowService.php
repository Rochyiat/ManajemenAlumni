<?php

namespace App\Services;

use App\Enums\LegalizationStatus;
use App\Models\LegalizationRequest;

class LegalizationWorkflowService
{
    public function startVerification(LegalizationRequest $request): LegalizationRequest
    {
        if ($request->status !== LegalizationStatus::Submitted) {
            throw new \RuntimeException('Only submitted requests can be verified.');
        }

        $request->update([
            'status' => LegalizationStatus::DocumentVerification,
        ]);

        return $request->fresh();
    }

    public function verify(LegalizationRequest $request, ?string $notes = null): LegalizationRequest
    {
        if (! $request->isReviewable()) {
            throw new \RuntimeException('This request is not in a reviewable state.');
        }

        $request->update([
            'status' => LegalizationStatus::Verified,
            'verification_notes' => $notes,
            'verified_by' => auth()->id(),
            'verified_at' => now(),
        ]);

        return $request->fresh();
    }

    public function requestRevision(LegalizationRequest $request, string $notes): LegalizationRequest
    {
        if (! $request->isReviewable()) {
            throw new \RuntimeException('This request is not in a reviewable state.');
        }

        $request->update([
            'status' => LegalizationStatus::NeedsRevision,
            'verification_notes' => $notes,
            'verified_by' => auth()->id(),
            'verified_at' => now(),
        ]);

        return $request->fresh();
    }

    public function reject(LegalizationRequest $request, string $reason): LegalizationRequest
    {
        if (! $request->isReviewable()) {
            throw new \RuntimeException('This request is not in a reviewable state.');
        }

        $request->update([
            'status' => LegalizationStatus::Rejected,
            'rejection_reason' => $reason,
            'verified_by' => auth()->id(),
            'verified_at' => now(),
        ]);

        return $request->fresh();
    }

    public function startProcessing(LegalizationRequest $request, ?string $notes = null): LegalizationRequest
    {
        if (! $request->isProcessable()) {
            throw new \RuntimeException('Only verified requests can be processed.');
        }

        $request->update([
            'status' => LegalizationStatus::Processing,
            'processing_notes' => $notes,
            'processed_by' => auth()->id(),
            'processed_at' => now(),
        ]);

        return $request->fresh();
    }

    public function markReadyForPickup(LegalizationRequest $request): LegalizationRequest
    {
        if ($request->status !== LegalizationStatus::Processing) {
            throw new \RuntimeException('Only processing requests can be marked as ready for pickup.');
        }

        $request->update([
            'status' => LegalizationStatus::ReadyForPickup,
        ]);

        return $request->fresh();
    }

    public function complete(LegalizationRequest $request, ?string $notes = null): LegalizationRequest
    {
        if (! $request->isCompletable()) {
            throw new \RuntimeException('This request cannot be completed in its current status.');
        }

        $request->update([
            'status' => LegalizationStatus::Completed,
            'completed_by' => auth()->id(),
            'completed_at' => now(),
        ]);

        if ($request->alumni) {
            $request->alumni->increment('total_legalisir', $request->copies);
        }

        return $request->fresh();
    }

    public function archive(LegalizationRequest $request): LegalizationRequest
    {
        $request->update([
            'status' => LegalizationStatus::Archived,
        ]);

        return $request->fresh();
    }

    public function reopen(LegalizationRequest $request): LegalizationRequest
    {
        if ($request->status !== LegalizationStatus::Completed) {
            throw new \RuntimeException('Only completed requests can be reopened.');
        }

        $request->update([
            'status' => LegalizationStatus::Verified,
            'completed_by' => null,
            'completed_at' => null,
        ]);

        return $request->fresh();
    }

    public function getPendingReview(
        ?string $search = null,
        ?string $status = null,
        string $sort = 'desc',
        int $perPage = 15,
    ) {
        $query = LegalizationRequest::whereIn('status', [
            LegalizationStatus::Submitted,
            LegalizationStatus::DocumentVerification,
        ])->with(['alumni.department', 'alumni.graduationYear']);

        if ($search) {
            $query->search($search);
        }

        if ($status && in_array($status, ['submitted', 'document_verification'])) {
            $query->where('status', $status);
        }

        if ($sort === 'asc') {
            $query->oldest('submitted_at');
        } else {
            $query->latest('submitted_at');
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function getProcessingQueue(
        ?string $search = null,
        string $sort = 'desc',
        int $perPage = 15,
    ) {
        $query = LegalizationRequest::whereIn('status', [
            LegalizationStatus::Verified,
            LegalizationStatus::Processing,
            LegalizationStatus::ReadyForPickup,
        ])->with(['alumni.department', 'alumni.graduationYear']);

        if ($search) {
            $query->search($search);
        }

        if ($sort === 'asc') {
            $query->oldest('verified_at');
        } else {
            $query->latest('verified_at');
        }

        return $query->paginate($perPage)->withQueryString();
    }
}
