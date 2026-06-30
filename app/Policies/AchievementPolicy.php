<?php

namespace App\Policies;

use App\Models\Achievement;
use App\Models\Alumni;
use App\Models\User;

class AchievementPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['Administrator', 'Operator']);
    }

    public function view(User $user, Achievement $achievement): bool
    {
        if ($user->hasAnyRole(['Administrator', 'Operator'])) {
            return true;
        }

        $alumni = Alumni::where('user_id', $user->id)->first();

        if ($alumni && $achievement->alumni_id === $alumni->id) {
            return true;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['Administrator', 'Operator', 'Alumni']);
    }

    public function update(User $user, Achievement $achievement): bool
    {
        if ($user->hasAnyRole(['Administrator', 'Operator'])) {
            return true;
        }

        $alumni = Alumni::where('user_id', $user->id)->first();

        if ($alumni && $achievement->alumni_id === $alumni->id) {
            return $achievement->status->isEditable();
        }

        return false;
    }

    public function delete(User $user, Achievement $achievement): bool
    {
        if ($user->hasAnyRole(['Administrator', 'Operator'])) {
            return true;
        }

        $alumni = Alumni::where('user_id', $user->id)->first();

        if ($alumni && $achievement->alumni_id === $alumni->id) {
            return $achievement->status->value === 'draft';
        }

        return false;
    }

    public function submit(User $user, Achievement $achievement): bool
    {
        $alumni = Alumni::where('user_id', $user->id)->first();

        if ($alumni && $achievement->alumni_id === $alumni->id) {
            return $achievement->status->isSubmittable();
        }

        return false;
    }

    public function review(User $user, Achievement $achievement): bool
    {
        return $user->hasAnyRole(['Administrator', 'Operator'])
            && $achievement->status->isReviewable();
    }

    public function publish(User $user, Achievement $achievement): bool
    {
        return $user->hasAnyRole(['Administrator', 'Operator'])
            && $achievement->status->value === 'approved';
    }

    public function toggleFeatured(User $user, Achievement $achievement): bool
    {
        return $user->hasAnyRole(['Administrator', 'Operator']);
    }

    public function manage(User $user): bool
    {
        return $user->hasAnyRole(['Administrator', 'Operator']);
    }
}
