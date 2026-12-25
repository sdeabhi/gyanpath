<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\User;

class UserPolicy
{
    public function viewAny(User $actor): bool
    {
        return $actor->is_active && $actor->isAdmin();
    }

    public function view(User $actor, User $target): bool
    {
        return $actor->is_active && $actor->isAdmin();
    }

    public function create(User $actor): bool
    {
        return $actor->is_active && $actor->isAdmin();
    }

    public function update(User $actor, User $target): bool
    {
        return $actor->is_active && $actor->isAdmin();
    }

    public function delete(User $actor, User $target): bool
    {
        if (! $actor->is_active || ! $actor->isAdmin()) {
            return false;
        }

        if ($actor->id === $target->id) {
            return false;
        }

        if ($target->role === UserRole::Admin && $target->is_active) {
            return User::query()
                ->where('role', UserRole::Admin->value)
                ->where('is_active', true)
                ->count() > 1;
        }

        return true;
    }
}
