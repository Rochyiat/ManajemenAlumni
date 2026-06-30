<?php

namespace App\Policies;

use App\Models\Alumni;
use App\Models\LegalizationRequest;
use App\Models\User;

class LegalizationRequestPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['Administrator', 'Operator']);
    }

    public function view(User $user, LegalizationRequest $request): bool
    {
        if ($user->hasAnyRole(['Administrator', 'Operator'])) {
            return true;
        }

        $alumni = Alumni::where('user_id', $user->id)->first();

        return $alumni && $request->alumni_id === $alumni->id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole('Alumni');
    }

    public function update(User $user, LegalizationRequest $request): bool
    {
        if ($user->hasAnyRole(['Administrator', 'Operator'])) {
            return true;
        }

        $alumni = Alumni::where('user_id', $user->id)->first();

        return $alumni && $request->alumni_id === $alumni->id && $request->isEditable();
    }

    public function delete(User $user, LegalizationRequest $request): bool
    {
        if (! $user->hasRole('Administrator')) {
            return false;
        }

        return true;
    }

    public function submit(User $user, LegalizationRequest $request): bool
    {
        $alumni = Alumni::where('user_id', $user->id)->first();

        return $alumni && $request->alumni_id === $alumni->id && $request->isSubmittable();
    }

    public function cancel(User $user, LegalizationRequest $request): bool
    {
        $alumni = Alumni::where('user_id', $user->id)->first();

        return $alumni && $request->alumni_id === $alumni->id && $request->isCancellable();
    }

    public function review(User $user, LegalizationRequest $request): bool
    {
        return $user->hasAnyRole(['Administrator', 'Operator'])
            && $request->isReviewable();
    }

    public function process(User $user, LegalizationRequest $request): bool
    {
        return $user->hasAnyRole(['Administrator', 'Operator'])
            && $request->isProcessable();
    }

    public function complete(User $user, LegalizationRequest $request): bool
    {
        return $user->hasAnyRole(['Administrator', 'Operator'])
            && $request->isCompletable();
    }

    public function archive(User $user, LegalizationRequest $request): bool
    {
        return $user->hasAnyRole(['Administrator', 'Operator'])
            && in_array($request->status->value, ['completed', 'rejected']);
    }

    public function reopen(User $user, LegalizationRequest $request): bool
    {
        return $user->hasAnyRole(['Administrator', 'Operator'])
            && $request->status->value === 'completed';
    }

    public function manage(User $user): bool
    {
        return $user->hasAnyRole(['Administrator', 'Operator']);
    }
}
