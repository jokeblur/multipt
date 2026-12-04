<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectApplicationRequest;
use App\Models\Project;
use App\Models\ProjectApplication;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use LogicException;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class ProjectApplicationController extends Controller
{
    public function index(): View
    {
        $this->authorize('create', ProjectApplication::class);
        $companyId = auth()->user()->company_id;

        $projects = Project::query()
            ->select(['id', 'public_snapshot'])
            ->where('is_public', true)
            ->whereNull('company_id')
            ->withExists(['applications as already_applied' => fn (Builder $query): Builder => $query->where('company_id', $companyId)])
            ->orderByDesc('id')
            ->paginate(9, ['*'], 'proyek')
            ->withQueryString();

        $applications = ProjectApplication::query()
            ->where('company_id', $companyId)
            ->with(['project:id,company_id,is_public,public_snapshot'])
            ->latest()
            ->orderByDesc('id')
            ->paginate(10, ['*'], 'pengajuan')
            ->withQueryString();

        return view('project-applications.index', compact('projects', 'applications'));
    }

    public function create(Project $project): View
    {
        $this->authorize('create', ProjectApplication::class);
        abort_unless($project->is_public && $project->company_id === null, 404);
        abort_if($project->applications()->where('company_id', auth()->user()->company_id)->exists(), 409, 'PT Anda sudah mengajukan proyek ini.');

        return view('project-applications.create', compact('project'));
    }

    public function store(StoreProjectApplicationRequest $request, Project $project): JsonResponse|RedirectResponse
    {
        $file = $request->file('proposal');
        $user = $request->user();
        if (! $file instanceof UploadedFile || ! $user instanceof User || $user->company_id === null) {
            throw new LogicException('A validated proposal and company user are required.');
        }

        $path = null;
        $disk = Storage::disk('local');
        try {
            $application = DB::transaction(function () use ($project, $file, $user, &$path): ProjectApplication {
                $lockedProject = Project::query()->lockForUpdate()->findOrFail($project->id);
                abort_unless($lockedProject->is_public, 404);

                if ($lockedProject->company_id !== null) {
                    throw ValidationException::withMessages(['proposal' => 'Pengajuan proyek ini sudah ditutup.']);
                }
                if ($lockedProject->applications()->where('company_id', $user->company_id)->exists()) {
                    throw ValidationException::withMessages(['proposal' => 'PT Anda sudah mengajukan proyek ini.']);
                }

                $path = $file->store("projects/{$lockedProject->id}/proposals", 'local');
                if (! is_string($path) || $path === '') {
                    throw new RuntimeException('Proposal gagal disimpan.');
                }

                return $lockedProject->applications()->create([
                    'company_id' => $user->company_id,
                    'submitted_by' => $user->id,
                    'proposal_path' => $path,
                ]);
            });
        } catch (Throwable $exception) {
            if (is_string($path) && $path !== '' && $disk->exists($path) && ! $disk->delete($path)) {
                Log::error('Failed to clean up a project proposal after an application error.', ['path' => $path]);
            }

            throw $exception;
        }

        $this->recordActivity('Pengajuan proyek dikirim', "Pengajuan #{$application->id} pada proyek #{$project->id} dikirim.");

        return $this->modalRedirect(redirect()->route('project-applications.index')
            ->with('success', 'Pengajuan dan proposal berhasil dikirim.'));
    }

    public function download(Project $project, ProjectApplication $application): StreamedResponse
    {
        $this->authorize('view', $application);
        $disk = Storage::disk('local');
        abort_unless($disk->exists($application->proposal_path), 404);

        $extension = Str::lower(pathinfo($application->proposal_path, PATHINFO_EXTENSION));

        return $disk->download($application->proposal_path, "proposal-{$application->id}.{$extension}");
    }

    public function select(Project $project, ProjectApplication $application): RedirectResponse
    {
        $this->authorize('select', $application);

        DB::transaction(function () use ($project, $application): void {
            $lockedProject = Project::query()->lockForUpdate()->findOrFail($project->id);
            if ($lockedProject->company_id !== null) {
                throw ValidationException::withMessages(['selection' => 'PT untuk proyek ini sudah ditunjuk dan tidak dapat diubah.']);
            }
            $chosenApplication = $lockedProject->applications()->findOrFail($application->id);
            $lockedProject->company_id = $chosenApplication->company_id;
            $lockedProject->save();
        });

        $this->recordActivity('PT ditunjuk untuk proyek', "PT dari pengajuan #{$application->id} ditunjuk pada proyek #{$project->id}.");

        return redirect()->route('projects.show', $project)
            ->with('success', 'PT berhasil ditunjuk. Pengajuan proyek telah ditutup.');
    }
}
