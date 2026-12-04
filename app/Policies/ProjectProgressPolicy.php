<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\ProjectProgress;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ProjectProgressPolicy
{
    public function viewAny(User $user, Project $project): bool|Response
    {
        $projectAccess = $this->projectAccess($user, $project);

        if ($projectAccess !== true) {
            return $projectAccess;
        }

        return $user->can('view_all_progress') || $user->can('view_progress_history');
    }

    public function create(User $user, Project $project): bool|Response
    {
        $projectAccess = $this->projectAccess($user, $project);

        if ($projectAccess !== true) {
            return $projectAccess;
        }

        return $user->can('upload_progress_report');
    }

    public function approve(User $user, ProjectProgress $progress): bool|Response
    {
        $projectAccess = $this->projectAccess($user, $progress->project);

        if ($projectAccess !== true) {
            return $projectAccess;
        }

        return $user->can('approve_progress');
    }

    public function downloadEvidence(User $user, ProjectProgress $progress): bool|Response
    {
        return $this->viewAny($user, $progress->project);
    }

    private function projectAccess(User $user, Project $project): bool|Response
    {
        if (! $user->hasRole('super_admin') && $user->company_id !== $project->company_id) {
            return Response::denyAsNotFound();
        }

        return $user->can('view', $project);
    }
}
