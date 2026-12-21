<?php

namespace App\Policies;

use App\Models\Disposition;
use App\Models\User;

class DispositionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('disposition.view');
    }

    public function view(User $user, Disposition $disposition): bool
    {
        if ($user->hasAnyRole(['Administrator', 'Admin Persuratan'])) {
            return true;
        }

        return $user->can('disposition.view')
            && $disposition->recipients()
                ->where('user_id', $user->id)
                ->exists();
    }

    public function create(User $user): bool
    {
        return $user->can('disposition.create');
    }

    public function update(User $user, Disposition $disposition): bool
    {
        return $user->can('disposition.edit');
    }

    public function delete(User $user, Disposition $disposition): bool
    {
        return $user->can('disposition.delete');
    }
}
