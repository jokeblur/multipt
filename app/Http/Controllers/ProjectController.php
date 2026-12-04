<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Models\Project;
use App\Models\ProjectApplication;
use App\Models\ProjectDocument;
use App\Models\ProjectProgress;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Project::class);

        $user = auth()->user();
        $projects = Project::query()
            ->with(['company', 'creator'])
            ->when($user->hasRole('super_admin'), fn (Builder $query): Builder => $query->withCount('applications'))
            ->when(
                ! $user->hasRole('super_admin'),
                fn (Builder $query): Builder => $query->where('company_id', $user->company_id),
            );

        $projects = $projects->latest()->paginate(10);

        return view('projects.index', compact('projects'));
    }

    public function create(): View
    {
        $this->authorize('create', Project::class);

        return view('projects.create');
    }

    public function store(StoreProjectRequest $request): RedirectResponse
    {
        $this->authorize('create', Project::class);

        $user = $request->user();
        $attributes = $request->validated();

        if (array_key_exists('is_public', $attributes)) {
            $attributes['public_fields'] ??= [];
        }

        $attributes['created_by'] = $user->id;

        $project = new Project($attributes);
        if (array_key_exists('is_public', $attributes)) {
            $project->refreshPublicSnapshot();
        }
        $project->save();
        $this->recordActivity('Proyek dibuat', "Proyek #{$project->id} ditambahkan.");

        return redirect()->route('projects.index')
            ->with('success', 'Proyek berhasil ditambahkan.');
    }

    public function show(Project $project): View
    {
        $this->authorize('view', $project);

        $project->load(['company', 'creator']);
        $project->loadCount(['documents', 'progress', 'timelines']);

        $applications = auth()->user()->hasRole('super_admin')
            ? $project->applications()->with(['company', 'submitter'])->latest()->orderByDesc('id')->paginate(10, ['*'], 'pengajuan')
            : collect();

        return view('projects.show', compact('project', 'applications'));
    }

    public function edit(Project $project): View
    {
        $this->authorize('update', $project);

        return view('projects.edit', compact('project'));
    }

    public function update(UpdateProjectRequest $request, Project $project): JsonResponse|RedirectResponse
    {
        $this->authorize('update', $project);

        $attributes = $request->validated();

        if (array_key_exists('is_public', $attributes)) {
            $attributes['public_fields'] ??= [];
        }

        $project->fill($attributes);
        if (array_key_exists('is_public', $attributes)) {
            $project->refreshPublicSnapshot();
        }
        $project->save();
        $this->recordActivity('Proyek diperbarui', "Proyek #{$project->id} diperbarui.");

        return $this->modalRedirect(redirect()->route('projects.index')
            ->with('success', 'Proyek berhasil diperbarui.'));
    }

    public function destroy(Project $project): RedirectResponse
    {
        $this->authorize('delete', $project);

        ProjectApplication::deleteStoredFilesForProject($project);
        ProjectDocument::deleteStoredFilesForProject($project);
        ProjectProgress::deleteStoredFilesForProject($project);
        $project->delete();
        $this->recordActivity('Proyek dihapus', "Proyek #{$project->id} dihapus.");

        return redirect()->route('projects.index')
            ->with('success', 'Proyek berhasil dihapus.');
    }
}
