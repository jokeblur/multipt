<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectTimelineRequest;
use App\Http\Requests\UpdateProjectTimelineRequest;
use App\Models\Project;
use App\Models\ProjectTimeline;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use RuntimeException;

class ProjectTimelineController extends Controller
{
    public function index(Project $project): View
    {
        $this->authorize('view', $project);

        $timelines = $project->timelines()
            ->orderBy('start_date')
            ->orderBy('id')
            ->paginate(10);

        return view('projects.timelines.index', compact('project', 'timelines'));
    }

    public function create(Project $project): View
    {
        $this->authorize('update', $project);

        $timeline = new ProjectTimeline;

        return view('projects.timelines.create', compact('project', 'timeline'));
    }

    public function store(StoreProjectTimelineRequest $request, Project $project): JsonResponse|RedirectResponse
    {
        $timeline = $project->timelines()->create($request->validated());
        $this->recordActivity(
            'Timeline proyek dibuat',
            "Aktivitas timeline #{$timeline->id} pada proyek #{$project->id} ditambahkan.",
        );

        return $this->modalRedirect(redirect()->route('projects.timelines.index', $project)
            ->with('success', 'Aktivitas timeline berhasil ditambahkan.'));
    }

    public function edit(Project $project, ProjectTimeline $timeline): View
    {
        $this->authorize('update', $project);

        return view('projects.timelines.edit', compact('project', 'timeline'));
    }

    public function update(
        UpdateProjectTimelineRequest $request,
        Project $project,
        ProjectTimeline $timeline,
    ): JsonResponse|RedirectResponse {
        $timeline->update($request->validated());
        $this->recordActivity(
            'Timeline proyek diperbarui',
            "Aktivitas timeline #{$timeline->id} pada proyek #{$project->id} diperbarui.",
        );

        return $this->modalRedirect(redirect()->route('projects.timelines.index', $project)
            ->with('success', 'Aktivitas timeline berhasil diperbarui.'));
    }

    public function destroy(Project $project, ProjectTimeline $timeline): RedirectResponse
    {
        $this->authorize('update', $project);

        if (! $timeline->delete()) {
            throw new RuntimeException('Aktivitas timeline gagal dihapus.');
        }

        $this->recordActivity(
            'Timeline proyek dihapus',
            "Aktivitas timeline #{$timeline->id} pada proyek #{$project->id} dihapus.",
        );

        return redirect()->route('projects.timelines.index', $project)
            ->with('success', 'Aktivitas timeline berhasil dihapus.');
    }
}
