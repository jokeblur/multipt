<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectProgressRequest;
use App\Models\Project;
use App\Models\ProjectProgress;
use App\Models\User;
use App\Notifications\ProgressReportApproved;
use App\Notifications\ProgressReportSubmitted;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use LogicException;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class ProjectProgressController extends Controller
{
    public function index(Project $project): View
    {
        $this->authorize('viewAny', [ProjectProgress::class, $project]);

        $reports = $project->progress()
            ->with(['reporter', 'approver'])
            ->orderByDesc('report_date')
            ->orderByDesc('id')
            ->paginate(10);

        return view('projects.progress.index', compact('project', 'reports'));
    }

    public function store(StoreProjectProgressRequest $request, Project $project): RedirectResponse
    {
        $validated = $request->validated();
        $file = $request->file('evidence_file');
        $user = $request->user();

        if (! $user instanceof User) {
            throw new LogicException('An authenticated user is required to submit a progress report.');
        }

        $disk = Storage::disk('local');
        $path = null;

        if ($file instanceof UploadedFile) {
            $path = $file->store("projects/{$project->id}/progress", 'local');

            if (! is_string($path) || $path === '') {
                throw new RuntimeException('File bukti progres gagal disimpan.');
            }
        }

        try {
            $report = DB::transaction(function () use ($project, $validated, $path, $user): ProjectProgress {
                $report = $project->progress()->create([
                    'progress_percentage' => $validated['progress_percentage'],
                    'report_date' => $validated['report_date'],
                    'description' => $validated['description'] ?? null,
                    'evidence_file' => $path,
                    'created_by' => $user->id,
                    'approval_status' => ProjectProgress::APPROVAL_PENDING,
                ]);
                $superAdmins = User::query()
                    ->whereHas(
                        'roles.permissions',
                        fn (Builder $query): Builder => $query->where('name', 'view_all_progress'),
                    )
                    ->get();

                Notification::send($superAdmins, new ProgressReportSubmitted($report));

                return $report;
            });
        } catch (Throwable $exception) {
            if ($path !== null && $disk->exists($path) && ! $disk->delete($path)) {
                Log::error('Failed to clean up progress evidence after a database error.', [
                    'path' => $path,
                ]);
            }

            throw $exception;
        }

        $this->recordActivity(
            'Laporan progres dikirim',
            "Laporan progres #{$report->id} pada proyek #{$project->id} dikirim untuk persetujuan.",
        );

        return redirect()->route('projects.progress.index', $project)
            ->with('success', 'Laporan progres berhasil dikirim untuk persetujuan.');
    }

    public function downloadEvidence(Project $project, ProjectProgress $progress): StreamedResponse
    {
        $this->authorize('downloadEvidence', $progress);
        abort_unless(is_string($progress->evidence_file) && $progress->evidence_file !== '', 404);

        $disk = Storage::disk('local');
        abort_unless($disk->exists($progress->evidence_file), 404);

        $extension = Str::lower(pathinfo($progress->evidence_file, PATHINFO_EXTENSION));

        return $disk->download($progress->evidence_file, "bukti-progres.{$extension}");
    }

    public function approve(Request $request, Project $project, ProjectProgress $progress): RedirectResponse
    {
        $this->authorize('approve', $progress);

        $user = $request->user();

        if (! $user instanceof User) {
            throw new LogicException('An authenticated user is required to approve a progress report.');
        }

        DB::transaction(function () use ($project, $progress, $user): void {
            $lockedProject = Project::query()
                ->whereKey($project->id)
                ->lockForUpdate()
                ->firstOrFail();
            $lockedProgress = $lockedProject->progress()
                ->whereKey($progress->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                $lockedProgress->approval_status === ProjectProgress::APPROVAL_PENDING,
                409,
                'Laporan progres sudah diproses.',
            );

            $lockedProgress->update([
                'approval_status' => ProjectProgress::APPROVAL_APPROVED,
                'approved_by' => $user->id,
                'approved_at' => now(),
            ]);

            $latestApprovedProgress = $lockedProject->progress()
                ->where('approval_status', ProjectProgress::APPROVAL_APPROVED)
                ->orderByDesc('report_date')
                ->orderByDesc('id')
                ->value('progress_percentage');

            $lockedProject->update([
                'progress_percentage' => $latestApprovedProgress ?? 0,
            ]);

            $lockedProgress->reporter()->firstOrFail()
                ->notify(new ProgressReportApproved($lockedProgress));
        });

        $this->recordActivity(
            'Laporan progres disetujui',
            "Laporan progres #{$progress->id} pada proyek #{$project->id} disetujui.",
        );

        return redirect()->route('projects.progress.index', $project)
            ->with('success', 'Laporan progres berhasil disetujui.');
    }
}
