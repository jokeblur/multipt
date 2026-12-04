<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('super_admin') || $user->hasRole('admin_pt');
    }

    public function view(User $user, User $model): bool
    {
        return $user->hasRole('super_admin') || ($user->hasRole('admin_pt') && $user->company_id === $model->company_id);
    }

    public function create(User $user): bool
    {
        return $user->hasRole('super_admin') || $user->hasRole('admin_pt');
    }

    public function update(User $user, User $model): bool
    {
        if ($user->hasRole('super_admin')) {
            return true;
        }

        return $user->hasRole('admin_pt') && $user->company_id === $model->company_id;
    }

    public function delete(User $user, User $model): bool
    {
        return $user->hasRole('super_admin') || ($user->hasRole('admin_pt') && $user->company_id === $model->company_id);
    }

    public function restore(User $user, User $model): bool
    {
        return $user->hasRole('super_admin');
    }

    public function forceDelete(User $user, User $model): bool
    {
        return $user->hasRole('super_admin');
    }
}
