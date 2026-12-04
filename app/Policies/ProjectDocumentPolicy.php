<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\ProjectDocument;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ProjectDocumentPolicy
{
    public function viewAny(User $user, Project $project): bool|Response
    {
        $projectAccess = $this->projectAccess($user, $project);

        if ($projectAccess !== true) {
            return $projectAccess;
        }

        return $user->can('download_document');
    }

    public function create(User $user, Project $project): bool|Response
    {
        $projectAccess = $this->projectAccess($user, $project);

        if ($projectAccess !== true) {
            return $projectAccess;
        }

        return $user->can('upload_document') || $user->can('upload_documentation');
    }

    public function download(User $user, ProjectDocument $document): bool|Response
    {
        $projectAccess = $this->projectAccess($user, $document->project);

        if ($projectAccess !== true) {
            return $projectAccess;
        }

        return $user->can('download_document');
    }

    public function delete(User $user, ProjectDocument $document): bool|Response
    {
        $projectAccess = $this->projectAccess($user, $document->project);

        if ($projectAccess !== true) {
            return $projectAccess;
        }

        return $user->can('delete_document');
    }

    private function projectAccess(User $user, Project $project): bool|Response
    {
        if (! $user->hasRole('super_admin') && $user->company_id !== $project->company_id) {
            return Response::denyAsNotFound();
        }

        return $user->can('view', $project);
    }
}
