<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ProjectPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('super_admin')
            || ($user->company_id !== null && $user->hasAnyRole(['admin_pt', 'staff_pt']));
    }

    public function view(User $user, Project $project): bool|Response
    {
        if ($user->hasRole('super_admin')) {
            return true;
        }

        if ($user->company_id === null || $user->company_id !== $project->company_id) {
            return Response::denyAsNotFound();
        }

        return $user->hasAnyRole(['admin_pt', 'staff_pt']);
    }

    public function create(User $user): bool
    {
        return $user->hasRole('super_admin');
    }

    public function update(User $user, Project $project): bool|Response
    {
        if ($user->hasRole('super_admin')) {
            return true;
        }

        if ($user->company_id === null || $user->company_id !== $project->company_id) {
            return Response::denyAsNotFound();
        }

        return $user->hasRole('admin_pt');
    }

    public function delete(User $user, Project $project): bool|Response
    {
        return $this->update($user, $project);
    }

    public function restore(User $user, Project $project): bool
    {
        return $user->hasRole('super_admin');
    }

    public function forceDelete(User $user, Project $project): bool
    {
        return $user->hasRole('super_admin');
    }
}
