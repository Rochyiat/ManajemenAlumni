<?php

namespace App\Policies;

use App\Models\Alumni;
use App\Models\User;

class AlumniPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['Administrator', 'Operator']);
    }

    public function view(User $user, Alumni $alumni): bool
    {
        if ($user->hasAnyRole(['Administrator', 'Operator'])) {
            return true;
        }

        return $user->id === $alumni->user_id;
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['Administrator', 'Operator']);
    }

    public function update(User $user, Alumni $alumni): bool
    {
        if ($user->hasAnyRole(['Administrator', 'Operator'])) {
            return true;
        }

        return $user->id === $alumni->user_id;
    }

    public function delete(User $user, Alumni $alumni): bool
    {
        return $user->hasAnyRole(['Administrator', 'Operator']);
    }

    public function import(User $user): bool
    {
        return $user->hasAnyRole(['Administrator', 'Operator']);
    }

    public function export(User $user): bool
    {
        return $user->hasAnyRole(['Administrator', 'Operator']);
    }
}
