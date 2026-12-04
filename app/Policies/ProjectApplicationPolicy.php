<?php

namespace App\Policies;

use App\Models\ProjectApplication;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ProjectApplicationPolicy
{
    public function create(User $user): bool
    {
        return $user->company_id !== null
            && $user->hasAnyRole(['admin_pt', 'staff_pt']);
    }

    public function view(User $user, ProjectApplication $application): bool|Response
    {
        if ($user->hasRole('super_admin')) {
            return true;
        }

        if ($user->company_id === null || $user->company_id !== $application->company_id) {
            return Response::denyAsNotFound();
        }

        return $user->hasAnyRole(['admin_pt', 'staff_pt']);
    }

    public function select(User $user, ProjectApplication $application): bool
    {
        return $user->hasRole('super_admin');
    }
}
